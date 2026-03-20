<?php
$pageTitle = 'FAQ — S P Fund Management & Consultancy';
include '../includes/header.php';
$faqs = [
  ['Safety & Security', [
    ['Is my investment safe? What is the legal protection?', 'Every investment is backed by a signed investment agreement drafted by our Chartered Accountant. This document legally records your principal, return rate, tenure, payout schedule, and exit terms. It is your legal protection and ours. All KYC documents are collected and verified before any investment is activated.'],
    ['Is SPFMC registered?', 'S P Fund Management & Consultancy is a registered proprietorship based in Pune, Maharashtra. Our investment agreements are drafted by a qualified CA. We operate transparently with full documentation for every client.'],
    ['How is SPFMC different from a chit fund or Ponzi scheme?', 'Unlike chit funds or unregistered schemes, every client receives a signed legal agreement before money is transferred. Full KYC is mandatory. Payouts go directly to your bank account on a fixed schedule. We do not promise unrealistic 30–40% returns because we cannot sustainably deliver them — and we never will.'],
  ]],
  ['Returns & Payouts', [
    ['How and when is my monthly return credited?', 'Interest is calculated on your principal and credited directly to your registered bank account every month on a fixed date agreed at the time of your investment. You receive a WhatsApp and SMS notification every time a payout is processed.'],
    ['What return rate will I get?', 'Standard Plan (₹1L–₹24.99L): 12–15% per annum. Premium Plan (₹25L+): 15–20% per annum. The exact rate is fixed in your investment agreement and does not change during your tenure.'],
    ['Is there TDS deducted on returns?', 'Interest income from private investments may be subject to income tax as per your individual tax slab. We recommend consulting your CA for tax planning. We do not deduct TDS at source — you are responsible for reporting returns in your ITR.'],
  ]],
  ['Investment Process', [
    ['What is the minimum investment?', 'Minimum investment is ₹1,00,000 (One Lakh Rupees) for the Standard Plan. The Premium Plan requires a minimum of ₹25,00,000 (Twenty-Five Lakhs).'],
    ['What documents are needed?', 'You need: Aadhaar card (front & back), PAN card, a recent passport-size photo, and your bank passbook or cancelled cheque showing your account details.'],
    ['Can I invest more than once?', 'Yes, you can have multiple investments running simultaneously. Each investment gets its own agreement, its own payout schedule, and its own record in your dashboard.'],
  ]],
  ['Exit & Maturity', [
    ['Can I withdraw my investment early?', 'Early exit terms are clearly defined in your agreement. There is typically a minimum lock-in period (usually 3–6 months). After lock-in, early withdrawal is possible with a nominal exit adjustment fee, as detailed in your agreement. Everything is discussed upfront before signing.'],
    ['What happens at maturity?', 'At the end of your tenure, your full principal is returned via NEFT/IMPS along with the final month\'s interest. You can choose to renew, upgrade to a higher plan, or fully exit. All maturity transactions are confirmed in writing.'],
  ]],
];
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container" style="max-width:860px;">
    <div class="text-center fade-up" style="margin-bottom:72px;">
      <div class="section-tag">Frequently asked questions</div>
      <h1 class="section-title">Honest Answers to<br><span class="text-gold">Your Questions</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">No vague answers, no deflections. If you have a question not listed here, contact us directly.</p>
    </div>

    <?php foreach($faqs as $cat): ?>
    <div style="margin-bottom:48px;" class="fade-up">
      <h2 style="font-size:18px;color:var(--gold);margin-bottom:20px;letter-spacing:0.03em;"><?= $cat[0] ?></h2>
      <div class="faq-list">
        <?php foreach($cat[1] as $faq): ?>
        <div class="faq-item">
          <button class="faq-q">
            <?= $faq[0] ?>
            <span class="faq-icon">+</span>
          </button>
          <div class="faq-a"><?= $faq[1] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="cta-section fade-up" style="margin-top:60px;">
      <h2 style="font-size:28px;">Still Have Questions?</h2>
      <p>Chat with us directly — most questions are answered within minutes.</p>
      <div class="cta-btns">
        <a href="<?= $base ?>/public/contact.php" class="btn btn-gold">Contact Us</a>
        <a href="https://wa.me/91XXXXXXXXXX" class="btn btn-outline">WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>
<?php include '../includes/footer.php'; ?>
