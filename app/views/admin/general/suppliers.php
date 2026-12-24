<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<!-- Page Header -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="fas fa-truck-loading" style="color: var(--admin-accent); margin-right: 8px;"></i>Quản lý Nhà cung cấp</h1>
        <p class="admin-page-desc">Danh sách đối tác cung cấp sỉ và nhập kho</p>
    </div>
    <div class="admin-page-actions">
        <button class="btn-admin btn-admin-primary" onclick="openModal('add')">
            <i class="fas fa-plus"></i> Thêm Nhà cung cấp
        </button>
    </div>
</div>

<!-- Main Table Card -->
<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <div class="card-icon" style="background: #fef3c7; color: #d97706;">
                <i class="fas fa-boxes"></i>
            </div>
            Danh sách Nhà cung cấp
            <span class="badge badge-warning"><?= count($suppliers) ?> đối tác</span>
        </div>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">#ID</th>
                    <th>Nhà cung cấp</th>
                    <th>Người liên hệ</th>
                    <th>Điện thoại & Email</th>
                    <th>Mã số thuế</th>
                    <th>Địa chỉ</th>
                    <th style="width: 180px; text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($suppliers)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                            <i class="fas fa-truck" style="font-size: 2.5rem; margin-bottom: 10px; display: block; opacity: 0.3;"></i>
                            Chưa có dữ liệu nhà cung cấp
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($suppliers as $s): ?>
                        <tr>
                            <td><span style="font-weight: 700; color: var(--admin-muted); font-size: .8rem;">#<?= $s['supplier_id'] ?></span></td>
                            <td style="font-weight: 600; color: var(--admin-text);"><?= htmlspecialchars($s['supplier_name']) ?></td>
                            <td><?= htmlspecialchars($s['contact_person'] ?: '—') ?></td>
                            <td>
                                <div><?= htmlspecialchars($s['phone'] ?: '—') ?></div>
                                <div style="font-size: .75rem; color: var(--admin-muted);"><?= htmlspecialchars($s['email'] ?: '—') ?></div>
                            </td>
                            <td><span style="font-family: monospace; color: var(--admin-secondary);"><?= htmlspecialchars($s['tax_code'] ?: '—') ?></span></td>
                            <td>
                                <div style="font-size: .8rem; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($s['address']) ?>">
                                    <?= htmlspecialchars($s['address'] ?: '—') ?>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-admin btn-admin-sm btn-admin-secondary" 
                                        onclick="openModal('edit', <?= htmlspecialchars(json_encode($s)) ?>)">
                                    <i class="fas fa-edit"></i> Sửa
                                </button>
                                
                                <form action="<?= BASE_URL ?>admin/general/deleteSupplier" method="POST" style="display:inline;" id="delForm_<?= $s['supplier_id'] ?>">
                                    <?= $csrf_field ?>
                                    <input type="hidden" name="supplier_id" value="<?= $s['supplier_id'] ?>">
                                    <button type="button" class="btn-admin btn-admin-sm btn-admin-danger" onclick="confirmDelete(<?= $s['supplier_id'] ?>)">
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
<div id="supplierModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: #fff; width: 100%; max-width: 600px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 id="modalTitle" style="margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--admin-text);">Thêm Nhà cung cấp</h3>
            <button type="button" onclick="closeModal()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--admin-muted);"><i class="fas fa-times"></i></button>
        </div>
        <div style="padding: 24px;">
            <form id="supplierForm" action="<?= BASE_URL ?>admin/general/addSupplier" method="POST">
                <?= $csrf_field ?>
                <input type="hidden" name="supplier_id" id="supplier_id">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="admin-form-group" style="grid-column: span 2;">
                        <label class="admin-label">Tên nhà cung cấp <span style="color: var(--admin-danger);">*</span></label>
                        <input type="text" name="supplier_name" id="supplier_name" class="admin-input" required placeholder="Ví dụ: Công ty Dược liệu TW2">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Người liên hệ</label>
                        <input type="text" name="contact_person" id="contact_person" class="admin-input" placeholder="Họ tên người đại diện">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Mã số thuế</label>
                        <input type="text" name="tax_code" id="tax_code" class="admin-input" placeholder="MST công ty">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Số điện thoại</label>
                        <input type="tel" name="phone" id="phone" class="admin-input" placeholder="09xxxx">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Email</label>
                        <input type="email" name="email" id="email" class="admin-input" placeholder="contact@...">
                    </div>

                    <div class="admin-form-group" style="grid-column: span 2;">
                        <label class="admin-label">Địa chỉ</label>
                        <textarea name="address" id="address" class="admin-textarea" rows="2" placeholder="Địa chỉ chi tiết..."></textarea>
                    </div>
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
const modal = document.getElementById('supplierModal');
const form = document.getElementById('supplierForm');
const modalTitle = document.getElementById('modalTitle');
const btnSubmit = document.getElementById('btnSubmit');

function openModal(mode, data = null) {
    if (mode === 'add') {
        modalTitle.textContent = 'Thêm Nhà cung cấp mới';
        form.action = '<?= BASE_URL ?>admin/general/addSupplier';
        form.reset();
        document.getElementById('supplier_id').value = '';
        btnSubmit.innerHTML = '<i class="fas fa-plus"></i> Thêm mới';
    } else {
        modalTitle.textContent = 'Cập nhật Nhà cung cấp';
        form.action = '<?= BASE_URL ?>admin/general/updateSupplier';
        document.getElementById('supplier_id').value = data.supplier_id;
        document.getElementById('supplier_name').value = data.supplier_name;
        document.getElementById('contact_person').value = data.contact_person || '';
        document.getElementById('phone').value = data.phone || '';
        document.getElementById('email').value = data.email || '';
        document.getElementById('tax_code').value = data.tax_code || '';
        document.getElementById('address').value = data.address || '';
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
        text: 'Bạn có chắc chắn muốn xóa nhà cung cấp này? Sẽ bị chặn nếu đang có phiếu nhập kho pending.',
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
