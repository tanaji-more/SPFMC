<?php
// Rebuild $base if not set
if (!isset($base)) {
  $protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host      = $_SERVER['HTTP_HOST'];
  $script    = dirname($_SERVER['SCRIPT_NAME']);
  $parts     = explode('/', trim($script, '/'));
  $baseParts = [];
  foreach ($parts as $p) { $baseParts[] = $p; if ($p === 'spfmc') break; }
  $base = $protocol . '://' . $host . '/' . implode('/', $baseParts);
}

// Check which context we are in for footer
$scriptName  = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isAdminPage = (strpos($scriptName, '/admin/') !== false);
// For admin pages, session is already started as admin session by header.php
$isAdmin = $isAdminPage && !empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin';
?>

<?php if ($isAdmin): ?>
<footer style="background:#162030;border-top:1px solid rgba(201,168,76,0.1);padding:20px 24px;text-align:center;margin-top:auto;">
  <p style="font-size:12px;color:#4A5568;">© <?= date('Y') ?> S P Fund Management &amp; Consultancy — Admin Panel</p>
</footer>
<script>
function toggleAdminMenu() {
  const m = document.getElementById('adminMobileMenu');
  if (m) m.classList.toggle('open');
}
</script>

<?php else: ?>
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?= $base ?>/public/index.php" class="nav-logo" style="gap:12px;">
          <img src="<?= $base ?>/assets/img/logo.png" alt="SPFMC" style="height:48px;">
          <div class="nav-logo-text">
            <span class="nav-logo-name">S P Fund Management</span>
            <span class="nav-logo-sub">&amp; Consultancy</span>
          </div>
        </a>
        <p>Honest, CA-backed investments that beat your FD — with full documentation, signed agreements, and transparent returns.</p>
        <p style="font-size:13px;color:var(--gold);font-weight:600;margin-top:12px;font-style:italic;">"Building Wealth with Wisdom"</p>
        <div style="display:flex;gap:12px;margin-top:16px;flex-wrap:wrap;">
          <a href="https://wa.me/919766590367" style="color:var(--white-dim);font-size:13px;">WhatsApp Us</a>
          <span style="color:rgba(201,168,76,0.3)">|</span>
          <a href="mailto:info@spfmc.in" style="color:var(--white-dim);font-size:13px;">info@spfmc.in</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="<?= $base ?>/public/index.php">Home</a></li>
          <li><a href="<?= $base ?>/public/about.php">About Us</a></li>
          <li><a href="<?= $base ?>/public/plans.php">Investment Plans</a></li>
          <li><a href="<?= $base ?>/public/how-it-works.php">How It Works</a></li>
          <li><a href="<?= $base ?>/public/faq.php">FAQ</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Investors</h4>
        <ul>
          <li><a href="<?= $base ?>/public/client/login.php">Start Investing</a></li>
          <li><a href="<?= $base ?>/public/client/login.php">Client Login</a></li>
          <li><a href="<?= $base ?>/public/plans.php">Return Calculator</a></li>
          <li><a href="<?= $base ?>/public/contact.php">Book a Call</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Legal</h4>
        <ul>
          <li><a href="<?= $base ?>/public/terms.php">Terms &amp; Conditions</a></li>
          <li><a href="<?= $base ?>/public/privacy.php">Privacy Policy</a></li>
          <li><a href="<?= $base ?>/public/grievance.php">Grievance Redressal</a></li>
          <li><a href="<?= $base ?>/public/contact.php">Contact Us</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> S P Fund Management &amp; Consultancy. All rights reserved. Pune, Maharashtra.</p>
      <div class="footer-legal">
        <a href="<?= $base ?>/public/terms.php">Terms</a>
        <a href="<?= $base ?>/public/privacy.php">Privacy</a>
        <a href="<?= $base ?>/public/grievance.php">Grievance</a>
      </div>
    </div>
  </div>
</footer>
<?php endif; ?>

<script src="<?= $base ?>/assets/js/main.js"></script>
</body>
</html>