<?php include __DIR__ . '/../layout/admin_header.php'; ?>

<!-- Page Header -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="fas fa-user-circle" style="color: var(--admin-accent); margin-right: 8px;"></i>Thông tin tài khoản</h1>
        <p class="admin-page-desc">Quản lý thông tin cá nhân và cài đặt bảo mật của bạn</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px; align-items: start;">
    
    <!-- Profile Card -->
    <div class="admin-card">
        <div class="admin-card-header" style="text-align: center; display: flex; flex-direction: column; align-items: center; padding: 40px 24px;">
            <div class="<?= $_roleMeta['class'] ?? 'avatar-user' ?>" style="width: 100px; height: 100px; border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-size: 3.5rem; font-weight: 600; margin-bottom: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                <?= mb_strtoupper(mb_substr($user['full_name'], 0, 1, 'UTF-8'), 'UTF-8') ?>
            </div>
            <h2 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--admin-text);"><?= htmlspecialchars($user['full_name']) ?></h2>
            <div style="color: var(--admin-muted); margin-top: 5px;">@<?= htmlspecialchars($user['username']) ?></div>
            
            <div style="margin-top: 15px;">
                <?php
                $roleMap = [
                    1 => ['Quản trị viên (Admin)', 'badge-danger'],
                    2 => ['Dược sĩ (Pharmacist)', 'badge-info'],
                    3 => ['Chủ cửa hàng (Owner)', 'badge-warning']
                ];
                $role = $roleMap[$user['role_id']] ?? ['Người dùng', 'badge-secondary'];
                ?>
                <span class="badge <?= $role[1] ?>" style="font-size: 0.85rem; padding: 6px 12px;"><?= $role[0] ?></span>
            </div>
        </div>
        <div style="padding: 24px; border-top: 1px solid var(--admin-border);">
            <div style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px; color: var(--admin-muted);">
                <i class="fas fa-envelope" style="width: 20px; text-align: center;"></i>
                <span style="color: var(--admin-text); font-weight: 500;"><?= htmlspecialchars($user['email']) ?></span>
            </div>
            <div style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px; color: var(--admin-muted);">
                <i class="fas fa-phone" style="width: 20px; text-align: center;"></i>
                <span style="color: var(--admin-text); font-weight: 500;"><?= htmlspecialchars($user['phone'] ?: 'Chưa cập nhật') ?></span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; color: var(--admin-muted);">
                <i class="fas fa-map-marker-alt" style="width: 20px; text-align: center;"></i>
                <span style="color: var(--admin-text); font-weight: 500;"><?= htmlspecialchars($user['address'] ?: 'Chưa cập nhật') ?></span>
            </div>
        </div>
    </div>

    <!-- Edit Forms -->
    <div>
        <!-- Personal Info Form -->
        <div class="admin-card" style="margin-bottom: 24px;">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <div class="card-icon" style="background: #e0f2fe; color: #0ea5e9;">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    Cập nhật thông tin
                </div>
            </div>
            <div style="padding: 24px;">
                <form action="<?= BASE_URL ?>account/updateProfile" method="POST">
                    <?= $csrf_field ?? '' ?>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Họ và tên <span style="color: var(--admin-danger);">*</span></label>
                            <input type="text" name="full_name" class="admin-input" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                        </div>
                        
                        <div class="admin-form-group">
                            <label class="admin-label">Số điện thoại</label>
                            <input type="text" name="phone" class="admin-input" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        
                        <div class="admin-form-group" style="grid-column: span 2;">
                            <label class="admin-label">Địa chỉ</label>
                            <input type="text" name="address" class="admin-input" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                        <button type="submit" class="btn-admin btn-admin-primary">
                            <i class="fas fa-save"></i> Lưu thông tin
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Form -->
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">
                    <div class="card-icon" style="background: #fef3c7; color: #d97706;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    Bảo mật
                </div>
            </div>
            <div style="padding: 24px;">
                <form action="<?= BASE_URL ?>account/updatePassword" method="POST">
                    <?= $csrf_field ?? '' ?>
                    
                    <div class="admin-form-group">
                        <label class="admin-label">Mật khẩu hiện tại <span style="color: var(--admin-danger);">*</span></label>
                        <input type="password" name="current_password" class="admin-input" required placeholder="Nhập mật khẩu cũ để xác thực">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="admin-form-group">
                            <label class="admin-label">Mật khẩu mới <span style="color: var(--admin-danger);">*</span></label>
                            <input type="password" name="new_password" class="admin-input" required placeholder="Nhập mật khẩu mới">
                        </div>
                        
                        <div class="admin-form-group">
                            <label class="admin-label">Xác nhận mật khẩu mới <span style="color: var(--admin-danger);">*</span></label>
                            <input type="password" name="confirm_password" class="admin-input" required placeholder="Nhập lại mật khẩu mới">
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                        <button type="submit" class="btn-admin btn-admin-warning">
                            <i class="fas fa-key"></i> Đổi mật khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/admin_footer.php'; ?>
