<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<!-- Alert Messages -->
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert-admin alert-admin-success animate-fade-up" style="margin-bottom: 16px; padding: 14px 20px; background: #e8f5e9; color: #2e7d32; border-radius: var(--radius); border-left: 4px solid var(--green); display: flex; align-items: center; gap: 10px;">
        <span>✅</span> <?= $_SESSION['success_message'] ?> <?php unset($_SESSION['success_message']); ?>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert-admin alert-admin-danger animate-fade-up" style="margin-bottom: 16px; padding: 14px 20px; background: #ffebee; color: #c62828; border-radius: var(--radius); border-left: 4px solid var(--red); display: flex; align-items: center; gap: 10px;">
        <span>❌</span> <?= $_SESSION['error_message'] ?> <?php unset($_SESSION['error_message']); ?>
    </div>
<?php endif; ?>

<!-- Page Header -->
<div class="admin-page-header animate-fade-up">
    <div>
        <h1 class="admin-page-title">Danh mục sản phẩm</h1>
        <p class="admin-page-desc">Quản lý các danh mục và phân loại sản phẩm thuốc trong hệ thống</p>
    </div>
    <div class="admin-page-actions">
        <button class="btn-admin btn-admin-primary" onclick="showAddModal()">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 6px;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Thêm danh mục mới
        </button>
    </div>
</div>

<!-- Categories Table -->
<div class="admin-card animate-fade-up">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Tên danh mục</th>
                    <th>Danh mục cha</th>
                    <th>Mô tả</th>
                    <th style="text-align: right; width: 160px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td>
                            <span style="font-weight: 600; color: var(--green);">#<?= $c['category_id'] ?></span>
                        </td>
                        <td>
                            <span style="font-weight: 600; color: var(--dark);"><?= htmlspecialchars($c['category_name']) ?></span>
                        </td>
                        <td>
                            <?php if ($c['parent_name']): ?>
                                <span class="badge" style="background: #e8f0fe; color: var(--blue); border-radius: 20px; font-weight: 500;">
                                    📁 <?= htmlspecialchars($c['parent_name']) ?>
                                </span>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 0.875rem; font-style: italic;">Danh mục gốc</span>
                            <?php endif; ?>
                        </td>
                        <td style="max-width: 320px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: var(--text-muted);">
                            <?= htmlspecialchars($c['description'] ?: '—') ?>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <button class="btn-admin btn-admin-secondary btn-admin-sm"
                                        onclick='editCategory(<?= json_encode($c) ?>)'>
                                    ✏️ Sửa
                                </button>
                                <button class="btn-admin btn-admin-danger btn-admin-sm"
                                        onclick="deleteCategory(<?= $c['category_id'] ?>)">
                                    🗑️ Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 50px 20px; color: var(--text-muted);">
                            <div style="font-size: 2.5rem; margin-bottom: 12px;">📂</div>
                            <p style="font-size: 1rem; margin: 0;">Chưa có danh mục nào. Hãy thêm danh mục đầu tiên!</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm / Sửa Danh mục -->
<div id="categoryModal" style="display: none; position: fixed; z-index: 9999; inset: 0; background: rgba(0,0,0,0.45); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center;">
    <div style="background: #fff; width: 100%; max-width: 520px; border-radius: 16px; padding: 36px 32px 28px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); position: relative; margin: 20px;">

        <!-- Close button -->
        <button onclick="closeModal()" style="position: absolute; top: 16px; right: 18px; background: none; border: none; font-size: 1.4rem; color: var(--text-muted); cursor: pointer; line-height: 1;" title="Đóng">×</button>

        <!-- Modal title -->
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 28px;">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, var(--green-light), var(--green)); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">📂</div>
            <h2 id="modalTitle" style="margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--dark);">Thêm danh mục mới</h2>
        </div>

        <form id="categoryForm" method="POST" action="<?= BASE_URL ?>admin/general/addCategory">
            <?= $csrf_field ?>
            <input type="hidden" name="category_id" id="edit_category_id">

            <div class="admin-form-group">
                <label class="admin-label" for="modal_name">
                    Tên danh mục <span style="color: var(--red);">*</span>
                </label>
                <input type="text" name="category_name" id="modal_name"
                       class="admin-input" required
                       placeholder="VD: Thuốc kháng sinh, Vitamin & Thực phẩm chức năng...">
            </div>

            <div class="admin-form-group">
                <label class="admin-label" for="modal_parent">Danh mục cha</label>
                <select name="parent_category_id" id="modal_parent" class="admin-select">
                    <option value="">— Không có (Danh mục gốc) —</option>
                    <?php foreach ($categories as $pc): ?>
                        <option value="<?= $pc['category_id'] ?>"><?= htmlspecialchars($pc['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="admin-form-group">
                <label class="admin-label" for="modal_description">Mô tả</label>
                <textarea name="description" id="modal_description"
                          class="admin-textarea"
                          rows="3"
                          placeholder="Mô tả ngắn gọn về danh mục này..."></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px;">
                <button type="button" onclick="closeModal()" class="btn-admin btn-admin-secondary">Hủy bỏ</button>
                <button type="submit" class="btn-admin btn-admin-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 5px;"><path d="M5 13l4 4L19 7"/></svg>
                    Lưu thông tin
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Form ẩn để xóa -->
<form id="deleteForm" action="<?= BASE_URL ?>admin/general/deleteCategory" method="POST" style="display: none;">
    <?= $csrf_field ?>
    <input type="hidden" name="category_id" id="delete_category_id">
</form>

<script>
const modal = document.getElementById('categoryModal');
const form  = document.getElementById('categoryForm');
const modalTitle = document.getElementById('modalTitle');

function showAddModal() {
    modalTitle.innerText = 'Thêm danh mục mới';
    form.action = '<?= BASE_URL ?>admin/general/addCategory';
    document.getElementById('edit_category_id').value = '';
    document.getElementById('modal_name').value = '';
    document.getElementById('modal_description').value = '';
    document.getElementById('modal_parent').value = '';
    // Re-enable all options
    Array.from(document.getElementById('modal_parent').options).forEach(opt => opt.disabled = false);
    modal.style.display = 'flex';
}

function editCategory(category) {
    modalTitle.innerText = 'Chỉnh sửa danh mục';
    form.action = '<?= BASE_URL ?>admin/general/updateCategory';
    document.getElementById('edit_category_id').value = category.category_id;
    document.getElementById('modal_name').value = category.category_name;
    document.getElementById('modal_description').value = category.description || '';
    document.getElementById('modal_parent').value = category.parent_category_id || '';

    // Disable self-parenting
    Array.from(document.getElementById('modal_parent').options).forEach(opt => {
        opt.disabled = (opt.value == category.category_id);
    });

    modal.style.display = 'flex';
}

function closeModal() {
    modal.style.display = 'none';
}

function deleteCategory(id) {
    Swal.fire({
        title: 'Xác nhận xóa?',
        text: 'Hệ thống sẽ kiểm tra ràng buộc sản phẩm trước khi xóa danh mục này. Thao tác không thể hoàn tác!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '🗑️ Xóa danh mục',
        cancelButtonText: 'Hủy bỏ'
    }).then(result => {
        if (result.isConfirmed) {
            document.getElementById('delete_category_id').value = id;
            document.getElementById('deleteForm').submit();
        }
    });
}

// Close modal when clicking backdrop
window.onclick = function(event) {
    if (event.target === modal) {
        closeModal();
    }
};
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
