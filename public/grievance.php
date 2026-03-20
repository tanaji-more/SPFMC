<?php
$pageTitle = 'Grievance Redressal — S P Fund Management & Consultancy';
$sent = false;
if($_SERVER['REQUEST_METHOD']==='POST') {
  // TODO: Save to DB and email admin
  $sent = true;
}
include '../includes/header.php';
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container" style="max-width:800px;">
    <div class="text-center fade-up" style="margin-bottom:56px;">
      <div class="section-tag">Legal</div>
      <h1 class="section-title">Grievance <span class="text-gold">Redressal</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">We take all complaints seriously. Every grievance is reviewed personally and resolved within 7 working days.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 2fr;gap:40px;" class="about-grid">
      <div class="fade-up">
        <div class="card" style="padding:28px;">
          <h3 style="font-size:16px;color:var(--gold);margin-bottom:16px;">Grievance Officer</h3>
          <p style="font-size:14px;color:var(--white-dim);line-height:1.8;margin-bottom:12px;"><strong style="color:var(--white);">[Your Name]</strong><br>Founder, SPFMC</p>
          <p style="font-size:13px;color:var(--white-dim);">Email: admin@spfmc.in</p>
          <p style="font-size:13px;color:var(--white-dim);">Phone: +91 XXXXX XXXXX</p>
          <p style="font-size:13px;color:var(--white-dim);margin-top:8px;">Response time: within 7 working days</p>
        </div>
        <div class="card" style="padding:28px;margin-top:20px;">
          <h3 style="font-size:15px;margin-bottom:12px;">Resolution Process</h3>
          <?php foreach(['Submit your complaint below','We acknowledge within 24 hrs','Investigation within 3 days','Resolution within 7 working days'] as $i=>$s): ?>
          <div style="display:flex;gap:12px;margin-bottom:12px;">
            <div style="width:24px;height:24px;border-radius:50%;background:rgba(201,168,76,0.15);border:1px solid rgba(201,168,76,0.3);display:flex;align-items:center;justify-content:center;font-size:11px;color:var(--gold);flex-shrink:0;"><?= $i+1 ?></div>
            <p style="font-size:13px;color:var(--white-dim);padding-top:3px;"><?= $s ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="card fade-up fade-up-d2">
        <?php if($sent): ?>
        <div style="text-align:center;padding:40px 0;">
          <div style="width:60px;height:60px;border-radius:50%;background:rgba(45,158,107,0.15);border:1px solid var(--success);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>
          </div>
          <h3 style="margin-bottom:8px;">Complaint Submitted</h3>
          <p style="color:var(--white-dim);font-size:14px;">We will respond within 7 working days. Your reference number will be sent to your email.</p>
        </div>
        <?php else: ?>
        <h3 style="font-size:18px;margin-bottom:24px;">Submit a Complaint</h3>
        <form method="POST">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Mobile *</label><input type="tel" name="mobile" class="form-control" required></div>
          </div>
          <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Client ID (if any)</label><input type="text" name="client_id" class="form-control" placeholder="e.g. RP001"></div>
          <div class="form-group">
            <label class="form-label">Complaint Type *</label>
            <select name="type" class="form-control" required>
              <option value="">Select...</option>
              <option>Payout not received</option>
              <option>Incorrect payout amount</option>
              <option>KYC / document issue</option>
              <option>Agreement dispute</option>
              <option>Refund / maturity issue</option>
              <option>Other</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label">Describe Your Complaint *</label><textarea name="complaint" class="form-control" rows="5" required placeholder="Please provide full details including dates, amounts, and any reference numbers..."></textarea></div>
          <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:15px;">Submit Complaint</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php include '../includes/footer.php'; ?>
