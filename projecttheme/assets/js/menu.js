document.addEventListener('DOMContentLoaded', () => {
  const navigation = document.querySelector('#site-navigation');
  const toggle = navigation?.querySelector('.menu-toggle');
  const menu = navigation?.querySelector('.main-menu-container');
  const homeHeader = navigation?.closest('.header-home');

  if (!navigation || !toggle || !menu) {
    return;
  }

  const openLabel = toggle.getAttribute('aria-label');
  const closeLabel = toggle.dataset.closeLabel;

  const setMenuOpen = (isOpen) => {
    navigation.classList.toggle('is-open', isOpen);
    homeHeader?.classList.toggle('menu-open', isOpen);
    toggle.setAttribute('aria-expanded', String(isOpen));
    toggle.setAttribute('aria-label', isOpen ? closeLabel : openLabel);
  };

  const closeMenu = () => {
    setMenuOpen(false);
  };

  toggle.addEventListener('click', () => {
    setMenuOpen(!navigation.classList.contains('is-open'));
  });

  menu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeMenu();
      toggle.focus();
    }
  });

  window.addEventListener('resize', () => {
    if (window.matchMedia('(min-width: 768px)').matches) {
      closeMenu();
    }
  });
});
