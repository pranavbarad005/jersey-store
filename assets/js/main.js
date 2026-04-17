/* JerseyStore — Premium UI Script */

/* ── PAGE LOADER ─────────────────────────────────────────── */
window.addEventListener('load', () => {
  const loader = document.getElementById('pageLoader');
  if (loader) setTimeout(() => loader.classList.add('hidden'), 300);
});

/* ── NAVBAR SCROLL ───────────────────────────────────────── */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 50);
  const btn = document.getElementById('backToTop');
  if (btn) btn.classList.toggle('show', window.scrollY > 500);
}, { passive: true });

/* ── MOBILE NAV ──────────────────────────────────────────── */
function toggleMobileNav() {
  const nav = document.getElementById('mobileNav');
  const ham = document.getElementById('hamburger');
  if (!nav || !ham) return;
  
  const isOpen = nav.classList.toggle('open');
  ham.classList.toggle('open', isOpen);
  document.body.style.overflow = isOpen ? 'hidden' : '';
  
  // Stagger links
  if (isOpen) {
    const links = nav.querySelectorAll('a, .mobile-nav-footer > *');
    links.forEach((link, i) => {
      link.style.opacity = '0';
      link.style.transform = 'translateX(20px)';
      link.style.transition = 'none';
      setTimeout(() => {
        link.style.transition = 'all 0.5s cubic-bezier(0.23, 1, 0.32, 1)';
        link.style.opacity = '1';
        link.style.transform = 'translateX(0)';
      }, 100 + (i * 50));
    });
  }
}

function closeMobileNav() {
  const nav = document.getElementById('mobileNav');
  const ham = document.getElementById('hamburger');
  if (nav) nav.classList.remove('open');
  if (ham) ham.classList.remove('open');
  document.body.style.overflow = '';
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeMobileNav();
});

document.addEventListener('click', e => {
  const nav = document.getElementById('mobileNav');
  const ham = document.getElementById('hamburger');
  if (nav && nav.classList.contains('open') && !nav.contains(e.target) && ham && !ham.contains(e.target)) {
    closeMobileNav();
  }
});

/* ── ADMIN SIDEBAR MOBILE ────────────────────────────────── */
function toggleAdminSidebar() {
  const sidebar = document.querySelector('.admin-sidebar');
  const overlay = document.getElementById('adminOverlay');
  if (sidebar) sidebar.classList.toggle('open');
  if (overlay) overlay.classList.toggle('show');
}

// Inject overlay for admin pages
document.addEventListener('DOMContentLoaded', () => {
  if (document.querySelector('.admin-layout')) {
    const overlay = document.createElement('div');
    overlay.className = 'admin-sidebar-overlay';
    overlay.id = 'adminOverlay';
    overlay.addEventListener('click', toggleAdminSidebar);
    document.body.appendChild(overlay);
  }
});

/* ── SCROLL REVEAL ───────────────────────────────────────── */
const revealObs = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('in'), i * 60);
      revealObs.unobserve(entry.target);
    }
  });
}, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

/* ── STAGGER GRID CHILDREN ───────────────────────────────── */
function staggerGrid(parentSel, childSel, delay = 60) {
  document.querySelectorAll(parentSel).forEach(parent => {
    parent.querySelectorAll(childSel).forEach((child, i) => {
      child.style.transitionDelay = `${i * delay}ms`;
      child.classList.add('reveal');
      revealObs.observe(child);
    });
  });
}
document.addEventListener('DOMContentLoaded', () => {
  staggerGrid('.cat-grid',     '.cat-card',    70);
  staggerGrid('.product-grid', '.product-card', 55);
  staggerGrid('.why-grid',     '.why-card',    80);
  staggerGrid('.stats-grid',   '.stat-card',   80);
});

/* ── TOAST ───────────────────────────────────────────────── */
function showToast(msg = 'Added to cart!') {
  const toast = document.getElementById('toast');
  const msgEl = document.getElementById('toastMsg');
  if (!toast) return;
  if (msgEl) msgEl.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toast._t);
  toast._t = setTimeout(() => toast.classList.remove('show'), 2800);
}

/* ── ADD TO CART (AJAX) ──────────────────────────────────── */
document.addEventListener('submit', e => {
  const form = e.target;
  if (!form.classList.contains('ajax-cart-form')) return;
  e.preventDefault();

  const fd = new FormData(form);
  fetch('cart.php', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: fd
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('Item added to your bag!');
      // Update cart badge
      const badge = document.querySelector('.cart-badge');
      if (badge) {
        badge.textContent = data.count;
        badge.style.display = 'flex';
      } else {
        const cartBtn = document.querySelector('.cart-btn');
        if (cartBtn && data.count > 0) {
          const newBadge = document.createElement('span');
          newBadge.className = 'cart-badge';
          newBadge.textContent = data.count;
          cartBtn.appendChild(newBadge);
        }
      }
    }
  })
  .catch(() => {
    // Fallback: submit normally
    form.submit();
  });
});

/* ── ACTIVE NAV LINK ─────────────────────────────────────── */
(function () {
  const fullPath = window.location.pathname + window.location.search;

  document.querySelectorAll('.nav-links a').forEach(a => {
    const href = a.getAttribute('href') || '';

    // Normalize both sides: strip leading /jerseystore if present
    const normalize = str => str.replace(/^\/jerseystore/, '') || '/';
    const normHref = normalize(href);
    const normCurr = normalize(fullPath);

    // Exact match
    if (normHref === normCurr) {
      a.classList.add('active');
      return;
    }

    // Homepage special case: href="/" or href="/jerseystore/" on index
    const isHome = normHref === '/' && (normCurr === '/' || normCurr === '/index.php');
    if (isHome) {
      a.classList.add('active');
    }
  });
})();

/* ── SMOOTH SCROLL ───────────────────────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
  });
});
