<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

    <!-- Page Header -->
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title"><i class="fas fa-cog" style="color: var(--admin-accent); margin-right: 8px;"></i>Cấu hình hệ thống</h1>
            <p class="admin-page-desc">Quản lý các thông số cốt lõi và cài đặt bảo mật</p>
        </div>
    </div>

    <?php if (isset($_SESSION['flash_success'])): ?>
        <div style="background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i><?= htmlspecialchars($_SESSION['flash_success']) ?>
            <?php unset($_SESSION['flash_success']); ?>
        </div>
    <?php endif; ?>

    <div style="max-width: 800px;">
        <form method="POST" action="<?= BASE_URL ?>admin/settings/save">
            <?= $csrf_field ?>
            
            <div class="admin-card" style="margin-bottom: 24px;">
                <div class="admin-card-header">
                    <div class="admin-card-title">
                        <div class="card-icon" style="background: rgba(59, 130, 246, 0.1); color: var(--blue);">
                            <i class="fas fa-sliders-h"></i>
                        </div>
                        Thông tin cơ bản
                    </div>
                </div>
                <div class="admin-card-body">
                    <div class="admin-form-group">
                        <label class="admin-label">Tên hệ thống</label>
                        <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" class="admin-input" placeholder="Ví dụ: Nhà thuốc 1985">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Email Admin liên lạc</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($settings['email'] ?? '') ?>" class="admin-input" placeholder="admin@domain.com">
                    </div>
                </div>
            </div>

            <!-- MAINTANANCE SECTION -->
            <div class="admin-card" style="margin-bottom: 24px;">
                <div class="admin-card-header">
                    <div class="admin-card-title">
                        <div class="card-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
                            <i class="fas fa-power-off"></i>
                        </div>
                        Trạng thái Vận hành
                    </div>
                </div>
                <div class="admin-card-body">
                    
                    <!-- Toggle: Maintenance Mode -->
                    <div style="display: flex; align-items: flex-start; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--admin-border);">
                        <div style="padding-top: 2px;">
                            <input type="checkbox" name="maintenance_mode" id="setting_maintenance" class="admin-input" style="width: 20px; height: 20px; cursor: pointer; accent-color: var(--danger);" <?= !empty($settings['maintenance_mode']) ? 'checked' : '' ?>>
                        </div>
                        <div style="flex: 1;">
                            <label for="setting_maintenance" style="font-weight: 600; color: var(--danger); cursor: pointer; display: block; font-size: 1.05rem;">Bảo trì toàn hệ thống</label>
                            <span style="font-size: 0.85rem; color: var(--admin-muted); display: block; margin-top: 4px;">Đóng toàn bộ trang web dành cho khách hàng. Bất cứ ai truy cập sẽ thấy trang thông báo bảo trì. Nhân viên nội bộ vẫn có thể truy cập <code>Pharmacy/auth/login</code> để đăng nhập.</span>
                            
                            <!-- Maintenance Message (Only shows when maintenance is checked/related) -->
                            <div style="margin-top: 15px;">
                                <label class="admin-label" style="font-size: 0.85rem;">Thông báo hiển thị cho khách hàng</label>
                                <textarea name="maintenance_message" class="admin-input" rows="3" placeholder="Xin lỗi quý khách, hệ thống đang tạm ngưng để nâng cấp. Vui lòng quay lại sau ít phút..."><?= htmlspecialchars($settings['maintenance_message'] ?? 'Hệ thống đang được bảo trì nâng cấp. Vui lòng quay lại sau.') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Toggle: Disable Orders -->
                    <div style="display: flex; align-items: flex-start; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--admin-border);">
                        <div style="padding-top: 2px;">
                            <input type="checkbox" name="disable_checkout" id="setting_checkout" class="admin-input" style="width: 20px; height: 20px; cursor: pointer; accent-color: var(--warning);" <?= !empty($settings['disable_checkout']) ? 'checked' : '' ?>>
                        </div>
                        <div>
                            <label for="setting_checkout" style="font-weight: 600; color: var(--admin-text); cursor: pointer; display: block;">Tạm ngưng nhận đơn hàng mới</label>
                            <span style="font-size: 0.85rem; color: var(--admin-muted);">Khách hàng vẫn xem được sản phẩm nhưng nút Thanh toán/Đặt hàng bị vô hiệu hóa.</span>
                        </div>
                    </div>

                    <!-- Toggle: Disable Registration -->
                    <div style="display: flex; align-items: flex-start; gap: 15px; padding: 15px 0;">
                        <div style="padding-top: 2px;">
                            <input type="checkbox" name="disable_registration" id="setting_registration" class="admin-input" style="width: 20px; height: 20px; cursor: pointer;" <?= !empty($settings['disable_registration']) ? 'checked' : '' ?>>
                        </div>
                        <div>
                            <label for="setting_registration" style="font-weight: 600; color: var(--admin-text); cursor: pointer; display: block;">Tạm khóa đăng ký thành viên mới</label>
                            <span style="font-size: 0.85rem; color: var(--admin-muted);">Chức năng tạo tài khoản Khách hàng mới sẽ bị tắt.</span>
                        </div>
                    </div>

                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="fas fa-save"></i> Lưu cấu hình
                </button>
            </div>
        </form>
    </div>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
