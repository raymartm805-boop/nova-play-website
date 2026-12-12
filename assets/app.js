'use strict';
(() => {
  const search = document.querySelector('#search');
  const category = document.querySelector('#category');
  const cards = [...document.querySelectorAll('.game-card')];
  const empty = document.querySelector('#empty');
  const menu = document.querySelector('.menu');
  const nav = document.querySelector('.topbar nav');
  const modal = document.querySelector('#modal');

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

  menu?.addEventListener('click', () => {
    const isOpen = document.body.classList.toggle('nav-open');
    menu.setAttribute('aria-expanded', String(isOpen));
    menu.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
  });
  nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    document.body.classList.remove('nav-open');
    menu?.setAttribute('aria-expanded', 'false');
    menu?.setAttribute('aria-label', 'Open menu');
  }));

  function closeModal() {
    if (modal) modal.hidden = true;
  }
  document.querySelectorAll('.info-btn').forEach(button => {
    button.addEventListener('click', () => {
      const title = document.querySelector('#modal-title');
      const copy = document.querySelector('#modal-copy');
      if (!modal || !title || !copy) return;
      title.textContent = button.dataset.title || 'Game information';
      copy.textContent = button.dataset.description || '';
      modal.hidden = false;
      document.querySelector('.modal-close')?.focus();
    });
  });
  document.querySelector('.modal-close')?.addEventListener('click', closeModal);
  modal?.addEventListener('click', event => {
    if (event.target === modal) closeModal();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeModal();
  });
})();