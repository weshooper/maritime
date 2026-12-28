document.querySelectorAll('#menu a').forEach(a => {
  const path = location.pathname;
  if (a.pathname === path || (path === '/' && (a.pathname === '/index.html' || a.getAttribute('href') === '/'))) {
    a.setAttribute('aria-current', 'page');
  }
});

const dialog = document.getElementById('lightbox');
const img = dialog.querySelector('img');
const caption = dialog.querySelector('p');
const closeBtn = dialog.querySelector('button');

document.addEventListener('click', e => {
  const a = e.target.closest('a[rel="lightbox"]');
  if (!a) return;
  e.preventDefault();
  img.removeAttribute('src');
  caption.textContent = '';
  const load = () => {
    img.removeEventListener('load', load);
    dialog.showModal();
  };
  img.addEventListener('load', load);
  img.alt = a.title || '';
  caption.textContent = a.title || '';
  img.src = a.href;
});

closeBtn.addEventListener('click', () => dialog.close());
dialog.addEventListener('click', e => {
  if (e.target === dialog) dialog.close();
});
