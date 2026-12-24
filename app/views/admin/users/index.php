<?php include __DIR__ . '/../../layout/admin_header.php'; ?>


    <!-- Page Header -->
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title"><i class="fas fa-users" style="color: var(--admin-accent); margin-right: 8px;"></i>Quản lý tài khoản</h1>
            <p class="admin-page-desc">Quản lý tất cả tài khoản người dùng trong hệ thống</p>
        </div>
        <div class="admin-page-actions">
            <?php if (isset($_SESSION['role_id']) && ($_SESSION['role_id'] == 1 || $_SESSION['role_id'] == 3)): ?>
                <a href="<?= BASE_URL ?>admin/users/create" class="btn-admin btn-admin-primary">
                    <i class="fas fa-user-plus"></i> Thêm tài khoản mới
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Search / Filter Card -->
    <div class="admin-card" style="margin-bottom: 20px;">
        <div class="admin-card-body">
            <form action="<?= BASE_URL ?>admin/users" method="GET">
                <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 2; min-width: 200px;">
                        <label class="admin-label"><i class="fas fa-search" style="margin-right: 5px; color: var(--admin-muted);"></i>Tìm kiếm</label>
                        <input
                            type="text"
                            name="q"
                            class="admin-input"
                            placeholder="Tìm theo tên, username, email, SĐT..."
                            value="<?= htmlspecialchars($q ?? '') ?>"
                        >
                    </div>
                    <div style="flex: 1; min-width: 160px;">
                        <label class="admin-label"><i class="fas fa-user-tag" style="margin-right: 5px; color: var(--admin-muted);"></i>Vai trò</label>
                        <select name="role_id" class="admin-select">
                            <option value="">Tất cả vai trò</option>
                            <?php foreach ($roles as $id => $name): ?>
                                <option value="<?= $id ?>" <?= (isset($role_id) && $role_id == $id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn-admin btn-admin-primary" style="height: 40px; margin-top: 2px;">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                        <a href="<?= BASE_URL ?>admin/users" class="btn-admin btn-admin-secondary" style="height: 40px; margin-top: 2px; margin-left: 6px;">
                            <i class="fas fa-redo"></i> Đặt lại
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table Card -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">
                <div class="card-icon" style="background: #f0fdf4; color: var(--admin-accent);">
                    <i class="fas fa-list"></i>
                </div>
                Danh sách tài khoản
                <span class="badge badge-secondary"><?= count($users) ?> người dùng</span>
            </div>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#ID</th>
                        <th>Tài khoản</th>
                        <th>Họ tên &amp; SĐT</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                        <th style="text-align: right; width: 120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                                <i class="fas fa-users-slash" style="font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                                Không tìm thấy tài khoản nào
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                            <?php
                                // Determine avatar color based on role
                                $avatarBg = match((int)$u['role_id']) {
                                    1 => 'linear-gradient(135deg, #7c3aed, #a855f7)', // Admin - purple
                                    2 => 'linear-gradient(135deg, #0369a1, #0ea5e9)', // Pharmacist - blue
                                    3 => 'linear-gradient(135deg, #d97706, #f59e0b)', // Owner - amber
                                    default => 'linear-gradient(135deg, #16a34a, #4ade80)', // Customer - green
                                };
                                // Role names and badge class
                                $roleNames = [
                                    1 => ['name' => 'Quản trị viên', 'class' => 'badge-purple'],
                                    2 => ['name' => 'Dược sĩ',       'class' => 'badge-info'],
                                    3 => ['name' => 'Chủ cửa hàng',  'class' => 'badge-warning'],
                                    4 => ['name' => 'Khách hàng',    'class' => 'badge-success'],
                                ];
                                $roleInfo = $roleNames[$u['role_id']] ?? ['name' => 'Không rõ', 'class' => 'badge-secondary'];
                                $avatarLetter = mb_strtoupper(mb_substr($u['full_name'] ?: $u['username'], 0, 1));
                            ?>
                            <tr>
                                <!-- ID -->
                                <td>
                                    <span style="font-weight: 700; color: var(--admin-muted); font-size: .8rem;">#<?= $u['user_id'] ?></span>
                                </td>

                                <!-- Account (avatar + username + email) -->
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="
                                            width: 38px; height: 38px;
                                            border-radius: 50%;
                                            background: <?= $avatarBg ?>;
                                            color: #fff;
                                            display: flex; align-items: center; justify-content: center;
                                            font-weight: 700; font-size: .95rem;
                                            flex-shrink: 0;
                                            box-shadow: 0 2px 8px rgba(0,0,0,.15);
                                        ">
                                            <?= htmlspecialchars($avatarLetter) ?>
                                        </div>
                                        <div style="min-width: 0;">
                                            <div style="font-weight: 600; color: var(--admin-text); max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($u['username']) ?>">
                                                <?= htmlspecialchars($u['username']) ?>
                                                <?php if ($u['user_id'] == $_SESSION['user_id']): ?>
                                                    <span style="font-size: .7rem; color: var(--admin-accent); font-weight: 600; margin-left: 4px;">(Bạn)</span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: .78rem; color: var(--admin-muted); margin-top: 1px; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($u['email']) ?>">
                                                <?= htmlspecialchars($u['email']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Full name & phone -->
                                <td>
                                    <div style="font-weight: 500;"><?= htmlspecialchars($u['full_name'] ?: '—') ?></div>
                                    <?php if (!empty($u['phone'])): ?>
                                        <div style="font-size: .78rem; color: var(--admin-muted); margin-top: 1px;">
                                            <i class="fas fa-phone" style="font-size: .65rem;"></i>
                                            <?= htmlspecialchars($u['phone']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Role badge (read-only) — role is set at creation -->
                                <td style="white-space: nowrap;">
                                    <span class="badge <?= $roleInfo['class'] ?>">
                                        <?= $roleInfo['name'] ?>
                                    </span>
                                </td>

                                <!-- Status -->
                                <td style="white-space: nowrap;">
                                    <?php if ($u['is_active']): ?>
                                        <span class="badge badge-success"><i class="fas fa-check-circle" style="margin-right: 3px;"></i>Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger"><i class="fas fa-ban" style="margin-right: 3px;"></i>Đã khóa</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Combined Time Column -->
                                <td style="white-space: nowrap;">
                                    <div style="font-size: .82rem;" title="Đăng ký">
                                        <i class="fas fa-calendar-alt" style="color: var(--admin-muted); width: 14px;"></i> <?= date('d/m/Y', strtotime($u['created_at'])) ?>
                                    </div>
                                    <div style="font-size: .78rem; color: var(--admin-muted); margin-top: 2px;" title="Đăng nhập gần nhất">
                                        <i class="fas fa-sign-in-alt" style="width: 14px;"></i> 
                                        <?php if ($u['last_login']): ?>
                                            <?= date('d/m/Y H:i', strtotime($u['last_login'])) ?>
                                        <?php else: ?>
                                            <em>Chưa đăng nhập</em>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td style="text-align: right; white-space: nowrap;">
                                    <?php if ($u['user_id'] != $_SESSION['user_id'] && isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                                        <form action="<?= BASE_URL ?>admin/users/toggleStatus" method="POST" style="margin: 0; display: inline;" id="toggleForm_<?= $u['user_id'] ?>">
                                            <?= $csrf_field ?>
                                            <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                                            <?php if ($u['is_active']): ?>
                                                <button
                                                    type="button"
                                                    class="btn-admin btn-admin-sm btn-admin-danger"
                                                    onclick="confirmToggle(<?= $u['user_id'] ?>, 'lock')"
                                                    title="Khóa tài khoản"
                                                >
                                                    <i class="fas fa-lock"></i> Khóa
                                                </button>
                                            <?php else: ?>
                                                <button
                                                    type="button"
                                                    class="btn-admin btn-admin-sm"
                                                    style="background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0;"
                                                    onclick="confirmToggle(<?= $u['user_id'] ?>, 'unlock')"
                                                    title="Mở khóa tài khoản"
                                                >
                                                    <i class="fas fa-lock-open"></i> Mở khóa
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: var(--admin-muted); font-size: .78rem;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<script>
function confirmToggle(userId, action) {
    const isLock = action === 'lock';
    Swal.fire({
        title: isLock ? 'Khóa tài khoản?' : 'Mở khóa tài khoản?',
        text: isLock
            ? 'Tài khoản này sẽ bị khóa và không thể đăng nhập.'
            : 'Tài khoản này sẽ được mở khóa và có thể đăng nhập lại.',
        icon: isLock ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: isLock ? '#ef4444' : '#00904a',
        cancelButtonColor: '#64748b',
        confirmButtonText: isLock ? '<i class="fas fa-lock"></i> Khóa ngay' : '<i class="fas fa-lock-open"></i> Mở khóa',
        cancelButtonText: 'Hủy bỏ',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('toggleForm_' + userId).submit();
        }
    });
}
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
