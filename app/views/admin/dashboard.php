<?php
include __DIR__ . '/../layout/admin_header.php';

$roleId = (int)($_SESSION['role_id'] ?? 0);

// ---- Helpers ----
function statusBadge(string $status): string {
    $map = [
        'pending'   => ['badge-warning', 'Chờ xác nhận'],
        'confirmed' => ['badge-info',    'Đã xác nhận'],
        'preparing' => ['badge-info',    'Đang chuẩn bị'],
        'shipping'  => ['badge-info',    'Đang giao'],
        'completed' => ['badge-success', 'Hoàn thành'],
        'cancelled' => ['badge-danger',  'Đã huỷ'],
    ];
    [$cls, $label] = $map[$status] ?? ['badge-secondary', ucfirst($status)];
    return '<span class="badge ' . $cls . '"><span class="badge-dot"></span>' . $label . '</span>';
}

function fmtMoney(float $v): string {
    if ($v >= 1_000_000) return number_format($v / 1_000_000, 1) . 'M';
    if ($v >= 1_000)     return number_format($v / 1_000, 0) . 'K';
    return number_format($v);
}

// ---- JSON for charts ----
$chartRevLabels  = json_encode(array_column($revenueChartData, 'month'));
$chartRevValues  = json_encode(array_column($revenueChartData, 'revenue'));
$chartCntValues  = json_encode(array_column($revenueChartData, 'completed'));
$chartStatus     = json_encode(array_values($orderStatusData));

if ($roleId === 3) {
    $chartCatLabels = json_encode(array_column($topCategories ?? [], 'name'));
    $chartCatValues = json_encode(array_column($topCategories ?? [], 'sales'));
    $chartUserLabels = json_encode(array_column($weeklyNewUsers ?? [], 'week'));
    $chartUserValues = json_encode(array_column($weeklyNewUsers ?? [], 'count'));
}
?>

<style>
/* ---- Stat card color variants ---- */
.stat-icon.green  { background: #f0fdf4; color: #16a34a; }
.stat-icon.amber  { background: #fffbeb; color: #d97706; }
.stat-icon.blue   { background: #eff6ff; color: #2563eb; }
.stat-icon.red    { background: #fef2f2; color: #dc2626; }
.stat-icon.violet { background: #f5f3ff; color: #7c3aed; }
.stat-icon.slate  { background: #f8fafc; color: #475569; }

/* ---- Recent orders table action ---- */
.order-link { font-weight: 600; color: var(--primary); text-decoration: none; font-size: 12.5px; }
.order-link:hover { text-decoration: underline; }

/* ---- Best seller bar ---- */
.bsell-row { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--border-muted); }
.bsell-row:last-child { border-bottom: none; }
.bsell-rank { width: 20px; height: 20px; border-radius: 50%; background: var(--bg-page); border: 1px solid var(--border-soft); font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; color: var(--text-muted); flex-shrink: 0; }
.bsell-rank.top { background: var(--primary-light); border-color: rgba(0,144,74,.2); color: var(--primary); }
.bsell-name { flex: 1; font-size: 12.5px; font-weight: 500; color: var(--text-secondary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.bsell-val  { font-size: 12px; font-weight: 700; color: var(--text-primary); flex-shrink: 0; }
.bsell-bar-wrap { width: 60px; height: 4px; background: var(--border-soft); border-radius: 2px; flex-shrink: 0; }
.bsell-bar  { height: 4px; background: var(--primary); border-radius: 2px; }
</style>

<?php if ($roleId === 3): /* ========== OWNER BUSINESS DASHBOARD ========== */ ?>

<?php
$revTrend    = $stats['revTrend'];
$trendUp     = $revTrend >= 0;
?>

<!-- KPI Stats -->
<div class="admin-stats-grid" style="grid-template-columns: repeat(4,1fr);">

  <!-- Doanh thu tháng -->
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Doanh thu tháng</span>
      <div class="stat-icon green">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= fmtMoney((float)$stats['monthlyRevenue']) ?><span style="font-size:14px;font-weight:500;color:var(--text-muted);margin-left:3px;">đ</span></div>
    <div class="stat-trend <?= $trendUp ? 'up' : 'down' ?>">
      <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><?= $trendUp ? '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>' : '<polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>' ?></svg>
      <?= ($trendUp ? '+' : '') . $revTrend ?>%
      <span class="stat-trend-desc">so với tháng trước</span>
    </div>
  </div>

  <!-- Đơn hàng hôm nay -->
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Đơn hàng hôm nay</span>
      <div class="stat-icon amber">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= number_format($stats['todayOrders']) ?></div>
    <div class="stat-trend" style="color:var(--text-muted);">
      <span class="stat-trend-desc">đơn hàng được đặt hôm nay</span>
    </div>
  </div>

  <!-- Sản phẩm đang bán -->
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Sản phẩm đang bán</span>
      <div class="stat-icon blue">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= number_format($totalProducts ?? 0) ?></div>
    <div class="stat-trend" style="color:var(--text-muted);">
      <span class="stat-trend-desc">sản phẩm đang kinh doanh</span>
    </div>
  </div>

  <!-- Cảnh báo tồn kho -->
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Cảnh báo kho</span>
      <div class="stat-icon red">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      </div>
    </div>
    <div class="stat-value" style="<?= $stats['near_expiry_count'] > 0 ? 'color:var(--danger)' : '' ?>"><?= number_format($stats['near_expiry_count']) ?></div>
    <div class="stat-trend" style="color:var(--text-muted);">
      <span class="stat-trend-desc">lô hàng sắp/đã hết hạn</span>
    </div>
  </div>
</div>

<!-- Charts row -->
<div class="charts-row">
  <div class="chart-card">
    <div class="chart-card-title">Doanh thu 6 tháng gần nhất</div>
    <div class="chart-card-sub">Đơn vị: triệu đồng (M đ)</div>
    <div class="chart-legend">
      <span><span class="legend-dot" style="background:#00904a;"></span>Doanh thu</span>
      <span><span class="legend-dot" style="background:#94a3b8;border-radius:50%;"></span>Đơn hoàn thành</span>
    </div>
    <div style="position:relative;height:230px;">
      <canvas id="revenueChart"></canvas>
    </div>
  </div>

  <div class="chart-card">
    <div class="chart-card-title">Trạng thái đơn tháng này</div>
    <div class="chart-card-sub">Phân phối theo trạng thái</div>
    <div style="position:relative;height:200px;">
      <canvas id="statusChart"></canvas>
    </div>
    <div class="chart-legend" style="justify-content:center;margin-top:14px;">
      <span><span class="legend-dot" style="background:#16a34a;"></span>Hoàn thành</span>
      <span><span class="legend-dot" style="background:#3b82f6;"></span>Xử lý</span>
      <span><span class="legend-dot" style="background:#d97706;"></span>Chờ</span>
      <span><span class="legend-dot" style="background:#dc2626;"></span>Huỷ</span>
    </div>
  </div>
</div>

<div class="charts-row2">
  <!-- Top danh mục -->
  <div class="chart-card">
    <div class="chart-card-title">Top danh mục bán chạy</div>
    <div class="chart-card-sub">Theo tổng doanh số</div>
    <div style="position:relative;height:200px;">
      <canvas id="catChart"></canvas>
    </div>
  </div>

  <!-- Bestsellers -->
  <div class="chart-card">
    <div class="chart-card-title">Sản phẩm bán chạy nhất</div>
    <div class="chart-card-sub">Theo lượt mua tháng này</div>
    <?php
    $maxSales = max(array_column($bestSellers ?? [], 'total_sold') + [1]);
    foreach (($bestSellers ?? []) as $i => $p): ?>
      <div class="bsell-row">
        <div class="bsell-rank <?= $i < 3 ? 'top' : '' ?>"><?= $i + 1 ?></div>
        <div class="bsell-name"><?= htmlspecialchars($p['product_name']) ?></div>
        <div class="bsell-bar-wrap">
          <div class="bsell-bar" style="width:<?= round(($p['total_sold'] / $maxSales) * 100) ?>%"></div>
        </div>
        <div class="bsell-val"><?= number_format($p['total_sold']) ?></div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($bestSellers)): ?>
      <div class="table-empty"><div class="table-empty-text">Chưa có dữ liệu bán hàng</div></div>
    <?php endif; ?>
  </div>
</div>

<!-- Recent orders -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <div class="admin-card-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      </div>
      Đơn hàng gần đây
    </div>
    <a href="<?= BASE_URL ?>admin/order" class="btn-admin btn-admin-secondary btn-admin-sm">Xem tất cả →</a>
  </div>
  <div class="admin-card-body p-0">
    <?php include __DIR__ . '/partials/recent_orders_table.php'; ?>
  </div>
</div>

<?php elseif ($roleId === 1): /* ========== ADMIN SYSTEM DASHBOARD ========== */ ?>

<!-- System Stats -->
<div class="admin-stats-grid" style="grid-template-columns: repeat(4,1fr);">
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Tổng tài khoản</span>
      <div class="stat-icon violet">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= number_format($totalUsers ?? 0) ?></div>
    <div class="stat-trend" style="color:var(--text-muted);"><span class="stat-trend-desc">tài khoản trong hệ thống</span></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Tổng sản phẩm</span>
      <div class="stat-icon green">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= number_format($totalProducts ?? 0) ?></div>
    <div class="stat-trend" style="color:var(--text-muted);"><span class="stat-trend-desc">sản phẩm trong hệ thống</span></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Email đã gửi</span>
      <div class="stat-icon blue">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= number_format($emailStats['sent'] ?? 0) ?></div>
    <div class="stat-trend <?= ($emailStats['failed'] ?? 0) > 0 ? 'down' : '' ?>" style="<?= ($emailStats['failed'] ?? 0) == 0 ? 'color:var(--text-muted)' : '' ?>">
      <?php if (($emailStats['failed'] ?? 0) > 0): ?>
        <?= $emailStats['failed'] ?> lỗi gửi thất bại
      <?php else: ?>
        <span class="stat-trend-desc">tất cả gửi thành công</span>
      <?php endif; ?>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <span class="stat-label">Cảnh báo kho</span>
      <div class="stat-icon red">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      </div>
    </div>
    <div class="stat-value" style="<?= $stats['near_expiry_count'] > 0 ? 'color:var(--danger)' : '' ?>"><?= number_format($stats['near_expiry_count']) ?></div>
    <div class="stat-trend" style="color:var(--text-muted);"><span class="stat-trend-desc">lô hàng cần chú ý</span></div>
  </div>
</div>

<div class="charts-row2">
  <!-- User distribution by role -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <div class="admin-card-title">Phân bổ tài khoản theo vai trò</div>
    </div>
    <div class="admin-card-body p-0">
      <table class="admin-table">
        <thead><tr><th>Vai trò</th><th style="text-align:right;">Số lượng</th><th style="text-align:right;">Tỷ lệ</th></tr></thead>
        <tbody>
          <?php
          $totalU = array_sum(array_column($usersByRole ?? [], 'cnt'));
          foreach ($usersByRole ?? [] as $r):
            $pct = $totalU > 0 ? round($r['cnt'] / $totalU * 100) : 0;
          ?>
          <tr>
            <td class="font-bold"><?= htmlspecialchars($r['role_name']) ?></td>
            <td style="text-align:right;" class="font-bold"><?= $r['cnt'] ?></td>
            <td style="text-align:right;">
              <div style="display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                <div style="width:60px;height:4px;background:var(--border-soft);border-radius:2px;overflow:hidden;">
                  <div style="width:<?= $pct ?>%;height:4px;background:var(--primary);border-radius:2px;"></div>
                </div>
                <span class="text-muted" style="font-size:12px;width:28px;text-align:right;"><?= $pct ?>%</span>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Server metrics -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <div class="admin-card-title">Thông số máy chủ</div>
    </div>
    <div class="admin-card-body">
      <?php foreach ($serverMetrics ?? [] as $k => $v): ?>
        <div class="metric-row">
          <span class="metric-key"><?= $k ?></span>
          <span class="metric-val"><?= htmlspecialchars($v) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div style="margin-top:16px;"></div>

<!-- Activity Logs -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <div class="admin-card-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      </div>
      Nhật ký hoạt động gần đây
    </div>
    <a href="<?= BASE_URL ?>admin/log" class="btn-admin btn-admin-secondary btn-admin-sm">Xem tất cả →</a>
  </div>
  <div class="admin-card-body p-0">
    <table class="admin-table">
      <thead><tr><th>Hành động</th><th>Người thực hiện</th><th>Bảng / Đối tượng</th><th>Mô tả</th><th>Thời gian</th></tr></thead>
      <tbody>
        <?php foreach ($recentLogs ?? [] as $log): ?>
        <tr>
          <td><span class="badge badge-secondary" style="font-family:monospace;"><?= htmlspecialchars($log['action']) ?></span></td>
          <td class="font-bold"><?= htmlspecialchars($log['full_name'] ?? $log['username'] ?? 'Hệ thống') ?></td>
          <td class="text-muted"><?= htmlspecialchars($log['table_name'] ?? '—') ?></td>
          <td class="text-muted" style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($log['description'] ?? '') ?></td>
          <td class="text-muted"><?= date('d/m H:i', strtotime($log['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($recentLogs)): ?>
        <tr><td colspan="5" class="table-empty"><div class="table-empty-text">Chưa có nhật ký nào.</div></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Email Queue -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <div class="admin-card-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      </div>
      Nhật ký Email gần đây
    </div>
    <a href="<?= BASE_URL ?>admin/emails" class="btn-admin btn-admin-secondary btn-admin-sm">Xem tất cả →</a>
  </div>
  <div class="admin-card-body p-0">
    <table class="admin-table">
      <thead><tr><th>Người nhận</th><th>Chủ đề</th><th>Loại</th><th>Trạng thái</th><th>Thời gian</th></tr></thead>
      <tbody>
        <?php foreach ($recentEmails ?? [] as $email): ?>
        <tr>
          <td class="font-mono"><?= htmlspecialchars($email['recipient_email']) ?></td>
          <td class="text-muted" style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($email['subject']) ?></td>
          <td><span class="badge badge-secondary"><?= htmlspecialchars($email['type']) ?></span></td>
          <td><?php
            $es = $email['status'];
            echo match($es) {
                'sent'   => '<span class="badge badge-success"><span class="badge-dot"></span>Đã gửi</span>',
                'failed' => '<span class="badge badge-danger"><span class="badge-dot"></span>Thất bại</span>',
                default  => '<span class="badge badge-secondary">' . $es . '</span>',
            };
          ?></td>
          <td class="text-muted"><?= date('d/m H:i', strtotime($email['sent_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($recentEmails)): ?>
        <tr><td colspan="5" class="table-empty"><div class="table-empty-text">Chưa có log email nào.</div></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php endif; /* ===== END ROLE DASHBOARDS ===== */ ?>

<!-- ======== CHARTS JS (for Owner) ======== -->
<?php if ($roleId === 3): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const grid  = 'rgba(0,0,0,0.045)';
  const muted = '#94a3b8';
  const baseOpts = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false, padding: 10, cornerRadius: 8, titleFont: { size: 12 }, bodyFont: { size: 12 } } },
  };

  /* Revenue bar + line */
  new Chart(document.getElementById('revenueChart'), {
    data: {
      labels: <?= $chartRevLabels ?>,
      datasets: [
        {
          type: 'bar',
          label: 'Doanh thu (triệu đ)',
          data: <?= $chartRevValues ?>,
          backgroundColor: 'rgba(0,144,74,0.12)',
          borderColor: '#00904a',
          borderWidth: 1.5,
          borderRadius: 5,
          yAxisID: 'y',
        },
        {
          type: 'line',
          label: 'Đơn hoàn thành',
          data: <?= $chartCntValues ?>,
          borderColor: '#94a3b8',
          backgroundColor: 'rgba(148,163,184,0.06)',
          fill: true,
          tension: 0.45,
          pointRadius: 3,
          pointBackgroundColor: '#94a3b8',
          borderWidth: 1.5,
          yAxisID: 'y2',
        }
      ]
    },
    options: {
      ...baseOpts,
      scales: {
        x:  { grid: { color: grid, drawBorder: false }, ticks: { color: muted, font: { size: 11 } } },
        y:  { grid: { color: grid, drawBorder: false }, ticks: { color: muted, font: { size: 11 }, callback: v => v + 'M' }, position: 'left' },
        y2: { display: false, position: 'right' }
      }
    }
  });

  /* Status doughnut */
  new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
      labels: ['Hoàn thành', 'Đang xử lý', 'Chờ xác nhận', 'Đã huỷ'],
      datasets: [{ data: <?= $chartStatus ?>, backgroundColor: ['#16a34a','#3b82f6','#d97706','#dc2626'], borderWidth: 2, borderColor: '#fff', hoverOffset: 4 }]
    },
    options: { ...baseOpts, cutout: '70%', plugins: { ...baseOpts.plugins, tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed } } } }
  });

  /* Categories bar */
  if (document.getElementById('catChart')) {
    new Chart(document.getElementById('catChart'), {
      type: 'bar',
      data: {
        labels: <?= $chartCatLabels ?? '[]' ?>,
        datasets: [{ label: 'Doanh số', data: <?= $chartCatValues ?? '[]' ?>, backgroundColor: 'rgba(0,144,74,0.1)', borderColor: '#00904a', borderWidth: 1.5, borderRadius: 4 }]
      },
      options: { ...baseOpts, indexAxis: 'y', scales: {
        x: { grid: { color: grid, drawBorder: false }, ticks: { color: muted, font: { size: 11 } } },
        y: { grid: { display: false }, ticks: { color: muted, font: { size: 11 } } }
      }}
    });
  }
});
</script>
<?php endif; ?>

<?php include __DIR__ . '/../layout/admin_footer.php'; ?>
