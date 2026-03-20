<?php
$pageTitle = 'How It Works — S P Fund Management & Consultancy';
include '../includes/header.php';
$steps = [
  ['🪪','Register & Complete KYC',
   'Create your account with your name, mobile, email, and PAN number. Upload your Aadhaar (front & back), PAN card, a selfie, and your bank passbook. Our team verifies your documents within 24 working hours and confirms via WhatsApp.',
   ['Valid Aadhaar card (front & back)','PAN card copy','Bank passbook or cancelled cheque','Recent passport-size photo']],
  ['📊','Choose Your Investment Plan',
   'Select the plan that suits your amount — Standard (₹1L–₹24.99L) for 12–15% p.a. or Premium (₹25L+) for 15–20% p.a. Choose your tenure from 6 to 36 months. Our calculator shows your exact monthly return before you commit.',
   ['Standard Plan: 12–15% p.a.','Premium Plan: 15–20% p.a.','Tenure: 6 to 36 months','Full return preview before signing']],
  ['📝','Sign Your Agreement',
   'Before any money moves, you receive a personalised investment agreement drafted by our CA — Mr. Siddharth Pawar\'s firm. This legal document covers your principal, return rate, payout schedule, tenure, and exit terms. Read it, ask questions, and sign only when 100% satisfied.',
   ['CA-drafted legal document','Your name & PAN on agreement','Exact return rate locked in writing','Exit terms clearly defined upfront']],
  ['🏦','Transfer Your Investment',
   'Send your investment amount via NEFT or IMPS to our registered business account. Upload your payment receipt or UTR number in your dashboard. Your account is activated within 24 hours and your payout schedule begins from the next calendar month.',
   ['NEFT or IMPS bank transfer','Upload UTR / payment receipt','Account activated within 24 hrs','Payout schedule confirmed in writing']],
  ['📈','Earn Monthly Returns',
   'Your interest is credited directly to your bank account every month on the agreed date. You receive a WhatsApp and SMS notification with every single payout. Log in to your dashboard any time to check your portfolio, view payment history, and download statements.',
   ['Direct bank credit every month','WhatsApp + SMS payout alerts','Live dashboard portfolio view','Downloadable monthly statements']],
  ['🔄','Maturity & Renewal Options',
   'At the end of your tenure, your principal is returned in full along with the final month\'s interest. You can choose to renew your investment, upgrade to Premium, or withdraw completely. All maturity transactions are confirmed in writing.',
   ['Principal returned in full','Final interest credited','Option to renew or exit freely','Written maturity confirmation']],
];
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:72px;">
      <div class="section-tag">The process</div>
      <h1 class="section-title">How It Works —<br><span class="text-gold">Step by Step</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">From registration to your first monthly return — every step is clear, documented, and fully guided by Mr. Siddharth Pawar personally.</p>
    </div>

    <?php foreach($steps as $i => $s): $n = $i+1; ?>
    <div class="fade-up" style="display:grid;grid-template-columns:80px 1fr;gap:0;padding:48px 0;border-bottom:1px solid rgba(201,168,76,0.08);<?= $n===count($steps)?'border-bottom:none;':'' ?>">
      <div style="display:flex;flex-direction:column;align-items:center;gap:12px;padding-top:4px;">
        <div style="font-size:11px;font-weight:700;color:var(--gold);letter-spacing:0.1em;">0<?= $n ?></div>
        <div style="width:56px;height:56px;border-radius:14px;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.25);display:flex;align-items:center;justify-content:center;font-size:26px;"><?= $s[0] ?></div>
        <?php if($n < count($steps)): ?>
        <div style="width:1px;height:60px;background:linear-gradient(to bottom,rgba(201,168,76,0.3),transparent);margin-top:4px;"></div>
        <?php endif; ?>
      </div>
      <div style="padding-left:32px;">
        <h2 style="font-size:22px;font-weight:800;margin-bottom:14px;"><?= $s[1] ?></h2>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:24px;"><?= $s[2] ?></p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <?php foreach($s[3] as $item): ?>
          <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:var(--white-dim);background:rgba(201,168,76,0.04);border:1px solid rgba(201,168,76,0.1);border-radius:8px;padding:10px 14px;">
            <span style="color:var(--gold);font-weight:700;flex-shrink:0;">✓</span><?= $item ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ROI Calculator -->
<section class="section" style="background:var(--navy-mid);">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:48px;">
      <div class="section-tag">Returns calculator</div>
      <h2 class="section-title">Calculate Your Returns</h2>
      <div class="gold-line center"></div>
    </div>
    <div class="calc-wrap fade-up fade-up-d1">
      <div class="calc-grid">
        <div>
          <div class="form-group">
            <div class="calc-label">Enter investment amount (₹)</div>
            <input type="number" id="calcAmtManual" class="calc-manual-input" value="500000" min="100000" step="10000" oninput="syncSlider(this.value)">
            <div style="margin-top:12px;">
              <input type="range" id="calcAmt" min="100000" max="10000000" step="50000" value="500000" oninput="syncManual(this.value)">
              <div style="display:flex;justify-content:space-between;margin-top:6px;">
                <span style="font-size:11px;color:var(--white-faint);">₹1 Lakh</span>
                <span id="calcRateBadge" style="font-size:11px;color:var(--gold);font-weight:600;">Standard slab</span>
                <span style="font-size:11px;color:var(--white-faint);">₹1 Crore</span>
              </div>
            </div>
          </div>
          <div class="form-group" style="margin-top:24px;">
            <div class="calc-label">Select return rate</div>
            <div class="rate-selector" id="rateSelector">
              <button class="rate-btn" data-rate="12" onclick="setRate(this)">12%</button>
              <button class="rate-btn active" data-rate="13.5" onclick="setRate(this)">13.5%</button>
              <button class="rate-btn" data-rate="15" onclick="setRate(this)">15%</button>
              <button class="rate-btn" data-rate="17.5" onclick="setRate(this)">17.5%</button>
              <button class="rate-btn" data-rate="20" onclick="setRate(this)">20%</button>
            </div>
          </div>
          <div class="form-group" style="margin-top:24px;">
            <div class="calc-label">Tenure</div>
            <div class="calc-value" id="calcTenVal">12 months</div>
            <input type="range" id="calcTen" min="6" max="36" step="6" value="12" oninput="calcROI()">
          </div>
        </div>
        <div class="calc-results">
          <div class="calc-result-item"><span class="calc-result-label">Amount</span><span class="calc-result-val" id="calcAmtDisplay">₹5,00,000</span></div>
          <div class="calc-result-item"><span class="calc-result-label">Return rate (p.a.)</span><span class="calc-result-val" id="calcRate">13.5%</span></div>
          <div class="calc-result-item"><span class="calc-result-label">Monthly interest</span><span class="calc-result-val" id="calcMonthly">₹5,625</span></div>
          <div class="calc-result-item"><span class="calc-result-label">Total interest</span><span class="calc-result-val" id="calcTotal">₹67,500</span></div>
          <div class="calc-result-item" style="background:rgba(201,168,76,0.1);border-color:rgba(201,168,76,0.35);">
            <span class="calc-result-label" style="font-weight:700;color:var(--white);">Maturity value</span>
            <span class="calc-result-val big" id="calcMaturity">₹5,67,500</span>
          </div>
          <a href="<?= $base ?>/public/register.php" class="btn btn-gold" style="justify-content:center;margin-top:8px;">Start Investing</a>
          <p class="calc-disclaimer">Returns are indicative. Actual rate as per signed agreement.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-section fade-up">
      <h2>Ready to <span class="text-gold">Get Started?</span></h2>
      <p>The whole process takes less than 48 hours from registration to your first active investment.</p>
      <div class="cta-btns">
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold btn-lg">Begin Registration</a>
        <a href="<?= $base ?>/public/contact.php" class="btn btn-outline btn-lg">Have Questions?</a>
      </div>
    </div>
  </div>
</section>
<script>
let currentRate = 13.5;
function fmtINR(n){return '₹'+Math.round(n).toLocaleString('en-IN');}
function setRate(btn){document.querySelectorAll('.rate-btn').forEach(b=>b.classList.remove('active'));btn.classList.add('active');currentRate=parseFloat(btn.dataset.rate);calcROI();}
function syncSlider(val){document.getElementById('calcAmt').value=Math.min(val,10000000);calcROI();}
function syncManual(val){document.getElementById('calcAmtManual').value=val;calcROI();}
function calcROI(){
  const amt=Math.max(100000,parseInt(document.getElementById('calcAmtManual').value)||500000);
  const ten=parseInt(document.getElementById('calcTen').value);
  const monthly=amt*currentRate/100/12;
  const total=monthly*ten;
  document.getElementById('calcAmtDisplay').textContent=fmtINR(amt);
  document.getElementById('calcTenVal').textContent=ten+' months';
  document.getElementById('calcRate').textContent=currentRate+'% p.a.';
  document.getElementById('calcMonthly').textContent=fmtINR(monthly);
  document.getElementById('calcTotal').textContent=fmtINR(total);
  document.getElementById('calcMaturity').textContent=fmtINR(amt+total);
  document.getElementById('calcRateBadge').textContent=amt>=2500000?'Premium slab (15–20%)':'Standard slab (12–15%)';
}
calcROI();
</script>
<?php include '../includes/footer.php'; ?>
