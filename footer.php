<footer>
    <p>BookingLab © <?= date('Y'); ?></p>
</footer>

</body>
</html>
<!-- existing footer html -->
<script>
(function(){
  const btn = document.getElementById('darkToggle');
  if (!btn) return;
  const isDark = localStorage.getItem('darkMode') === '1';
  if(isDark) document.body.classList.add('dark');
  btn.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    localStorage.setItem('darkMode', document.body.classList.contains('dark') ? '1' : '0');
  });
})();
</script>
</body>
</html>
