<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Phiếu nhập kho & Lô hàng mới</h1>
        <p class="admin-page-desc">Tạo phiếu nhập và thiết lập các lô hàng theo quy chuẩn quản lý dược phẩm</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/inventory" class="btn-admin btn-admin-secondary">
            <span>⬅️</span> Quay lại danh sách
        </a>
    </div>
</div>

<form action="<?= BASE_URL ?>admin/inventory/handleImport" method="POST" id="importForm" class="animate-fade-up">
    <?= $csrf_field ?>

    <!-- Thông tin chung -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">
                <span class="admin-card-icon">📋</span>
                Thông tin chung phiếu nhập
            </div>
        </div>
        <div class="admin-card-body">
            <div class="admin-form-row-3">
                <div class="admin-form-group">
                    <label class="admin-label">Nhà cung cấp <span class="req">*</span></label>
                    <input type="text" name="supplier_name" list="suppliersList" required 
                           placeholder="Nhập tên nhà cung cấp..." class="admin-input">
                    <datalist id="suppliersList">
                        <?php foreach ($suppliers as $s): ?>
                            <option value="<?= htmlspecialchars($s['supplier_name']) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Số hóa đơn / Chứng từ <span class="req">*</span></label>
                    <input type="text" name="invoice_number" required placeholder="VD: HD-2026-001" class="admin-input">
                </div>
                <div class="admin-form-group">
                    <label class="admin-label">Ngày nhập kho <span class="req">*</span></label>
                    <input type="date" name="receipt_date" required value="<?= date('Y-m-d') ?>" class="admin-input">
                </div>
            </div>
        </div>
    </div>

    <!-- Chi tiết lô hàng -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">
                <span class="admin-card-icon">📦</span>
                Chi tiết các lô hàng nhập
            </div>
            <div>
                <button type="button" class="btn-admin btn-admin-primary btn-admin-sm" onclick="addRow()">
                    ➕ Thêm dòng sản phẩm
                </button>
            </div>
        </div>
        <div class="admin-card-body p-0">
            <div class="admin-table-wrap">
                <table class="admin-table" id="itemsTable">
                    <thead>
                        <tr>
                            <th style="min-width: 250px;">Sản phẩm <span class="req">*</span></th>
                            <th style="width: 120px;">Số lô <span class="req">*</span></th>
                            <th style="width: 160px;">NSX / HSD <span class="req">*</span></th>
                            <th style="width: 100px; text-align: right;">Số lượng <span class="req">*</span></th>
                            <th style="width: 140px; text-align: right;">Giá nhập <span class="req">*</span></th>
                            <th style="width: 110px;">Vị trí kho</th>
                            <th style="width: 70px; text-align: center;">Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="products[]" required class="admin-select select2-enable">
                                    <?php 
                                    $preselectedId = $_GET['product_id'] ?? 0;
                                    foreach ($products as $p): 
                                    ?>
                                        <option value="<?= $p['product_id'] ?>" <?= $p['product_id'] == $preselectedId ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($p['product_name']) ?> (<?= htmlspecialchars($p['unit'] ?? 'Đơn vị') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="batch_numbers[]" required placeholder="VD: L01" class="admin-input">
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <div style="display: flex; align-items: center; gap: 4px;">
                                        <span style="font-size: 0.68rem; color: var(--text-muted); width: 28px;">NSX:</span>
                                        <input type="date" name="manufacture_dates[]" required class="admin-input" style="padding: 4px 8px; font-size: 0.78rem;">
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 4px;">
                                        <span style="font-size: 0.68rem; color: var(--text-muted); width: 28px;">HSD:</span>
                                        <input type="date" name="expiry_dates[]" required class="admin-input" style="padding: 4px 8px; font-size: 0.78rem;">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="number" name="quantities[]" step="any" min="0.01" required 
                                       class="admin-input quantity-input" style="text-align: right;" placeholder="0">
                            </td>
                            <td>
                                <input type="number" name="purchase_prices[]" step="any" min="1" required 
                                       class="admin-input price-input" style="text-align: right;" placeholder="0">
                            </td>
                            <td>
                                <input type="text" name="storage_locations[]" class="admin-input" placeholder="Kệ A1">
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-admin btn-admin-danger btn-admin-xs remove-row-btn" onclick="removeRow(this)" disabled style="cursor: not-allowed; opacity: 0.5;">
                                    ❌
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card-body" style="background: #fafafa; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <span class="admin-label" style="margin-bottom: 2px;">Tổng giá trị phiếu nhập (VNĐ):</span>
                <div style="display: flex; align-items: baseline; gap: 4px;">
                    <input type="number" name="total_amount" id="total_amount" readonly 
                           style="border: none; background: transparent; font-weight: 800; font-size: 1.6rem; color: var(--green); width: 250px; outline: none;" value="0">
                    <span style="font-weight: 800; font-size: 1.2rem; color: var(--green);">đ</span>
                </div>
            </div>
            <div style="display: flex; gap: 12px;">
                <a href="<?= BASE_URL ?>admin/inventory" class="btn-admin btn-admin-secondary" onclick="return confirm('Bạn có chắc muốn hủy thao tác? Các dữ liệu đã nhập sẽ bị xóa.');">
                    Hủy bỏ
                </a>
                <button type="submit" class="btn-admin btn-admin-primary">
                    💾 Hoàn tất nhập kho
                </button>
            </div>
        </div>
    </div>
</form>

<script>
function calculateTotal() {
    let total = 0;
    const rows = document.querySelectorAll('#itemsTable tbody tr');
    rows.forEach(row => {
        const qtyInput = row.querySelector('.quantity-input');
        const priceInput = row.querySelector('.price-input');
        const qty = parseFloat(qtyInput ? qtyInput.value : 0) || 0;
        const price = parseFloat(priceInput ? priceInput.value : 0) || 0;
        total += (qty * price);
    });
    document.getElementById('total_amount').value = total.toString();
}

function addRow() {
    const tbody = document.querySelector('#itemsTable tbody');
    const firstRow = tbody.querySelector('tr');
    const newRow = firstRow.cloneNode(true);
    
    // Clear values in the new row
    newRow.querySelectorAll('input').forEach(input => {
        if (input.name !== 'total_amount') {
            input.value = '';
        }
    });
    
    // Restore default placeholder and state
    const qtyInput = newRow.querySelector('.quantity-input');
    const priceInput = newRow.querySelector('.price-input');
    if (qtyInput) qtyInput.value = '';
    if (priceInput) priceInput.value = '';
    
    // Attach event listeners
    newRow.querySelectorAll('.quantity-input, .price-input').forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
    
    tbody.appendChild(newRow);
    updateRemoveButtons();
    calculateTotal();
}

function removeRow(button) {
    const tbody = document.querySelector('#itemsTable tbody');
    const row = button.closest('tr');
    if (tbody.querySelectorAll('tr').length > 1) {
        row.remove();
        updateRemoveButtons();
        calculateTotal();
    }
}

function updateRemoveButtons() {
    const tbody = document.querySelector('#itemsTable tbody');
    const buttons = tbody.querySelectorAll('.remove-row-btn');
    if (buttons.length === 1) {
        buttons[0].disabled = true;
        buttons[0].style.cursor = 'not-allowed';
        buttons[0].style.opacity = '0.5';
    } else {
        buttons.forEach(btn => {
            btn.disabled = false;
            btn.style.cursor = 'pointer';
            btn.style.opacity = '1';
        });
    }
}

// Initial binding
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.quantity-input, .price-input').forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
    updateRemoveButtons();
});
</script>

<?php include __DIR__ . '/../../layout/admin_footer.php'; ?>
