<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<!-- Page Header -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="fas fa-industry" style="color: var(--admin-accent); margin-right: 8px;"></i>Quản lý Nhà sản xuất</h1>
        <p class="admin-page-desc">Quản lý danh sách các công ty sản xuất dược phẩm và thông tin liên hệ</p>
    </div>
    <div class="admin-page-actions">
        <button class="btn-admin btn-admin-primary" onclick="openModal('add')">
            <i class="fas fa-plus"></i> Thêm Nhà sản xuất
        </button>
    </div>
</div>

<!-- Main Table Card -->
<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <div class="card-icon" style="background: #e0f2fe; color: #0284c7;">
                <i class="fas fa-list-ul"></i>
            </div>
            Danh sách Nhà sản xuất
            <span class="badge badge-info"><?= count($manufacturers) ?> hãng</span>
        </div>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">#ID</th>
                    <th>Tên nhà sản xuất</th>
                    <th>Quốc gia</th>
                    <th style="width: 180px; text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($manufacturers)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                            <i class="fas fa-industry" style="font-size: 2.5rem; margin-bottom: 10px; display: block; opacity: 0.3;"></i>
                            Chưa có dữ liệu nhà sản xuất
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($manufacturers as $m): ?>
                        <tr>
                            <td><span style="font-weight: 700; color: var(--admin-muted); font-size: .8rem;">#<?= $m['manufacturer_id'] ?></span></td>
                            <td style="font-weight: 600; color: var(--admin-text);"><?= htmlspecialchars($m['manufacturer_name']) ?></td>
                            <td><?= htmlspecialchars($m['country'] ?: '—') ?></td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-admin btn-admin-sm btn-admin-secondary" 
                                        onclick="openModal('edit', <?= htmlspecialchars(json_encode($m)) ?>)">
                                    <i class="fas fa-edit"></i> Sửa
                                </button>
                                
                                <form action="<?= BASE_URL ?>admin/general/deleteManufacturer" method="POST" style="display:inline;" id="delForm_<?= $m['manufacturer_id'] ?>">
                                    <?= $csrf_field ?>
                                    <input type="hidden" name="manufacturer_id" value="<?= $m['manufacturer_id'] ?>">
                                    <button type="button" class="btn-admin btn-admin-sm btn-admin-danger" onclick="confirmDelete(<?= $m['manufacturer_id'] ?>)">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form -->
<div id="manufacturerModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: #fff; width: 100%; max-width: 500px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 id="modalTitle" style="margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--admin-text);">Thêm Nhà sản xuất</h3>
            <button type="button" onclick="closeModal()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--admin-muted);"><i class="fas fa-times"></i></button>
        </div>
        <div style="padding: 24px;">
            <form id="manufacturerForm" action="<?= BASE_URL ?>admin/general/addManufacturer" method="POST">
                <?= $csrf_field ?>
                <input type="hidden" name="manufacturer_id" id="manufacturer_id">
                
                <div class="admin-form-group">
                    <label class="admin-label">Tên nhà sản xuất <span style="color: var(--admin-danger);">*</span></label>
                    <input type="text" name="manufacturer_name" id="manufacturer_name" class="admin-input" required placeholder="Ví dụ: Dược Hậu Giang">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Quốc gia</label>
                    <input type="text" name="country" id="country" class="admin-input" placeholder="Ví dụ: Việt Nam">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Website</label>
                    <input type="url" name="website" id="website" class="admin-input" placeholder="https://...">
                </div>

                <div class="admin-form-group">
                    <label class="admin-label">Thông tin liên hệ</label>
                    <textarea name="contact_info" id="contact_info" class="admin-textarea" rows="3" placeholder="SĐT, Email, Địa chỉ..."></textarea>
                </div>
                
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button type="button" class="btn-admin btn-admin-secondary" onclick="closeModal()">Hủy</button>
                    <button type="submit" class="btn-admin btn-admin-primary" id="btnSubmit">
                        <i class="fas fa-save"></i> Lưu dữ liệu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('manufacturerModal');
const form = document.getElementById('manufacturerForm');
const modalTitle = document.getElementById('modalTitle');
const btnSubmit = document.getElementById('btnSubmit');

function openModal(mode, data = null) {
    if (mode === 'add') {
        modalTitle.textContent = 'Thêm Nhà sản xuất mới';
        form.action = '<?= BASE_URL ?>admin/general/addManufacturer';
        form.reset();
        document.getElementById('manufacturer_id').value = '';
        btnSubmit.innerHTML = '<i class="fas fa-plus"></i> Thêm mới';
    } else {
        modalTitle.textContent = 'Cập nhật Nhà sản xuất';
        form.action = '<?= BASE_URL ?>admin/general/updateManufacturer';
        document.getElementById('manufacturer_id').value = data.manufacturer_id;
        document.getElementById('manufacturer_name').value = data.manufacturer_name;
        document.getElementById('country').value = data.country || '';
        document.getElementById('website').value = data.website || '';
        document.getElementById('contact_info').value = data.contact_info || '';
        btnSubmit.innerHTML = '<i class="fas fa-save"></i> Cập nhật';
    }
    modal.style.display = 'flex';
}

function closeModal() {
    modal.style.display = 'none';
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Xác nhận xóa?',
        text: 'Bạn có chắc chắn muốn xóa nhà sản xuất này? Sẽ không thể xóa nếu có sản phẩm đang nằm trong đơn hàng.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="fas fa-trash"></i> Xóa ngay',
        cancelButtonText: 'Hủy bỏ'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delForm_' + id).submit();
        }
    });
}
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
