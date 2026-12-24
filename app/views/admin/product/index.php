<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="admin-page-header animate-fade-up">
    <div>
        <div class="admin-page-title">💊 Danh sách sản phẩm</div>
        <div class="admin-page-desc">Quản lý toàn bộ danh mục thuốc và sản phẩm trong hệ thống</div>
    </div>
    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/product/create" class="btn-admin btn-admin-primary">
            ＋ Thêm sản phẩm mới
        </a>
    </div>
</div>

<!-- BỘ LỌC TÌM KIẾM -->
<div class="admin-card animate-fade-up" style="margin-bottom: 20px;">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <span class="card-icon">🔍</span> Tìm kiếm & Lọc
        </div>
    </div>
    <div class="admin-card-body">
        <form action="<?= BASE_URL ?>admin/product" method="GET">
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 12px; align-items: end;">
                <div class="admin-form-group" style="margin-bottom: 0;">
                    <label class="admin-label">Tên sản phẩm / ID</label>
                    <input
                        type="text"
                        name="q"
                        class="admin-input"
                        placeholder="Tìm tên sản phẩm hoặc ID..."
                        value="<?= htmlspecialchars($q ?? '') ?>"
                    >
                </div>
                <div class="admin-form-group" style="margin-bottom: 0;">
                    <label class="admin-label">Danh mục</label>
                    <select name="category_id" class="admin-select">
                        <option value="">Tất cả danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>"
                                <?= (isset($category_id) && $category_id == $cat['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="admin-form-group" style="margin-bottom: 0;">
                    <label class="admin-label">Loại thuốc</label>
                    <select name="is_rx" class="admin-select">
                        <option value="">Tất cả loại</option>
                        <option value="1" <?= (isset($is_rx) && $is_rx === '1') ? 'selected' : '' ?>>Thuốc kê đơn (Rx)</option>
                        <option value="0" <?= (isset($is_rx) && $is_rx === '0') ? 'selected' : '' ?>>Không kê đơn (OTC)</option>
                    </select>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn-admin btn-admin-primary">🔍 Tìm</button>
                    <a href="<?= BASE_URL ?>admin/product" class="btn-admin btn-admin-secondary">✕ Xóa lọc</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- BẢNG SẢN PHẨM -->
<div class="admin-card animate-fade-up">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <span class="card-icon">📋</span>
            Danh sách sản phẩm
            <span class="badge badge-secondary" style="margin-left: 6px;"><?= count($products) ?> sản phẩm</span>
        </div>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 50px;">Ảnh</th>
                    <th>Sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá bán</th>
                    <th>Loại</th>
                    <th>Trạng thái</th>
                    <th style="width: 160px; text-align: center;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                            <div style="font-size: 2.5rem; margin-bottom: 10px;">🔍</div>
                            <div>Không tìm thấy sản phẩm nào</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <span style="font-weight: 600; color: var(--admin-muted); font-size: .8rem;">#<?= $p['product_id'] ?></span>
                            </td>
                            <td>
                                <?php if (!empty($p['image_url'])): ?>
                                    <img
                                        src="<?= BASE_URL ?>public/img/products/<?= htmlspecialchars($p['image_url']) ?>"
                                        alt="<?= htmlspecialchars($p['product_name']) ?>"
                                        style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px; border: 1px solid var(--admin-border);"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                    >
                                    <div style="display:none; width:40px; height:40px; border-radius:8px; background:#f1f5f9; align-items:center; justify-content:center; font-size:1.2rem;">💊</div>
                                <?php else: ?>
                                    <div style="width:40px; height:40px; border-radius:8px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">💊</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--admin-text);"><?= htmlspecialchars($p['product_name']) ?></div>
                                <?php if (!empty($p['generic_name'])): ?>
                                    <div style="font-size: .78rem; color: var(--admin-muted); margin-top: 2px;"><?= htmlspecialchars($p['generic_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="font-size: .85rem;"><?= htmlspecialchars($p['category_name'] ?? '—') ?></span>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: var(--admin-accent);"><?= number_format($p['price']) ?>đ</span>
                                <?php if (!empty($p['discount_percent']) && $p['discount_percent'] > 0): ?>
                                    <div style="font-size: .75rem; color: var(--admin-danger);">-<?= $p['discount_percent'] ?>%</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['is_prescription_required']): ?>
                                    <span class="badge badge-danger">Rx Kê đơn</span>
                                <?php else: ?>
                                    <span class="badge badge-success">OTC</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['is_active']): ?>
                                    <span class="badge badge-success">Đang bán</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Đã ẩn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; align-items: center; justify-content: center;">
                                    <a
                                        href="<?= BASE_URL ?>admin/product/edit?id=<?= $p['product_id'] ?>"
                                        class="btn-admin btn-admin-secondary btn-admin-sm"
                                        title="Chỉnh sửa"
                                    >✏️ Sửa</a>

                                    <!-- Toggle Status: POST form -->
                                    <form
                                        action="<?= BASE_URL ?>admin/product/toggleStatus"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirmToggle(this, <?= $p['is_active'] ? 'true' : 'false' ?>)"
                                    >
                                        <?= $csrf_field ?>
                                        <input type="hidden" name="id" value="<?= $p['product_id'] ?>">
                                        <?php if ($p['is_active']): ?>
                                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm" title="Ngừng kinh doanh">
                                                Ngừng KD
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" class="btn-admin btn-admin-sm" style="background:#dcfce7; color:#16a34a; border:1px solid #bbf7d0;" title="Kích hoạt lại">
                                                Kích hoạt
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmToggle(form, isActive) {
    const action = isActive ? 'NGỪNG KINH DOANH' : 'KÍCH HOẠT';
    const icon   = isActive ? 'warning' : 'question';
    const color  = isActive ? '#ef4444' : '#00904a';

    Swal.fire({
        title: 'Xác nhận thay đổi?',
        text: `Bạn có chắc muốn ${action} sản phẩm này?`,
        icon: icon,
        showCancelButton: true,
        confirmButtonColor: color,
        cancelButtonColor: '#94a3b8',
        confirmButtonText: `Có, ${action}`,
        cancelButtonText: 'Huỷ',
        borderRadius: '12px',
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
    return false;
}
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
