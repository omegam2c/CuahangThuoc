<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Quản lý kho & Lô hàng (FEFO)</h1>
        <p class="admin-page-desc">Theo dõi lô hàng theo nguyên tắc Hạn dùng trước - Xuất trước (First Expired, First Out)</p>
    </div>
    <div class="admin-page-actions">
        <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 3): ?>
            <a href="<?= BASE_URL ?>admin/inventory/import" class="btn-admin btn-admin-primary">
                <span>➕</span> Nhập hàng mới
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Cảnh báo hạn sử dụng -->
<?php if (!empty($expiry_alerts)): ?>
    <div class="admin-card" style="border-left: 4px solid var(--red);">
        <div class="admin-card-header" style="background: rgba(239, 68, 68, 0.02);">
            <div class="admin-card-title">
                <span class="admin-card-icon" style="background: #fee2e2; color: var(--red);">⚠️</span>
                Cảnh báo hạn sử dụng (Trong vòng 90 ngày)
            </div>
        </div>
        <div class="admin-card-body p-0">
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lô</th>
                            <th>Hạn sử dụng</th>
                            <th>Số ngày còn</th>
                            <th>Tồn kho</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expiry_alerts as $a): ?>
                            <tr>
                                <td>
                                    <span class="font-bold"><?= htmlspecialchars($a['product_name']) ?></span>
                                </td>
                                <td><code><?= htmlspecialchars($a['batch_number']) ?></code></td>
                                <td><?= date('d/m/Y', strtotime($a['expiry_date'])) ?></td>
                                <td>
                                    <span class="font-bold <?= $a['alert_level'] == 'danger' ? 'color-red' : '' ?>" style="<?= $a['alert_level'] == 'danger' ? 'color: var(--red);' : '' ?>">
                                        <?= $a['days_to_expiry'] ?> ngày
                                    </span>
                                </td>
                                <td><span class="font-bold"><?= $a['quantity_remaining'] ?></span></td>
                                <td>
                                    <span class="badge <?= $a['alert_level'] == 'danger' ? 'badge-danger' : 'badge-warning' ?>">
                                        <?= htmlspecialchars($a['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="admin-card" style="border-left: 4px solid var(--green);">
        <div class="admin-card-body" style="padding: 16px 20px; display: flex; align-items: center; gap: 12px; color: var(--green);">
            <span>🛡️</span>
            <span class="font-bold" style="font-size: 0.88rem;">Không có lô hàng nào sắp hết hạn trong vòng 90 ngày. Hệ thống an toàn!</span>
        </div>
    </div>
<?php endif; ?>

<!-- Tóm tắt tồn kho tổng quát -->
<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <span class="admin-card-icon">📦</span>
            Tóm tắt tồn kho tổng quát
        </div>
    </div>
    <div class="admin-card-body p-0">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Tổng tồn</th>
                        <th>Hạn gần nhất</th>
                        <th>Giá trị kho</th>
                        <th style="width: 130px; text-align: center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($summary as $s): ?>
                        <tr>
                            <td>
                                <div class="font-bold"><?= htmlspecialchars($s['product_name']) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem; margin-top: 2px;"><?= htmlspecialchars($s['generic_name']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($s['category_name']) ?></td>
                            <td>
                                <?php if ($s['total_quantity'] == 0): ?>
                                    <span class="badge badge-secondary">Hết hàng</span>
                                <?php elseif ($s['total_quantity'] < 10): ?>
                                    <span class="badge badge-danger"><?= $s['total_quantity'] ?> (Ít)</span>
                                <?php else: ?>
                                    <span class="font-bold"><?= $s['total_quantity'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($s['earliest_expiry']): ?>
                                    <?php 
                                    $days = (strtotime($s['earliest_expiry']) - time()) / 86400;
                                    if ($days < 0) {
                                        echo '<span class="badge badge-danger">Đã hết hạn</span>';
                                    } elseif ($days < 90) {
                                        echo '<span class="badge badge-warning">' . date('d/m/Y', strtotime($s['earliest_expiry'])) . '</span>';
                                    } else {
                                        echo date('d/m/Y', strtotime($s['earliest_expiry']));
                                    }
                                    ?>
                                <?php else: ?>
                                    <span class="text-muted">Chưa có lô</span>
                                <?php endif; ?>
                            </td>
                            <td class="font-bold"><?= number_format($s['inventory_value']) ?> đ</td>
                            <td style="text-align: center;">
                                <a href="<?= BASE_URL ?>admin/inventory/productBatches?id=<?= $s['product_id'] ?>" class="btn-admin btn-admin-secondary btn-admin-xs">
                                    👁️ Chi tiết lô
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($summary)): ?>
                        <tr>
                            <td colspan="6" style="padding: 30px; text-align: center;" class="text-muted">
                                Không tìm thấy sản phẩm nào trong kho.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
