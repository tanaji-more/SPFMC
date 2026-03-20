<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
startAdminSession();
requireAdmin();
$pageTitle = 'AUM Dashboard — Admin Panel';
include '../../includes/header.php';
$aum_data = [
  ['Jan 2024',500000],['Feb 2024',1200000],['Mar 2024',2500000],['Apr 2024',4250000],
];
?>
<div class="admin-content" style="background:#0D1B2A;min-height:100vh;">


<div class="container" style="padding:36px 24px 60px;max-width:1400px;">
  <!-- AUM Stats -->
  <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:32px;" class="fade-up compare-grid">
    <?php
    $stats=[['Total AUM','₹42,50,000','var(--gold)'],['Active Clients','9','var(--white)'],['Standard Plan','₹18,00,000','#3B8BD4'],['Premium Plan','₹24,50,000','#2D9E6B']];
    foreach($stats as $s): ?>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);padding:22px;">
      <p style="font-size:11px;color:var(--white-dim);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:8px;"><?= $s[0] ?></p>
      <p style="font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:<?= $s[2] ?>;"><?= $s[1] ?></p>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;" class="about-grid fade-up">
    <!-- Growth Chart -->
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:28px;">
      <h3 style="font-size:16px;color:var(--gold);margin-bottom:24px;">AUM Growth</h3>
      <div style="display:flex;align-items:flex-end;gap:16px;height:180px;padding-bottom:16px;border-bottom:1px solid rgba(201,168,76,0.1);">
        <?php
        $maxVal = max(array_column($aum_data,1));
        foreach($aum_data as $d):
          $pct = ($d[1]/$maxVal)*100;
        ?>
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:8px;height:100%;justify-content:flex-end;">
          <span style="font-size:10px;color:var(--gold);font-weight:500;">₹<?= number_format($d[1]/100000,1) ?>L</span>
          <div style="width:100%;background:linear-gradient(180deg,var(--gold),var(--gold-dim));border-radius:4px 4px 0 0;height:<?= $pct ?>%;min-height:8px;transition:height 1s ease;"></div>
          <span style="font-size:10px;color:var(--white-faint);white-space:nowrap;"><?= explode(' ',$d[0])[0] ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <p style="font-size:12px;color:var(--white-faint);margin-top:16px;">Target: ₹1 Crore by December 2024</p>
      <div style="height:6px;background:rgba(255,255,255,0.06);border-radius:3px;margin-top:8px;overflow:hidden;">
        <div style="width:42.5%;height:100%;background:linear-gradient(90deg,var(--gold-dim),var(--gold));border-radius:3px;"></div>
      </div>
      <p style="font-size:11px;color:var(--gold);margin-top:6px;">42.5% of ₹1 Cr target achieved</p>
    </div>

    <!-- Plan Breakdown -->
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:28px;">
      <h3 style="font-size:16px;color:var(--gold);margin-bottom:24px;">Plan Breakdown</h3>
      <?php
      $plans=[['Standard (12–15%)','₹18,00,000','6 clients',42],['Premium (15–20%)','₹24,50,000','3 clients',58]];
      foreach($plans as $p): ?>
      <div style="margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
          <span style="font-size:13px;font-weight:500;"><?= $p[0] ?></span>
          <span style="font-size:13px;color:var(--gold);font-weight:600;"><?= $p[1] ?></span>
        </div>
        <div style="height:8px;background:rgba(255,255,255,0.06);border-radius:4px;overflow:hidden;margin-bottom:4px;">
          <div style="width:<?= $p[3] ?>%;height:100%;background:linear-gradient(90deg,var(--gold-dim),var(--gold));border-radius:4px;"></div>
        </div>
        <p style="font-size:11px;color:var(--white-dim);"><?= $p[2] ?> &nbsp;·&nbsp; <?= $p[3] ?>% of AUM</p>
      </div>
      <?php endforeach; ?>

      <div style="border-top:1px solid rgba(201,168,76,0.1);padding-top:20px;margin-top:4px;">
        <h4 style="font-size:13px;color:var(--white-dim);margin-bottom:16px;">Monthly Obligations</h4>
        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0;">
          <span style="color:var(--white-dim);">Total monthly payout</span>
          <span style="color:var(--gold);font-weight:600;">₹47,812</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0;border-top:1px solid rgba(255,255,255,0.04);">
          <span style="color:var(--white-dim);">Maturities this month</span>
          <span style="color:var(--white);font-weight:500;">1 client</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0;border-top:1px solid rgba(255,255,255,0.04);">
          <span style="color:var(--white-dim);">Renewals expected</span>
          <span style="color:#2D9E6B;font-weight:500;">1 likely</span>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php include '../../includes/footer.php'; ?>