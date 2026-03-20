<?php
$pageTitle = 'Investment Plans — S P Fund Management & Consultancy';
include '../includes/header.php';
?>

<div style="padding-top:80px;"></div>

<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:72px;">
      <div class="section-tag">Investment plans</div>
      <h1 class="section-title">Simple, Honest,<br><span class="text-gold">Fixed Returns</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">Two straightforward plans. No complex conditions, no surprise deductions. What you see is what you get — in writing.</p>
    </div>

    <div class="plans-grid fade-up fade-up-d1" style="max-width:900px;margin:0 auto 60px;">
      <div class="plan-card">
        <div class="plan-range">₹1 Lakh – ₹24.99 Lakh</div>
        <div class="plan-name">Standard Plan</div>
        <div class="plan-rate">12–15<span>% p.a.</span></div>
        <hr class="plan-divider">
        <ul class="plan-features">
          <li><div class="plan-check">✓</div> Min. ₹1,00,000 investment</li>
          <li><div class="plan-check">✓</div> Monthly interest to your bank</li>
          <li><div class="plan-check">✓</div> Tenure: 6 to 36 months</li>
          <li><div class="plan-check">✓</div> CA-drafted investment agreement</li>
          <li><div class="plan-check">✓</div> Client dashboard access</li>
          <li><div class="plan-check">✓</div> SMS + WhatsApp payout alerts</li>
          <li><div class="plan-check">✓</div> Payout statements &amp; receipts</li>
        </ul>
        <a href="<?= $base ?>/public/register.php" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:32px;">Get Started</a>
      </div>

      <div class="plan-card featured">
        <div class="plan-badge">Most Popular</div>
        <div class="plan-range">₹25 Lakh &amp; above</div>
        <div class="plan-name">Premium Plan</div>
        <div class="plan-rate">15–20<span>% p.a.</span></div>
        <hr class="plan-divider">
        <ul class="plan-features">
          <li><div class="plan-check">✓</div> Min. ₹25,00,000 investment</li>
          <li><div class="plan-check">✓</div> Higher rate — up to 20% p.a.</li>
          <li><div class="plan-check">✓</div> Flexible tenure options</li>
          <li><div class="plan-check">✓</div> Priority onboarding &amp; support</li>
          <li><div class="plan-check">✓</div> Quarterly review meetings</li>
          <li><div class="plan-check">✓</div> CA-verified annual statement</li>
          <li><div class="plan-check">✓</div> All Standard Plan features</li>
        </ul>
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:32px;">Start Premium</a>
      </div>
    </div>

    <!-- CALCULATOR -->
    <div class="section-tag text-center fade-up">Returns calculator</div>
    <h2 class="section-title text-center fade-up" style="margin-bottom:48px;">Calculate Your Returns</h2>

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
            <div class="rate-selector">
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
          <div class="calc-result-item" style="background:rgba(201,168,76,0.1);border-color:rgba(201,168,76,0.3);">
            <span class="calc-result-label" style="font-weight:500;color:var(--white);">Maturity value</span>
            <span class="calc-result-val big" id="calcMaturity">₹5,67,500</span>
          </div>
          <a href="<?= $base ?>/public/register.php" class="btn btn-gold" style="justify-content:center;margin-top:8px;">Invest Now</a>
          <p class="calc-disclaimer">Returns are indicative. Actual rate as per signed agreement.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:var(--navy-mid);">
  <div class="container">
    <div class="cta-section fade-up">
      <h2>Have Questions About <span class="text-gold">Which Plan Is Right?</span></h2>
      <p>Talk to us directly. We'll help you choose the right plan for your goals.</p>
      <div class="cta-btns">
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold btn-lg">Start Investing</a>
        <a href="<?= $base ?>/public/contact.php" class="btn btn-outline btn-lg">Speak to Us</a>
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
