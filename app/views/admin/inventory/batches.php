<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Chi tiết lô hàng: <?= htmlspecialchars($product_name) ?></h1>
        <p class="admin-page-desc">Danh sách và thông tin chi tiết từng lô hàng của sản phẩm này</p>
    </div>
    <div class="admin-page-actions">
        <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 3): ?>
            <a href="<?= BASE_URL ?>admin/inventory/import?product_id=<?= $_GET['id'] ?>" class="btn-admin btn-admin-primary">
                <span>➕</span> Nhập thêm lô mới
            </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>admin/inventory" class="btn-admin btn-admin-secondary">
            <span>⬅️</span> Quay lại danh sách
        </a>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <span class="admin-card-icon">💊</span>
            Thông tin các lô hàng của sản phẩm
        </div>
    </div>
    <div class="admin-card-body p-0">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Số lô</th>
                        <th>Ngày sản xuất</th>
                        <th>Hạn sử dụng</th>
                        <th style="text-align: right;">SL Nhập</th>
                        <th style="text-align: right;">SL Còn lại</th>
                        <th style="text-align: right;">Giá nhập</th>
                        <th>Vị trí lưu trữ</th>
                        <th style="width: 130px; text-align: center;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($batches as $b): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($b['batch_number']) ?></code></td>
                            <td><?= date('d/m/Y', strtotime($b['manufacture_date'])) ?></td>
                            <td>
                                <?php 
                                $isExpired = strtotime($b['expiry_date']) < time();
                                ?>
                                <span class="<?= $isExpired ? 'font-bold' : '' ?>" style="<?= $isExpired ? 'color: var(--red);' : '' ?>">
                                    <?= date('d/m/Y', strtotime($b['expiry_date'])) ?>
                                </span>
                            </td>
                            <td style="text-align: right;" class="font-bold"><?= $b['quantity_received'] ?></td>
                            <td style="text-align: right;">
                                <?php if ($b['quantity_remaining'] == 0): ?>
                                    <span class="text-muted">Hết hàng</span>
                                <?php else: ?>
                                    <span class="font-bold" style="color: var(--green);"><?= $b['quantity_remaining'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;" class="font-bold"><?= number_format($b['purchase_price']) ?> đ</td>
                            <td>
                                <?php if (!empty($b['storage_location'])): ?>
                                    <span class="badge badge-secondary"><?= htmlspecialchars($b['storage_location']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($b['status'] == 'active'): ?>
                                    <span class="badge badge-success">Hoạt động</span>
                                <?php elseif ($b['status'] == 'expired'): ?>
                                    <span class="badge badge-danger">Hết hạn</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><?= htmlspecialchars($b['status']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($batches)): ?>
                        <tr>
                            <td colspan="8" style="padding: 30px; text-align: center;" class="text-muted">
                                Sản phẩm này chưa có lô hàng nào trong kho.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
