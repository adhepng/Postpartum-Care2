// ============================================================
// POSTPARTUM CARE — LANDING PAGE
// Menu navigasi mobile & shadow navbar saat scroll.
// ============================================================
(function () {
  const nav = document.querySelector('.landing-nav');
  const toggle = document.getElementById('landing-menu-toggle');
  const links = document.getElementById('landing-links');

  if (nav) {
    const updateNavShadow = () => {
      nav.classList.toggle('is-scrolled', window.scrollY > 8);
    };

    updateNavShadow();
    window.addEventListener('scroll', updateNavShadow, { passive: true });
  }

  if (!nav || !toggle || !links) return;

  const setMenuState = (open) => {
    links.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
  };

  const closeMenu = () => setMenuState(false);

  toggle.addEventListener('click', (event) => {
    event.stopPropagation();
    setMenuState(!links.classList.contains('is-open'));
  });

  links.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('click', (event) => {
    if (!links.classList.contains('is-open')) return;
    if (!nav.contains(event.target)) closeMenu();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 1080) closeMenu();
  });
})();
