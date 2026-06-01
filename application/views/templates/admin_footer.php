</div><!-- /main-content -->
</div><!-- /layout-sidebar -->

<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
  // Mobile sidebar toggle
  document.addEventListener('DOMContentLoaded', function(){
    const toggle  = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (window.innerWidth <= 992 && toggle) {
      toggle.style.display = 'block';
    }

    window.addEventListener('resize', () => {
      if (toggle) toggle.style.display = window.innerWidth <= 992 ? 'block' : 'none';
    });

    if (toggle) {
      toggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
      });
    }
    if (overlay) {
      overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.style.display = 'none';
      });
    }
  });
</script>
</body>
</html>