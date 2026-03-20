<?php
$pageTitle = 'About Us — S P Fund Management & Consultancy';
include '../includes/header.php';
?>

<div style="padding-top:80px;"></div>

<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:72px;">
      <div class="section-tag">Our story</div>
      <h1 class="section-title">The Person Behind<br><span class="text-gold">Your Investment</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">Built on honesty, backed by expertise, and driven by one goal — giving investors a trustworthy alternative to FDs.</p>
    </div>

    <div class="about-grid fade-up">
      <div class="about-photo-wrap">
        <div class="about-corner-tl"></div>
        <div class="about-photo-frame" style="aspect-ratio:4/5;">
          <img src="..\assets\img\spfmc-owner.jpeg" alt="Mr. Siddharth Pawar" style="width:100%;height:100%;object-fit:cover;">
          <div style="position:absolute;bottom:24px;left:24px;right:24px;background:rgba(13,27,42,0.9);backdrop-filter:blur(10px);border-radius:var(--radius);padding:18px 22px;border:1px solid rgba(201,168,76,0.25);">
            <div style="font-family: 'Open Sans', sans-serif;font-size:18px;font-weight:700;color:var(--white);">Mr. Siddharth Pawar</div>
            <div style="font-size:12px;color:var(--gold);margin-top:2px;letter-spacing:0.05em;">Founder &amp; Chairman — SPFMC</div>
          </div>
        </div>
        <div class="about-corner"></div>
      </div>

      
      <div>
        <div class="cred-pills">
          <span class="cred-pill">CA Background</span>
          <span class="cred-pill">Stock Market Experience</span>
          <span class="cred-pill">Business Entrepreneur</span>
          <span class="cred-pill">Pune-Based</span>
        </div>

        <h2 style="font-size:28px;margin-bottom:20px;">Why I Started<br><span class="text-gold">S P Fund Management</span></h2>

        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:18px;">
          With a strong foundation in finance and hands-on market experience, I identified a major gap in the industry — a lack of structured, transparent, and accountable fund management for everyday investors.
        </p>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:18px;">
          S P Fund Management was built to bridge that gap by offering legally backed, disciplined, and risk-managed investment solutions — focused not on unrealistic promises, but on consistent and reliable returns.
        </p>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:18px;">
          With a background in chartered accountancy and years navigating the stock market personally, I know exactly where risk hides — and where it doesn't. I built SPFMC to offer something the market rarely gives: predictability, documentation, and honest communication.
        </p>
        <p style="color:var(--white-dim);font-size:15px;line-height:1.9;margin-bottom:32px;">
          We don't promise 40% returns because that would be dishonest. We promise 12–20% because that is what we can deliver — consistently, on time, every single month, backed by a legal agreement.
        </p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:32px;">
          <div class="card" style="padding:20px 24px;">
            <div style="color:var(--gold);font-size:12px;font-weight:500;letter-spacing:0.06em;margin-bottom:6px;">EXPERTISE</div>
            <div style="font-size:14px;color:var(--white-dim);line-height:1.7;">CA background — compliance, documentation, and financial discipline built-in from day one.</div>
          </div>
          <div class="card" style="padding:20px 24px;">
            <div style="color:var(--gold);font-size:12px;font-weight:500;letter-spacing:0.06em;margin-bottom:6px;">MARKET KNOWLEDGE</div>
            <div style="font-size:14px;color:var(--white-dim);line-height:1.7;">Knows market risk from personal experience — so your capital is always protected first.</div>
          </div>
          <div class="card" style="padding:20px 24px;">
            <div style="color:var(--gold);font-size:12px;font-weight:500;letter-spacing:0.06em;margin-bottom:6px;">ACCOUNTABILITY</div>
            <div style="font-size:14px;color:var(--white-dim);line-height:1.7;">This is my business and my reputation. I have skin in the game — your trust matters to me personally.</div>
          </div>
          <div class="card" style="padding:20px 24px;">
            <div style="color:var(--gold);font-size:12px;font-weight:500;letter-spacing:0.06em;margin-bottom:6px;">LEGAL BACKING</div>
            <div style="font-size:14px;color:var(--white-dim);line-height:1.7;">Every agreement is drafted by our CA partner. You sign a legal document before any money moves.</div>
          </div>
        </div>

        <div class="promise-box">
          <p>"Every rupee you invest with us is backed by a signed agreement drafted by our CA, tracked in our system, and returned to you with your agreed returns — on time, every time."</p>
          <cite>— Mr. Siddharth Pawar, Founder, S P Fund Management &amp; Consultancy</cite>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section class="section" style="background:var(--navy-mid);">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:60px;">
      <div class="section-tag">What we stand for</div>
      <h2 class="section-title">Our Core <span class="text-gold">Values</span></h2>
      <div class="gold-line center"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;" class="fade-up fade-up-d1 compare-grid">
      <?php
      $values = [
        ['Honesty', 'We show you real returns, real documents, and real risk. No inflated promises, no hidden terms.'],
        ['Transparency', 'Your dashboard shows every payout, every receipt, every document — nothing is ever hidden.'],
        ['Reliability', 'Monthly payouts. Every month. On the same date. That is what we are built to deliver.'],
      ];
      foreach($values as $v): ?>
      <div class="card" style="text-align:center;padding:40px 32px;">
        <div style="width:56px;height:56px;border-radius:50%;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.25);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.8"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <h3 style="font-size:20px;margin-bottom:12px;"><?= $v[0] ?></h3>
        <p style="font-size:14px;color:var(--white-dim);line-height:1.8;"><?= $v[1] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-section fade-up">
      <h2>Ready to Trust Us<br><span class="text-gold">With Your Investment?</span></h2>
      <p>Start with a conversation. No pressure, no commitments — just honest answers.</p>
      <div class="cta-btns">
        <a href="<?= $base ?>/public/register.php" class="btn btn-gold btn-lg">Start Investing</a>
        <a href="<?= $base ?>/public/contact.php" class="btn btn-outline btn-lg">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
