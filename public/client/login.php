<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';

require_once '../../includes/auth.php';
startClientSession();

if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'client') {
    header('Location: ' . SITE_URL . '/public/client/dashboard.php'); exit;
}

$error = '';
$msg   = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'login_required') $msg = 'Please sign in to access your dashboard.';
    if ($_GET['msg'] === 'logged_out')     $msg = 'You have been signed out successfully.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobile   = trim($_POST['mobile']   ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$mobile || !$password) {
        $error = 'Please enter your mobile number and password.';
    } else {
        try {
            $db   = getDB();
            $stmt = $db->prepare("SELECT * FROM users WHERE mobile = ? AND role = 'client' LIMIT 1");
            $stmt->execute([$mobile]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                if ($user['status'] === 'inactive') {
                    $error = 'Your account is pending KYC approval. We will notify you via WhatsApp once activated.';
                } elseif ($user['status'] === 'suspended') {
                    $error = 'Your account has been suspended. Please contact us.';
                } else {
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['user_name']  = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_mobile']= $user['mobile'];
                    $_SESSION['role']       = 'client';
                    $_SESSION['client_id']  = $user['client_id'];
                    $_SESSION['kyc_status'] = $user['kyc_status'];

                    $redirect = $_SESSION['redirect_after_login'] ?? SITE_URL . '/public/client/dashboard.php';
                    unset($_SESSION['redirect_after_login']);
                    header('Location: ' . $redirect); exit;
                }
            } else {
                $error = 'Invalid mobile number or password. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$pageTitle = 'Sign In — SPFMC';
include '../../includes/header.php';
?>
<div style="padding-top:80px;min-height:100vh;display:flex;align-items:center;background:var(--navy);">
  <div class="container" style="max-width:440px;margin:40px auto;padding:0 16px;">

    <div class="text-center" style="margin-bottom:32px;">
      <img src="<?= $base ?>/assets/img/logo.png" alt="SPFMC" style="height:60px;margin:0 auto 16px;">
      <h1 style="font-size:22px;font-weight:800;margin-bottom:6px;">Welcome Back</h1>
      <p style="color:var(--white-dim);font-size:14px;">Sign in to track your investments &amp; payouts</p>
    </div>

    <?php if ($msg): ?>
    <div style="background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.3);border-radius:var(--radius);padding:12px 16px;margin-bottom:20px;font-size:14px;color:var(--gold);text-align:center;">
      <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <div class="card" style="padding:32px;">
      <?php if ($error): ?>
      <div style="background:rgba(192,57,43,0.12);border:1px solid var(--danger);border-radius:var(--radius);padding:12px 16px;margin-bottom:20px;font-size:14px;color:#e74c3c;">
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="POST" autocomplete="on">
        <div class="form-group">
          <label class="form-label">Mobile Number</label>
          <input type="tel" name="mobile" class="form-control"
            placeholder="10-digit mobile number"
            value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>"
            required autofocus maxlength="10">
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control"
            placeholder="Your password" required>
        </div>
        <div style="text-align:right;margin-bottom:20px;">
          <a href="<?= $base ?>/public/contact.php" style="font-size:13px;color:var(--white-dim);">Forgot password?</a>
        </div>
        <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;font-size:15px;padding:15px;font-weight:700;">
          Sign In
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <!-- Register link -->
      <div style="margin-top:28px;padding-top:24px;border-top:1px solid rgba(201,168,76,0.1);text-align:center;">
        <p style="font-size:14px;color:var(--white-dim);margin-bottom:12px;">Don't have an account yet?</p>
        <a href="<?= $base ?>/public/register.php" class="btn btn-outline" style="width:100%;justify-content:center;padding:13px;font-size:14px;">
          Create Account &amp; Start Investing
        </a>
      </div>
    </div>

    <div style="text-align:center;margin-top:20px;">
      <a href="<?= $base ?>/public/index.php" style="font-size:13px;color:var(--white-faint);">← Back to homepage</a>
    </div>

  </div>
</div>
<?php include '../../includes/footer.php'; ?>
