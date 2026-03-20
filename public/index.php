<?php
$pageTitle = 'S P Fund Management & Consultancy — Building Wealth with Wisdom';
include '../includes/header.php';
?>

<!-- ══ HERO ══════════════════════════════════════ -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>

  <!-- RIGHT SIDE MARKET ANIMATION -->
  <div class="hero-anim-wrap">
    <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg" style="overflow:visible;">
      <!-- Grid lines -->
      <line x1="60" y1="60" x2="60" y2="400" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="160" y1="60" x2="160" y2="400" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="260" y1="60" x2="260" y2="400" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="360" y1="60" x2="360" y2="400" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="460" y1="60" x2="460" y2="400" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="40" y1="100" x2="480" y2="100" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="40" y1="180" x2="480" y2="180" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="40" y1="260" x2="480" y2="260" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>
      <line x1="40" y1="340" x2="480" y2="340" stroke="rgba(201,168,76,0.08)" stroke-width="1"/>

      <!-- Bar chart at bottom -->
      <g style="transform-origin:bottom;">
        <rect x="70" y="300" width="28" height="100" rx="4" fill="rgba(201,168,76,0.15)" class="bar-anim" style="animation-delay:0.2s;transform-origin:70px 400px;"/>
        <rect x="120" y="260" width="28" height="140" rx="4" fill="rgba(201,168,76,0.2)" class="bar-anim" style="animation-delay:0.4s;transform-origin:120px 400px;"/>
        <rect x="170" y="220" width="28" height="180" rx="4" fill="rgba(201,168,76,0.25)" class="bar-anim" style="animation-delay:0.6s;transform-origin:170px 400px;"/>
        <rect x="220" y="180" width="28" height="220" rx="4" fill="rgba(201,168,76,0.3)" class="bar-anim" style="animation-delay:0.8s;transform-origin:220px 400px;"/>
        <rect x="270" y="140" width="28" height="260" rx="4" fill="rgba(201,168,76,0.4)" class="bar-anim" style="animation-delay:1.0s;transform-origin:270px 400px;"/>
        <rect x="320" y="100" width="28" height="300" rx="4" fill="rgba(201,168,76,0.5)" class="bar-anim" style="animation-delay:1.2s;transform-origin:320px 400px;"/>
        <rect x="370" y="70" width="28" height="330" rx="4" fill="rgba(201,168,76,0.65)" class="bar-anim" style="animation-delay:1.4s;transform-origin:370px 400px;"/>
        <rect x="420" y="50" width="28" height="350" rx="4" fill="var(--gold)" class="bar-anim" style="animation-delay:1.6s;transform-origin:420px 400px;"/>
      </g>

      <!-- Growth line over bars -->
      <polyline class="chart-line" points="84,300 134,260 184,220 234,175 284,135 334,98 384,68 434,48"
        fill="none" stroke="var(--gold-light)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>

      <!-- Dots on line -->
      <circle class="chart-dot" cx="84"  cy="300" r="5" fill="var(--gold)" stroke="var(--navy)" stroke-width="2"/>
      <circle class="chart-dot" cx="184" cy="220" r="5" fill="var(--gold)" stroke="var(--navy)" stroke-width="2"/>
      <circle class="chart-dot" cx="284" cy="135" r="5" fill="var(--gold)" stroke="var(--navy)" stroke-width="2"/>
      <circle class="chart-dot" cx="384" cy="68"  r="5" fill="var(--gold)" stroke="var(--navy)" stroke-width="2"/>
      <circle class="chart-dot" cx="434" cy="48"  r="7" fill="var(--gold)" stroke="var(--navy)" stroke-width="2.5"/>

      <!-- Arrow tip -->
      <polygon points="434,30 426,52 442,52" fill="var(--gold)" opacity="0" style="animation: popIn 0.4s ease forwards 3.2s;"/>

      <!-- Glow at top dot -->
      <circle cx="434" cy="48" r="18" fill="rgba(201,168,76,0.12)" class="chart-dot" style="animation-delay:3.0s;"/>
    </svg>

    <!-- Floating cards -->
    <div class="float-card" style="top:8%;left:5%;">
      <div class="float-card-label">Annual Return</div>
      <div class="float-card-val">+17.5%</div>
      <div class="ticker-row"><span class="ticker-up">▲ Premium Plan</span></div>
    </div>
    <div class="float-card" style="top:42%;right:2%;">
      <div class="float-card-label">Monthly Credit</div>
      <div class="float-card-val">₹14,583</div>
      <div class="float-card-sub">on ₹10L invested</div>
    </div>
    <div class="float-card" style="bottom:18%;left:12%;">
      <div class="float-card-label">Total Corpus</div>
      <div class="float-card-val">₹42.5L</div>
      <div class="ticker-row"><span class="ticker-up">▲ Growing</span></div>
    </div>
  </div>

  <div class="container" style="position:relative;z-index:2;width:100%;">
    <div class="hero-content">
      <div class="hero-slogan">Building Wealth with Wisdom</div>

      <div class="hero-badge">
        <div class="hero-badge-dot"></div>
        CA-Backed &nbsp;·&nbsp; Documented &nbsp;·&nbsp; Trusted
      </div>

      <h1>
        Your Money,<br>
        <span>Working Harder</span><br>
        Than Any FD
      </h1>

      <p class="hero-sub">
        Fixed returns of <strong style="color:var(--gold)">12–20% per annum</strong> — backed by a
        signed investment agreement, verified by a Chartered Accountant,
        and tracked transparently in your personal dashboard.
      </p>

      <div class="hero-actions">
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold btn-lg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
          Start Investing Today
        </a>
        <a href="<?= $base ?>/public/how-it-works.php" class="btn btn-outline btn-lg">How It Works</a>
      </div>

      <div class="hero-stats">
        <div>
          <div class="hero-stat-num" data-target="1" data-prefix="₹" data-suffix="Cr+">₹0</div>
          <div class="hero-stat-label">Target AUM Year 1</div>
        </div>
        <div>
          <div class="hero-stat-num" data-target="20" data-suffix="%">0%</div>
          <div class="hero-stat-label">Max Annual Return</div>
        </div>
        <div>
          <div class="hero-stat-num">100%</div>
          <div class="hero-stat-label">Documented &amp; Signed</div>
        </div>
        <div>
          <div class="hero-stat-num">CA</div>
          <div class="hero-stat-label">Verified Agreements</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ TRUST STRIP ════════════════════════════════ -->
<div class="trust-strip">
  <div class="container">
    <div class="trust-strip-inner">
      <div class="trust-item">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        Signed Agreement Every Investment
      </div>
      <div class="trust-sep"></div>
      <div class="trust-item">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        CA-Drafted Documents
      </div>
      <div class="trust-sep"></div>
      <div class="trust-item">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Fixed Monthly Returns
      </div>
      <div class="trust-sep"></div>
      <div class="trust-item">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        100% Transparent Tracking
      </div>
      <div class="trust-sep"></div>
      <div class="trust-item">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Pune-Based · Personal Service
      </div>
    </div>
  </div>
</div>

<!-- ══ WHY NOT 30-40% ═════════════════════════════ -->
<section class="section" style="background:var(--navy-mid);">
  <div class="container">
    <div class="about-grid">
      <div class="fade-up">
        <div class="section-tag">Why we're different</div>
        <h2 class="section-title">We Could Promise 40%.<br><span class="text-gold">We Choose Not To.</span></h2>
        <div class="gold-line"></div>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:24px;">
          Anyone can put a 40% return on a banner. The market teaches you quickly that such promises end in broken trust, delayed payouts, and lost capital.
        </p>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:32px;">
          We offer <strong style="color:var(--white)">12–20% per annum</strong> because that is what we can deliver — consistently, on time, every month, with a signed agreement backing every single rupee.
        </p>
        <div style="background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.2);border-radius:var(--radius);padding:20px 24px;">
          <p style="font-size:13px;color:var(--gold);font-weight:600;letter-spacing:0.04em;margin-bottom:6px;">Our philosophy</p>
          <p style="font-size:14px;color:var(--white-dim);line-height:1.7;font-style:italic;">"Building Wealth with Wisdom — conservative by choice, not by limitation."</p>
        </div>
      </div>
      <div class="fade-up fade-up-d2" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;align-content:start;">
        <div class="compare-card us">
          <div class="compare-name">SPFMC Standard</div>
          <div class="compare-rate">13.5<span style="font-size:18px;">%</span></div>
          <div class="compare-pa">p.a. guaranteed</div>
          <div style="font-size:12px;color:var(--gold);font-weight:600;">✓ Signed agreement</div>
        </div>
        <div class="compare-card them">
          <div class="compare-name">SBI FD</div>
          <div class="compare-rate low">6.5<span style="font-size:16px;">%</span></div>
          <div class="compare-pa" style="color:var(--white-faint);">p.a. (2024)</div>
          <div style="font-size:12px;color:var(--white-faint);">Bank regulated</div>
        </div>
        <div class="compare-card them">
          <div class="compare-name">HDFC FD</div>
          <div class="compare-rate low">7.1<span style="font-size:16px;">%</span></div>
          <div class="compare-pa" style="color:var(--white-faint);">p.a. (2024)</div>
        </div>
        <div class="compare-card us">
          <div class="compare-name">SPFMC Premium</div>
          <div class="compare-rate">17.5<span style="font-size:18px;">%</span></div>
          <div class="compare-pa">p.a. (₹25L+)</div>
          <div style="font-size:12px;color:var(--gold);font-weight:600;">✓ Priority service</div>
        </div>
        <p style="font-size:11px;color:var(--white-faint);text-align:center;grid-column:1/-1;">FD rates are indicative. Returns may vary by tenure.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══ PLANS ══════════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:60px;">
      <div class="section-tag">Investment plans</div>
      <h2 class="section-title">Simple, Transparent Plans</h2>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">Two straightforward slabs. No hidden conditions, no surprises — everything in writing.</p>
    </div>
    <div class="plans-grid fade-up fade-up-d1">
      <div class="plan-card">
        <div class="plan-range">₹1 Lakh – ₹24.99 Lakh</div>
        <div class="plan-name">Standard Plan</div>
        <div class="plan-rate">12–15<span>% p.a.</span></div>
        <hr class="plan-divider">
        <ul class="plan-features">
          <li><div class="plan-check">✓</div> Minimum investment ₹1,00,000</li>
          <li><div class="plan-check">✓</div> Monthly interest credited to bank</li>
          <li><div class="plan-check">✓</div> Tenure: 6 months to 3 years</li>
          <li><div class="plan-check">✓</div> CA-drafted investment agreement</li>
          <li><div class="plan-check">✓</div> Digital client dashboard access</li>
          <li><div class="plan-check">✓</div> SMS + WhatsApp payout alerts</li>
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
          <li><div class="plan-check">✓</div> Minimum investment ₹25,00,000</li>
          <li><div class="plan-check">✓</div> Higher return — up to 20% p.a.</li>
          <li><div class="plan-check">✓</div> Flexible tenure options</li>
          <li><div class="plan-check">✓</div> Priority onboarding &amp; support</li>
          <li><div class="plan-check">✓</div> Quarterly review meetings</li>
          <li><div class="plan-check">✓</div> CA-verified annual statement</li>
        </ul>
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:32px;">Start Premium</a>
      </div>
    </div>
  </div>
</section>

<!-- ══ ROI CALCULATOR ═════════════════════════════ -->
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
          <!-- Manual amount input -->
          <div class="form-group">
            <div class="calc-label">Enter investment amount (₹)</div>
            <input type="number" id="calcAmtManual" class="calc-manual-input" value="500000" min="100000" max="100000000" step="10000" oninput="syncSlider(this.value)" placeholder="Enter amount e.g. 500000">
            <div style="margin-top:12px;">
              <input type="range" id="calcAmt" min="100000" max="10000000" step="50000" value="500000" oninput="syncManual(this.value)">
              <div style="display:flex;justify-content:space-between;margin-top:6px;">
                <span style="font-size:11px;color:var(--white-faint);">₹1 Lakh</span>
                <span id="calcRateBadge" style="font-size:11px;color:var(--gold);font-weight:600;">Standard slab (12–15%)</span>
                <span style="font-size:11px;color:var(--white-faint);">₹1 Crore</span>
              </div>
            </div>
          </div>

          <!-- Return rate selector -->
          <div class="form-group" style="margin-top:28px;">
            <div class="calc-label">Select return rate</div>
            <div class="rate-selector" id="rateSelector">
              <button class="rate-btn" data-rate="12" onclick="setRate(this)">12% p.a.</button>
              <button class="rate-btn active" data-rate="13.5" onclick="setRate(this)">13.5% p.a.</button>
              <button class="rate-btn" data-rate="15" onclick="setRate(this)">15% p.a.</button>
              <button class="rate-btn" data-rate="17.5" onclick="setRate(this)">17.5% p.a.</button>
              <button class="rate-btn" data-rate="20" onclick="setRate(this)">20% p.a.</button>
            </div>
          </div>

          <!-- Tenure -->
          <div class="form-group" style="margin-top:28px;">
            <div class="calc-label">Investment tenure</div>
            <div class="calc-value" id="calcTenVal">12 months</div>
            <input type="range" id="calcTen" min="6" max="36" step="6" value="12" oninput="calcROI()">
            <div style="display:flex;justify-content:space-between;margin-top:6px;">
              <span style="font-size:11px;color:var(--white-faint);">6 months</span>
              <span style="font-size:11px;color:var(--white-faint);">36 months</span>
            </div>
          </div>

          <div style="margin-top:24px;background:rgba(201,168,76,0.06);border-radius:var(--radius);padding:14px 18px;">
            <div style="font-size:12px;color:var(--white-dim);margin-bottom:6px;">Return progress</div>
            <div style="height:6px;background:rgba(255,255,255,0.06);border-radius:3px;overflow:hidden;">
              <div id="calcBar" style="height:100%;background:linear-gradient(90deg,var(--gold-dim),var(--gold));border-radius:3px;width:20%;transition:width 0.5s ease;"></div>
            </div>
          </div>
        </div>

        <div class="calc-results">
          <div class="calc-result-item">
            <span class="calc-result-label">Investment amount</span>
            <span class="calc-result-val" id="calcAmtDisplay">₹5,00,000</span>
          </div>
          <div class="calc-result-item">
            <span class="calc-result-label">Return rate (p.a.)</span>
            <span class="calc-result-val" id="calcRate">13.5%</span>
          </div>
          <div class="calc-result-item">
            <span class="calc-result-label">Monthly interest</span>
            <span class="calc-result-val" id="calcMonthly">₹5,625</span>
          </div>
          <div class="calc-result-item">
            <span class="calc-result-label">Total interest earned</span>
            <span class="calc-result-val" id="calcTotal">₹67,500</span>
          </div>
          <div class="calc-result-item" style="background:rgba(201,168,76,0.1);border-color:rgba(201,168,76,0.35);">
            <span class="calc-result-label" style="font-weight:700;color:var(--white);font-size:14px;">Maturity value</span>
            <span class="calc-result-val big" id="calcMaturity">₹5,67,500</span>
          </div>
          <a href="<?= $base ?>/public/register.php" class="btn btn-gold" style="justify-content:center;margin-top:8px;">
            Invest This Amount
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <p class="calc-disclaimer">Returns shown are indicative. Actual return rate is as per your signed investment agreement. Standard plan: 12–15% p.a. Premium plan (₹25L+): 15–20% p.a.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ ABOUT OWNER ════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="about-grid">
      <div class="about-photo-wrap fade-up">
        <div class="about-corner-tl"></div>
        <div class="about-photo-frame">
          <img src="<?= $base ?>/assets/img/spfmc-owner.jpeg" alt="Mr. Siddharth Pawar" style="width:100%;height:100%;object-fit:cover;"> 
          <div style="position:absolute;bottom:28px;left:28px;right:28px;background:rgba(13,27,42,0.88);backdrop-filter:blur(10px);border-radius:var(--radius);padding:16px 20px;border:1px solid rgba(201,168,76,0.25);">
            <div style="font-size:17px;font-weight:800;color:var(--white);">Mr. Siddharth Pawar</div>
            <div style="font-size:12px;color:var(--gold);margin-top:3px;letter-spacing:0.05em;">Founder &amp; Chairman — SPFMC</div>
          </div>
        </div>
        <div class="about-corner"></div>
      </div>
      <div class="fade-up fade-up-d2">
        <div class="section-tag">The person behind your money</div>
        <h2 class="section-title">Why Trust <span class="text-gold">S P Fund Management?</span></h2>
        <div class="gold-line"></div>
        <div class="cred-pills">
          <span class="cred-pill">CA Background</span>
          <span class="cred-pill">Stock Market Practitioner</span>
          <span class="cred-pill">Business Entrepreneur</span>
          <span class="cred-pill">Founder &amp; Chairman</span>
        </div>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:16px;">
          With a foundation in chartered accountancy and years of hands-on stock market experience, Mr. Siddharth Pawar has seen firsthand how unpredictable markets can destroy savings — and how financial institutions exploit that uncertainty.
        </p>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;">
          SPFMC was built on one principle: give investors honest, realistic returns with full documentation. No drama, no excuses — just consistent payouts, every month, every time.
        </p>
        <div class="promise-box">
          <p>"Every rupee you invest is backed by a signed, CA-drafted agreement — tracked, documented, and returned to you with your agreed returns on time, every time."</p>
          <cite>— Mr. Siddharth Pawar, Founder &amp; Chairman, SPFMC</cite>
        </div>
        <a href="<?= $base ?>/public/about.php" class="btn btn-outline" style="margin-top:32px;">
          Read Full Story
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══ HOW IT WORKS ═══════════════════════════════ -->
<section class="section" style="background:var(--navy-mid);">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:80px;align-items:start;" class="about-grid">
      <div class="fade-up">
        <div class="section-tag">Process</div>
        <h2 class="section-title">Start Earning in <span class="text-gold">Simple Steps</span></h2>
        <div class="gold-line"></div>
        <p style="color:var(--white-dim);margin-bottom:32px;line-height:1.8;">From registration to your first monthly return — fully guided, fully transparent, fully documented.</p>
        <a href="<?= $base ?>/public/how-it-works.php" class="btn btn-outline">View Full Process</a>
      </div>
      <div class="steps fade-up fade-up-d2">
        <div class="step">
          <div class="step-num">01</div>
          <div class="step-icon">🪪</div>
          <div class="step-body">
            <div class="step-title">Register &amp; Complete KYC</div>
            <div class="step-desc">Submit your details, upload Aadhaar, PAN and bank proof. Verified within 24 hours.</div>
          </div>
        </div>
        <div class="step">
          <div class="step-num">02</div>
          <div class="step-icon">📝</div>
          <div class="step-body">
            <div class="step-title">Sign Your Agreement</div>
            <div class="step-desc">Receive and sign your personalised, CA-drafted investment agreement before any money moves.</div>
          </div>
        </div>
        <div class="step">
          <div class="step-num">03</div>
          <div class="step-icon">📊</div>
          <div class="step-body">
            <div class="step-title">Choose Your Plan</div>
            <div class="step-desc">Pick Standard (12–15%) or Premium (15–20%) based on your amount. See exact returns instantly.</div>
          </div>
        </div>
        <div class="step">
          <div class="step-num">04</div>
          <div class="step-icon">🏦</div>
          <div class="step-body">
            <div class="step-title">Transfer Your Investment</div>
            <div class="step-desc">Send via NEFT/IMPS. Upload your receipt. Account activated within 24 hours.</div>
          </div>
        </div>
        <div class="step">
          <div class="step-num">05</div>
          <div class="step-icon">📈</div>
          <div class="step-body">
            <div class="step-title">Earn Every Month</div>
            <div class="step-desc">Interest credited to your bank every month. Track everything in your personal dashboard.</div>
          </div>
        </div>
        <div class="step">
          <div class="step-num">06</div>
          <div class="step-icon">🔄</div>
          <div class="step-body">
            <div class="step-title">Maturity &amp; Renewal</div>
            <div class="step-desc">At maturity, principal returned in full. Renew, upgrade to Premium, or exit — your choice.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ TESTIMONIALS ═══════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:60px;">
      <div class="section-tag">Client stories</div>
      <h2 class="section-title">What Our Investors Say</h2>
      <div class="gold-line center"></div>
    </div>
    <div class="testi-grid fade-up fade-up-d1">
      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p class="testi-quote">"The signed agreement gave me confidence from day one. My returns have been credited on time every single month. Finally a real alternative to FDs."</p>
        <div class="testi-author">
          <div class="testi-avatar">R</div>
          <div><div class="testi-name">Ramesh P.</div><div class="testi-role">Retired Officer, Pune</div></div>
        </div>
      </div>
      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p class="testi-quote">"The transparency here is unlike anything I've seen. Every payout, every document — all in my dashboard. The CA-backed agreement made my family feel safe."</p>
        <div class="testi-author">
          <div class="testi-avatar">S</div>
          <div><div class="testi-name">Sunita M.</div><div class="testi-role">Business Owner, Pune</div></div>
        </div>
      </div>
      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p class="testi-quote">"My FD gave 6.5%. I moved part of my savings here and now earn over double. The process was smooth and Mr. Pawar is always reachable on WhatsApp."</p>
        <div class="testi-author">
          <div class="testi-avatar">A</div>
          <div><div class="testi-name">Anil K.</div><div class="testi-role">IT Professional, Pune</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ FAQ PREVIEW ════════════════════════════════ -->
<section class="section" style="background:var(--navy-mid);">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:72px;" class="about-grid">
      <div class="fade-up">
        <div class="section-tag">Common questions</div>
        <h2 class="section-title">Got <span class="text-gold">Questions?</span></h2>
        <div class="gold-line"></div>
        <p style="color:var(--white-dim);margin-bottom:32px;line-height:1.8;">Everything you want to know before you invest — answered honestly.</p>
        <a href="<?= $base ?>/public/faq.php" class="btn btn-outline">View All FAQs</a>
      </div>
      <div class="faq-list fade-up fade-up-d2">
        <?php
        $faqs = [
          ['Is my investment safe? What is the legal protection?','Every investment is backed by a signed, CA-drafted investment agreement that legally documents the principal, return rate, tenure, and payout schedule. This agreement is your legal protection.'],
          ['How and when is the monthly return credited?','Interest is credited directly to your registered bank account every month on a fixed date. You receive a WhatsApp and SMS notification every time a payout is processed.'],
          ['Can I withdraw my investment early?','Early exit terms are clearly defined in your agreement. Typically a short lock-in period applies after which early withdrawal is possible with a nominal exit adjustment.'],
          ['How is SPFMC different from a chit fund?','Every client gets a signed legal agreement before money moves. Full KYC is mandatory. Payouts go directly to your bank. We never promise unrealistic returns.'],
          ['What is the minimum investment amount?','The minimum investment is ₹1,00,000 (One Lakh Rupees) for the Standard Plan. Premium Plan requires a minimum of ₹25,00,000.'],
        ];
        foreach($faqs as $f): ?>
        <div class="faq-item">
          <button class="faq-q"><?= $f[0] ?><span class="faq-icon">+</span></button>
          <div class="faq-a"><?= $f[1] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ══ CTA ════════════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="cta-section fade-up">
      <div class="section-tag" style="position:relative;">Building Wealth with Wisdom</div>
      <h2>Make Your Money Work<br><span class="text-gold">Harder Than a Fixed Deposit</span></h2>
      <p>Join investors across Pune already earning 12–20% p.a. with full documentation and monthly payouts.</p>
      <div class="cta-btns">
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold btn-lg">
          Start Investing Now
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?= $base ?>/public/contact.php" class="btn btn-outline btn-lg">Talk to Us First</a>
      </div>
    </div>
  </div>
</section>

<script>
// ── CALCULATOR ─────────────────────────────
let currentRate = 13.5;

function fmtINR(n) { return '₹' + Math.round(n).toLocaleString('en-IN'); }

function setRate(btn) {
  document.querySelectorAll('.rate-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  currentRate = parseFloat(btn.dataset.rate);
  calcROI();
}

function syncSlider(val) {
  val = Math.max(100000, Math.min(100000000, parseInt(val) || 100000));
  document.getElementById('calcAmt').value = Math.min(val, 10000000);
  calcROI();
}

function syncManual(val) {
  document.getElementById('calcAmtManual').value = val;
  calcROI();
}

function calcROI() {
  const manualVal = parseInt(document.getElementById('calcAmtManual').value) || 500000;
  const amt  = Math.max(100000, manualVal);
  const ten  = parseInt(document.getElementById('calcTen').value);
  const rate = currentRate;
  const monthly  = amt * rate / 100 / 12;
  const total    = monthly * ten;
  const maturity = amt + total;

  document.getElementById('calcAmtDisplay').textContent = fmtINR(amt);
  document.getElementById('calcTenVal').textContent = ten + ' months';
  document.getElementById('calcRate').textContent = rate + '% p.a.';
  document.getElementById('calcMonthly').textContent = fmtINR(monthly);
  document.getElementById('calcTotal').textContent = fmtINR(total);
  document.getElementById('calcMaturity').textContent = fmtINR(maturity);
  document.getElementById('calcRateBadge').textContent = amt >= 2500000 ? 'Premium slab (15–20%)' : 'Standard slab (12–15%)';
  const barPct = Math.min(100, (total / maturity) * 100 * 4);
  document.getElementById('calcBar').style.width = barPct + '%';
}
calcROI();
</script>

<?php include '../includes/footer.php'; ?>
