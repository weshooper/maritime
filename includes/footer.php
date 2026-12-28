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
</body>

</html>
