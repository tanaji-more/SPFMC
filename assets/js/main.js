// Navbar scroll effect
const navbar = document.querySelector('.navbar');
window.addEventListener('scroll', () => {
  navbar?.classList.toggle('scrolled', window.scrollY > 40);
});

// Mobile menu
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
hamburger?.addEventListener('click', () => {
  mobileMenu?.classList.toggle('open');
});

// Close mobile menu on link click
document.querySelectorAll('.mobile-menu a').forEach(a => {
  a.addEventListener('click', () => mobileMenu?.classList.remove('open'));
});

// Fade-up on scroll
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

// FAQ accordion
document.querySelectorAll('.faq-item').forEach(item => {
  item.querySelector('.faq-q')?.addEventListener('click', () => {
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
  });
});

// ROI Calculator
function fmtINR(n) {
  return '₹' + Math.round(n).toLocaleString('en-IN');
}
function calcROI() {
  const amt  = +(document.getElementById('calcAmt')?.value  || 500000);
  const ten  = +(document.getElementById('calcTen')?.value  || 12);
  const rate = amt >= 2500000 ? 17.5 : 13.5;
  const monthly = amt * rate / 100 / 12;
  const total   = monthly * ten;
  const maturity = amt + total;

  const el = (id, val) => { const e = document.getElementById(id); if(e) e.textContent = val; };
  el('calcAmtVal',  fmtINR(amt));
  el('calcTenVal',  ten + ' months');
  el('calcRate',    rate + '% p.a.');
  el('calcMonthly', fmtINR(monthly));
  el('calcTotal',   fmtINR(total));
  el('calcMaturity',fmtINR(maturity));
  el('calcRateBadge', amt >= 2500000 ? 'Premium slab (15–20%)' : 'Standard slab (12–15%)');

  const bar = document.getElementById('calcBar');
  if(bar) bar.style.width = Math.min(100, (total/maturity)*100*4) + '%';
}
document.getElementById('calcAmt')?.addEventListener('input', calcROI);
document.getElementById('calcTen')?.addEventListener('input', calcROI);
window.addEventListener('DOMContentLoaded', calcROI);

// Counter animation
function animateCounter(el, target, prefix='', suffix='') {
  let start = 0;
  const step = target / 60;
  const timer = setInterval(() => {
    start = Math.min(start + step, target);
    el.textContent = prefix + Math.round(start).toLocaleString('en-IN') + suffix;
    if(start >= target) clearInterval(timer);
  }, 20);
}
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if(e.isIntersecting && !e.target.dataset.counted) {
      e.target.dataset.counted = '1';
      const target = parseFloat(e.target.dataset.target);
      const prefix = e.target.dataset.prefix || '';
      const suffix = e.target.dataset.suffix || '';
      animateCounter(e.target, target, prefix, suffix);
    }
  });
}, { threshold: 0.5 });
document.querySelectorAll('[data-target]').forEach(el => counterObserver.observe(el));

// Admin hamburger
function toggleAdminMenu() {
  const m = document.getElementById('adminMobileMenu');
  if (m) m.classList.toggle('open');
}
// Close admin menu on link click
document.querySelectorAll('.admin-mobile-menu a').forEach(a => {
  a.addEventListener('click', () => {
    document.getElementById('adminMobileMenu')?.classList.remove('open');
  });
});
