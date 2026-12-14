'use strict';
(() => {
  const $ = (selector, root=document) => root.querySelector(selector);
  const $$ = (selector, root=document) => [...root.querySelectorAll(selector)];
  const modal = $('#info-modal');
  const title = $('#info-title');
  const copy = $('#info-copy');
  let lastFocus = null;

  function openInfo(message, heading='Nova Play information') {
    if (!modal || !title || !copy) return;
    lastFocus = document.activeElement;
    title.textContent = heading;
    copy.textContent = message || 'This section is not connected yet.';
    modal.hidden = false;
    $('.close-info', modal)?.focus();
  }
  function closeInfo() {
    if (!modal) return;
    modal.hidden = true;
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  }

  $$('[data-info]').forEach(el => el.addEventListener('click', () => {
    openInfo(el.dataset.info, el.dataset.infoTitle || 'Nova Play information');
  }));
  $('.close-info', modal || document)?.addEventListener('click', closeInfo);
  modal?.addEventListener('click', event => { if (event.target === modal) closeInfo(); });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && modal && !modal.hidden) closeInfo();
    if (event.key === 'Tab' && modal && !modal.hidden) {
      const focusable = $$('button:not([disabled]),a[href],input:not([disabled])', modal);
      if (!focusable.length) return;
      if (event.shiftKey && document.activeElement === focusable[0]) {
        event.preventDefault(); focusable[focusable.length - 1].focus();
      } else if (!event.shiftKey && document.activeElement === focusable[focusable.length - 1]) {
        event.preventDefault(); focusable[0].focus();
      }
    }
  });

  // Wallet controls are interface-only. No payment request is created.
  const amountInput = $('#custom-amount');
  const amountButtons = $$('[data-amount]');
  amountButtons.forEach(button => button.addEventListener('click', () => {
    amountButtons.forEach(item => {
      const active = item === button;
      item.classList.toggle('selected', active);
      item.setAttribute('aria-pressed', String(active));
    });
    if (amountInput) {
      amountInput.value = button.dataset.amount;
      amountInput.dispatchEvent(new Event('change', {bubbles:true}));
    }
  }));
  amountInput?.addEventListener('input', () => {
    amountButtons.forEach(button => {
      const active = button.dataset.amount === amountInput.value;
      button.classList.toggle('selected', active);
      button.setAttribute('aria-pressed', String(active));
    });
  });
  $$('.payment-methods button').forEach(button => button.addEventListener('click', () => {
    $$('.payment-methods button').forEach(item => {
      const active = item === button;
      item.classList.toggle('selected', active);
      item.setAttribute('aria-pressed', String(active));
    });
  }));

  // Catalogue search and category filters.
  const search = $('#game-search');
  const cards = $$('[data-game-title]');
  const empty = $('#no-games');
  let selectedCategory = 'All';
  function filterGames() {
    const query = (search?.value || '').toLocaleLowerCase().trim();
    let visible = 0;
    cards.forEach(card => {
      const titleText = (card.dataset.gameTitle || '').toLocaleLowerCase();
      const category = card.dataset.gameCategory || '';
      const matches = (!query || titleText.includes(query)) &&
        (selectedCategory === 'All' || category === selectedCategory);
      card.hidden = !matches;
      if (matches) visible++;
    });
    if (empty) empty.hidden = visible !== 0;
  }
  search?.addEventListener('input', filterGames);
  filterGames();
  $$('[data-filter]').forEach(button => button.addEventListener('click', () => {
    selectedCategory = button.dataset.filter || 'All';
    $$('[data-filter]').forEach(item => {
      const active = item === button;
      item.classList.toggle('active', active);
      item.setAttribute('aria-pressed', String(active));
    });
    filterGames();
  }));

  // Clickable catalogue previews. This opens details, not a provider game session.
  function showGameDetails(card) {
    if (!card) return;
    const name = card.dataset.gameName || 'Game preview';
    const category = card.dataset.gameCategory || 'Catalogue';
    const description = card.dataset.gameDescription || 'Catalogue information is not available.';
    openInfo(
      category + ' • ' + description + '\n\nThis is a catalogue preview only. The official Playtime provider is not connected, so this title cannot launch yet. No deposit or payment is required to view this information.',
      name + ' — Preview'
    );
  }
  $$('[data-game-open]').forEach(card => {
    card.addEventListener('click', () => showGameDetails(card));
    card.addEventListener('keydown', event => {
      if ((event.key === 'Enter' || event.key === ' ') && event.target === card) {
        event.preventDefault();
        showGameDetails(card);
      }
    });
  });

  // Keep the active bottom-navigation item explicit for assistive technology.
  $$('.bottom-nav a.active').forEach(link => link.setAttribute('aria-current', 'page'));
})();
