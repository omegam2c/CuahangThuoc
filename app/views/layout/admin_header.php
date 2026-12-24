<?php
// =====================================================
// Admin Header — Premium SaaS Style
// Lucide Icons · White Sidebar · Glass Topbar
// =====================================================
$_roleId   = (int)($_SESSION['role_id'] ?? 0);
$_userName = $_SESSION['full_name'] ?? $_SESSION['user']['name'] ?? 'Người dùng';
$_initial  = mb_strtoupper(mb_substr($_userName, 0, 1, 'UTF-8'), 'UTF-8');

$_roleMeta = match($_roleId) {
    1 => ['label' => 'Quản trị viên', 'class' => 'avatar-admin',  'badge' => 'badge-role-admin'],
    2 => ['label' => 'Dược sĩ',       'class' => 'avatar-pharma', 'badge' => 'badge-role-pharma'],
    3 => ['label' => 'Chủ cửa hàng',  'class' => 'avatar-owner',  'badge' => 'badge-role-owner'],
    default => ['label' => 'Nội bộ',  'class' => 'avatar-user',   'badge' => 'badge-secondary'],
};

$_homeUrl = BASE_URL . ($_roleId == 2 ? 'doctor/dashboard' : 'admin/dashboard');

$_currentPath = $_SERVER['REQUEST_URI'] ?? '';
function _isActive(string $keyword): string {
    global $_currentPath;
    return str_contains($_currentPath, $keyword) ? 'active' : '';
}

// CSRF field cho các form inline
$csrf_field = '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token'] ?? '') . '">';

// === Menu theo role ===
$_nav = [];
if ($_roleId === 1) { // Admin kỹ thuật — tập trung hệ thống, không quản lý danh mục hàng hóa
    $_nav = [
        'Hệ thống' => [
            ['url' => 'admin/dashboard', 'icon' => 'layout-dashboard', 'label' => 'Tổng quan'],
            ['url' => 'admin/users',     'icon' => 'users',            'label' => 'Tài khoản'],
            ['url' => 'admin/log',       'icon' => 'shield-check',     'label' => 'Nhật ký HT'],
            ['url' => 'admin/emails',    'icon' => 'mail',             'label' => 'Email Logs'],
            ['url' => 'admin/settings',  'icon' => 'settings',         'label' => 'Cài đặt'],
        ],
    ];
} elseif ($_roleId === 2) { // Dược sĩ
    $_nav = [
        'Chuyên môn' => [
            ['url' => 'doctor/dashboard',     'icon' => 'layout-dashboard', 'label' => 'Tổng quan'],
            ['url' => 'doctor/prescriptions', 'icon' => 'file-text',        'label' => 'Duyệt đơn thuốc'],
        ],
        'Quản lý' => [
            ['url' => 'admin/order',     'icon' => 'clipboard-list', 'label' => 'Đơn hàng'],
            ['url' => 'admin/inventory', 'icon' => 'package',        'label' => 'Kho & Lô hàng'],
        ],
    ];
} elseif ($_roleId === 3) { // Chủ cửa hàng — quản lý toàn bộ nghiệp vụ kinh doanh
    $_nav = [
        'Kinh doanh' => [
            ['url' => 'admin/dashboard', 'icon' => 'layout-dashboard', 'label' => 'Tổng quan'],
            ['url' => 'admin/order',     'icon' => 'clipboard-list',   'label' => 'Đơn hàng'],
        ],
        'Sản phẩm & Kho' => [
            ['url' => 'admin/product',            'icon' => 'pill',     'label' => 'Sản phẩm'],
            ['url' => 'admin/general/categories', 'icon' => 'folder',   'label' => 'Danh mục'],
            ['url' => 'admin/inventory',          'icon' => 'package',  'label' => 'Kho hàng'],
        ],
        'Danh mục hàng' => [
            ['url' => 'admin/general/manufacturers', 'icon' => 'building-2',    'label' => 'Nhà sản xuất'],
            ['url' => 'admin/general/suppliers',     'icon' => 'truck',          'label' => 'Nhà cung cấp'],
            ['url' => 'admin/general/interactions',  'icon' => 'flask-conical',  'label' => 'Tương tác thuốc'],
        ],
        'Quản lý' => [
            ['url' => 'admin/users', 'icon' => 'users', 'label' => 'Người dùng'],
        ],
    ];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Quản trị — Nhà thuốc 1985') ?></title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/variables.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/admin.css">

  <?php if (isset($extraCss)): foreach ($extraCss as $css): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
  <?php endforeach; endif; ?>

  <!-- CSRF for AJAX -->
  <script>window.csrfToken = '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>';</script>
</head>
<body class="admin-body">

<!-- Mobile sidebar overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="admin-shell">

  <!-- ======== SIDEBAR ======== -->
  <aside class="admin-sidebar" id="adminSidebar">

    <!-- Brand -->
    <a href="<?= $_homeUrl ?>" class="sidebar-brand">
      <div class="sidebar-logo">1985</div>
      <div class="sidebar-brand-text">
        <span class="sidebar-brand-name">Nhà thuốc 1985</span>
        <span class="sidebar-brand-sub">Hệ thống nội bộ</span>
      </div>
    </a>

    <!-- Workspace Switcher -->
    <div class="sidebar-workspace">
      <div class="sidebar-ws-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
          <polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
      </div>
      <span class="sidebar-ws-name">25 Tựu Liệt Thanh Trì</span>
      <svg class="sidebar-ws-chevron" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="6 9 12 15 18 9"/>
      </svg>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav" id="sidebarNav">
      <?php foreach ($_nav as $groupName => $items): ?>
        <div class="sidebar-nav-group">
          <span class="sidebar-nav-label"><?= $groupName ?></span>
          <?php foreach ($items as $item): ?>
            <a href="<?= BASE_URL ?><?= $item['url'] ?>"
               class="sidebar-nav-item <?= _isActive($item['url']) ?>">
              <span class="nav-icon">
                <?= _lucide($item['icon']) ?>
              </span>
              <span class="nav-label"><?= $item['label'] ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>

      <!-- Tài khoản — luôn hiển thị -->
      <div class="sidebar-nav-group">
        <span class="sidebar-nav-label">Tài khoản</span>
        <a href="<?= BASE_URL ?>account" class="sidebar-nav-item <?= _isActive('/account') ?>">
          <span class="nav-icon"><?= _lucide('user') ?></span>
          <span class="nav-label">Thông tin của tôi</span>
        </a>
      </div>
    </nav>

    <!-- User Profile Card -->
    <div class="sidebar-footer">
      <div class="sidebar-user-card" id="sidebarUserCard">
        <div class="sidebar-avatar <?= $_roleMeta['class'] ?>"><?= $_initial ?></div>
        <div class="sidebar-user-info">
          <div class="sidebar-user-name"><?= htmlspecialchars($_userName) ?></div>
          <div class="sidebar-user-role"><?= $_roleMeta['label'] ?></div>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>
        </svg>

        <!-- Popup menu -->
        <div class="sidebar-user-menu">
          <a href="<?= BASE_URL ?>account">
            <?= _lucide('user', 14) ?>
            Thông tin cá nhân
          </a>
          <div class="menu-divider"></div>
          <a href="<?= BASE_URL ?>auth/logout" class="danger">
            <?= _lucide('log-out', 14) ?>
            Đăng xuất
          </a>
        </div>
      </div>
    </div>

  </aside><!-- /sidebar -->

  <!-- ======== MAIN ======== -->
  <div class="admin-main">

    <!-- Topbar -->
    <header class="admin-topbar">
      <button class="topbar-toggle" id="sidebarToggle" aria-label="Menu">
        <?= _lucide('menu', 16) ?>
      </button>

      <div class="topbar-title"><?= htmlspecialchars($pageTitle ?? '') ?></div>

      <div class="topbar-actions">
        <a href="<?= BASE_URL ?>account" class="topbar-icon-btn" title="Tài khoản">
          <?= _lucide('user', 15) ?>
        </a>
        <a href="<?= BASE_URL ?>auth/logout" class="topbar-icon-btn" title="Đăng xuất" style="color:var(--danger);">
          <?= _lucide('log-out', 15) ?>
        </a>
      </div>
    </header>

    <!-- Content -->
    <div class="admin-content animate-fade-up">

<?php
/**
 * Render a Lucide icon as inline SVG (via unpkg CDN tag resolved by JS)
 * For server-side, we use a tiny inline SVG path lookup for common icons.
 * Client-side: lucide.createIcons() picks up data-lucide attributes.
 */
function _lucide(string $name, int $size = 16): string {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" data-lucide="' . $name . '" class="lucide lucide-' . $name . '"></svg>';
}
?>