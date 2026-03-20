<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
startAdminSession();
requireAdmin();

$db       = getDB();
$clientId = (int)($_GET['id'] ?? 0);
if (!$clientId) { header('Location: ' . SITE_URL . '/public/admin/clients.php'); exit; }

// Fetch client
$stmt = $db->prepare("SELECT * FROM users WHERE id=? AND role='client' LIMIT 1");
$stmt->execute([$clientId]);
$client = $stmt->fetch();
if (!$client) { header('Location: ' . SITE_URL . '/public/admin/clients.php'); exit; }

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'approve_kyc') {
        $db->prepare("UPDATE users SET kyc_status='verified',status='active' WHERE id=?")->execute([$clientId]);
        $db->prepare("UPDATE kyc_documents SET status='approved' WHERE user_id=?")->execute([$clientId]);
        logAction('kyc_approved',"KYC approved for client $clientId");
    } elseif ($action === 'reject_kyc') {
        $db->prepare("UPDATE users SET kyc_status='rejected' WHERE id=?")->execute([$clientId]);
        $db->prepare("UPDATE kyc_documents SET status='rejected' WHERE user_id=?")->execute([$clientId]);
        logAction('kyc_rejected',"KYC rejected for client $clientId");
    } elseif ($action === 'add_investment') {
        $amount  = (float)($_POST['amount'] ?? 0);
        $rate    = (float)($_POST['rate'] ?? 0);
        $tenure  = (int)($_POST['tenure'] ?? 0);
        $plan    = $_POST['plan_type'] ?? 'standard';
        $start   = $_POST['start_date'] ?? date('Y-m-d');
        if ($amount > 0 && $rate > 0 && $tenure > 0) {
            $monthly = round($amount * $rate / 100 / 12, 2);
            $end     = date('Y-m-d', strtotime($start . " +$tenure months"));
            $ins = $db->prepare("INSERT INTO investments (user_id,plan_type,amount,rate,tenure_months,monthly_return,start_date,end_date,status,created_at) VALUES (?,?,?,?,?,?,?,?,'active',NOW())");
            $ins->execute([$clientId,$plan,$amount,$rate,$tenure,$monthly,$start,$end]);
            $invId = $db->lastInsertId();
            // Auto-generate payout schedule
            for ($m = 1; $m <= $tenure; $m++) {
                $dueDate = date('Y-m-d', strtotime($start . " +$m months"));
                $db->prepare("INSERT INTO payouts (investment_id,user_id,amount,due_date,status,created_at) VALUES (?,?,?,?,'upcoming',NOW())")->execute([$invId,$clientId,$monthly,$dueDate]);
            }
            logAction('investment_added',"Investment of ₹$amount added for client $clientId");
        }
    } elseif ($action === 'mark_paid') {
        $payoutId = (int)($_POST['payout_id'] ?? 0);
        $txnRef   = trim($_POST['txn_ref'] ?? '');
        $db->prepare("UPDATE payouts SET status='paid',paid_date=CURDATE(),txn_reference=? WHERE id=? AND user_id=?")->execute([$txnRef,$payoutId,$clientId]);
        logAction('payout_marked',"Payout $payoutId marked as paid");
    }
    header('Location: client-detail.php?id=' . $clientId . '&msg=done');
    exit;
}

// Refresh client after possible update
$stmt->execute([$clientId]);
$client = $stmt->fetch();

// Fetch related data
$investments = $db->prepare("SELECT * FROM investments WHERE user_id=? ORDER BY created_at DESC");
$investments->execute([$clientId]);
$investments = $investments->fetchAll();

$payouts = $db->prepare("SELECT p.*,i.plan_type FROM payouts p JOIN investments i ON p.investment_id=i.id WHERE p.user_id=? ORDER BY p.due_date DESC");
$payouts->execute([$clientId]);
$payouts = $payouts->fetchAll();

$kycdocs = $db->prepare("SELECT * FROM kyc_documents WHERE user_id=? ORDER BY uploaded_at DESC");
$kycdocs->execute([$clientId]);
$kycdocs = $kycdocs->fetchAll();

$pageTitle = 'Client Detail — Admin Panel';
include '../../includes/header.php';
?>
<div class="admin-content" style="background:#0D1B2A;min-height:100vh;">



<div class="container" style="padding:28px 24px 60px;max-width:1400px;">

  <?php if(isset($_GET['msg'])): ?>
  <div style="background:rgba(45,158,107,0.12);border:1px solid #2D9E6B;border-radius:var(--radius);padding:12px 18px;margin-bottom:20px;font-size:14px;color:#2D9E6B;">✓ Action completed successfully.</div>
  <?php endif; ?>

  <!-- CLIENT HEADER CARD -->
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.2);border-radius:var(--radius-lg);padding:28px;margin-bottom:24px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:20px;">
      <div style="display:flex;align-items:center;gap:20px;">
        <div style="width:64px;height:64px;border-radius:50%;background:rgba(201,168,76,0.15);border:2px solid rgba(201,168,76,0.3);display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:800;color:var(--gold);flex-shrink:0;">
          <?= strtoupper(substr($client['first_name'],0,1)) ?>
        </div>
        <div>
          <div style="font-size:11px;color:var(--gold);font-weight:700;letter-spacing:0.06em;text-transform:uppercase;margin-bottom:4px;"><?= htmlspecialchars($client['client_id']??'—') ?></div>
          <h2 style="font-size:22px;font-weight:800;margin-bottom:4px;"><?= htmlspecialchars($client['first_name'].' '.$client['last_name']) ?></h2>
          <p style="font-size:13px;color:var(--white-dim);"><?= htmlspecialchars($client['mobile']) ?> &nbsp;·&nbsp; <?= htmlspecialchars($client['email']) ?></p>
        </div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <?php
        $kycC = ['verified'=>['#2D9E6B','rgba(45,158,107,0.15)'],'pending'=>['var(--gold)','rgba(201,168,76,0.12)'],'rejected'=>['#e74c3c','rgba(192,57,43,0.12)']][$client['kyc_status']] ?? ['var(--white-dim)','rgba(255,255,255,0.04)'];
        $stC  = ['active'=>['#2D9E6B','rgba(45,158,107,0.12)'],'inactive'=>['var(--gold)','rgba(201,168,76,0.1)'],'suspended'=>['#e74c3c','rgba(192,57,43,0.12)']][$client['status']] ?? ['var(--white-dim)','rgba(255,255,255,0.04)'];
        ?>
        <span style="padding:6px 14px;border-radius:10px;background:<?= $kycC[1] ?>;color:<?= $kycC[0] ?>;font-size:12px;font-weight:700;">KYC: <?= ucfirst($client['kyc_status']) ?></span>
        <span style="padding:6px 14px;border-radius:10px;background:<?= $stC[1] ?>;color:<?= $stC[0] ?>;font-size:12px;font-weight:700;">Account: <?= ucfirst($client['status']) ?></span>
        <a href="https://wa.me/91<?= $client['mobile'] ?>?text=Dear <?= urlencode($client['first_name']) ?>, greetings from S P Fund Management." target="_blank" style="padding:6px 16px;border-radius:10px;background:rgba(37,211,102,0.12);color:#25D366;border:1px solid #25D366;font-size:12px;font-weight:700;text-decoration:none;">WhatsApp</a>
      </div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;" class="about-grid">

    <!-- LEFT COLUMN -->
    <div style="display:flex;flex-direction:column;gap:20px;">

      <!-- Profile Info -->
      <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;">
        <h3 style="font-size:15px;color:var(--gold);margin-bottom:16px;">Profile Details</h3>
        <?php
        $fields=[
          ['PAN',$client['pan']??'—'],
          ['City / State',($client['city']??'—').' / '.($client['state']??'—')],
          ['Joined',date('d M Y',strtotime($client['created_at']))],
          ['Referral Code',$client['referral_code']??'—'],
        ];
        foreach($fields as $f):
        ?>
        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.04);font-size:13px;">
          <span style="color:var(--white-dim);"><?= $f[0] ?></span>
          <span style="font-weight:600;"><?= htmlspecialchars($f[1]) ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- KYC Action -->
      <?php if($client['kyc_status']==='pending'): ?>
      <div style="background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.25);border-radius:var(--radius-lg);padding:24px;">
        <h3 style="font-size:15px;color:var(--gold);margin-bottom:16px;">⚠️ KYC Pending Review</h3>
        <p style="font-size:13px;color:var(--white-dim);margin-bottom:20px;">Review the uploaded documents and approve or reject KYC for this client.</p>
        <div style="display:flex;gap:10px;">
          <form method="POST" style="flex:1;" onsubmit="return confirm('Approve KYC and activate account?')">
            <input type="hidden" name="action" value="approve_kyc">
            <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:12px;">✓ Approve KYC</button>
          </form>
          <form method="POST" style="flex:1;" onsubmit="return confirm('Reject KYC?')">
            <input type="hidden" name="action" value="reject_kyc">
            <button type="submit" class="btn" style="width:100%;justify-content:center;padding:12px;background:rgba(192,57,43,0.1);border:1px solid var(--danger);color:#e74c3c;">✗ Reject KYC</button>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <!-- KYC Documents -->
      <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;">
        <h3 style="font-size:15px;color:var(--gold);margin-bottom:16px;">KYC Documents</h3>
        <?php
        $docLabels=['aadhaar_front'=>'Aadhaar Front','aadhaar_back'=>'Aadhaar Back','pan'=>'PAN Card','selfie'=>'Photo','bank_proof'=>'Bank Proof'];
        if(empty($kycdocs)):
        ?>
        <p style="font-size:13px;color:var(--white-dim);">No documents uploaded yet.</p>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach($kycdocs as $doc):
            $sc=['approved'=>'#2D9E6B','pending'=>'var(--gold)','rejected'=>'#e74c3c'][$doc['status']]??'var(--white-dim)';
          ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);border-radius:8px;">
            <div>
              <div style="font-size:13px;font-weight:600;"><?= $docLabels[$doc['doc_type']]??$doc['doc_type'] ?></div>
              <div style="font-size:11px;color:var(--white-faint);margin-top:2px;"><?= date('d M Y H:i',strtotime($doc['uploaded_at'])) ?></div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
              <span style="font-size:11px;padding:2px 10px;border-radius:8px;background:rgba(<?= $doc['status']==='approved'?'45,158,107':'201,168,76' ?>,0.12);color:<?= $sc ?>;"><?= ucfirst($doc['status']) ?></span>
              <a href="<?= $base ?>/<?= htmlspecialchars($doc['file_path']) ?>" target="_blank" style="font-size:12px;color:var(--gold);font-weight:600;">View</a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div style="display:flex;flex-direction:column;gap:20px;">

      <!-- Add Investment -->
      <?php if($client['kyc_status']==='verified'): ?>
      <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.2);border-radius:var(--radius-lg);padding:24px;">
        <h3 style="font-size:15px;color:var(--gold);margin-bottom:16px;">➕ Add Investment</h3>
        <form method="POST">
          <input type="hidden" name="action" value="add_investment">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group">
              <label class="form-label">Amount (₹)</label>
              <input type="number" name="amount" class="form-control" placeholder="e.g. 500000" required style="padding:10px 14px;font-size:13px;">
            </div>
            <div class="form-group">
              <label class="form-label">Rate (% p.a.)</label>
              <input type="number" name="rate" step="0.5" class="form-control" placeholder="e.g. 13.5" required style="padding:10px 14px;font-size:13px;">
            </div>
            <div class="form-group">
              <label class="form-label">Tenure (months)</label>
              <select name="tenure" class="form-control" style="padding:10px 14px;font-size:13px;">
                <?php foreach([6,12,18,24,36] as $t): ?>
                <option value="<?= $t ?>"><?= $t ?> months</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Plan Type</label>
              <select name="plan_type" class="form-control" style="padding:10px 14px;font-size:13px;">
                <option value="standard">Standard</option>
                <option value="premium">Premium</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= date('Y-m-d') ?>" required style="padding:10px 14px;font-size:13px;">
          </div>
          <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:12px;" onclick="return confirm('Add this investment and generate payout schedule?')">Add Investment &amp; Generate Payouts</button>
        </form>
      </div>
      <?php endif; ?>

      <!-- Investments -->
      <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;">
        <h3 style="font-size:15px;color:var(--gold);margin-bottom:16px;">Investments (<?= count($investments) ?>)</h3>
        <?php if(empty($investments)): ?>
        <p style="font-size:13px;color:var(--white-dim);">No investments yet.</p>
        <?php else: foreach($investments as $inv):
          $sc=['active'=>'#2D9E6B','pending'=>'var(--gold)','matured'=>'#3B8BD4','closed'=>'var(--white-faint)'][$inv['status']]??'var(--white-dim)';
        ?>
        <div style="padding:16px;background:rgba(201,168,76,0.04);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);margin-bottom:10px;">
          <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
            <div>
              <span style="font-size:12px;color:var(--gold);font-weight:700;text-transform:uppercase;"><?= ucfirst($inv['plan_type']) ?></span>
              <div style="font-size:20px;font-weight:800;color:var(--gold);">₹<?= number_format($inv['amount']) ?></div>
              <div style="font-size:12px;color:var(--white-dim);"><?= $inv['rate'] ?>% p.a. · <?= $inv['tenure_months'] ?> months · ₹<?= number_format($inv['monthly_return']) ?>/mo</div>
            </div>
            <span style="font-size:11px;padding:3px 10px;border-radius:8px;color:<?= $sc ?>;background:rgba(45,158,107,0.1);"><?= ucfirst($inv['status']) ?></span>
          </div>
          <div style="font-size:12px;color:var(--white-faint);"><?= $inv['start_date']?date('d M Y',strtotime($inv['start_date'])):'Pending' ?> → <?= $inv['end_date']?date('d M Y',strtotime($inv['end_date'])):'Pending' ?></div>
        </div>
        <?php endforeach; endif; ?>
      </div>

      <!-- Payouts -->
      <?php if(!empty($payouts)): ?>
      <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;">
        <h3 style="font-size:15px;color:var(--gold);margin-bottom:16px;">Payout Schedule</h3>
        <div style="max-height:300px;overflow-y:auto;display:flex;flex-direction:column;gap:8px;">
          <?php foreach($payouts as $p):
            $paid=$p['status']==='paid';
          ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:rgba(<?= $paid?'201,168,76':'255,255,255' ?>,0.04);border:1px solid rgba(<?= $paid?'201,168,76':'255,255,255' ?>,<?= $paid?'0.15':'0.06' ?>);border-radius:8px;">
            <div>
              <div style="font-size:13px;font-weight:600;"><?= date('M Y',strtotime($p['due_date'])) ?></div>
              <div style="font-size:11px;color:var(--white-faint);">Due: <?= date('d M',strtotime($p['due_date'])) ?><?= $p['txn_reference']?' · Ref: '.$p['txn_reference']:'' ?></div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span style="font-size:14px;font-weight:700;color:<?= $paid?'var(--gold)':'var(--white-dim)' ?>;">₹<?= number_format($p['amount']) ?></span>
              <?php if(!$paid): ?>
              <form method="POST" style="display:flex;gap:4px;align-items:center;">
                <input type="hidden" name="action" value="mark_paid">
                <input type="hidden" name="payout_id" value="<?= $p['id'] ?>">
                <input type="text" name="txn_ref" placeholder="UTR" style="background:rgba(255,255,255,0.05);border:1px solid rgba(201,168,76,0.2);border-radius:4px;padding:4px 8px;font-size:11px;color:var(--white);width:80px;">
                <button type="submit" style="background:rgba(45,158,107,0.15);color:#2D9E6B;border:1px solid #2D9E6B;border-radius:6px;padding:4px 10px;font-size:11px;font-weight:700;cursor:pointer;" onclick="return confirm('Mark as paid?')">Pay</button>
              </form>
              <?php else: ?>
              <span style="font-size:11px;padding:2px 8px;border-radius:8px;background:rgba(45,158,107,0.12);color:#2D9E6B;">Paid</span>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>
</div>
<?php include '../../includes/footer.php'; ?>