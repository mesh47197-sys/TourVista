document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.menu-toggle');
  const menu = document.querySelector('.nav-menu');
  if (toggle && menu) {
    toggle.addEventListener('click', () => {
      const open = menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.textContent = open ? '✕' : '☰';
    });
  }

  // Filter the destination cards on the Destinations page.
  const filter = document.querySelector('[data-card-filter]');
  if (filter) {
    const cards = [...document.querySelectorAll('.filter-card')];
    const empty = document.querySelector('.empty-state');
    filter.addEventListener('input', () => {
      const query = filter.value.trim().toLowerCase();
      let visible = 0;
      cards.forEach(card => {
        const match = card.textContent.toLowerCase().includes(query);
        card.hidden = !match;
        if (match) visible++;
      });
      if (empty) empty.hidden = visible !== 0;
    });
  }

  // Pre-fill booking fields when a visitor clicks a destination/package link.
  const params = new URLSearchParams(window.location.search);
  const destination = document.querySelector('#destination');
  const packageField = document.querySelector('#package');
  if (destination && params.has('destination')) destination.value = params.get('destination');
  if (packageField && params.has('package')) packageField.value = params.get('package');

  const date = document.querySelector('#travel-date');
  if (date) {
    const today = new Date();
    const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    date.min = localToday;
  }
});
