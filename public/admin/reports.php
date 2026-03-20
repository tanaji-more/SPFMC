<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
startAdminSession();
requireAdmin();

$db   = getDB();
$user = currentUser();

// Stats
$totalClients   = $db->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn();
$verifiedKYC    = $db->query("SELECT COUNT(*) FROM users WHERE role='client' AND kyc_status='verified'")->fetchColumn();
$pendingKYC     = $db->query("SELECT COUNT(*) FROM users WHERE role='client' AND kyc_status='pending'")->fetchColumn();
$activeInv      = $db->query("SELECT COUNT(*) FROM investments WHERE status='active'")->fetchColumn();
$totalCorpus    = $db->query("SELECT COALESCE(SUM(amount),0) FROM investments WHERE status='active'")->fetchColumn();
$totalPaidOut   = $db->query("SELECT COALESCE(SUM(amount),0) FROM payouts WHERE status='paid'")->fetchColumn();
$totalPending   = $db->query("SELECT COALESCE(SUM(amount),0) FROM payouts WHERE status='upcoming' AND due_date<=CURDATE()")->fetchColumn();
$maturingInv    = $db->query("SELECT * FROM investments WHERE status='active' AND end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 30 DAY)")->fetchAll();

// Monthly payout summary (last 6 months)
$monthlySummary = $db->query("
    SELECT DATE_FORMAT(due_date,'%b %Y') as month,
           SUM(amount) as total,
           SUM(CASE WHEN status='paid' THEN amount ELSE 0 END) as paid,
           COUNT(*) as count
    FROM payouts
    WHERE due_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(due_date,'%Y-%m')
    ORDER BY MIN(due_date) ASC
")->fetchAll();

// Recent enquiries
$enquiries = $db->query("SELECT * FROM enquiries ORDER BY created_at DESC LIMIT 10")->fetchAll();

// Audit log
$auditLog = $db->query("
    SELECT a.*, CONCAT(u.first_name,' ',u.last_name) as admin_name
    FROM audit_log a
    LEFT JOIN users u ON a.user_id=u.id
    ORDER BY a.created_at DESC LIMIT 20
")->fetchAll();

$pageTitle = 'Reports — Admin Panel';
include '../../includes/header.php';
?>
<div class="admin-content" style="background:#0D1B2A;min-height:100vh;">

<div class="container" style="padding:36px 24px 60px;max-width:1400px;">

  <!-- KPI OVERVIEW -->
  <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:28px;" class="compare-grid">
    <?php
    $kpis=[
      ['Total Clients',$totalClients,'var(--white)'],
      ['KYC Verified',$verifiedKYC,'#2D9E6B'],
      ['Total Corpus','₹'.number_format($totalCorpus),'var(--gold)'],
      ['Total Paid Out','₹'.number_format($totalPaidOut),'#3B8BD4'],
    ];
    foreach($kpis as $k):
    ?>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);padding:22px;">
      <p style="font-size:11px;color:var(--white-dim);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:8px;"><?= $k[0] ?></p>
      <p style="font-size:26px;font-weight:800;color:<?= $k[2] ?>;"><?= $k[1] ?></p>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;" class="about-grid">

    <!-- Monthly Payout Summary -->
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;">
      <h3 style="font-size:15px;color:var(--gold);margin-bottom:20px;">Monthly Payout Summary</h3>
      <?php if(empty($monthlySummary)): ?>
      <p style="font-size:13px;color:var(--white-dim);">No payout data yet.</p>
      <?php else: ?>
      <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="border-bottom:1px solid rgba(201,168,76,0.12);">
            <th style="text-align:left;padding:8px 0;font-size:11px;color:var(--gold);font-weight:700;text-transform:uppercase;">Month</th>
            <th style="text-align:right;padding:8px 0;font-size:11px;color:var(--gold);font-weight:700;text-transform:uppercase;">Total</th>
            <th style="text-align:right;padding:8px 0;font-size:11px;color:var(--gold);font-weight:700;text-transform:uppercase;">Paid</th>
            <th style="text-align:right;padding:8px 0;font-size:11px;color:var(--gold);font-weight:700;text-transform:uppercase;">Pending</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($monthlySummary as $m):
            $pending = $m['total'] - $m['paid'];
          ?>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.04);">
            <td style="padding:10px 0;font-weight:600;"><?= $m['month'] ?></td>
            <td style="padding:10px 0;text-align:right;color:var(--gold);">₹<?= number_format($m['total']) ?></td>
            <td style="padding:10px 0;text-align:right;color:#2D9E6B;">₹<?= number_format($m['paid']) ?></td>
            <td style="padding:10px 0;text-align:right;color:<?= $pending>0?'#e74c3c':'var(--white-dim)' ?>;">₹<?= number_format($pending) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

    <!-- Maturing Investments -->
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;">
      <h3 style="font-size:15px;color:var(--gold);margin-bottom:20px;">⏰ Maturing in 30 Days</h3>
      <?php if(empty($maturingInv)): ?>
      <p style="font-size:13px;color:var(--white-dim);">No investments maturing in the next 30 days.</p>
      <?php else: foreach($maturingInv as $inv):
        $client = $db->prepare("SELECT first_name,last_name,mobile FROM users WHERE id=?");
        $client->execute([$inv['user_id']]);
        $cl = $client->fetch();
      ?>
      <div style="padding:14px;background:rgba(201,168,76,0.05);border:1px solid rgba(201,168,76,0.15);border-radius:var(--radius);margin-bottom:10px;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <div>
            <div style="font-size:13px;font-weight:700;"><?= htmlspecialchars($cl['first_name'].' '.$cl['last_name']) ?></div>
            <div style="font-size:12px;color:var(--white-dim);margin-top:2px;">₹<?= number_format($inv['amount']) ?> · Matures <?= date('d M Y',strtotime($inv['end_date'])) ?></div>
          </div>
          <a href="client-detail.php?id=<?= $inv['user_id'] ?>" style="font-size:12px;color:var(--gold);font-weight:600;">View →</a>
        </div>
      </div>
      <?php endforeach; endif; ?>

      <!-- Pending Overdue -->
      <?php if($totalPending > 0): ?>
      <div style="margin-top:20px;padding:16px;background:rgba(192,57,43,0.08);border:1px solid rgba(192,57,43,0.25);border-radius:var(--radius);">
        <p style="font-size:13px;color:#e74c3c;font-weight:700;">⚠️ Overdue Payouts</p>
        <p style="font-size:22px;font-weight:800;color:#e74c3c;margin-top:4px;">₹<?= number_format($totalPending) ?></p>
        <p style="font-size:12px;color:var(--white-dim);margin-top:4px;">Past due date, not yet paid</p>
        <a href="<?= $base ?>/public/admin/payouts.php" style="font-size:12px;color:#e74c3c;font-weight:700;display:block;margin-top:8px;">Go to Payouts →</a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Enquiries -->
  <?php if(!empty($enquiries)): ?>
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;margin-bottom:24px;">
    <h3 style="font-size:15px;color:var(--gold);margin-bottom:20px;">Contact Form Enquiries</h3>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="border-bottom:1px solid rgba(201,168,76,0.12);">
            <?php foreach(['Name','Mobile','Subject','Message','Date','Status'] as $h): ?>
            <th style="text-align:left;padding:8px 12px;font-size:11px;font-weight:700;color:var(--gold);letter-spacing:0.05em;text-transform:uppercase;"><?= $h ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach($enquiries as $e): ?>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.04);">
            <td style="padding:12px;font-weight:600;"><?= htmlspecialchars($e['name']) ?></td>
            <td style="padding:12px;color:var(--white-dim);"><?= htmlspecialchars($e['mobile']) ?></td>
            <td style="padding:12px;color:var(--white-dim);"><?= htmlspecialchars($e['subject']) ?></td>
            <td style="padding:12px;color:var(--white-dim);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($e['message']) ?></td>
            <td style="padding:12px;color:var(--white-faint);white-space:nowrap;font-size:12px;"><?= date('d M Y',strtotime($e['created_at'])) ?></td>
            <td style="padding:12px;">
              <?php $sc=['new'=>['var(--gold)','rgba(201,168,76,0.12)'],'read'=>['var(--white-dim)','rgba(255,255,255,0.06)'],'replied'=>['#2D9E6B','rgba(45,158,107,0.12)']][$e['status']]??['var(--white-dim)','rgba(255,255,255,0.06)']; ?>
              <span style="font-size:11px;padding:2px 10px;border-radius:8px;color:<?= $sc[0] ?>;background:<?= $sc[1] ?>;"><?= ucfirst($e['status']) ?></span>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <!-- Audit Log -->
  <?php if(!empty($auditLog)): ?>
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;">
    <h3 style="font-size:15px;color:var(--gold);margin-bottom:20px;">Admin Activity Log</h3>
    <div style="display:flex;flex-direction:column;gap:8px;">
      <?php foreach($auditLog as $log): ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 16px;background:rgba(255,255,255,0.02);border-radius:8px;font-size:13px;">
        <div>
          <span style="color:var(--gold);font-weight:600;"><?= htmlspecialchars($log['action']) ?></span>
          <?php if($log['description']): ?>
          <span style="color:var(--white-dim);margin-left:8px;"><?= htmlspecialchars($log['description']) ?></span>
          <?php endif; ?>
        </div>
        <div style="display:flex;gap:16px;align-items:center;flex-shrink:0;">
          <span style="font-size:12px;color:var(--white-faint);"><?= htmlspecialchars($log['ip_address']??'') ?></span>
          <span style="font-size:12px;color:var(--white-faint);"><?= date('d M H:i',strtotime($log['created_at'])) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</div>
</div>
<?php include '../../includes/footer.php'; ?>