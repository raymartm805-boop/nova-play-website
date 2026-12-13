'use strict';
(() => {
  const search = document.querySelector('#search');
  const category = document.querySelector('#category');
  const cards = [...document.querySelectorAll('.game-card')];
  const empty = document.querySelector('#empty');
  const menu = document.querySelector('.menu');
  const nav = document.querySelector('.topbar nav');
  const modal = document.querySelector('#modal');
  const modalPanel = modal?.querySelector('.modal-panel');
  let lastFocused = null;

  function filterCards() {
    const query = (search?.value || '').toLowerCase().trim();
    const selected = category?.value || 'All';
    let visible = 0;
    cards.forEach(card => {
      const matches = (card.dataset.title || '').includes(query) &&
        (selected === 'All' || card.dataset.category === selected);
      card.hidden = !matches;
      if (matches) visible += 1;
    });
    if (empty) empty.hidden = visible !== 0;
  }
  search?.addEventListener('input', filterCards);
  category?.addEventListener('change', filterCards);

  function closeMenu() {
    document.body.classList.remove('nav-open');
    menu?.setAttribute('aria-expanded', 'false');
    menu?.setAttribute('aria-label', 'Open menu');
  }
  menu?.addEventListener('click', () => {
    const isOpen = document.body.classList.toggle('nav-open');
    menu.setAttribute('aria-expanded', String(isOpen));
    menu.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
  });
  nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
  window.addEventListener('resize', () => {
    if (window.innerWidth > 800) closeMenu();
  });

  function closeModal() {
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    document.body.classList.remove('modal-open');
    lastFocused?.focus();
  }
  document.querySelectorAll('.info-btn').forEach(button => {
    button.addEventListener('click', () => {
      const title = document.querySelector('#modal-title');
      const copy = document.querySelector('#modal-copy');
      if (!modal || !title || !copy) return;
      lastFocused = button;
      title.textContent = button.dataset.title || 'Game information';
      copy.textContent = button.dataset.description || '';
      modal.hidden = false;
      document.body.classList.add('modal-open');
      modal.querySelector('.modal-close')?.focus();
    });
  });
  modal?.querySelector('.modal-close')?.addEventListener('click', closeModal);
  modal?.addEventListener('click', event => {
    if (event.target === modal) closeModal();
  });
  modalPanel?.addEventListener('keydown', event => {
    if (event.key !== 'Tab') return;
    const focusable = [...modalPanel.querySelectorAll('button,[href],input,select,textarea,[tabindex]:not([tabindex="-1"])')]
      .filter(element => !element.disabled && element.offsetParent !== null);
    if (!focusable.length) return;
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      closeModal();
      closeMenu();
    }
  });
})();