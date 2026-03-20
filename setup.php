<?php
require_once 'config/config.php';
require_once 'includes/db.php';

$step    = $_GET['step'] ?? '1';
$message = '';
$success = false;
$error   = '';

// ── STEP 2: Create admin account ──────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
    $mobile   = trim($_POST['mobile']   ?? '9999999999');
    $password = trim($_POST['password'] ?? '');
    $fname    = trim($_POST['fname']    ?? 'Siddharth');
    $lname    = trim($_POST['lname']    ?? 'Pawar');
    $email    = trim($_POST['email']    ?? 'admin@spfmc.in');

    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        try {
            $db   = getDB();
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            // Delete old admin
            $db->exec("DELETE FROM users WHERE role = 'admin'");

            // Insert new admin
            $stmt = $db->prepare("
                INSERT INTO users (client_id, first_name, last_name, mobile, email, pan, password_hash, role, kyc_status, status, city, state, created_at)
                VALUES (?, ?, ?, ?, ?, 'AAAAA0000A', ?, 'admin', 'verified', 'active', 'Pune', 'Maharashtra', NOW())
            ");
            $stmt->execute(['ADMIN001', $fname, $lname, $mobile, $email, $hash]);
            $success = true;
            $message = 'Admin account created successfully!';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

// ── STEP 3: Test DB connection ────────────────────────────
$dbStatus = false;
$tables   = [];
try {
    $db       = getDB();
    $dbStatus = true;
    $result   = $db->query("SHOW TABLES");
    $tables   = $result->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $dbStatus = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPFMC Setup</title>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Open Sans', sans-serif; background: #0D1B2A; color: #F5F0E8; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .wrap { width: 100%; max-width: 600px; }
    .logo { text-align: center; margin-bottom: 32px; }
    .logo h1 { font-size: 20px; color: #C9A84C; font-weight: 700; }
    .logo p { font-size: 13px; color: #B8B0A0; margin-top: 4px; }
    .card { background: #162030; border: 1px solid rgba(201,168,76,0.2); border-radius: 16px; padding: 36px; margin-bottom: 20px; }
    .card h2 { font-size: 17px; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .status-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 13px; }
    .status-row:last-child { border-bottom: none; }
    .badge-ok  { background: rgba(45,158,107,0.15); color: #2D9E6B; padding: 3px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; }
    .badge-err { background: rgba(192,57,43,0.15); color: #e74c3c; padding: 3px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; }
    .badge-warn{ background: rgba(201,168,76,0.15); color: #C9A84C; padding: 3px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; }
    label { display: block; font-size: 11px; font-weight: 700; color: #B8B0A0; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 7px; }
    input { width: 100%; padding: 13px 16px; background: rgba(255,255,255,0.04); border: 1px solid rgba(201,168,76,0.2); border-radius: 10px; color: #F5F0E8; font-family: 'Open Sans', sans-serif; font-size: 14px; outline: none; margin-bottom: 16px; transition: border-color 0.2s; }
    input:focus { border-color: #C9A84C; background: rgba(201,168,76,0.04); }
    .btn { display: block; width: 100%; padding: 15px; background: linear-gradient(135deg, #C9A84C, #8A6E2F); color: #0D1B2A; border: none; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; font-family: 'Open Sans', sans-serif; transition: all 0.2s; margin-top: 8px; }
    .btn:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(201,168,76,0.3); }
    .alert-ok  { background: rgba(45,158,107,0.12); border: 1px solid #2D9E6B; border-radius: 10px; padding: 14px 18px; font-size: 14px; color: #2D9E6B; margin-bottom: 20px; }
    .alert-err { background: rgba(192,57,43,0.12); border: 1px solid #e74c3c; border-radius: 10px; padding: 14px 18px; font-size: 14px; color: #e74c3c; margin-bottom: 20px; }
    .link-row { text-align: center; margin-top: 16px; }
    .link-row a { color: #C9A84C; font-size: 14px; font-weight: 600; text-decoration: none; }
    .warning-box { background: rgba(192,57,43,0.1); border: 1px solid rgba(192,57,43,0.3); border-radius: 10px; padding: 14px 18px; font-size: 13px; color: #e74c3c; margin-top: 20px; }
    .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  </style>
</head>
<body>
<div class="wrap">
  <div class="logo">
    <img src="assets/img/logo.png" alt="SPFMC" style="height:60px;margin:0 auto 12px;display:block;">
    <h1>S P Fund Management & Consultancy</h1>
    <p>Website Setup &amp; Configuration</p>
  </div>

  <!-- DB Status Card -->
  <div class="card">
    <h2>🗄️ Database Status</h2>
    <div class="status-row">
      <span>Connection</span>
      <?php if ($dbStatus): ?>
        <span class="badge-ok">✓ Connected</span>
      <?php else: ?>
        <span class="badge-err">✗ Failed — check config.php</span>
      <?php endif; ?>
    </div>
    <div class="status-row">
      <span>Database</span>
      <span style="font-size:13px;color:#C9A84C;"><?= DB_NAME ?></span>
    </div>
    <div class="status-row">
      <span>Tables Found</span>
      <span style="font-size:13px;"><?= count($tables) ?> / 9 expected</span>
    </div>
    <?php if (count($tables) < 9): ?>
    <div style="margin-top:16px;padding:12px 16px;background:rgba(201,168,76,0.06);border-radius:8px;font-size:13px;color:#B8B0A0;">
      Missing tables detected. Please import <strong style="color:#C9A84C;">config/schema.sql</strong> in phpMyAdmin first.
    </div>
    <?php else: ?>
    <div style="margin-top:16px;">
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <?php foreach ($tables as $t): ?>
        <span style="background:rgba(45,158,107,0.1);color:#2D9E6B;padding:3px 10px;border-radius:6px;font-size:11px;font-weight:600;">✓ <?= $t ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Admin Account Card -->
  <div class="card">
    <h2>👤 Create Admin Account</h2>

    <?php if ($success): ?>
    <div class="alert-ok">
      ✅ <?= $message ?> You can now login at the admin panel.
    </div>
    <div class="link-row">
      <a href="public/admin/login.php">→ Go to Admin Login</a>
    </div>
    <?php else: ?>

    <?php if ($error): ?>
    <div class="alert-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="grid2">
        <div>
          <label>First Name</label>
          <input type="text" name="fname" value="Siddharth" required>
        </div>
        <div>
          <label>Last Name</label>
          <input type="text" name="lname" value="Pawar" required>
        </div>
      </div>
      <label>Admin Mobile Number</label>
      <input type="tel" name="mobile" value="9999999999" required placeholder="10-digit mobile">
      <label>Admin Email</label>
      <input type="email" name="email" value="admin@spfmc.in" required>
      <label>Admin Password (min 8 characters)</label>
      <input type="password" name="password" placeholder="Set a strong password" required minlength="8">
      <button type="submit" name="create_admin" class="btn">Create Admin Account</button>
    </form>
    <?php endif; ?>
  </div>

  <?php if ($success): ?>
  <!-- Quick Links -->
  <div class="card">
    <h2>🚀 Quick Links</h2>
    <div style="display:flex;flex-direction:column;gap:10px;margin-top:4px;">
      <a href="public/index.php" style="display:flex;justify-content:space-between;padding:12px 16px;background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.15);border-radius:8px;color:#C9A84C;font-size:14px;font-weight:600;text-decoration:none;">Homepage <span>→</span></a>
      <a href="public/admin/login.php" style="display:flex;justify-content:space-between;padding:12px 16px;background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.15);border-radius:8px;color:#C9A84C;font-size:14px;font-weight:600;text-decoration:none;">Admin Login <span>→</span></a>
      <a href="public/client/login.php" style="display:flex;justify-content:space-between;padding:12px 16px;background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.15);border-radius:8px;color:#C9A84C;font-size:14px;font-weight:600;text-decoration:none;">Client Login <span>→</span></a>
      <a href="public/register.php" style="display:flex;justify-content:space-between;padding:12px 16px;background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.15);border-radius:8px;color:#C9A84C;font-size:14px;font-weight:600;text-decoration:none;">Client Registration <span>→</span></a>
    </div>
  </div>

  <div class="warning-box">
    ⚠️ <strong>Security reminder:</strong> Delete or rename <code>setup.php</code> and <code>generate_hash.php</code> after setup is complete. These files should not be accessible on a live server.
  </div>
  <?php endif; ?>

</div>
</body>
</html>
