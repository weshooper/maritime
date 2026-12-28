  <div id="footer">
    <p>All photographs used on this web site are copyright &copy; www.MaritimeLowestoft.co.uk</p>
  </div>

<script>
document.querySelectorAll('#menu a').forEach(a => {
  const path = location.pathname;
  if (a.pathname === path || (path === '/' && (a.pathname === '/index.html' || a.getAttribute('href') === '/'))) {
    a.setAttribute('aria-current', 'page');
  }
});
</script>

<dialog id="lightbox">
  <button type="button" aria-label="Close">&times;</button>
  <img alt="">
  <p></p>
</dialog>

<script>
const dialog = document.getElementById('lightbox');
const img = dialog.querySelector('img');
const caption = dialog.querySelector('p');
const closeBtn = dialog.querySelector('button');

document.addEventListener('click', e => {
  const a = e.target.closest('a[rel="lightbox"]');
  if (!a) return;
  e.preventDefault();
  img.src = a.href;
  img.alt = a.title || '';
  caption.textContent = a.title || '';
  dialog.showModal();
});

closeBtn.addEventListener('click', () => dialog.close());
dialog.addEventListener('click', e => {
  if (e.target === dialog) dialog.close();
});
</script>
</body>

</html>
