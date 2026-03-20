<?php
$pageTitle = 'Terms & Conditions — S P Fund Management & Consultancy';
include '../includes/header.php';
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container" style="max-width:860px;">
    <div class="fade-up" style="margin-bottom:56px;">
      <div class="section-tag">Legal</div>
      <h1 class="section-title">Terms &amp; <span class="text-gold">Conditions</span></h1>
      <div class="gold-line"></div>
      <p style="color:var(--white-dim);font-size:13px;margin-top:12px;">Last updated: <?= date('d F Y') ?></p>
    </div>

    <?php
    $sections = [
      ['1. About S P Fund Management & Consultancy',
       'S P Fund Management & Consultancy ("SPFMC", "we", "us", or "our") is a registered proprietorship based in Pune, Maharashtra, India. We facilitate private fixed-return investment arrangements between the proprietor and individual investors through documented investment agreements.'],
      ['2. Investment Agreement',
       'All investments with SPFMC are governed by a separate, personalised Investment Agreement drafted by our Chartered Accountant. The terms of the Investment Agreement — including the principal amount, return rate, tenure, payout schedule, and exit clauses — supersede any general statements made on this website. No investment shall be considered active until a signed Investment Agreement is in place and payment has been confirmed.'],
      ['3. Return Rates',
       'Return rates of 12–15% per annum (Standard Plan) and 15–20% per annum (Premium Plan) are offered based on the investment amount and tenure selected. These rates are indicative and subject to the specific terms of each investor\'s signed agreement. Past performance and illustrative calculator results do not guarantee future returns.'],
      ['4. KYC & Eligibility',
       'All investors must complete a mandatory Know Your Customer (KYC) process before investing. This includes submission of Aadhaar card, PAN card, a recent photograph, and bank account details. SPFMC reserves the right to reject applications where KYC documents cannot be verified. Only Indian residents above the age of 18 are eligible to invest.'],
      ['5. Payment & Activation',
       'Investments must be transferred via NEFT or IMPS to the designated business bank account. Investments are activated only after payment confirmation and agreement signing. Cash payments are not accepted.'],
      ['6. Risk Disclosure',
       'Investment in SPFMC is a private arrangement and is not regulated by SEBI, RBI, or any other government body. All investments carry inherent risk. While SPFMC endeavours to deliver agreed returns, investors should invest only what they can afford to allocate to private instruments. Past payouts do not guarantee future performance.'],
      ['7. Confidentiality',
       'All client information, including personal, financial, and document data, is treated as strictly confidential and is used solely for investment operations, KYC compliance, and communication related to your account. We do not share, sell, or disclose your information to third parties except as required by law.'],
      ['8. Grievance Redressal',
       'Any complaints or disputes must first be raised in writing via email to admin@spfmc.in or via the Grievance page on this website. We aim to resolve all grievances within 7 working days. Disputes that cannot be resolved amicably shall be subject to the jurisdiction of courts in Pune, Maharashtra.'],
      ['9. Amendments',
       'SPFMC reserves the right to update these Terms & Conditions at any time. Changes will be posted on this page with an updated date. Your continued use of the website or investment services constitutes acceptance of the revised terms.'],
      ['10. Contact',
       'For any questions about these terms, please contact us at info@spfmc.in or visit our Contact page.'],
    ];
    foreach($sections as $s): ?>
    <div class="fade-up" style="margin-bottom:40px;">
      <h2 style="font-size:18px;color:var(--gold);margin-bottom:12px;"><?= $s[0] ?></h2>
      <p style="color:var(--white-dim);font-size:15px;line-height:1.9;"><?= $s[1] ?></p>
    </div>
    <?php endforeach; ?>

    <div style="background:rgba(201,168,76,0.05);border:1px solid rgba(201,168,76,0.2);border-radius:var(--radius);padding:24px;margin-top:40px;" class="fade-up">
      <p style="font-size:13px;color:var(--white-dim);line-height:1.8;">By registering on this website or entering into an Investment Agreement with SPFMC, you confirm that you have read, understood, and agreed to these Terms & Conditions. If you have any questions, please <a href="<?= $base ?>/public/contact.php">contact us</a> before proceeding.</p>
    </div>
  </div>
</section>
<?php include '../includes/footer.php'; ?>
