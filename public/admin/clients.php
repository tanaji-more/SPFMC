<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
startAdminSession();
requireAdmin();

$db   = getDB();
$user = currentUser();

// Handle status change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $clientId = (int)($_POST['client_id'] ?? 0);
    $action   = $_POST['action'];

    if ($action === 'activate') {
        $db->prepare("UPDATE users SET status='active' WHERE id=? AND role='client'")->execute([$clientId]);
        logAction('client_activated', "Client ID $clientId activated");
    } elseif ($action === 'suspend') {
        $db->prepare("UPDATE users SET status='suspended' WHERE id=? AND role='client'")->execute([$clientId]);
        logAction('client_suspended', "Client ID $clientId suspended");
    } elseif ($action === 'approve_kyc') {
        $db->prepare("UPDATE users SET kyc_status='verified', status='active' WHERE id=? AND role='client'")->execute([$clientId]);
        $db->prepare("UPDATE kyc_documents SET status='approved' WHERE user_id=?")->execute([$clientId]);
        logAction('kyc_approved', "KYC approved for client ID $clientId");
    } elseif ($action === 'reject_kyc') {
        $db->prepare("UPDATE users SET kyc_status='rejected' WHERE id=? AND role='client'")->execute([$clientId]);
        $db->prepare("UPDATE kyc_documents SET status='rejected' WHERE user_id=?")->execute([$clientId]);
        logAction('kyc_rejected', "KYC rejected for client ID $clientId");
    }
    header('Location: ' . SITE_URL . '/public/admin/clients.php?msg=done');
    exit;
}

// Search / filter
$search  = trim($_GET['search']  ?? '');
$kyc     = trim($_GET['kyc']     ?? '');
$status  = trim($_GET['status']  ?? '');
$where   = "WHERE u.role='client'";
$params  = [];

if ($search) {
    $where  .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.mobile LIKE ? OR u.client_id LIKE ? OR u.email LIKE ?)";
    $like    = "%$search%";
    $params  = array_merge($params, [$like,$like,$like,$like,$like]);
}
if ($kyc)    { $where .= " AND u.kyc_status=?";  $params[] = $kyc; }
if ($status) { $where .= " AND u.status=?";      $params[] = $status; }

$clients = $db->prepare("
    SELECT u.*,
           COUNT(DISTINCT i.id) as inv_count,
           COALESCE(SUM(CASE WHEN i.status='active' THEN i.amount END),0) as total_invested,
           COALESCE(SUM(CASE WHEN i.status='active' THEN i.monthly_return END),0) as monthly_return
    FROM users u
    LEFT JOIN investments i ON u.id = i.user_id
    $where
    GROUP BY u.id
    ORDER BY u.created_at DESC
");
$clients->execute($params);
$clients = $clients->fetchAll();

$pageTitle = 'Clients — Admin Panel';
include '../../includes/header.php';
?>
<div class="admin-content" style="background:#0D1B2A;min-height:100vh;">

<div class="container" style="padding:36px 24px 60px;max-width:1400px;">

  <?php if(isset($_GET['msg'])): ?>
  <div style="background:rgba(45,158,107,0.12);border:1px solid #2D9E6B;border-radius:var(--radius);padding:12px 18px;margin-bottom:20px;font-size:14px;color:#2D9E6B;">✓ Action completed successfully.</div>
  <?php endif; ?>

  <!-- FILTERS -->
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:24px;margin-bottom:24px;">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
      <div style="flex:2;min-width:200px;">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" placeholder="Name, mobile, email, client ID..." value="<?= htmlspecialchars($search) ?>" style="padding:10px 14px;font-size:13px;">
      </div>
      <div style="flex:1;min-width:140px;">
        <label class="form-label">KYC Status</label>
        <select name="kyc" class="form-control" style="padding:10px 14px;font-size:13px;">
          <option value="">All</option>
          <option value="pending"  <?= $kyc==='pending'  ?'selected':'' ?>>Pending</option>
          <option value="verified" <?= $kyc==='verified' ?'selected':'' ?>>Verified</option>
          <option value="rejected" <?= $kyc==='rejected' ?'selected':'' ?>>Rejected</option>
        </select>
      </div>
      <div style="flex:1;min-width:140px;">
        <label class="form-label">Account Status</label>
        <select name="status" class="form-control" style="padding:10px 14px;font-size:13px;">
          <option value="">All</option>
          <option value="active"    <?= $status==='active'    ?'selected':'' ?>>Active</option>
          <option value="inactive"  <?= $status==='inactive'  ?'selected':'' ?>>Inactive</option>
          <option value="suspended" <?= $status==='suspended' ?'selected':'' ?>>Suspended</option>
        </select>
      </div>
      <div>
        <button type="submit" class="btn btn-gold" style="padding:10px 22px;font-size:13px;">Filter</button>
        <a href="clients.php" class="btn btn-outline" style="padding:10px 18px;font-size:13px;margin-left:8px;">Reset</a>
      </div>
    </form>
  </div>

  <!-- CLIENTS TABLE -->
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:28px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
      <h3 style="font-size:16px;color:var(--gold);">All Clients <span style="color:var(--white-dim);font-weight:400;font-size:14px;">(<?= count($clients) ?> found)</span></h3>
      <a href="<?= $base ?>/public/register.php" class="btn btn-gold" style="padding:8px 18px;font-size:13px;">+ Add Client</a>
    </div>

    <?php if(empty($clients)): ?>
    <p style="color:var(--white-dim);text-align:center;padding:32px 0;">No clients found.</p>
    <?php else: ?>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="border-bottom:1px solid rgba(201,168,76,0.15);">
            <?php foreach(['ID','Name','Mobile','Email','Invested','Monthly','KYC','Status','Joined','Actions'] as $h): ?>
            <th style="text-align:left;padding:10px 12px;font-size:11px;font-weight:700;color:var(--gold);letter-spacing:0.05em;text-transform:uppercase;white-space:nowrap;"><?= $h ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach($clients as $c):
            $kycC = ['verified'=>['#2D9E6B','rgba(45,158,107,0.15)'],'pending'=>['var(--gold)','rgba(201,168,76,0.12)'],'rejected'=>['#e74c3c','rgba(192,57,43,0.12)']][$c['kyc_status']] ?? ['var(--white-dim)','rgba(255,255,255,0.04)'];
            $stC  = ['active'=>['#2D9E6B','rgba(45,158,107,0.12)'],'inactive'=>['var(--gold)','rgba(201,168,76,0.1)'],'suspended'=>['#e74c3c','rgba(192,57,43,0.12)']][$c['status']] ?? ['var(--white-dim)','rgba(255,255,255,0.04)'];
          ?>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.04);" onmouseover="this.style.background='rgba(201,168,76,0.03)'" onmouseout="this.style.background=''">
            <td style="padding:12px;color:var(--white-faint);font-family:monospace;font-size:11px;"><?= htmlspecialchars($c['client_id']??'—') ?></td>
            <td style="padding:12px;font-weight:600;white-space:nowrap;"><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></td>
            <td style="padding:12px;color:var(--white-dim);"><?= htmlspecialchars($c['mobile']) ?></td>
            <td style="padding:12px;color:var(--white-dim);font-size:12px;"><?= htmlspecialchars($c['email']) ?></td>
            <td style="padding:12px;color:var(--gold);font-weight:700;"><?= $c['total_invested']>0?'₹'.number_format($c['total_invested']):'—' ?></td>
            <td style="padding:12px;color:#2D9E6B;"><?= $c['monthly_return']>0?'₹'.number_format($c['monthly_return']):'—' ?></td>
            <td style="padding:12px;">
              <span style="padding:3px 10px;border-radius:10px;background:<?= $kycC[1] ?>;color:<?= $kycC[0] ?>;font-size:11px;font-weight:700;"><?= ucfirst($c['kyc_status']) ?></span>
            </td>
            <td style="padding:12px;">
              <span style="padding:3px 10px;border-radius:10px;background:<?= $stC[1] ?>;color:<?= $stC[0] ?>;font-size:11px;font-weight:700;"><?= ucfirst($c['status']) ?></span>
            </td>
            <td style="padding:12px;color:var(--white-dim);white-space:nowrap;font-size:12px;"><?= date('d M Y',strtotime($c['created_at'])) ?></td>
            <td style="padding:12px;">
              <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <a href="client-detail.php?id=<?= $c['id'] ?>" style="font-size:12px;color:var(--gold);font-weight:600;white-space:nowrap;">View</a>

                <?php if($c['kyc_status']==='pending'): ?>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Approve KYC for <?= htmlspecialchars($c['first_name']) ?>?')">
                  <input type="hidden" name="client_id" value="<?= $c['id'] ?>">
                  <input type="hidden" name="action" value="approve_kyc">
                  <button type="submit" style="background:rgba(45,158,107,0.15);color:#2D9E6B;border:1px solid #2D9E6B;border-radius:6px;padding:3px 10px;font-size:11px;font-weight:700;cursor:pointer;">✓ KYC</button>
                </form>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Reject KYC for <?= htmlspecialchars($c['first_name']) ?>?')">
                  <input type="hidden" name="client_id" value="<?= $c['id'] ?>">
                  <input type="hidden" name="action" value="reject_kyc">
                  <button type="submit" style="background:rgba(192,57,43,0.12);color:#e74c3c;border:1px solid #e74c3c;border-radius:6px;padding:3px 10px;font-size:11px;font-weight:700;cursor:pointer;">✗ KYC</button>
                </form>
                <?php endif; ?>

                <?php if($c['status']==='inactive' || $c['status']==='suspended'): ?>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Activate account?')">
                  <input type="hidden" name="client_id" value="<?= $c['id'] ?>">
                  <input type="hidden" name="action" value="activate">
                  <button type="submit" style="background:rgba(45,158,107,0.1);color:#2D9E6B;border:1px solid #2D9E6B;border-radius:6px;padding:3px 10px;font-size:11px;cursor:pointer;">Activate</button>
                </form>
                <?php elseif($c['status']==='active'): ?>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Suspend this account?')">
                  <input type="hidden" name="client_id" value="<?= $c['id'] ?>">
                  <input type="hidden" name="action" value="suspend">
                  <button type="submit" style="background:rgba(192,57,43,0.08);color:#e74c3c;border:1px solid #e74c3c;border-radius:6px;padding:3px 10px;font-size:11px;cursor:pointer;">Suspend</button>
                </form>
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