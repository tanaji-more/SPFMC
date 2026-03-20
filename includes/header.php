<?php
require_once __DIR__ . '/auth.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Build base URL
$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'];
$script    = dirname($_SERVER['SCRIPT_NAME']);
$parts     = explode('/', trim($script, '/'));
$baseParts = [];
foreach ($parts as $p) { $baseParts[] = $p; if ($p === 'spfmc') break; }
$base = $protocol . '://' . $host . '/' . implode('/', $baseParts);

// Detect admin vs public/client context
// Use SCRIPT_NAME which is always URL-style (forward slashes) on all platforms
$scriptName  = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isAdminPage = (strpos($scriptName, '/admin/') !== false);

if ($isAdminPage) {
    // This is an admin page — use admin session
    startAdminSession();
    $adminLoggedIn  = isAdminLoggedIn();
    $clientLoggedIn = false;
} else {
    // This is a public or client page — use client session
    startClientSession();
    $clientLoggedIn = isClientLoggedIn();
    $adminLoggedIn  = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="S P Fund Management & Consultancy — Honest, CA-backed investments. 12–20% p.a. fixed returns. Building Wealth with Wisdom.">
  <title><?= $pageTitle ?? 'S P Fund Management & Consultancy' ?></title>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
  <?php if ($isAdminPage): ?>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/admin.css">
  <?php endif; ?>
  <link rel="icon" type="image/png" href="<?= $base ?>/assets/img/logo.png">
</head>
<body class="<?= $isAdminPage ? 'admin-body' : '' ?>">

<?php if ($isAdminPage && $adminLoggedIn): ?>
<!-- ══ ADMIN NAVBAR (only for admin pages when admin is logged in) ══ -->
<nav class="admin-navbar">
  <div class="admin-nav-inner">
    <a href="<?= $base ?>/public/admin/dashboard.php" class="admin-nav-logo">
      <img src="<?= $base ?>/assets/img/logo.png" alt="SPFMC" style="height:40px;">
      <div>
        <span class="admin-logo-name">SPFMC</span>
        <span class="admin-logo-sub">Admin Panel</span>
      </div>
    </a>

    <div class="admin-nav-links" id="adminNavLinks">
      <?php
      $cur = basename($_SERVER['PHP_SELF'], '.php');
      $adminTabs = [
        ['dashboard', 'Dashboard', '/public/admin/dashboard.php'],
        ['clients',   'Clients',   '/public/admin/clients.php'],
        ['kyc-review','KYC Review','/public/admin/kyc-review.php'],
        ['payouts',   'Payouts',   '/public/admin/payouts.php'],
        ['aum',       'AUM',       '/public/admin/aum.php'],
        ['reports',   'Reports',   '/public/admin/reports.php'],
      ];
      foreach ($adminTabs as $t):
      ?>
      <a href="<?= $base . $t[2] ?>" class="admin-nav-link <?= $cur === $t[0] ? 'active' : '' ?>">
        <?= $t[1] ?>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="admin-nav-right">
      <span class="admin-user-name">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>
      </span>
      <a href="<?= $base ?>/public/admin/logout.php" class="admin-logout-btn">Sign Out</a>
      <button class="admin-hamburger" onclick="toggleAdminMenu()">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <div class="admin-mobile-menu" id="adminMobileMenu">
    <?php foreach ($adminTabs as $t): ?>
    <a href="<?= $base . $t[2] ?>" class="<?= $cur === $t[0] ? 'active' : '' ?>"><?= $t[1] ?></a>
    <?php endforeach; ?>
    <a href="<?= $base ?>/public/admin/logout.php" style="color:#e74c3c;margin-top:4px;">Sign Out</a>
  </div>
</nav>

<?php elseif ($isAdminPage && !$adminLoggedIn): ?>
<!-- Admin page but not logged in — header.php will redirect via requireAdmin() in the page itself -->
<!-- Minimal head only, no navbar needed -->

<?php else: ?>
<!-- ══ PUBLIC NAVBAR (client pages and public pages only) ══ -->
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="<?= $base ?>/public/index.php" class="nav-logo">
      <img src="<?= $base ?>/assets/img/logo.png" alt="SPFMC Logo">
      <div class="nav-logo-text">
        <span class="nav-logo-name">S P Fund Management</span>
        <span class="nav-logo-sub">&amp; Consultancy</span>
      </div>
    </a>

    <div class="nav-links">
      <a href="<?= $base ?>/public/index.php"        <?= $currentPage==='index'        ? 'class="nav-active"':'' ?>>Home</a>
      <a href="<?= $base ?>/public/about.php"        <?= $currentPage==='about'        ? 'class="nav-active"':'' ?>>About</a>
      <a href="<?= $base ?>/public/plans.php"        <?= $currentPage==='plans'        ? 'class="nav-active"':'' ?>>Investment Plans</a>
      <a href="<?= $base ?>/public/how-it-works.php" <?= $currentPage==='how-it-works' ? 'class="nav-active"':'' ?>>How It Works</a>
      <a href="<?= $base ?>/public/faq.php"          <?= $currentPage==='faq'          ? 'class="nav-active"':'' ?>>FAQ</a>
      <a href="<?= $base ?>/public/contact.php"      <?= $currentPage==='contact'      ? 'class="nav-active"':'' ?>>Contact</a>
    </div>

    <div class="nav-cta">
      <?php if ($clientLoggedIn): ?>
        <a href="<?= $base ?>/public/client/dashboard.php" class="btn btn-outline" style="padding:10px 22px;font-size:14px;">My Dashboard</a>
        <a href="<?= $base ?>/public/client/logout.php"    class="btn btn-gold"    style="padding:10px 22px;font-size:14px;">Sign Out</a>
      <?php else: ?>
        <a href="<?= $base ?>/public/client/login.php" class="btn btn-gold" style="padding:10px 22px;font-size:14px;">Start Investing</a>
      <?php endif; ?>
    </div>

    <button class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <a href="<?= $base ?>/public/index.php"        <?= $currentPage==='index'        ? 'class="nav-active"':'' ?>>Home</a>
  <a href="<?= $base ?>/public/about.php"        <?= $currentPage==='about'        ? 'class="nav-active"':'' ?>>About</a>
  <a href="<?= $base ?>/public/plans.php"        <?= $currentPage==='plans'        ? 'class="nav-active"':'' ?>>Investment Plans</a>
  <a href="<?= $base ?>/public/how-it-works.php" <?= $currentPage==='how-it-works' ? 'class="nav-active"':'' ?>>How It Works</a>
  <a href="<?= $base ?>/public/faq.php"          <?= $currentPage==='faq'          ? 'class="nav-active"':'' ?>>FAQ</a>
  <a href="<?= $base ?>/public/contact.php"      <?= $currentPage==='contact'      ? 'class="nav-active"':'' ?>>Contact</a>
  <?php if ($clientLoggedIn): ?>
    <a href="<?= $base ?>/public/client/dashboard.php">My Dashboard</a>
    <a href="<?= $base ?>/public/client/logout.php" class="btn btn-gold" style="text-align:center;margin-top:8px;">Sign Out</a>
  <?php else: ?>
    <a href="<?= $base ?>/public/client/login.php" class="btn btn-gold" style="text-align:center;margin-top:8px;">Start Investing</a>
  <?php endif; ?>
</div>

<?php endif; ?>