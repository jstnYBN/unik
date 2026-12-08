document.addEventListener('DOMContentLoaded', () => {
  const cards = [...document.querySelectorAll('[data-course-card]')];
  const count = document.querySelector('#visible-count');
  const button = document.querySelector('#toggle-descriptions');
  if (count) count.textContent = String(cards.filter(card => !card.hidden).length);
  if (!button) return;
  button.addEventListener('click', () => {
    const hide = button.dataset.hidden !== 'true';
    cards.forEach(card => { const description = card.querySelector('[data-description]'); if (description) description.hidden = hide; });
    button.dataset.hidden = String(hide);
    button.textContent = hide ? 'Показать описания' : 'Скрыть описания';
  });
});
