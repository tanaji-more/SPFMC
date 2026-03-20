<?php
$pageTitle = 'Start Investing — S P Fund Management & Consultancy';
require_once '../config/config.php';
require_once '../includes/db.php';

require_once '../includes/auth.php';
startClientSession();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'client') {
    header('Location: ' . SITE_URL . '/public/client/dashboard.php');
    exit;
}

$error  = '';
$step   = (int)($_GET['step'] ?? 1);

// Handle Step 1 form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step1'])) {
    $fname    = trim($_POST['first_name'] ?? '');
    $lname    = trim($_POST['last_name']  ?? '');
    $mobile   = trim($_POST['mobile']     ?? '');
    $email    = trim($_POST['email']      ?? '');
    $pan      = strtoupper(trim($_POST['pan'] ?? ''));
    $city     = trim($_POST['city']       ?? '');
    $state    = trim($_POST['state']      ?? '');
    $password = trim($_POST['password']   ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    // Validations
    if (!$fname || !$lname || !$mobile || !$email || !$pan || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($mobile) !== 10 || !is_numeric($mobile)) {
        $error = 'Please enter a valid 10-digit mobile number (without +91).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $pan)) {
        $error = 'Please enter a valid PAN number (e.g. ABCDE1234F).';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $db = getDB();

            // Check if mobile already exists
            $check = $db->prepare("SELECT id FROM users WHERE mobile = ?");
            $check->execute([$mobile]);
            if ($check->fetch()) {
                $error = 'This mobile number is already registered. Please login or use a different number.';
            } else {
                // Check if email already exists
                $checkEmail = $db->prepare("SELECT id FROM users WHERE email = ?");
                $checkEmail->execute([$email]);
                if ($checkEmail->fetch()) {
                    $error = 'This email is already registered. Please use a different email.';
                } else {
                    // Generate unique client ID
                    $prefix   = strtoupper(substr($fname, 0, 2) . substr($lname, 0, 1));
                    $clientId = $prefix . rand(100, 999);

                    // Ensure unique client ID
                    while (true) {
                        $cCheck = $db->prepare("SELECT id FROM users WHERE client_id = ?");
                        $cCheck->execute([$clientId]);
                        if (!$cCheck->fetch()) break;
                        $clientId = $prefix . rand(100, 999);
                    }

                    // Create user
                    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
                    $stmt = $db->prepare("
                        INSERT INTO users (client_id, first_name, last_name, mobile, email, pan, city, state, password_hash, role, kyc_status, status, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'client', 'pending', 'inactive', NOW())
                    ");
                    $stmt->execute([$clientId, $fname, $lname, $mobile, $email, $pan, $city, $state, $hash]);
                    $userId = $db->lastInsertId();

                    // Set session for KYC step
                    $_SESSION['reg_user_id']   = $userId;
                    $_SESSION['reg_client_id'] = $clientId;
                    $_SESSION['reg_name']      = $fname . ' ' . $lname;

                    // Redirect to KYC upload
                    header('Location: ' . SITE_URL . '/public/client/kyc-upload.php');
                    exit;
                }
            }
        } catch (Exception $e) {
            $error = 'Registration failed. Please try again. (' . $e->getMessage() . ')';
        }
    }
}

include '../includes/header.php';
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container" style="max-width:700px;">

    <div class="text-center fade-up" style="margin-bottom:48px;">
      <div class="section-tag">Step 1 of 3</div>
      <h1 class="section-title">Create Your <span class="text-gold">Investor Account</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">Takes less than 5 minutes. Your details are encrypted and secure.</p>
    </div>

    <!-- Progress Bar -->
    <div style="display:flex;margin-bottom:48px;" class="fade-up">
      <?php foreach(['Personal Info','KYC Documents','Agreement & Pay'] as $i => $s): ?>
      <div style="flex:1;position:relative;">
        <div style="display:flex;flex-direction:column;align-items:center;">
          <div style="width:36px;height:36px;border-radius:50%;background:<?= $i===0?'var(--gold)':'rgba(201,168,76,0.15)' ?>;border:2px solid <?= $i===0?'var(--gold)':'rgba(201,168,76,0.3)' ?>;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:<?= $i===0?'var(--navy)':'var(--white-dim)' ?>;margin-bottom:8px;"><?= $i+1 ?></div>
          <span style="font-size:11px;color:<?= $i===0?'var(--gold)':'var(--white-faint)' ?>;text-align:center;"><?= $s ?></span>
        </div>
        <?php if ($i < 2): ?>
        <div style="position:absolute;top:18px;left:calc(50% + 18px);right:calc(-50% + 18px);height:2px;background:rgba(201,168,76,0.2);"></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="card fade-up fade-up-d1">

      <?php if ($error): ?>
      <div style="background:rgba(192,57,43,0.12);border:1px solid var(--danger);border-radius:var(--radius);padding:14px 18px;margin-bottom:24px;font-size:14px;color:#e74c3c;">
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="POST">
        <input type="hidden" name="step1" value="1">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="form-group">
            <label class="form-label">First Name *</label>
            <input type="text" name="first_name" class="form-control" placeholder="First name" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Last Name *</label>
            <input type="text" name="last_name" class="form-control" placeholder="Last name" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Mobile Number * (10 digits, no +91)</label>
          <input type="tel" name="mobile" class="form-control" placeholder="e.g. 9812345678" required maxlength="10" value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Email Address *</label>
          <input type="email" name="email" class="form-control" placeholder="your@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">PAN Number *</label>
          <input type="text" name="pan" class="form-control" placeholder="ABCDE1234F" maxlength="10" required style="text-transform:uppercase;letter-spacing:0.1em;" value="<?= htmlspecialchars($_POST['pan'] ?? '') ?>">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="form-group">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" placeholder="Pune" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">State</label>
            <input type="text" name="state" class="form-control" placeholder="Maharashtra" value="<?= htmlspecialchars($_POST['state'] ?? '') ?>">
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="form-group">
            <label class="form-label">Password * (min 8 chars)</label>
            <input type="password" name="password" class="form-control" placeholder="Set a strong password" minlength="8" required>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm Password *</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
          </div>
        </div>

        <div style="background:rgba(201,168,76,0.05);border:1px solid rgba(201,168,76,0.15);border-radius:var(--radius);padding:14px 18px;margin:20px 0;font-size:13px;color:var(--white-dim);line-height:1.7;">
          🔒 <strong style="color:var(--white);">Your data is secure.</strong> All information is encrypted and used solely for KYC verification and creating your investment agreement.
        </div>

        <div style="margin-bottom:20px;">
          <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;">
            <input type="checkbox" required style="margin-top:3px;accent-color:var(--gold);flex-shrink:0;">
            <span style="font-size:13px;color:var(--white-dim);line-height:1.6;">I agree to the <a href="<?= $base ?>/public/terms.php" target="_blank">Terms &amp; Conditions</a> and <a href="<?= $base ?>/public/privacy.php" target="_blank">Privacy Policy</a>.</span>
          </label>
        </div>

        <button type="submit" class="btn btn-gold btn-lg" style="width:100%;justify-content:center;">
          Continue to KYC Upload
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <div style="text-align:center;margin-top:24px;font-size:14px;color:var(--white-dim);">
        Already have an account? <a href="<?= $base ?>/public/client/login.php" style="color:var(--gold);font-weight:600;">Sign in</a>
      </div>
    </div>
  </div>
</section>
<?php include '../includes/footer.php'; ?>
