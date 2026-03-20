<?php
$pageTitle = 'Contact Us — S P Fund Management & Consultancy';
$sent = false; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
  $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
  $mobile  = htmlspecialchars(trim($_POST['mobile'] ?? ''));
  $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
  $message = htmlspecialchars(trim($_POST['message'] ?? ''));
  if ($name && $email && $mobile && $message) {
    // TODO: Send email via PHPMailer
    // TODO: Save to DB enquiries table
    $sent = true;
  } else { $error = 'Please fill in all required fields.'; }
}

include '../includes/header.php';
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:72px;">
      <div class="section-tag">Get in touch</div>
      <h1 class="section-title">We're Here to<br><span class="text-gold">Answer Your Questions</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">No pressure, no sales pitch. Just honest answers about how your money can work harder.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 2fr;gap:60px;" class="about-grid">
      <div class="fade-up">
        <h3 style="font-size:20px;margin-bottom:24px;">Contact Details</h3>
        <?php
        $contacts = [
          ['WhatsApp / Call', '+91 97665 90367', 'M3 5a2 2 0 011-1.732l10-5.773a2 2 0 012 0l10 5.773A2 2 0 0137 5v14a2 2 0 01-1 1.732l-10 5.773a2 2 0 01-2 0L3 20.732A2 2 0 012 19V5z'],
          ['Email', 'info@spfmc.in', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
          ['Office', 'Pune, Maharashtra', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
          ['Hours', 'Mon–Sat, 10am – 6pm', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
        foreach($contacts as $c): ?>
        <div style="display:flex;gap:16px;margin-bottom:28px;align-items:flex-start;">
          <div style="width:44px;height:44px;border-radius:10px;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.8"><path d="<?= $c[2] ?>"/></svg>
          </div>
          <div>
            <div style="font-size:12px;color:var(--gold);font-weight:500;letter-spacing:0.05em;margin-bottom:2px;"><?= $c[0] ?></div>
            <div style="font-size:15px;color:var(--white);"><?= $c[1] ?></div>
          </div>
        </div>
        <?php endforeach; ?>

        <div style="margin-top:40px;padding:24px;background:rgba(201,168,76,0.05);border:1px solid rgba(201,168,76,0.2);border-radius:var(--radius);">
          <p style="font-size:13px;color:var(--gold);font-weight:500;margin-bottom:8px;">Prefer WhatsApp?</p>
          <p style="font-size:13px;color:var(--white-dim);line-height:1.7;margin-bottom:16px;">Most investors prefer a quick WhatsApp chat first. Message us anytime.</p>
          <a href="https://wa.me/91XXXXXXXXXX?text=Hi, I am interested in investing with SPFMC." class="btn btn-gold" style="width:100%;justify-content:center;">
            Chat on WhatsApp
          </a>
        </div>
      </div>

      <div class="fade-up fade-up-d2">
        <div class="card">
          <?php if($sent): ?>
          <div style="text-align:center;padding:40px 0;">
            <div style="width:64px;height:64px;border-radius:50%;background:rgba(45,158,107,0.15);border:1px solid var(--success);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 style="margin-bottom:10px;">Message Received!</h3>
            <p style="color:var(--white-dim);font-size:15px;">We'll get back to you within 24 hours. You can also WhatsApp us for a faster response.</p>
          </div>
          <?php else: ?>
          <h3 style="font-size:20px;margin-bottom:28px;">Send Us a Message</h3>
          <?php if($error): ?>
          <div style="background:rgba(192,57,43,0.1);border:1px solid var(--danger);border-radius:var(--radius);padding:14px 18px;margin-bottom:20px;font-size:14px;color:#e74c3c;"><?= $error ?></div>
          <?php endif; ?>
          <form method="POST">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
              <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" placeholder="Your name" required value="<?= htmlspecialchars($_POST['name']??'') ?>"></div>
              <div class="form-group"><label class="form-label">Mobile *</label><input type="tel" name="mobile" class="form-control" placeholder="+91 XXXXX XXXXX" required value="<?= htmlspecialchars($_POST['mobile']??'') ?>"></div>
            </div>
            <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" placeholder="your@email.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>"></div>
            <div class="form-group">
              <label class="form-label">Subject</label>
              <select name="subject" class="form-control">
                <option value="General Enquiry">General Enquiry</option>
                <option value="Investment Query">Investment Query</option>
                <option value="Standard Plan">Standard Plan (₹1L–₹25L)</option>
                <option value="Premium Plan">Premium Plan (₹25L+)</option>
                <option value="Account Support">Account Support</option>
              </select>
            </div>
            <div class="form-group"><label class="form-label">Message *</label><textarea name="message" class="form-control" rows="5" placeholder="Tell us about your investment goals or questions..." required><?= htmlspecialchars($_POST['message']??'') ?></textarea></div>
            <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;font-size:16px;padding:16px;">
              Send Message
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include '../includes/footer.php'; ?>
