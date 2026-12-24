<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<style>
.product-form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 22px;
    align-items: start;
}
.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.image-drop-zone {
    border: 2px dashed var(--admin-border);
    border-radius: 10px;
    padding: 24px 16px;
    text-align: center;
    cursor: pointer;
    transition: all var(--admin-transition);
    background: #fafafa;
    position: relative;
    overflow: hidden;
}
.image-drop-zone:hover {
    border-color: var(--admin-accent);
    background: #f0fdf6;
}
.image-drop-zone img {
    max-width: 100%;
    max-height: 180px;
    object-fit: contain;
    border-radius: 8px;
    margin: 10px auto 0;
    display: block;
}
.price-preview-box {
    background: linear-gradient(135deg, #f0fdf6, #dcfce7);
    border: 1px solid #bbf7d0;
    border-radius: 10px;
    padding: 14px 16px;
    margin-top: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.price-preview-label { font-size: .78rem; color: #16a34a; font-weight: 600; }
.price-preview-value { font-size: 1.1rem; font-weight: 800; color: #15803d; }
@media (max-width: 900px) {
    .product-form-grid { grid-template-columns: 1fr; }
    .form-row-2 { grid-template-columns: 1fr; }
}
</style>

<div class="admin-page-header animate-fade-up">
    <div>
        <div class="admin-page-title">✏️ Chỉnh sửa sản phẩm #<?= $product['product_id'] ?></div>
        <div class="admin-page-desc">Cập nhật thông tin chi tiết cho sản phẩm: <strong><?= htmlspecialchars($product['product_name']) ?></strong></div>
    </div>
    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/product" class="btn-admin btn-admin-secondary">
            ← Quay lại danh sách
        </a>
    </div>
</div>

<form action="<?= BASE_URL ?>admin/product/update" method="POST" enctype="multipart/form-data">
    <?= $csrf_field ?>
    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
    <input type="hidden" name="old_image" value="<?= $product['image_url'] ?>">

    <div class="product-form-grid animate-fade-up">

        <!-- ==================== CỘT TRÁI ==================== -->
        <div>

            <!-- THÔNG TIN CƠ BẢN -->
            <div class="admin-card" style="margin-bottom: 20px;">
                <div class="admin-card-header">
                    <div class="admin-card-title"><span class="card-icon">📝</span> Thông tin cơ bản</div>
                </div>
                <div class="admin-card-body">

                    <div class="admin-form-group">
                        <label class="admin-label" for="product_name">Tên sản phẩm (Tên biệt dược) <span style="color:var(--admin-danger)">*</span></label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            class="admin-input"
                            value="<?= htmlspecialchars($product['product_name']) ?>"
                            required
                        >
                    </div>

                    <div class="form-row-2">
                        <div class="admin-form-group">
                            <label class="admin-label" for="generic_name">Tên hoạt chất (Generic Name)</label>
                            <input
                                type="text"
                                id="generic_name"
                                name="generic_name"
                                class="admin-input"
                                value="<?= htmlspecialchars($product['generic_name']) ?>"
                                placeholder="Ví dụ: Paracetamol + Caffeine"
                            >
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label" for="unit">Đơn vị tính</label>
                            <input
                                type="text"
                                id="unit"
                                name="unit"
                                class="admin-input"
                                value="<?= htmlspecialchars($product['unit']) ?>"
                                placeholder="Viên, Hộp, Chai..."
                            >
                        </div>
                    </div>

                </div>
            </div>

            <!-- DANH MỤC & NHÀ SẢN XUẤT -->
            <div class="admin-card" style="margin-bottom: 20px;">
                <div class="admin-card-header">
                    <div class="admin-card-title"><span class="card-icon">🏷️</span> Danh mục & Nhà sản xuất</div>
                </div>
                <div class="admin-card-body">

                    <div class="form-row-2">
                        <div class="admin-form-group">
                            <label class="admin-label" for="category_id">Danh mục thuốc <span style="color:var(--admin-danger)">*</span></label>
                            <select id="category_id" name="category_id" class="admin-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['category_id'] ?>" <?= $product['category_id'] == $cat['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-label" for="manufacturer_id">Nhà sản xuất <span style="color:var(--admin-danger)">*</span></label>
                            <select id="manufacturer_id" name="manufacturer_id" class="admin-select" required>
                                <?php foreach ($manufacturers as $man): ?>
                                    <option value="<?= $man['manufacturer_id'] ?>" <?= $product['manufacturer_id'] == $man['manufacturer_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($man['manufacturer_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <!-- THÔNG TIN CHUYÊN MÔN -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="admin-card-title"><span class="card-icon">🔬</span> Thông tin chuyên môn</div>
                </div>
                <div class="admin-card-body">

                    <div class="admin-form-group">
                        <label class="admin-label" for="dosage_form">Dạng bào chế</label>
                        <input
                            type="text"
                            id="dosage_form"
                            name="dosage_form"
                            class="admin-input"
                            value="<?= htmlspecialchars($product['dosage_form']) ?>"
                            placeholder="Viên nén bao phim, Siro, Viên nang..."
                        >
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label" for="indications">Chỉ định & Công dụng</label>
                        <textarea
                            id="indications"
                            name="indications"
                            class="admin-textarea"
                            rows="5"
                            placeholder="Mô tả công dụng chính, chỉ định điều trị của thuốc..."
                        ><?= htmlspecialchars($product['indications']) ?></textarea>
                    </div>

                </div>
            </div>

        </div><!-- /CỘT TRÁI -->

        <!-- ==================== CỘT PHẢI (SIDEBAR) ==================== -->
        <div>

            <!-- GIÁ & KHUYẾN MÃI -->
            <div class="admin-card" style="margin-bottom: 20px;">
                <div class="admin-card-header">
                    <div class="admin-card-title"><span class="card-icon">💰</span> Giá & Khuyến mãi</div>
                </div>
                <div class="admin-card-body">

                    <div class="admin-form-group">
                        <label class="admin-label" for="price">Giá bán lẻ (VNĐ) <span style="color:var(--admin-danger)">*</span></label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            class="admin-input"
                            value="<?= $product['price'] ?>"
                            placeholder="0"
                            min="1"
                            required
                            oninput="updatePricePreview()"
                            style="font-weight: 700; font-size: 1rem; color: var(--admin-accent);"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label" for="discount_percent">Giảm giá (%)</label>
                        <input
                            type="number"
                            id="discount_percent"
                            name="discount_percent"
                            class="admin-input"
                            value="<?= $product['discount_percent'] ?>"
                            min="0"
                            max="100"
                            oninput="updatePricePreview()"
                        >
                    </div>

                    <div class="price-preview-box" id="pricePreviewBox">
                        <span class="price-preview-label">💡 Giá sau giảm:</span>
                        <span class="price-preview-value" id="pricePreviewValue">—</span>
                    </div>

                </div>
            </div>

            <!-- HÌNH ẢNH -->
            <div class="admin-card" style="margin-bottom: 20px;">
                <div class="admin-card-header">
                    <div class="admin-card-title"><span class="card-icon">🖼️</span> Hình ảnh đại diện</div>
                </div>
                <div class="admin-card-body">
                    <div class="image-drop-zone" onclick="document.getElementById('productImage').click()">
                        <?php 
                        $imgSrc = $product['image_url'] ? BASE_URL . 'public/img/products/' . $product['image_url'] : '';
                        ?>
                        <div id="uploadPlaceholder" style="<?= $imgSrc ? 'display: none;' : '' ?>">
                            <div style="font-size: 2rem; margin-bottom: 8px;">📸</div>
                            <div style="font-size: .85rem; color: var(--admin-muted);">Click để thay đổi ảnh</div>
                            <div style="font-size: .75rem; color: var(--admin-muted); margin-top: 4px;">(JPG, PNG, WEBP)</div>
                        </div>
                        <img id="previewImg" src="<?= $imgSrc ?>" alt="Xem trước" style="<?= $imgSrc ? 'display: block;' : 'display: none;' ?>">
                        <input
                            type="file"
                            name="image"
                            id="productImage"
                            hidden
                            accept="image/*"
                            onchange="previewFile()"
                        >
                    </div>
                </div>
            </div>

            <!-- PHÂN LOẠI QUẢN LÝ -->
            <div class="admin-card" style="margin-bottom: 20px;">
                <div class="admin-card-header">
                    <div class="admin-card-title"><span class="card-icon">⚙️</span> Phân loại bán hàng</div>
                </div>
                <div class="admin-card-body">

                    <div class="admin-form-group">
                        <label class="admin-label" for="sale_type">Loại thuốc</label>
                        <select id="sale_type" name="sale_type" class="admin-select">
                            <option value="otc" <?= $product['sale_type'] === 'otc' ? 'selected' : '' ?>>OTC — Không kê đơn</option>
                            <option value="prescription" <?= $product['sale_type'] === 'prescription' ? 'selected' : '' ?>>Rx — Thuốc kê đơn</option>
                        </select>
                    </div>

                    <div style="font-size: .78rem; color: var(--admin-muted); line-height: 1.5; background: #fef9c3; border: 1px solid #fde68a; border-radius: 8px; padding: 10px 12px;">
                        ⚠️ Thuốc kê đơn (Rx) yêu cầu khách hàng upload ảnh đơn thuốc khi đặt hàng.
                    </div>

                </div>
            </div>

            <!-- NÚT LƯU -->
            <button type="submit" class="btn-admin btn-admin-primary" style="width: 100%; justify-content: center; padding: 13px; font-size: .95rem;">
                🚀 Cập nhật thay đổi
            </button>

        </div><!-- /CỘT PHẢI -->

    </div><!-- /product-form-grid -->
</form>

<script>
function previewFile() {
    const preview     = document.getElementById('previewImg');
    const placeholder = document.getElementById('uploadPlaceholder');
    const file        = document.getElementById('productImage').files[0];

    if (!file) return;

    const reader = new FileReader();
    reader.onloadend = function () {
        preview.src           = reader.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

function updatePricePreview() {
    const price    = parseFloat(document.getElementById('price').value) || 0;
    const discount = parseFloat(document.getElementById('discount_percent').value) || 0;
    const box      = document.getElementById('pricePreviewBox');
    const val      = document.getElementById('pricePreviewValue');

    if (price > 0) {
        const final = price * (1 - discount / 100);
        val.textContent = new Intl.NumberFormat('vi-VN').format(Math.round(final)) + 'đ';
        box.style.display = 'flex';
    } else {
        box.style.display = 'none';
    }
}

// Chạy lần đầu khi load trang
document.addEventListener('DOMContentLoaded', updatePricePreview);
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
