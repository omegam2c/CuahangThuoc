<?php include __DIR__ . '/../layout/admin_header.php'; ?>

    <!-- Page Header -->
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title"><i class="fas fa-mail-bulk" style="color: var(--admin-accent); margin-right: 8px;"></i>Quản lý Email Hệ thống</h1>
            <p class="admin-page-desc">Kiểm tra và theo dõi trạng thái gửi email từ hệ thống</p>
        </div>
        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/dashboard" class="btn-admin btn-admin-secondary">
                <i class="fas fa-chart-pie"></i> Thống kê
            </a>
            <a href="<?= BASE_URL ?>admin/order" class="btn-admin btn-admin-secondary">
                <i class="fas fa-clipboard-list"></i> Đơn hàng
            </a>
        </div>
    </div>

    <!-- Bộ lọc -->
    <div class="admin-card" style="margin-bottom: 20px;">
        <div class="admin-card-body">
            <form action="<?= BASE_URL ?>admin/emails" method="GET">
                <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 2; min-width: 200px;">
                        <label class="admin-label"><i class="fas fa-search" style="margin-right: 5px; color: var(--admin-muted);"></i>Tìm kiếm</label>
                        <input type="text" name="q" placeholder="Tìm Email, Tiêu đề hoặc Mã ĐH..." class="admin-input" value="<?= htmlspecialchars($q ?? '') ?>">
                    </div>
                    
                    <div style="flex: 1; min-width: 160px;">
                        <label class="admin-label">Loại Mail</label>
                        <select name="type" class="admin-select">
                            <option value="">Tất cả loại</option>
                            <option value="order_confirmation" <?= ($type ?? '') == 'order_confirmation' ? 'selected' : '' ?>>Xác nhận đơn hàng</option>
                            <option value="order_completed" <?= ($type ?? '') == 'order_completed' ? 'selected' : '' ?>>Đơn hàng hoàn thành</option>
                            <option value="payment_success" <?= ($type ?? '') == 'payment_success' ? 'selected' : '' ?>>Thanh toán thành công</option>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 150px;">
                        <label class="admin-label">Trạng thái</label>
                        <select name="status" class="admin-select">
                            <option value="">Tất cả</option>
                            <option value="sent" <?= ($status ?? '') == 'sent' ? 'selected' : '' ?>>Đã gửi</option>
                            <option value="failed" <?= ($status ?? '') == 'failed' ? 'selected' : '' ?>>Gửi lỗi</option>
                            <option value="opened" <?= ($status ?? '') == 'opened' ? 'selected' : '' ?>>Đã đọc</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="btn-admin btn-admin-primary" style="height: 40px; margin-top: 2px;">
                            <i class="fas fa-filter"></i> Lọc
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng nhật ký Email -->
    <div class="admin-card">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Người nhận</th>
                        <th>Tiêu đề</th>
                        <th>Loại</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                        <th style="text-align: center;">Mã ĐH</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                                <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                                Không tìm thấy nhật ký email nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><span style="font-weight: 700; color: var(--admin-muted); font-size: .8rem;">#<?= $log['id'] ?></span></td>
                            <td>
                                <strong style="color: var(--admin-text);"><?= htmlspecialchars($log['recipient_email']) ?></strong>
                            </td>
                            <td>
                                <span style="font-size: .9rem;"><?= htmlspecialchars($log['subject']) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-secondary" style="font-size: .75rem; text-transform: none;">
                                    <?= htmlspecialchars($log['type']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($log['status'] == 'sent'): ?>
                                    <span class="badge badge-info"><i class="fas fa-paper-plane" style="margin-right: 4px;"></i>Đã gửi</span>
                                <?php elseif ($log['status'] == 'opened'): ?>
                                    <span class="badge badge-success"><i class="fas fa-eye" style="margin-right: 4px;"></i>Đã đọc</span>
                                <?php else: ?>
                                    <span class="badge badge-danger" title="<?= htmlspecialchars($log['error_message']) ?>">
                                        <i class="fas fa-exclamation-triangle" style="margin-right: 4px;"></i>Lỗi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-size: .82rem;"><?= date('d/m/Y', strtotime($log['sent_at'])) ?></div>
                                <div style="font-size: .72rem; color: var(--admin-muted);"><?= date('H:i:s', strtotime($log['sent_at'])) ?></div>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($log['order_id']): ?>
                                    <a href="<?= BASE_URL ?>admin/order/detail?id=<?= $log['order_id'] ?>" style="font-weight: 700; color: var(--admin-accent); text-decoration: none;">
                                        #<?= $log['order_id'] ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--admin-muted);">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php include __DIR__ . '/../layout/admin_footer.php'; ?>
