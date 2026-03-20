<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

// ── ADMIN SESSION GUARD ────────────────────────────────────
startAdminSession();
requireAdmin();

$db   = getDB();
$user = currentUser();

// ── FETCH STATS ────────────────────────────────────────────
$totalClients     = $db->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn();
$activeInv        = $db->query("SELECT COUNT(*) FROM investments WHERE status='active'")->fetchColumn();
$totalCorpus      = $db->query("SELECT COALESCE(SUM(amount),0) FROM investments WHERE status='active'")->fetchColumn();
$monthlyPayout    = $db->query("SELECT COALESCE(SUM(monthly_return),0) FROM investments WHERE status='active'")->fetchColumn();
$pendingKYC       = $db->query("SELECT COUNT(*) FROM users WHERE kyc_status='pending' AND role='client'")->fetchColumn();
$maturingSoon     = $db->query("SELECT COUNT(*) FROM investments WHERE status='active' AND end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
$totalPaidOut     = $db->query("SELECT COALESCE(SUM(amount),0) FROM payouts WHERE status='paid'")->fetchColumn();
$pendingPayouts   = $db->query("SELECT COUNT(*) FROM payouts WHERE status='upcoming' AND due_date <= CURDATE()")->fetchColumn();

// ── FETCH RECENT CLIENTS ───────────────────────────────────
$clients = $db->query("
    SELECT u.*, 
           COUNT(i.id) as investment_count,
           COALESCE(SUM(CASE WHEN i.status='active' THEN i.amount END), 0) as total_invested
    FROM users u
    LEFT JOIN investments i ON u.id = i.user_id
    WHERE u.role = 'client'
    GROUP BY u.id
    ORDER BY u.created_at DESC
    LIMIT 10
")->fetchAll();

$pageTitle = 'Admin Dashboard — SPFMC';
include '../../includes/header.php';
?>
<div class="admin-content" style="background:#0D1B2A;min-height:100vh;">

<!-- ── ADMIN TOP BAR ──────────────────────────────────── -->
<!-- <div style="background:var(--navy-card);border-bottom:1px solid rgba(201,168,76,0.2);padding:0;">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;height:64px;flex-wrap:wrap;gap:8px;">
      <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:38px;height:38px;border-radius:50%;background:rgba(201,168,76,0.15);display:flex;align-items:center;justify-content:center;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div>
          <p style="font-size:11px;color:var(--gold);letter-spacing:0.06em;text-transform:uppercase;">Admin Panel</p>
          <p style="font-size:14px;font-weight:700;"><?= htmlspecialchars($user['name']) ?></p>
        </div>
      </div>
      <a href="<?= $base ?>/public/admin/logout.php" style="font-size:13px;color:var(--white-dim);display:flex;align-items:center;gap:6px;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        Sign Out
      </a>
    </div>
  </div>
</div> -->

<!-- ── ADMIN NAV TABS ──────────────────────────────────── -->
<!-- <div style="background:var(--navy-card);border-bottom:1px solid rgba(201,168,76,0.15);">
  <div class="container">
    <div style="display:flex;gap:0;overflow-x:auto;">
      <?php
      $navTabs = [
        ['dashboard','Dashboard','/public/admin/dashboard.php'],
        ['clients','Clients','/public/admin/clients.php'],
        ['kyc-review','KYC Review','/public/admin/kyc-review.php'],
        ['payouts','Payouts','/public/admin/payouts.php'],
        ['aum','AUM','/public/admin/aum.php'],
        ['reports','Reports','/public/admin/reports.php'],
      ];
      $currentTab = basename($_SERVER['PHP_SELF'], '.php');
      foreach ($navTabs as $t):
      ?>
      <a href="<?= $base . $t[2] ?>" style="padding:0 18px;height:52px;display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:<?= $currentTab===$t[0]?'var(--gold)':'var(--white-dim)' ?>;border-bottom:2px solid <?= $currentTab===$t[0]?'var(--gold)':'transparent' ?>;white-space:nowrap;transition:var(--transition);">
        <?= $t[1] ?>
        <?php if ($t[0]==='kyc-review' && $pendingKYC > 0): ?>
        <span style="background:var(--danger);color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;font-weight:700;"><?= $pendingKYC ?></span>
        <?php endif; ?>
        <?php if ($t[0]==='payouts' && $pendingPayouts > 0): ?>
        <span style="background:var(--gold);color:var(--navy);font-size:10px;padding:1px 6px;border-radius:10px;font-weight:700;"><?= $pendingPayouts ?></span>
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div> -->

<div class="container" style="padding:32px 24px 60px;max-width:1400px;">

  <!-- ── KPI GRID ─────────────────────────────────────── -->
  <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:32px;" class="compare-grid">
    <?php
    $kpis = [
      ['Total Clients',     $totalClients,                     'var(--white)',    '👥'],
      ['Active Investments',$activeInv,                        'var(--gold)',     '📈'],
      ['Total Corpus',      '₹'.number_format($totalCorpus),   '#3B8BD4',        '🏦'],
      ['Monthly Payouts',   '₹'.number_format($monthlyPayout), '#2D9E6B',        '💰'],
      ['Pending KYC',       $pendingKYC,                       $pendingKYC>0?'#e74c3c':'var(--white-dim)', '📋'],
      ['Maturing (30 days)',$maturingSoon,                     $maturingSoon>0?'var(--gold)':'var(--white-dim)', '⏰'],
    ];
    foreach ($kpis as $k):
    ?>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);padding:22px;display:flex;justify-content:space-between;align-items:center;">
      <div>
        <p style="font-size:11px;color:var(--white-dim);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:8px;"><?= $k[0] ?></p>
        <p style="font-size:26px;font-weight:800;color:<?= $k[2] ?>;"><?= $k[1] ?></p>
      </div>
      <div style="font-size:28px;opacity:0.4;"><?= $k[3] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- ── CLIENTS TABLE ────────────────────────────────── -->
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:28px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
      <h3 style="font-size:16px;color:var(--gold);">Recent Clients</h3>
      <div style="display:flex;gap:10px;">
        <a href="<?= $base ?>/public/admin/clients.php" class="btn btn-outline" style="padding:8px 16px;font-size:13px;">View All</a>
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold" style="padding:8px 18px;font-size:13px;">+ Add Client</a>
      </div>
    </div>

    <?php if (empty($clients)): ?>
    <p style="color:var(--white-dim);font-size:14px;text-align:center;padding:32px 0;">No clients registered yet.</p>
    <?php else: ?>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="border-bottom:1px solid rgba(201,168,76,0.15);">
            <?php foreach(['Client ID','Name','Mobile','Invested','KYC','Status','Joined','Actions'] as $h): ?>
            <th style="text-align:left;padding:10px 14px;font-size:11px;font-weight:700;color:var(--gold);letter-spacing:0.06em;text-transform:uppercase;white-space:nowrap;"><?= $h ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clients as $c):
            $kycC = ['verified'=>['#2D9E6B','rgba(45,158,107,0.15)'],'pending'=>['var(--gold)','rgba(201,168,76,0.12)'],'rejected'=>['#e74c3c','rgba(192,57,43,0.12)']][$c['kyc_status']] ?? ['var(--white-dim)','rgba(255,255,255,0.04)'];
            $stC  = ['active'=>['#2D9E6B','rgba(45,158,107,0.12)'],'inactive'=>['var(--white-dim)','rgba(255,255,255,0.06)'],'suspended'=>['#e74c3c','rgba(192,57,43,0.12)']][$c['status']] ?? ['var(--white-dim)','rgba(255,255,255,0.04)'];
          ?>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.04);">
            <td style="padding:14px;color:var(--white-faint);font-family:monospace;font-size:11px;"><?= htmlspecialchars($c['client_id'] ?? '—') ?></td>
            <td style="padding:14px;font-weight:600;"><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></td>
            <td style="padding:14px;color:var(--white-dim);"><?= htmlspecialchars($c['mobile']) ?></td>
            <td style="padding:14px;color:var(--gold);font-weight:700;"><?= $c['total_invested'] > 0 ? '₹'.number_format($c['total_invested']) : '—' ?></td>
            <td style="padding:14px;"><span style="padding:3px 10px;border-radius:10px;background:<?= $kycC[1] ?>;color:<?= $kycC[0] ?>;font-size:11px;font-weight:700;"><?= ucfirst($c['kyc_status']) ?></span></td>
            <td style="padding:14px;"><span style="padding:3px 10px;border-radius:10px;background:<?= $stC[1] ?>;color:<?= $stC[0] ?>;font-size:11px;font-weight:700;"><?= ucfirst($c['status']) ?></span></td>
            <td style="padding:14px;color:var(--white-dim);white-space:nowrap;"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
            <td style="padding:14px;">
              <div style="display:flex;gap:10px;">
                <a href="<?= $base ?>/public/admin/client-detail.php?id=<?= $c['id'] ?>" style="font-size:12px;color:var(--gold);font-weight:600;">View</a>
                <?php if ($c['kyc_status'] === 'pending'): ?>
                <a href="<?= $base ?>/public/admin/kyc-review.php?id=<?= $c['id'] ?>" style="font-size:12px;color:#e74c3c;font-weight:600;">KYC</a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div>
</div>
<?php include '../../includes/footer.php'; ?>
