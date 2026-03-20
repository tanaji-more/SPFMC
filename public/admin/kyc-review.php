<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
startAdminSession();
requireAdmin();
$pageTitle = 'KYC Review — Admin Panel';
include '../../includes/header.php';
$pending = [
  ['AK003','Anil Kumar','9830009876','ak@email.com','2024-03-15','3 docs uploaded'],
  ['NK005','Neha Kulkarni','9850001122','nk@email.com','2024-03-16','5 docs uploaded'],
  ['VR006','Vijay Rathod','9860005566','vr@email.com','2024-03-17','4 docs uploaded'],
];
?>
<div class="admin-content" style="background:#0D1B2A;min-height:100vh;">


<div class="container" style="padding:36px 24px 60px;max-width:1400px;">
  <div style="margin-bottom:32px;">
    <h2 style="font-size:22px;margin-bottom:4px;">KYC Review <span style="color:var(--gold);">(<?= count($pending) ?> pending)</span></h2>
    <p style="color:var(--white-dim);font-size:14px;">Review and approve or reject client KYC submissions below.</p>
  </div>

  <?php foreach($pending as $idx=>$p): ?>
  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.15);border-radius:var(--radius-lg);padding:28px;margin-bottom:20px;" class="fade-up">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
      <div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:6px;">
          <span style="font-family:monospace;font-size:12px;color:var(--white-faint);"><?= $p[0] ?></span>
          <span style="padding:3px 10px;background:rgba(201,168,76,0.15);border-radius:10px;font-size:11px;color:var(--gold);">Pending Review</span>
        </div>
        <h3 style="font-size:18px;margin-bottom:4px;"><?= $p[1] ?></h3>
        <p style="font-size:13px;color:var(--white-dim);"><?= $p[2] ?> &nbsp;·&nbsp; <?= $p[3] ?> &nbsp;·&nbsp; Submitted <?= $p[4] ?></p>
      </div>
      <div style="display:flex;gap:10px;">
        <form method="POST" action="/public/admin/kyc-action.php" style="display:inline;">
          <input type="hidden" name="client_id" value="<?= $p[0] ?>">
          <input type="hidden" name="action" value="reject">
          <button type="submit" class="btn" style="padding:10px 20px;font-size:13px;background:rgba(192,57,43,0.1);border:1px solid var(--danger);color:#e74c3c;" onclick="return confirm('Reject KYC for <?= $p[1] ?>?')">Reject</button>
        </form>
        <form method="POST" action="/public/admin/kyc-action.php" style="display:inline;">
          <input type="hidden" name="client_id" value="<?= $p[0] ?>">
          <input type="hidden" name="action" value="approve">
          <button type="submit" class="btn btn-gold" style="padding:10px 20px;font-size:13px;" onclick="return confirm('Approve KYC for <?= $p[1] ?>?')">Approve KYC</button>
        </form>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;">
      <?php foreach(['Aadhaar Front','Aadhaar Back','PAN Card','Selfie','Bank Proof'] as $doc): ?>
      <div style="border:1px solid rgba(201,168,76,0.15);border-radius:var(--radius);padding:16px;text-align:center;">
        <div style="width:100%;height:80px;background:rgba(201,168,76,0.06);border-radius:6px;display:flex;align-items:center;justify-content:center;margin-bottom:10px;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.5"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <p style="font-size:11px;color:var(--white-dim);"><?= $doc ?></p>
        <a href="#" style="font-size:11px;color:var(--gold);">View</a>
      </div>
      <?php endforeach; ?>
    </div>

    <div style="margin-top:20px;">
      <label class="form-label">Notes (optional)</label>
      <input type="text" class="form-control" placeholder="Add notes for client if rejecting..." style="font-size:13px;padding:10px 14px;">
    </div>
  </div>
  <?php endforeach; ?>
</div>
</div>
<?php include '../../includes/footer.php'; ?>