<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<!-- Page Header -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">
            <i class="fas fa-user-plus" style="color: var(--admin-accent); margin-right: 8px;"></i>Thêm tài khoản mới
        </h1>
        <p class="admin-page-desc">Tạo tài khoản người dùng và thiết lập quyền truy cập hệ thống</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/users" class="btn-admin btn-admin-secondary">
            <i class="fas fa-arrow-left"></i> Trở về danh sách
        </a>
    </div>
</div>

<!-- Form Card -->
<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <div class="card-icon" style="background: #f0fdf4; color: var(--admin-accent);">
                <i class="fas fa-id-card"></i>
            </div>
            Thông tin tài khoản
        </div>
    </div>

    <div class="admin-card-body">
        <form action="<?= BASE_URL ?>admin/users/store" method="POST">
            <?= $csrf_field ?>

            <!-- Section: Login Info -->
            <div style="margin-bottom: 10px; padding-bottom: 12px; border-bottom: 1px solid var(--admin-border);">
                <h3 style="font-size: .9rem; font-weight: 700; color: var(--admin-text); display: flex; align-items: center; gap: 8px; margin-bottom: 18px;">
                    <span style="width: 28px; height: 28px; background: #f0fdf4; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center; color: var(--admin-accent); font-size: .8rem;">
                        <i class="fas fa-key"></i>
                    </span>
                    Thông tin đăng nhập
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0 20px;">
                    <!-- Username -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="username">
                            Tên tài khoản (Username) <span style="color: var(--admin-danger);">*</span>
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-user" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: .85rem; pointer-events: none;"></i>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="admin-input"
                                style="padding-left: 36px;"
                                placeholder="Nhập tên tài khoản"
                                required
                            >
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="email">
                            Địa chỉ Email <span style="color: var(--admin-danger);">*</span>
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: .85rem; pointer-events: none;"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="admin-input"
                                style="padding-left: 36px;"
                                placeholder="email@example.com"
                                required
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="password">
                            Mật khẩu <span style="color: var(--admin-danger);">*</span>
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: .85rem; pointer-events: none;"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="admin-input"
                                style="padding-left: 36px;"
                                placeholder="Nhập mật khẩu an toàn"
                                required
                            >
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="role_id">
                            Vai trò hệ thống <span style="color: var(--admin-danger);">*</span>
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-user-tag" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: .85rem; pointer-events: none; z-index: 1;"></i>
                            <select
                                id="role_id"
                                name="role_id"
                                class="admin-select"
                                style="padding-left: 36px;"
                                required
                            >
                                <?php foreach ($roles as $id => $name): ?>
                                    <option value="<?= $id ?>" <?= $id == 4 ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- Role hint badges -->
                        <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px;">
                            <span style="font-size: .7rem; padding: 3px 8px; border-radius: 6px; background: #f3e8ff; color: #7c3aed; font-weight: 600;">
                                Quản trị viên: Toàn quyền hệ thống
                            </span>
                            <span style="font-size: .7rem; padding: 3px 8px; border-radius: 6px; background: #e0f2fe; color: #0369a1; font-weight: 600;">
                                Dược sĩ: Chuyên môn &amp; Bán hàng
                            </span>
                            <span style="font-size: .7rem; padding: 3px 8px; border-radius: 6px; background: #fef9c3; color: #a16207; font-weight: 600;">
                                Chủ cửa hàng: Quản lý &amp; Nhập hàng
                            </span>
                            <span style="font-size: .7rem; padding: 3px 8px; border-radius: 6px; background: #dcfce7; color: #16a34a; font-weight: 600;">
                                Khách hàng: Người mua hàng
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Personal Info -->
            <div style="margin-top: 22px; margin-bottom: 10px;">
                <h3 style="font-size: .9rem; font-weight: 700; color: var(--admin-text); display: flex; align-items: center; gap: 8px; margin-bottom: 18px;">
                    <span style="width: 28px; height: 28px; background: #f0fdf4; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center; color: var(--admin-accent); font-size: .8rem;">
                        <i class="fas fa-address-book"></i>
                    </span>
                    Thông tin cá nhân
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0 20px;">
                    <!-- Full Name -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="full_name">
                            Họ và tên đầy đủ <span style="color: var(--admin-danger);">*</span>
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-signature" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: .85rem; pointer-events: none;"></i>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                class="admin-input"
                                style="padding-left: 36px;"
                                placeholder="Nhập đầy đủ họ tên"
                                required
                            >
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="admin-form-group">
                        <label class="admin-label" for="phone">Số điện thoại</label>
                        <div style="position: relative;">
                            <i class="fas fa-phone-alt" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: .85rem; pointer-events: none;"></i>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="admin-input"
                                style="padding-left: 36px;"
                                placeholder="09xx xxx xxx"
                            >
                        </div>
                    </div>

                    <!-- Address (full width) -->
                    <div class="admin-form-group" style="grid-column: span 2;">
                        <label class="admin-label" for="address">Địa chỉ liên hệ</label>
                        <div style="position: relative;">
                            <i class="fas fa-map-marker-alt" style="position: absolute; left: 12px; top: 14px; color: var(--admin-muted); font-size: .85rem; pointer-events: none;"></i>
                            <textarea
                                id="address"
                                name="address"
                                class="admin-textarea"
                                style="padding-left: 36px; min-height: 80px;"
                                placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố..."
                            ></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px; padding-top: 20px; border-top: 1px solid var(--admin-border);">
                <a href="<?= BASE_URL ?>admin/users" class="btn-admin btn-admin-secondary">
                    <i class="fas fa-times"></i> Hủy bỏ
                </a>
                <button type="reset" class="btn-admin btn-admin-secondary">
                    <i class="fas fa-redo-alt"></i> Làm mới
                </button>
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="fas fa-save"></i> Tạo tài khoản
                </button>
            </div>

        </form>
    </div>
</div>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
