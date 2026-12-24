<?php /* Partial: recent orders table — shared across dashboard roles */ ?>
<table class="admin-table">
  <thead>
    <tr>
      <th>Mã đơn</th>
      <th>Khách hàng</th>
      <th style="text-align:right;">Tổng tiền</th>
      <th>Trạng thái</th>
      <th>Thời gian</th>
      <th style="width:80px; text-align:center;">Thao tác</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($recentOrders ?? [] as $order): ?>
    <tr>
      <td>
        <a href="<?= BASE_URL ?>admin/order/detail?id=<?= $order['order_id'] ?>" class="order-link">#<?= $order['order_id'] ?></a>
      </td>
      <td class="font-bold"><?= htmlspecialchars($order['customer_name'] ?? 'Khách #' . $order['user_id']) ?></td>
      <td style="text-align:right;" class="font-bold"><?= number_format($order['total_amount']) ?> đ</td>
      <td><?= statusBadge($order['status']) ?></td>
      <td class="text-muted"><?= date('d/m H:i', strtotime($order['order_date'])) ?></td>
      <td style="text-align:center;">
        <a href="<?= BASE_URL ?>admin/order/detail?id=<?= $order['order_id'] ?>" class="row-action-btn" title="Xem chi tiết">
          <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </a>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($recentOrders)): ?>
    <tr>
      <td colspan="6">
        <div class="table-empty">
          <svg class="table-empty-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          <div class="table-empty-text">Chưa có đơn hàng nào</div>
          <div class="table-empty-sub">Đơn hàng sẽ xuất hiện ở đây khi có giao dịch mới</div>
        </div>
      </td>
    </tr>
    <?php endif; ?>
  </tbody>
</table>
