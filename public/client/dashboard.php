<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

// ── SESSION GUARD ─────────────────────────────────────────
startClientSession();
requireClient();

$user = currentUser();
$db   = getDB();

// ── FETCH INVESTMENT DATA ─────────────────────────────────
$stmt = $db->prepare("SELECT * FROM investments WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$investments = $stmt->fetchAll();

// ── FETCH PAYOUTS ─────────────────────────────────────────
$payoutStmt = $db->prepare("
    SELECT p.*, i.plan_type, i.rate
    FROM payouts p
    JOIN investments i ON p.investment_id = i.id
    WHERE p.user_id = ?
    ORDER BY p.due_date DESC
    LIMIT 12
");
$payoutStmt->execute([$user['id']]);
$payouts = $payoutStmt->fetchAll();

// ── CALCULATE TOTALS ──────────────────────────────────────
$totalInvested = 0;
$totalEarned   = 0;
$monthlyReturn = 0;
foreach ($investments as $inv) {
    if ($inv['status'] === 'active') {
        $totalInvested += $inv['amount'];
        $monthlyReturn += $inv['monthly_return'];
    }
}
foreach ($payouts as $p) {
    if ($p['status'] === 'paid') $totalEarned += $p['amount'];
}

// ── FETCH DOCUMENTS ───────────────────────────────────────
$docStmt = $db->prepare("SELECT * FROM kyc_documents WHERE user_id = ? ORDER BY uploaded_at DESC");
$docStmt->execute([$user['id']]);
$docs = $docStmt->fetchAll();

$pageTitle = 'My Dashboard — SPFMC Client Portal';
include '../../includes/header.php';
?>
<div style="padding-top:80px;background:var(--navy-mid);min-height:100vh;">

<!-- ── TOP BAR ─────────────────────────────────────────── -->
<div style="background:var(--navy-card);border-bottom:1px solid rgba(201,168,76,0.15);padding:0;">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;height:64px;flex-wrap:wrap;gap:12px;">
      <div style="display:flex;align-items:center;gap:16px;">
        <div style="width:42px;height:42px;border-radius:50%;background:rgba(201,168,76,0.15);border:1px solid rgba(201,168,76,0.3);display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:800;color:var(--gold);">
          <?= strtoupper(substr($user['name'], 0, 1)) ?>
        </div>
        <div>
          <p style="font-size:12px;color:var(--gold);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:1px;">Client Portal</p>
          <p style="font-size:15px;font-weight:700;">Welcome, <span style="color:var(--gold);"><?= htmlspecialchars($user['name']) ?></span></p>
        </div>
      </div>
      <div style="display:flex;gap:10px;align-items:center;">
        <!-- KYC Status Badge -->
        <?php
        $kycColors = ['verified'=>['#2D9E6B','rgba(45,158,107,0.15)'],'pending'=>['var(--gold)','rgba(201,168,76,0.12)'],'rejected'=>['#e74c3c','rgba(192,57,43,0.12)']];
        $kc = $kycColors[$user['kyc_status']] ?? $kycColors['pending'];
        ?>
        <span style="padding:5px 14px;border-radius:20px;background:<?= $kc[1] ?>;color:<?= $kc[0] ?>;font-size:12px;font-weight:700;border:1px solid <?= $kc[0] ?>;">
          KYC: <?= ucfirst($user['kyc_status']) ?>
        </span>
        <a href="<?= $base ?>/public/contact.php" class="btn btn-outline" style="padding:8px 18px;font-size:13px;">Support</a>
        <a href="<?= $base ?>/public/client/logout.php" class="btn" style="padding:8px 18px;font-size:13px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);color:var(--white-dim);">Sign Out</a>
      </div>
    </div>
  </div>
</div>

<!-- ── TABS ────────────────────────────────────────────── -->
<div style="background:var(--navy-card);border-bottom:1px solid rgba(201,168,76,0.1);">
  <div class="container">
    <div style="display:flex;gap:0;overflow-x:auto;">
      <?php
      $tabs = [
        ['overview','Overview'],['portfolio','Portfolio'],
        ['payouts','Payouts'],['documents','Documents'],['profile','Profile']
      ];
      $activeTab = $_GET['tab'] ?? 'overview';
      foreach ($tabs as $t):
      ?>
      <a href="?tab=<?= $t[0] ?>" style="padding:0 20px;height:52px;display:flex;align-items:center;font-size:13px;font-weight:600;color:<?= $activeTab===$t[0]?'var(--gold)':'var(--white-dim)' ?>;border-bottom:2px solid <?= $activeTab===$t[0]?'var(--gold)':'transparent' ?>;white-space:nowrap;transition:var(--transition);">
        <?= $t[1] ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="container" style="padding-top:32px;padding-bottom:60px;">

<?php if ($activeTab === 'overview'): ?>
  <!-- ── KPI CARDS ────────────────────────────────────── -->
  <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:32px;" class="compare-grid">
    <?php
    $kpis = [
      ['Total Invested',   '₹'.number_format($totalInvested),   'var(--gold)'],
      ['Monthly Return',   '₹'.number_format($monthlyReturn),   '#2D9E6B'],
      ['Total Earned',     '₹'.number_format($totalEarned),     '#3B8BD4'],
      ['Active Plans',     count(array_filter($investments, fn($i)=>$i['status']==='active')), 'var(--white)'],
    ];
    foreach ($kpis as $k):
    ?>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);padding:22px;">
      <p style="font-size:11px;color:var(--white-dim);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:10px;"><?= $k[0] ?></p>
      <p style="font-size:26px;font-weight:800;color:<?= $k[2] ?>;"><?= $k[1] ?></p>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if (empty($investments)): ?>
  <!-- No investment yet -->
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:60px;text-align:center;">
    <div style="font-size:48px;margin-bottom:20px;">📈</div>
    <h3 style="font-size:22px;margin-bottom:12px;">No Active Investment Yet</h3>
    <p style="color:var(--white-dim);font-size:15px;margin-bottom:32px;max-width:400px;margin-left:auto;margin-right:auto;">
      <?php if ($user['kyc_status'] === 'pending'): ?>
        Your KYC is pending verification. Once approved, you can start investing.
      <?php elseif ($user['kyc_status'] === 'rejected'): ?>
        Your KYC was rejected. Please re-upload your documents or contact us.
      <?php else: ?>
        Your KYC is verified! You're ready to make your first investment.
      <?php endif; ?>
    </p>
    <a href="<?= $base ?>/public/contact.php" class="btn btn-gold btn-lg">Talk to Us to Invest</a>
  </div>
  <?php else: ?>
  <!-- Recent payouts -->
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:28px;">
    <h3 style="font-size:16px;color:var(--gold);margin-bottom:20px;">Recent Payouts</h3>
    <?php if (empty($payouts)): ?>
    <p style="color:var(--white-dim);font-size:14px;">No payouts recorded yet. Your first payout will appear here.</p>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:10px;">
      <?php foreach (array_slice($payouts, 0, 6) as $p):
        $paid = $p['status'] === 'paid';
      ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 18px;background:rgba(<?= $paid?'201,168,76':'255,255,255' ?>,0.04);border:1px solid rgba(<?= $paid?'201,168,76':'255,255,255' ?>,<?= $paid?'0.15':'0.06' ?>);border-radius:var(--radius);">
        <div>
          <div style="font-size:13px;font-weight:600;"><?= date('F Y', strtotime($p['due_date'])) ?></div>
          <div style="font-size:11px;color:var(--white-dim);margin-top:2px;">Due: <?= date('d M Y', strtotime($p['due_date'])) ?><?= $p['paid_date'] ? ' · Paid: '.date('d M Y', strtotime($p['paid_date'])) : '' ?></div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:15px;font-weight:700;color:<?= $paid?'var(--gold)':'var(--white-dim)' ?>;">₹<?= number_format($p['amount']) ?></div>
          <span style="font-size:11px;padding:2px 10px;border-radius:10px;background:<?= $paid?'rgba(45,158,107,0.15)':'rgba(201,168,76,0.1)' ?>;color:<?= $paid?'#2D9E6B':'var(--gold)' ?>;"><?= ucfirst($p['status']) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

<?php elseif ($activeTab === 'portfolio'): ?>
  <h3 style="font-size:18px;font-weight:800;margin-bottom:24px;">My Investments</h3>
  <?php if (empty($investments)): ?>
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:40px;text-align:center;">
    <p style="color:var(--white-dim);">No investments found. <a href="<?= $base ?>/public/contact.php">Contact us</a> to get started.</p>
  </div>
  <?php else: ?>
  <div style="display:flex;flex-direction:column;gap:20px;">
    <?php foreach ($investments as $inv):
      $progress = 0;
      if ($inv['start_date'] && $inv['end_date']) {
        $start = strtotime($inv['start_date']);
        $end   = strtotime($inv['end_date']);
        $now   = time();
        $progress = min(100, max(0, round(($now - $start) / ($end - $start) * 100)));
      }
      $statusColor = ['active'=>'#2D9E6B','pending'=>'var(--gold)','matured'=>'#3B8BD4','closed'=>'var(--white-faint)'][$inv['status']] ?? 'var(--white-dim)';
    ?>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.15);border-radius:var(--radius-lg);padding:28px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
        <div>
          <span style="font-size:11px;color:var(--gold);font-weight:700;letter-spacing:0.06em;text-transform:uppercase;"><?= ucfirst($inv['plan_type']) ?> Plan</span>
          <h3 style="font-size:28px;font-weight:800;color:var(--gold);margin:4px 0;">₹<?= number_format($inv['amount']) ?></h3>
          <p style="font-size:13px;color:var(--white-dim);"><?= $inv['rate'] ?>% p.a. · <?= $inv['tenure_months'] ?> months · Monthly: ₹<?= number_format($inv['monthly_return']) ?></p>
        </div>
        <span style="padding:6px 16px;border-radius:20px;background:rgba(45,158,107,0.12);color:<?= $statusColor ?>;font-size:12px;font-weight:700;border:1px solid <?= $statusColor ?>;"><?= ucfirst($inv['status']) ?></span>
      </div>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;" class="compare-grid">
        <div style="text-align:center;padding:14px;background:rgba(201,168,76,0.04);border-radius:var(--radius);">
          <div style="font-size:11px;color:var(--white-dim);margin-bottom:4px;">Start Date</div>
          <div style="font-size:14px;font-weight:600;"><?= $inv['start_date'] ? date('d M Y', strtotime($inv['start_date'])) : 'Pending' ?></div>
        </div>
        <div style="text-align:center;padding:14px;background:rgba(201,168,76,0.04);border-radius:var(--radius);">
          <div style="font-size:11px;color:var(--white-dim);margin-bottom:4px;">Maturity Date</div>
          <div style="font-size:14px;font-weight:600;"><?= $inv['end_date'] ? date('d M Y', strtotime($inv['end_date'])) : 'Pending' ?></div>
        </div>
        <div style="text-align:center;padding:14px;background:rgba(201,168,76,0.04);border-radius:var(--radius);">
          <div style="font-size:11px;color:var(--white-dim);margin-bottom:4px;">Maturity Value</div>
          <div style="font-size:14px;font-weight:600;color:var(--gold);">₹<?= number_format($inv['amount'] + ($inv['monthly_return'] * $inv['tenure_months'])) ?></div>
        </div>
      </div>
      <?php if ($progress > 0): ?>
      <div>
        <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--white-dim);margin-bottom:6px;">
          <span>Investment Progress</span><span><?= $progress ?>% completed</span>
        </div>
        <div style="height:6px;background:rgba(255,255,255,0.06);border-radius:3px;overflow:hidden;">
          <div style="width:<?= $progress ?>%;height:100%;background:linear-gradient(90deg,var(--gold-dim),var(--gold));border-radius:3px;transition:width 1s ease;"></div>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

<?php elseif ($activeTab === 'payouts'): ?>
  <h3 style="font-size:18px;font-weight:800;margin-bottom:24px;">Payout History</h3>
  <?php if (empty($payouts)): ?>
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:40px;text-align:center;">
    <p style="color:var(--white-dim);">No payout records yet. Your monthly credits will appear here.</p>
  </div>
  <?php else: ?>
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:28px;overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
      <thead>
        <tr style="border-bottom:1px solid rgba(201,168,76,0.15);">
          <?php foreach(['Month','Amount','Due Date','Paid Date','Reference','Status'] as $h): ?>
          <th style="text-align:left;padding:10px 14px;font-size:11px;font-weight:700;color:var(--gold);letter-spacing:0.06em;text-transform:uppercase;white-space:nowrap;"><?= $h ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($payouts as $p): $paid = $p['status']==='paid'; ?>
        <tr style="border-bottom:1px solid rgba(255,255,255,0.04);">
          <td style="padding:14px;font-weight:600;"><?= date('M Y', strtotime($p['due_date'])) ?></td>
          <td style="padding:14px;color:var(--gold);font-weight:700;">₹<?= number_format($p['amount']) ?></td>
          <td style="padding:14px;color:var(--white-dim);"><?= date('d M Y', strtotime($p['due_date'])) ?></td>
          <td style="padding:14px;color:var(--white-dim);"><?= $p['paid_date'] ? date('d M Y', strtotime($p['paid_date'])) : '—' ?></td>
          <td style="padding:14px;color:var(--white-faint);font-family:monospace;font-size:11px;"><?= htmlspecialchars($p['txn_reference'] ?? '—') ?></td>
          <td style="padding:14px;">
            <span style="padding:3px 10px;border-radius:10px;background:<?= $paid?'rgba(45,158,107,0.15)':'rgba(201,168,76,0.12)' ?>;color:<?= $paid?'#2D9E6B':'var(--gold)' ?>;font-size:11px;font-weight:700;"><?= ucfirst($p['status']) ?></span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

<?php elseif ($activeTab === 'documents'): ?>
  <h3 style="font-size:18px;font-weight:800;margin-bottom:24px;">My Documents</h3>
  <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;" class="compare-grid">
    <?php
    $docTypes = ['aadhaar_front'=>'Aadhaar Front','aadhaar_back'=>'Aadhaar Back','pan'=>'PAN Card','selfie'=>'Photo / Selfie','bank_proof'=>'Bank Proof'];
    foreach ($docTypes as $type => $label):
      $doc = null;
      foreach ($docs as $d) { if ($d['doc_type'] === $type) { $doc = $d; break; } }
      $statusBg = $doc ? ($doc['status']==='approved'?'rgba(45,158,107,0.12)':'rgba(201,168,76,0.1)') : 'rgba(255,255,255,0.04)';
      $statusColor = $doc ? ($doc['status']==='approved'?'#2D9E6B':'var(--gold)') : 'var(--white-faint)';
      $statusLabel = $doc ? ucfirst($doc['status']) : 'Not uploaded';
    ?>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.1);border-radius:var(--radius);padding:20px;">
      <div style="font-size:28px;margin-bottom:12px;">📄</div>
      <div style="font-size:13px;font-weight:700;margin-bottom:6px;"><?= $label ?></div>
      <span style="font-size:11px;padding:3px 10px;border-radius:10px;background:<?= $statusBg ?>;color:<?= $statusColor ?>;"><?= $statusLabel ?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if ($user['kyc_status'] !== 'verified'): ?>
  <div style="margin-top:24px;background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.2);border-radius:var(--radius);padding:20px 24px;">
    <p style="font-size:14px;color:var(--white-dim);">Need to upload or re-upload your KYC documents?
      <a href="<?= $base ?>/public/client/kyc-upload.php" style="color:var(--gold);font-weight:600;">Upload Documents →</a>
    </p>
  </div>
  <?php endif; ?>

<?php elseif ($activeTab === 'profile'): ?>
  <div style="max-width:600px;">
    <h3 style="font-size:18px;font-weight:800;margin-bottom:24px;">My Profile</h3>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:32px;">
      <?php
      $fullUser = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
      $fullUser->execute([$user['id']]);
      $userData = $fullUser->fetch();
      $fields = [
        ['Client ID',$userData['client_id']??'—'],
        ['Full Name',$userData['first_name'].' '.$userData['last_name']],
        ['Mobile',$userData['mobile']],
        ['Email',$userData['email']],
        ['PAN',$userData['pan']??'—'],
        ['City / State',($userData['city']??'—').' / '.($userData['state']??'—')],
        ['KYC Status',ucfirst($userData['kyc_status'])],
        ['Account Status',ucfirst($userData['status'])],
        ['Member Since',date('d M Y', strtotime($userData['created_at']))],
      ];
      foreach ($fields as $f):
      ?>
      <div style="display:flex;justify-content:space-between;padding:13px 0;border-bottom:1px solid rgba(201,168,76,0.07);font-size:14px;">
        <span style="color:var(--white-dim);"><?= $f[0] ?></span>
        <span style="font-weight:600;"><?= htmlspecialchars($f[1]) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="margin-top:16px;background:rgba(201,168,76,0.05);border:1px solid rgba(201,168,76,0.15);border-radius:var(--radius);padding:16px 20px;font-size:13px;color:var(--white-dim);">
      To update your profile details or bank account information, please <a href="<?= $base ?>/public/contact.php" style="color:var(--gold);">contact us</a>.
    </div>
  </div>
<?php endif; ?>

</div>
</div>
<?php include '../../includes/footer.php'; ?>
