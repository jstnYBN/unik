document.addEventListener('DOMContentLoaded', () => {
  const list = document.querySelector('#api-list');
  const status = document.querySelector('#api-status');
  const form = document.querySelector('#api-form');
  const admin = document.querySelector('#api-admin');
  let token = null;
  let canEdit = false;
  const say = message => { status.textContent = message; };
  async function request(options = {}) {
    const response = await fetch('api-courses.php', { credentials: 'same-origin', cache: 'no-store', ...options });
    const data = await response.json();
    if (!response.ok || !data.ok) {
      const fields = data.fields ? ' ' + Object.values(data.fields).join(' ') : '';
      throw new Error((data.error || `Ошибка HTTP ${response.status}`) + fields);
    }
    return data;
  }
  async function load() {
    say('Загрузка интенсивов…');
    try {
      const data = await request();
      token = data.csrf;
      canEdit = Boolean(data.can_edit && token);
      admin.hidden = !canEdit;
      list.replaceChildren();
      for (const row of data.items) {
        const card = document.createElement('article'); card.className = 'card';
        const tag = document.createElement('span'); tag.className = 'tag'; tag.textContent = `${row.hours} часов`;
        const title = document.createElement('h2');
        const link = document.createElement('a'); link.href = `detail.php?id=${encodeURIComponent(row.id)}`; link.textContent = row.title;
        title.append(link);
        const description = document.createElement('p'); description.textContent = row.content.length > 170 ? row.content.slice(0, 170) + '…' : row.content;
        card.append(tag, title, description);
        if (canEdit) {
          const button = document.createElement('button'); button.className = 'danger'; button.textContent = 'Удалить';
          button.addEventListener('click', async () => {
            if (!confirm(`Удалить «${row.title}»?`)) return;
            button.disabled = true; say('Удаление…');
            try {
              await request({ method: 'POST', body: new URLSearchParams({action:'delete', id:String(row.id), csrf:token}) });
              await load(); say('Интенсив удалён.');
            } catch (error) { say(error.message); button.disabled = false; }
          });
          card.append(button);
        }
        list.append(card);
      }
      say(data.items.length ? `Загружено: ${data.items.length}` : 'Список пуст.');
    } catch (error) { list.replaceChildren(); admin.hidden = true; say(`Ошибка загрузки: ${error.message}`); }
  }
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (!canEdit) return;
    const button = form.querySelector('button'); button.disabled = true; say('Добавление…');
    const body = new URLSearchParams(new FormData(form)); body.set('action','create'); body.set('csrf',token);
    try { await request({method:'POST',body}); form.reset(); await load(); say('Интенсив добавлен.'); }
    catch (error) { say(`Ошибка: ${error.message}`); }
    finally { button.disabled = false; }
  });
  load();
});
