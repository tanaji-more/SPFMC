<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

startAdminSession();

if (!empty($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: ' . SITE_URL . '/public/admin/dashboard.php'); exit;
}

$error = '';
$msg   = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'login_required') $msg = 'Admin login required.';
    if ($_GET['msg'] === 'logged_out')     $msg = 'You have been signed out.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobile   = trim($_POST['mobile']   ?? '');
    $password = trim($_POST['password'] ?? '');
    if (!$mobile || !$password) {
        $error = 'Please enter mobile and password.';
    } else {
        try {
            $db   = getDB();
            $stmt = $db->prepare("SELECT * FROM users WHERE mobile=? AND role='admin' LIMIT 1");
            $stmt->execute([$mobile]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_name']  = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_mobile']= $user['mobile'];
                $_SESSION['role']       = 'admin';
                $_SESSION['client_id']  = $user['client_id'];
                try {
                    $db->prepare("INSERT INTO audit_log (user_id,action,description,ip_address) VALUES (?,?,?,?)")
                       ->execute([$user['id'],'admin_login','Admin logged in',$_SERVER['REMOTE_ADDR']??'']);
                } catch(Exception $e){}
                $redirect = $_SESSION['redirect_after_login'] ?? SITE_URL.'/public/admin/dashboard.php';
                unset($_SESSION['redirect_after_login']);
                header('Location: '.$redirect); exit;
            } else {
                sleep(1);
                $error = 'Invalid credentials. Access denied.';
            }
        } catch (Exception $e) {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$pageTitle = 'Admin Login — SPFMC';
include '../../includes/header.php';
?>
<div style="padding-top:0;min-height:100vh;display:flex;align-items:center;background:#0D1B2A;">
  <div style="width:100%;max-width:420px;margin:0 auto;padding:40px 20px;">

    <div style="text-align:center;margin-bottom:32px;">
      <img src="<?= $base ?>/assets/img/logo.png" alt="SPFMC" style="height:60px;margin:0 auto 14px;display:block;">
      <h1 style="font-size:20px;font-weight:800;color:#F5F0E8;margin-bottom:6px;">Admin Panel</h1>
      <p style="color:#B8B0A0;font-size:13px;">Restricted access — authorised personnel only</p>
    </div>

    <?php if ($msg): ?>
    <div style="background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#C9A84C;text-align:center;">
      <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <div style="background:#162030;border:1px solid rgba(201,168,76,0.2);border-radius:16px;padding:32px;">
      <div style="text-align:center;margin-bottom:24px;">
        <span style="display:inline-flex;align-items:center;gap:8px;background:rgba(201,168,76,0.08);border:1px solid rgba(201,168,76,0.2);border-radius:50px;padding:6px 16px;font-size:12px;color:#C9A84C;font-weight:700;letter-spacing:0.06em;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          SECURE ADMIN ACCESS
        </span>
      </div>

      <?php if ($error): ?>
      <div style="background:rgba(192,57,43,0.12);border:1px solid #C0392B;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:14px;color:#e74c3c;">
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="POST">
        <div style="margin-bottom:16px;">
          <label style="display:block;font-size:11px;font-weight:700;color:#B8B0A0;letter-spacing:0.05em;text-transform:uppercase;margin-bottom:8px;">Admin Mobile</label>
          <input type="tel" name="mobile" style="width:100%;padding:13px 16px;background:rgba(255,255,255,0.04);border:1px solid rgba(201,168,76,0.2);border-radius:10px;color:#F5F0E8;font-size:15px;outline:none;font-family:'Open Sans',sans-serif;" placeholder="10-digit mobile" required autofocus value="<?= htmlspecialchars($_POST['mobile']??'') ?>">
        </div>
        <div style="margin-bottom:24px;">
          <label style="display:block;font-size:11px;font-weight:700;color:#B8B0A0;letter-spacing:0.05em;text-transform:uppercase;margin-bottom:8px;">Password</label>
          <input type="password" name="password" style="width:100%;padding:13px 16px;background:rgba(255,255,255,0.04);border:1px solid rgba(201,168,76,0.2);border-radius:10px;color:#F5F0E8;font-size:15px;outline:none;font-family:'Open Sans',sans-serif;" placeholder="Admin password" required>
        </div>
        <button type="submit" style="width:100%;padding:15px;background:linear-gradient(135deg,#C9A84C,#8A6E2F);color:#0D1B2A;border:none;border-radius:8px;font-size:15px;font-weight:800;cursor:pointer;font-family:'Open Sans',sans-serif;display:flex;align-items:center;justify-content:center;gap:8px;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Access Admin Panel
        </button>
      </form>
    </div>

    <div style="text-align:center;margin-top:20px;">
      <a href="<?= $base ?>/public/index.php" style="font-size:13px;color:#4A5568;">← Back to website</a>
    </div>
  </div>
</div>
<?php include '../../includes/footer.php'; ?>
