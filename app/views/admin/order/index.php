<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<?php
// Status label + badge class map
$statusBadge = [
    'pending'   => ['label' => 'Chờ xử lý',      'class' => 'badge-warning'],
    'confirmed' => ['label' => 'Đã xác nhận',     'class' => 'badge-info'],
    'preparing' => ['label' => 'Đang chuẩn bị',   'class' => 'badge-info'],
    'shipping'  => ['label' => 'Đang giao hàng',  'class' => 'badge-info'],
    'completed' => ['label' => 'Hoàn thành',       'class' => 'badge-success'],
    'cancelled' => ['label' => 'Đã hủy',           'class' => 'badge-danger'],
];
$isManager = in_array($_SESSION['role_id'] ?? 4, [1, 2]);
?>

<!-- Page Header -->
<div class="admin-page-header animate-fade-up">
    <div>
        <h1 class="admin-page-title">Quản lý đơn hàng</h1>
        <p class="admin-page-desc">Theo dõi, xử lý và cập nhật trạng thái tất cả đơn hàng</p>
    </div>
</div>

<!-- Search / Filter -->
<div class="admin-card animate-fade-up" style="margin-bottom: 20px;">
    <form action="<?= BASE_URL ?>admin/order" method="GET">
        <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
            <div class="admin-form-group" style="flex: 2; min-width: 220px; margin-bottom: 0;">
                <label class="admin-label" for="q">🔍 Tìm kiếm đơn hàng</label>
                <input type="text" id="q" name="q"
                       class="admin-input"
                       placeholder="Mã đơn, tên khách hàng, số điện thoại..."
                       value="<?= htmlspecialchars($q ?? '') ?>">
            </div>

            <div class="admin-form-group" style="flex: 1; min-width: 180px; margin-bottom: 0;">
                <label class="admin-label" for="status_filter">Trạng thái</label>
                <select id="status_filter" name="status" class="admin-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending"   <?= (isset($status) && $status === 'pending')   ? 'selected' : '' ?>>Chờ xử lý</option>
                    <option value="confirmed" <?= (isset($status) && $status === 'confirmed') ? 'selected' : '' ?>>Đã xác nhận</option>
                    <option value="preparing" <?= (isset($status) && $status === 'preparing') ? 'selected' : '' ?>>Đang chuẩn bị</option>
                    <option value="shipping"  <?= (isset($status) && $status === 'shipping')  ? 'selected' : '' ?>>Đang giao hàng</option>
                    <option value="completed" <?= (isset($status) && $status === 'completed') ? 'selected' : '' ?>>Hoàn thành</option>
                    <option value="cancelled" <?= (isset($status) && $status === 'cancelled') ? 'selected' : '' ?>>Đã hủy</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px; padding-bottom: 1px;">
                <button type="submit" class="btn-admin btn-admin-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="vertical-align:middle;margin-right:5px;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Tìm kiếm
                </button>
                <a href="<?= BASE_URL ?>admin/order" class="btn-admin btn-admin-secondary">Đặt lại</a>
            </div>
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="admin-card animate-fade-up">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Mã ĐH</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thanh toán</th>
                    <th style="text-align: right; width: 220px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <?php
                        $sInfo   = $statusBadge[$o['status']] ?? ['label' => $o['status'], 'class' => 'badge-warning'];
                        $isCancelled  = $o['status'] === 'cancelled';
                        $isCompleted  = $o['status'] === 'completed';
                        $canCancel    = $isManager && !$isCancelled && !$isCompleted;
                        $canProgress  = $isManager && !$isCancelled && !$isCompleted;
                    ?>
                    <tr>
                        <!-- Order ID + Rx badge -->
                        <td>
                            <span style="font-weight: 700; color: var(--green);">#<?= $o['order_id'] ?></span>
                            <?php if ($o['has_prescription']): ?>
                                <br>
                                <span class="badge <?= $o['prescription_verified'] ? 'badge-success' : 'badge-warning' ?>"
                                      style="font-size: 0.7rem; margin-top: 4px; display: inline-block;">
                                    <?= $o['prescription_verified'] ? '✅ Đã duyệt Rx' : '⏳ Chờ duyệt Rx' ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Customer -->
                        <td>
                            <span style="font-weight: 500;"><?= htmlspecialchars($o['customer_name']) ?></span>
                        </td>

                        <!-- Date -->
                        <td style="color: var(--text-muted); font-size: 0.875rem;">
                            <?= date('d/m/Y', strtotime($o['order_date'])) ?>
                            <br>
                            <span style="font-size: 0.8rem;"><?= date('H:i', strtotime($o['order_date'])) ?></span>
                        </td>

                        <!-- Amount -->
                        <td>
                            <span style="font-weight: 700; color: var(--green); white-space: nowrap;">
                                <?= number_format($o['total_amount']) ?>đ
                            </span>
                        </td>

                        <!-- Status: editable dropdown for manager (no cancelled option), badge for others -->
                        <td>
                            <?php if ($canProgress): ?>
                                <form action="<?= BASE_URL ?>admin/order/updateStatus" method="POST" id="statusForm_<?= $o['order_id'] ?>">
                                    <?= $csrf_field ?>
                                    <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                    <select name="status"
                                            class="admin-select"
                                            style="font-size:0.82rem; padding: 5px 8px; min-width: 140px;"
                                            onchange="confirmStatusChange(this, <?= $o['order_id'] ?>)">
                                        <option value="pending"   <?= $o['status'] === 'pending'   ? 'selected' : '' ?>>⏳ Chờ xử lý</option>
                                        <option value="confirmed" <?= $o['status'] === 'confirmed' ? 'selected' : '' ?>>✅ Đã xác nhận</option>
                                        <option value="preparing" <?= $o['status'] === 'preparing' ? 'selected' : '' ?>>📦 Đang chuẩn bị</option>
                                        <option value="shipping"  <?= $o['status'] === 'shipping'  ? 'selected' : '' ?>>🚚 Đang giao hàng</option>
                                        <option value="completed" <?= $o['status'] === 'completed' ? 'selected' : '' ?>>🎉 Hoàn thành</option>
                                    </select>
                                </form>
                            <?php else: ?>
                                <span class="badge <?= $sInfo['class'] ?>">
                                    <?= $sInfo['label'] ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Payment status -->
                        <td>
                            <?php
                                $payLabel = match($o['payment_status'] ?? '') {
                                    'paid'    => ['Đã thanh toán', 'badge-success'],
                                    'unpaid'  => ['Chưa thanh toán', 'badge-danger'],
                                    'refunded'=> ['Đã hoàn tiền', 'badge-warning'],
                                    default   => [htmlspecialchars($o['payment_status'] ?? '—'), 'badge-warning'],
                                };
                            ?>
                            <span class="badge <?= $payLabel[1] ?>"><?= $payLabel[0] ?></span>
                        </td>

                        <!-- Actions -->
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; flex-wrap: wrap;">
                                <!-- Detail link -->
                                <a href="<?= BASE_URL ?>admin/order/detail?id=<?= $o['order_id'] ?>"
                                   class="btn-admin btn-admin-secondary btn-admin-sm">
                                    🔍 Chi tiết
                                </a>

                                <!-- Cancel button (manager only, non-cancelled/completed) -->
                                <?php if ($canCancel): ?>
                                    <form id="cancelForm_<?= $o['order_id'] ?>"
                                          action="<?= BASE_URL ?>admin/order/cancelOrder"
                                          method="POST"
                                          style="display:inline;">
                                        <?= $csrf_field ?>
                                        <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                        <button type="button"
                                                class="btn-admin btn-admin-danger btn-admin-sm"
                                                onclick="confirmCancelOrder(<?= $o['order_id'] ?>)">
                                            🚫 Hủy đơn
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 60px 20px; color: var(--text-muted);">
                            <div style="font-size: 3rem; margin-bottom: 12px;">🔍</div>
                            <p style="margin: 0; font-size: 1rem;">Không tìm thấy đơn hàng nào phù hợp.</p>
                            <p style="margin: 6px 0 0; font-size: 0.875rem;">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmStatusChange(selectEl, orderId) {
    const newStatus = selectEl.value;
    const labelMap = {
        pending:   'Chờ xử lý',
        confirmed: 'Đã xác nhận',
        preparing: 'Đang chuẩn bị',
        shipping:  'Đang giao hàng',
        completed: 'Hoàn thành'
    };
    const label = labelMap[newStatus] || newStatus;

    Swal.fire({
        title: 'Cập nhật trạng thái?',
        text: `Chuyển đơn hàng #${orderId} sang trạng thái: "${label}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#00904a',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '✅ Xác nhận',
        cancelButtonText: 'Hủy bỏ'
    }).then(result => {
        if (result.isConfirmed) {
            document.getElementById('statusForm_' + orderId).submit();
        } else {
            // Revert the select back to original value by reloading
            location.reload();
        }
    });
}

function confirmCancelOrder(orderId) {
    Swal.fire({
        title: 'Xác nhận hủy đơn hàng?',
        text: `Đơn hàng #${orderId} sẽ bị hủy. Thao tác này không thể hoàn tác!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '🚫 Hủy đơn hàng',
        cancelButtonText: 'Giữ lại'
    }).then(result => {
        if (result.isConfirmed) {
            document.getElementById('cancelForm_' + orderId).submit();
        }
    });
}
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
