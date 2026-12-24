    </div><!-- /admin-content -->

    <!-- Footer -->
    <footer class="admin-footer">
      <span>© <?= date('Y') ?> Nhà thuốc 1985 — Hệ thống quản trị nội bộ</span>
      <span>Mọi hoạt động đều được ghi nhận &amp; bảo mật</span>
    </footer>

  </div><!-- /admin-main -->

</div><!-- /admin-shell -->

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

  /* === Init Lucide icons === */
  if (typeof lucide !== 'undefined') lucide.createIcons();

  /* === Sidebar toggle (mobile) === */
  const sidebar  = document.getElementById('adminSidebar');
  const overlay  = document.getElementById('sidebarOverlay');
  const toggle   = document.getElementById('sidebarToggle');

  function openSidebar()  { sidebar?.classList.add('open');    overlay?.classList.add('active'); }
  function closeSidebar() { sidebar?.classList.remove('open'); overlay?.classList.remove('active'); }

  toggle?.addEventListener('click', function () {
    sidebar?.classList.contains('open') ? closeSidebar() : openSidebar();
  });
  overlay?.addEventListener('click', closeSidebar);

  /* === Sidebar user menu popup === */
  const userCard = document.getElementById('sidebarUserCard');
  userCard?.addEventListener('click', function (e) {
    e.stopPropagation();
    this.classList.toggle('open');
  });
  document.addEventListener('click', () => userCard?.classList.remove('open'));

  /* === Active nav highlight === */
  const path = window.location.pathname;
  document.querySelectorAll('.sidebar-nav-item').forEach(link => {
    const href = link.getAttribute('href') || '';
    // Match if the URL path contains the link's path segment
    const seg = href.replace(/^https?:\/\/[^/]+/, '').replace(/^\/[^/]+\//, '');
    if (seg && path.includes(seg)) {
      link.classList.add('active');
    }
  });

  /* === SweetAlert2 Toast Notifications from session === */
  <?php if (!empty($_SESSION['success_message'])): ?>
    Swal.fire({
      icon: 'success',
      title: 'Thành công',
      text: '<?= addslashes($_SESSION['success_message']) ?>',
      timer: 2800,
      showConfirmButton: false,
      toast: true,
      position: 'top-end',
      timerProgressBar: true,
      customClass: { popup: 'swal-toast-custom' }
    });
    <?php unset($_SESSION['success_message']); ?>
  <?php endif; ?>

  <?php if (!empty($_SESSION['error_message'])): ?>
    Swal.fire({
      icon: 'error',
      title: 'Có lỗi xảy ra',
      text: '<?= addslashes($_SESSION['error_message']) ?>',
      confirmButtonText: 'Đóng',
      confirmButtonColor: '#dc2626'
    });
    <?php unset($_SESSION['error_message']); ?>
  <?php endif; ?>
});
</script>

<?php if (isset($extraJs)): foreach ($extraJs as $js): ?>
  <script src="<?= htmlspecialchars($js) ?>"></script>
<?php endforeach; endif; ?>
</body>
</html>