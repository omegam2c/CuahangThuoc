<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

    <!-- Page Header -->
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title"><i class="fas fa-history" style="color: var(--primary); margin-right: 8px;"></i>Nhật ký hệ thống</h1>
            <p class="admin-page-desc">Giám sát các hoạt động, thao tác quan trọng và sự kiện bảo mật</p>
        </div>
        <div class="admin-page-actions">
            <button class="btn-admin btn-admin-secondary" onclick="window.location.reload()">
                <i class="fas fa-sync-alt"></i> Làm mới
            </button>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="admin-card">
        <div class="admin-card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="admin-card-title">
                <div class="card-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="fas fa-list-ul"></i>
                </div>
                Danh sách hoạt động gần đây
                <span class="badge badge-info"><?= count($logs) ?> bản ghi</span>
            </div>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 1%; white-space: nowrap; padding-right: 20px;">Thời gian</th>
                        <th style="width: 1%; white-space: nowrap; padding-right: 20px;">Người thực hiện</th>
                        <th style="width: 1%; white-space: nowrap; padding-right: 20px;">Hành động</th>
                        <th style="width: 1%; white-space: nowrap; padding-right: 20px;">Đối tượng</th>
                        <th>Chi tiết hoạt động</th>
                        <th style="width: 150px;">IP / Thiết bị</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                                <i class="fas fa-clipboard-list" style="font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                                Chưa có dữ liệu nhật ký.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td style="white-space: nowrap; padding-right: 20px;">
                                    <div style="font-weight: 600; color: var(--admin-text);"><?= date('H:i:s', strtotime($log['created_at'])) ?></div>
                                    <div style="font-size: 0.8rem; color: var(--admin-muted);"><?= date('d/m/Y', strtotime($log['created_at'])) ?></div>
                                </td>
                                <td style="white-space: nowrap; padding-right: 20px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(59, 130, 246, 0.1); display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700; color: var(--blue);">
                                            <?= mb_strtoupper(mb_substr($log['full_name'] ?? 'H', 0, 1, 'UTF-8'), 'UTF-8') ?>
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: var(--admin-text);"><?= htmlspecialchars($log['full_name'] ?? 'Hệ thống') ?></div>
                                            <div style="font-size: 0.75rem; color: var(--admin-muted);">@<?= htmlspecialchars($log['username'] ?? 'system') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="white-space: nowrap; padding-right: 20px;">
                                    <?php
                                        $actionLower = strtolower($log['action']);
                                        $badgeClass = 'badge-secondary';
                                        if (strpos($actionLower, 'login') !== false) {
                                            $badgeClass = 'badge-info';
                                        } elseif (strpos($actionLower, 'create') !== false || strpos($actionLower, 'import') !== false || strpos($actionLower, 'verify') !== false) {
                                            $badgeClass = 'badge-success';
                                        } elseif (strpos($actionLower, 'delete') !== false || strpos($actionLower, 'cancel') !== false || strpos($actionLower, 'lock') !== false) {
                                            $badgeClass = 'badge-danger';
                                        } elseif (strpos($actionLower, 'update') !== false) {
                                            $badgeClass = 'badge-warning';
                                        }
                                    ?>
                                    <span class="badge <?= $badgeClass ?>" style="text-transform: uppercase; font-size: .7rem; letter-spacing: 0.02em;">
                                        <?= htmlspecialchars($log['action']) ?>
                                    </span>
                                </td>
                                <td style="white-space: nowrap; padding-right: 20px;">
                                    <div style="font-weight: 600; color: var(--admin-text); font-size: 0.9rem;"><?= strtoupper(htmlspecialchars($log['table_name'] ?? '-')) ?></div>
                                    <div style="font-size: 0.75rem; color: var(--admin-muted);">ID: #<?= $log['record_id'] ?? 'N/A' ?></div>
                                </td>
                                <td>
                                    <div style="font-size: 0.9rem; color: var(--admin-text); line-height: 1.5;">
                                        <?= htmlspecialchars($log['description'] ?? 'Không có mô tả') ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 0.85rem; color: var(--admin-text); display: flex; align-items: center; gap: 6px; font-family: monospace;">
                                        <i class="fas fa-globe" style="color: var(--admin-muted); font-size: .8rem;"></i> <?= htmlspecialchars($log['ip_address'] ?? '0.0.0.0') ?>
                                    </div>
                                    <div style="font-size: 0.7rem; color: var(--admin-muted); margin-top: 4px; overflow: hidden; text-overflow: ellipsis; max-width: 140px; white-space: nowrap;" title="<?= htmlspecialchars($log['user_agent'] ?? '') ?>">
                                        <?= htmlspecialchars($log['user_agent'] ?? 'Unknown Agent') ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
