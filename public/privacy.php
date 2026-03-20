<?php
$pageTitle = 'Privacy Policy — S P Fund Management & Consultancy';
include '../includes/header.php';
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container" style="max-width:860px;">
    <div class="fade-up" style="margin-bottom:56px;">
      <div class="section-tag">Legal</div>
      <h1 class="section-title">Privacy <span class="text-gold">Policy</span></h1>
      <div class="gold-line"></div>
      <p style="color:var(--white-dim);font-size:13px;margin-top:12px;">Last updated: <?= date('d F Y') ?></p>
    </div>

    <?php
    $sections = [
      ['Information We Collect',
       'We collect the following information when you register or use our services: Full name, mobile number, email address, PAN number, Aadhaar details, bank account information, city and state, investment details, and communication records. We also collect technical data such as IP address and browser information for security purposes.'],
      ['How We Use Your Information',
       'Your information is used exclusively to: verify your identity (KYC), create and manage your Investment Agreement, process and track your payouts, communicate with you via SMS, WhatsApp, and email, generate account statements and documents, and comply with any legal or regulatory obligations.'],
      ['Data Security',
       'All uploaded KYC documents are stored in encrypted, access-restricted directories on our secure server. Database passwords are hashed using BCrypt. We use HTTPS (SSL) for all data transmission. Access to client data is restricted to authorised personnel only. We conduct regular security reviews of our systems.'],
      ['Data Sharing',
       'We do not sell, rent, or trade your personal information to any third party. Your data may be shared only with our Chartered Accountant for agreement drafting and audit purposes, or if legally required by a court order or government authority.'],
      ['Document Retention',
       'KYC documents and investment records are retained for a minimum of 7 years from the date of your last transaction, as required for financial record-keeping. You may request deletion of your account data at any time, subject to legal retention requirements.'],
      ['Your Rights',
       'You have the right to access your personal data at any time through your client dashboard. You may request correction of inaccurate data by contacting us. You may request deletion of your data after your investment tenure ends and all obligations are settled.'],
      ['Cookies',
       'Our website uses only essential session cookies to maintain your login state. We do not use tracking cookies, advertising cookies, or third-party analytics that collect personal data.'],
      ['Contact for Privacy Concerns',
       'If you have any concerns about how your data is handled, please write to us at info@spfmc.in or visit our Contact page. We aim to respond to all privacy-related queries within 48 hours.'],
    ];
    foreach($sections as $s): ?>
    <div class="fade-up" style="margin-bottom:40px;">
      <h2 style="font-size:18px;color:var(--gold);margin-bottom:12px;"><?= $s[0] ?></h2>
      <p style="color:var(--white-dim);font-size:15px;line-height:1.9;"><?= $s[1] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include '../includes/footer.php'; ?>
