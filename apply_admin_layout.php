<?php
$headerFile = __DIR__ . '/app/views/layout/admin_header.php';
$footerFile = __DIR__ . '/app/views/layout/admin_footer.php';

$headerContent = <<<'EOD'
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Quản trị — Nhà thuốc 1985' ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/premium.css">
  <?php if (isset($extraCss)): foreach ($extraCss as $css): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
  <?php endforeach; endif; ?>
  <script>
    window.csrfToken = '<?= $_SESSION['csrf_token'] ?? '' ?>';
  </script>
</head>
<body style="background: #f3f4f6;">

<header style="background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: relative; z-index: 100;">
  <div class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0;">
    <!-- Logo -->
    <a href="<?= BASE_URL ?><?= $_SESSION['role_id'] == 2 ? 'doctor/dashboard' : 'admin/dashboard' ?>" class="logo" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
      <div style="width: 45px; height: 45px; background: var(--green); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem;">
        1985
      </div>
      <div>
        <span style="font-size: 1.1rem; font-weight: 800; color: var(--green); display: block; line-height: 1.2;">Hệ thống Quản trị</span>
        <span style="font-size: 0.8rem; color: #64748b;">Dành cho nội bộ</span>
      </div>
    </a>

    <!-- Header Right -->
    <div style="display: flex; align-items: center; gap: 20px;">
      <div class="header-account" style="position: relative; cursor: pointer; display: flex; align-items: center; gap: 10px;">
        <div style="width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">👤</div>
        <div>
          <div style="font-size: 0.75rem; color: #64748b;">Xin chào</div>
          <div style="font-weight: bold; font-size: 0.9rem; color: #334155;"><?= htmlspecialchars(explode(' ', $_SESSION['user']['name'] ?? '')[0]) ?></div>
        </div>
        <div class="dropdown-menu" style="position: absolute; top: 100%; right: 0; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; min-width: 180px; display: none; padding: 8px 0; margin-top: 10px;">
            <a href="<?= BASE_URL ?>account" style="display: block; padding: 10px 15px; color: #334155; text-decoration: none; font-size: 0.9rem;">Cài đặt tài khoản</a>
            <div style="height: 1px; background: #e2e8f0; margin: 5px 0;"></div>
            <a href="<?= BASE_URL ?>auth/logout" style="display: block; padding: 10px 15px; color: var(--red); text-decoration: none; font-size: 0.9rem;">Đăng xuất</a>
        </div>
      </div>
    </div>
  </div>

  <!-- ADMIN BAR -->
  <div style="background: #1e293b; color: #f8fafc; padding: 8px 0; border-top: 3px solid var(--green);">
    <div class="container" style="display: flex; gap: 15px; align-items: center; flex-wrap: nowrap; overflow-x: auto;">
        <span style="font-weight: bold; color: var(--green); font-size: 0.8rem; text-transform: uppercase; margin-right: 10px;">MENU:</span>
        
        <?php if ($_SESSION['role_id'] == 2): // Dược sĩ chuyên môn ?>
            <a href="<?= BASE_URL ?>doctor/prescriptions" class="admin-link">🩺 Duyệt đơn thuốc</a>
            <a href="<?= BASE_URL ?>doctor/dashboard" class="admin-link">💬 Tư vấn khách hàng</a>
            <a href="<?= BASE_URL ?>admin/order" class="admin-link">🧾 Đơn hàng</a>
            <a href="<?= BASE_URL ?>admin/inventory" class="admin-link">📦 Kho thuốc</a>
        <?php endif; ?>
        
        <?php if ($_SESSION['role_id'] == 3): // Chủ cửa hàng (Kinh doanh) ?>
            <a href="<?= BASE_URL ?>admin/dashboard" class="admin-link">📊 Thống kê</a>
            <a href="<?= BASE_URL ?>admin/product" class="admin-link">💰 Sản phẩm</a>
            <a href="<?= BASE_URL ?>admin/inventory" class="admin-link">🚚 Nhập kho</a>
            <a href="<?= BASE_URL ?>admin/order" class="admin-link">🧾 Đơn hàng</a>
            <a href="<?= BASE_URL ?>admin/users" class="admin-link">👥 Nhân sự</a>
            <a href="<?= BASE_URL ?>admin/chatbot" class="admin-link">🧠 Bot AI</a>
            <a href="<?= BASE_URL ?>admin/log" class="admin-link">🛡️ Hoạt động</a>
        <?php endif; ?>

        <?php if ($_SESSION['role_id'] == 1): // Admin (Kỹ thuật) ?>
            <a href="<?= BASE_URL ?>admin/general/categories" class="admin-link">📂 Danh mục</a>
            <a href="<?= BASE_URL ?>admin/emails" class="admin-link">📜 Mail Logs</a>
            <a href="<?= BASE_URL ?>admin/log" class="admin-link">🛡️ System Logs</a>
            <a href="<?= BASE_URL ?>admin/settings" class="admin-link">⚙️ Cấu hình</a>
            <a href="<?= BASE_URL ?>admin/users" class="admin-link">🔐 Phân quyền</a>
        <?php endif; ?>
    </div>
  </div>
  <style>
    .admin-link {
        text-decoration: none; color: #cbd5e1; font-size: 0.85rem; font-weight: 600;
        white-space: nowrap; transition: all 0.2s; padding: 6px 12px; border-radius: 6px;
    }
    .admin-link:hover { color: #fff; background: rgba(255,255,255,0.1); }
    .header-account:hover .dropdown-menu { display: block; }
    .dropdown-menu a:hover { background: #f1f5f9; }
  </style>
</header>
<main id="pageMain" style="padding-top: 25px; min-height: 70vh;">
EOD;

$footerContent = <<<'EOD'
</main>
<footer style="background: #fff; padding: 25px 0; text-align: center; border-top: 1px solid #e2e8f0; margin-top: 50px; color: #64748b; font-size: 0.85rem;">
    <div class="container">
        <strong>&copy; <?= date('Y') ?> Hệ thống Quản trị - Nhà thuốc 1985.</strong><br>
        <span style="color: #94a3b8; font-size: 0.8rem;">Vận hành bảo mật. Mọi hoạt động đều được ghi nhận.</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (!empty($_SESSION['success_message'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Thành công',
                text: '<?= addslashes(htmlspecialchars($_SESSION['success_message'])) ?>',
                timer: 2500,
                showConfirmButton: false
            });
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_message'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Có lỗi xảy ra',
                text: '<?= addslashes(htmlspecialchars($_SESSION['error_message'])) ?>',
                confirmButtonText: 'Đóng'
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
EOD;

file_put_contents($headerFile, $headerContent);
file_put_contents($footerFile, $footerContent);

function replaceInDir($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            replaceInDir($path);
        } elseif (is_file($path) && pathinfo($path, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($path);
            $modified = false;
            if (strpos($content, "'/../layout/header.php'") !== false) {
                $content = str_replace("'/../layout/header.php'", "'/../layout/admin_header.php'", $content);
                $modified = true;
            }
            if (strpos($content, "'/../../layout/header.php'") !== false) {
                $content = str_replace("'/../../layout/header.php'", "'/../../layout/admin_header.php'", $content);
                $modified = true;
            }
            if (strpos($content, "'/../layout/footer.php'") !== false) {
                $content = str_replace("'/../layout/footer.php'", "'/../layout/admin_footer.php'", $content);
                $modified = true;
            }
            if (strpos($content, "'/../../layout/footer.php'") !== false) {
                $content = str_replace("'/../../layout/footer.php'", "'/../../layout/admin_footer.php'", $content);
                $modified = true;
            }
            if ($modified) {
                file_put_contents($path, $content);
                echo "Updated $path\n";
            }
        }
    }
}

replaceInDir(__DIR__ . '/app/views/admin');
replaceInDir(__DIR__ . '/app/views/doctor');

echo "Admin headers and footers applied successfully.";
?>
