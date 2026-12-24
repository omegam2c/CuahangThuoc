<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<?php
// Status configuration
$statusMap = [
    'pending'   => ['label' => 'Chờ xử lý',      'class' => 'badge-warning'],
    'confirmed' => ['label' => 'Đã xác nhận',     'class' => 'badge-info'],
    'preparing' => ['label' => 'Đang chuẩn bị',   'class' => 'badge-info'],
    'shipping'  => ['label' => 'Đang giao hàng',  'class' => 'badge-info'],
    'completed' => ['label' => 'Hoàn thành',       'class' => 'badge-success'],
    'cancelled' => ['label' => 'Đã hủy',           'class' => 'badge-danger'],
];
$sInfo = $statusMap[$order['status']] ?? ['label' => $order['status'], 'class' => 'badge-warning'];

$isManager    = in_array($_SESSION['role_id'] ?? 4, [1, 2]);
$isCancelled  = $order['status'] === 'cancelled';
$isCompleted  = $order['status'] === 'completed';
$canCancel    = $isManager && !$isCancelled && !$isCompleted;
$canProgress  = $isManager && !$isCancelled && !$isCompleted;
?>

<style>
.order-detail-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 22px;
    align-items: start;
}
.order-summary-block {
    text-align: right;
    margin-top: 20px;
    padding: 16px;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid var(--admin-border);
}
.order-summary-row {
    display: flex;
    justify-content: flex-end;
    gap: 20px;
    font-size: 0.875rem;
    margin-bottom: 6px;
    color: var(--text-muted);
}
.order-summary-total {
    display: flex;
    justify-content: flex-end;
    gap: 20px;
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--green);
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid var(--admin-border);
}
.prescription-flex {
    display: flex;
    gap: 20px;
    align-items: flex-start;
}
.prescription-img-wrap {
    flex-shrink: 0;
    max-width: 280px;
    border: 1px solid var(--admin-border);
    border-radius: 10px;
    overflow: hidden;
    background: #f1f5f9;
}
.prescription-img-wrap img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 280px;
    object-fit: contain;
    transition: transform var(--admin-transition);
}
.prescription-img-wrap:hover img {
    transform: scale(1.02);
}
@media (max-width: 900px) {
    .order-detail-grid { grid-template-columns: 1fr; }
    .prescription-flex { flex-direction: column; }
    .prescription-img-wrap { max-width: 100%; width: 100%; }
}
</style>

<!-- Page Header -->
<div class="admin-page-header animate-fade-up">
    <div>
        <h1 class="admin-page-title">Chi tiết đơn hàng #<?= $order['order_id'] ?></h1>
        <p class="admin-page-desc">Quản lý các sản phẩm, thông tin giao hàng và duyệt đơn thuốc liên quan</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/order" class="btn-admin btn-admin-secondary">
            ← Quay lại danh sách
        </a>
    </div>
</div>

<div class="order-detail-grid animate-fade-up">

    <!-- ==================== CỘT TRÁI (2/3) ==================== -->
    <div>
        <!-- DANH SÁCH SẢN PHẨM -->
        <div class="admin-card" style="margin-bottom: 20px;">
            <div class="admin-card-header">
                <div class="admin-card-title"><span class="card-icon">📋</span> Sản phẩm trong đơn hàng</div>
            </div>
            <div class="admin-card-body p-0">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Lô xuất kho (FEFO)</th>
                                <th>Đơn giá</th>
                                <th style="width: 80px; text-align: center;">Số lượng</th>
                                <th style="text-align: right; width: 150px;">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($details as $d): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600;"><?= htmlspecialchars($d['product_name']) ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($d['batch_number'])): ?>
                                            <span style="font-family: monospace; font-weight: 600; color: var(--admin-accent); background: #f0fdf4; border: 1px solid #bbf7d0; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem;">
                                                📦 <?= htmlspecialchars($d['batch_number']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="color: var(--text-muted); font-size: 0.82rem; font-style: italic;">Chưa gán lô</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= number_format($d['unit_price']) ?>đ</td>
                                    <td style="text-align: center; font-weight: 600;"><?= $d['quantity'] ?></td>
                                    <td style="text-align: right; font-weight: 700; color: var(--text-main);">
                                        <?= number_format($d['unit_price'] * $d['quantity']) ?>đ
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($details)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                        Đơn hàng này không có sản phẩm.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Tổng hợp chi phí -->
                <div style="padding: 20px;">
                    <div class="order-summary-block">
                        <div class="order-summary-row">
                            <span>Tạm tính:</span>
                            <strong style="color: var(--text-main);"><?= number_format($order['subtotal']) ?>đ</strong>
                        </div>
                        <div class="order-summary-row">
                            <span>Phí giao hàng:</span>
                            <strong style="color: var(--text-main);"><?= number_format($order['total_amount'] - $order['subtotal']) ?>đ</strong>
                        </div>
                        <div class="order-summary-total">
                            <span>Tổng cộng:</span>
                            <span><?= number_format($order['total_amount']) ?>đ</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ĐƠN THUỐC ĐÍNH KÈM -->
        <?php if ($order['has_prescription']): ?>
            <div class="admin-card" style="border: 1.5px solid <?= $order['prescription_verified'] ? 'var(--green)' : '#f59e0b' ?>;">
                <div class="admin-card-header" style="background: <?= $order['prescription_verified'] ? '#f0fdf4' : '#fffbeb' ?>;">
                    <div class="admin-card-title" style="color: <?= $order['prescription_verified'] ? 'var(--green)' : '#d97706' ?>;">
                        <span class="card-icon">🩺</span> Đơn thuốc y khoa đính kèm (Rx)
                    </div>
                </div>
                <div class="admin-card-body">
                    <div class="prescription-flex">
                        <div class="prescription-img-wrap">
                            <a href="<?= BASE_URL ?>prescription/view?file=<?= htmlspecialchars($order['prescription_image']) ?>" target="_blank" title="Xem ảnh kích thước đầy đủ">
                                <img src="<?= BASE_URL ?>prescription/view?file=<?= htmlspecialchars($order['prescription_image']) ?>" alt="Đơn thuốc">
                            </a>
                        </div>
                        <div style="flex: 1;">
                            <div style="margin-bottom: 16px;">
                                <span class="admin-label">Trạng thái phê duyệt đơn thuốc</span>
                                <?php if ($order['prescription_verified']): ?>
                                    <div class="badge badge-success" style="font-size: 0.85rem; padding: 6px 12px; margin-top: 4px;">
                                        Đã phê duyệt đơn thuốc
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 8px; line-height: 1.4;">
                                        Duyệt bởi: <strong>Dược sĩ (ID: <?= $order['verified_by'] ?>)</strong><br>
                                        Vào ngày: <strong><?= date('d/m/Y H:i', strtotime($order['verified_at'])) ?></strong>
                                    </div>
                                <?php elseif ($order['status'] == 'cancelled' && str_contains($order['admin_note'] ?? '', 'Đơn thuốc không hợp lệ')): ?>
                                    <div class="badge badge-danger" style="font-size: 0.85rem; padding: 6px 12px; margin-top: 4px;">
                                        Bị từ chối
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--red); margin-top: 8px;">
                                        Lý do: Đơn thuốc không hợp lệ.
                                    </div>
                                <?php else: ?>
                                    <div class="badge badge-warning" style="font-size: 0.85rem; padding: 6px 12px; margin-top: 4px;">
                                        Chờ dược sĩ phê duyệt
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Quyền phê duyệt cho Dược sĩ / Admin -->
                            <?php if (!$order['prescription_verified'] && $_SESSION['role_id'] == 2): ?>
                                <form action="<?= BASE_URL ?>admin/order/verifyPrescription" method="POST" style="margin-top: 15px;">
                                    <?= $csrf_field ?>
                                    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                    <button type="submit" class="btn-admin btn-admin-primary">
                                        ✅ Xác nhận Đơn thuốc hợp lệ
                                    </button>
                                </form>
                            <?php elseif (!$order['prescription_verified'] && $_SESSION['role_id'] != 2): ?>
                                <div style="font-size: .78rem; color: #b45309; line-height: 1.5; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px; padding: 10px 12px;">
                                    ⚠️ Chỉ <strong>Dược sĩ</strong> mới có quyền kiểm tra và phê duyệt tính hợp lệ của đơn thuốc chuyên môn.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div><!-- /CỘT TRÁI -->

    <!-- ==================== CỘT PHẢI (1/3) ==================== -->
    <div>
        <!-- THÔNG TIN KHÁCH HÀNG & GIAO HÀNG -->
        <div class="admin-card" style="margin-bottom: 20px;">
            <div class="admin-card-header">
                <div class="admin-card-title"><span class="card-icon">👥</span> Thông tin giao nhận</div>
            </div>
            <div class="admin-card-body">
                <div style="font-size: 0.88rem; line-height: 1.6;">
                    <div style="margin-bottom: 10px;">
                        <span class="admin-label" style="margin-bottom: 2px;">Tài khoản đặt hàng:</span>
                        <div style="font-weight: 600;"><?= htmlspecialchars($order['customer_name']) ?></div>
                        <div style="color: var(--text-muted); font-size: 0.8rem;"><?= htmlspecialchars($order['customer_email']) ?></div>
                    </div>
                    <div style="margin-bottom: 10px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                        <span class="admin-label" style="margin-bottom: 2px;">Người nhận hàng:</span>
                        <div style="font-weight: 600;"><?= htmlspecialchars($order['shipping_name']) ?></div>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <span class="admin-label" style="margin-bottom: 2px;">Số điện thoại:</span>
                        <div style="font-weight: 600; font-family: monospace;"><?= htmlspecialchars($order['shipping_phone']) ?></div>
                    </div>
                    <div style="margin-bottom: 10px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                        <span class="admin-label" style="margin-bottom: 2px;">Địa chỉ nhận hàng:</span>
                        <div style="font-weight: 500; font-size: 0.85rem; color: var(--text-main);"><?= htmlspecialchars($order['shipping_address']) ?></div>
                    </div>
                    <div style="margin-bottom: 10px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                        <span class="admin-label" style="margin-bottom: 2px;">Ghi chú giao hàng:</span>
                        <div style="font-style: italic; color: var(--text-muted); font-size: 0.82rem;">
                            <?= htmlspecialchars($order['shipping_note']) ?: 'Không có ghi chú' ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TRẠNG THÁI & THAO TÁC ĐƠN HÀNG -->
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title"><span class="card-icon">⚙️</span> Trạng thái &amp; Thao tác</div>
            </div>
            <div class="admin-card-body">
                <!-- Thanh toán -->
                <div style="margin-bottom: 18px;">
                    <span class="admin-label" style="margin-bottom: 4px;">Trạng thái thanh toán:</span>
                    <?php
                        $payLabel = match($order['payment_status'] ?? '') {
                            'paid'    => ['Đã thanh toán', 'badge-success'],
                            'unpaid'  => ['Chưa thanh toán', 'badge-danger'],
                            'refunded'=> ['Đã hoàn tiền', 'badge-warning'],
                            default   => [htmlspecialchars($order['payment_status'] ?? '—'), 'badge-warning'],
                        };
                    ?>
                    <span class="badge <?= $payLabel[1] ?>" style="font-size: 0.8rem; padding: 4px 10px;"><?= $payLabel[0] ?></span>
                </div>

                <!-- Trạng thái hiện tại -->
                <div style="margin-bottom: 20px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                    <span class="admin-label" style="margin-bottom: 4px;">Trạng thái vận đơn:</span>
                    <span class="badge <?= $sInfo['class'] ?>" style="font-size: 0.8rem; padding: 4px 10px;"><?= $sInfo['label'] ?></span>
                </div>

                <!-- Form cập nhật (Chỉ dành cho Dược sĩ / Admin) -->
                <?php if ($canProgress): ?>
                    <form action="<?= BASE_URL ?>admin/order/updateStatus" method="POST" id="statusDetailForm" style="border-top: 1px solid #f1f5f9; padding-top: 15px; margin-bottom: 12px;">
                        <?= $csrf_field ?>
                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                        <div class="admin-form-group">
                            <label class="admin-label" for="status">Cập nhật trạng thái mới</label>
                            <select name="status" id="status" class="admin-select" onchange="confirmStatusUpdate(this)">
                                <option value="pending"   <?= $order['status'] === 'pending'   ? 'selected' : '' ?>>⏳ Chờ xử lý</option>
                                <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>✅ Đã xác nhận</option>
                                <option value="preparing" <?= $order['status'] === 'preparing' ? 'selected' : '' ?>>📦 Đang chuẩn bị</option>
                                <option value="shipping"  <?= $order['status'] === 'shipping'  ? 'selected' : '' ?>>🚚 Đang giao hàng</option>
                                <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>🎉 Hoàn thành</option>
                            </select>
                        </div>
                    </form>
                <?php endif; ?>

                <!-- Form hủy đơn (Chỉ dành cho Dược sĩ / Admin, khi chưa hoàn thành/hủy) -->
                <?php if ($canCancel): ?>
                    <form action="<?= BASE_URL ?>admin/order/cancelOrder" method="POST" id="cancelDetailForm" style="border-top: 1px solid #f1f5f9; padding-top: 15px;">
                        <?= $csrf_field ?>
                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                        <button type="button" class="btn-admin btn-admin-danger" style="width: 100%; justify-content: center;" onclick="confirmCancelDetail()">
                            🚫 Hủy đơn hàng này
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div><!-- /CỘT PHẢI -->

</div><!-- /order-detail-grid -->

<script>
function confirmStatusUpdate(selectEl) {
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
        text: `Bạn có chắc chắn muốn chuyển trạng thái đơn hàng sang: "${label}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#00904a',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '✅ Xác nhận',
        cancelButtonText: 'Hủy bỏ'
    }).then(result => {
        if (result.isConfirmed) {
            document.getElementById('statusDetailForm').submit();
        } else {
            // Revert back to page default state
            location.reload();
        }
    });
}

function confirmCancelDetail() {
    Swal.fire({
        title: 'Xác nhận hủy đơn hàng?',
        text: 'Thao tác này sẽ hủy toàn bộ đơn hàng và giải phóng các lô hàng đã gán. Thao tác không thể hoàn tác!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '🚫 Hủy đơn hàng',
        cancelButtonText: 'Giữ lại'
    }).then(result => {
        if (result.isConfirmed) {
            document.getElementById('cancelDetailForm').submit();
        }
    });
}
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
