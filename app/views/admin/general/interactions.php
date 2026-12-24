<?php include __DIR__ . '/../../layout/admin_header.php'; ?>

<!-- Page Header -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="fas fa-exclamation-triangle" style="color: var(--admin-accent); margin-right: 8px;"></i>Cảnh báo Tương tác thuốc</h1>
        <p class="admin-page-desc">Thiết lập các cảnh báo tự động khi kê đơn hoặc bán các loại thuốc kỵ nhau</p>
    </div>
    <div class="admin-page-actions">
        <button class="btn-admin btn-admin-primary" onclick="openModal('add')">
            <i class="fas fa-plus"></i> Thêm cảnh báo
        </button>
    </div>
</div>

<!-- Main Table Card -->
<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title">
            <div class="card-icon" style="background: #fee2e2; color: #ef4444;">
                <i class="fas fa-biohazard"></i>
            </div>
            Danh sách tương tác
            <span class="badge badge-danger"><?= count($interactions) ?> cảnh báo</span>
        </div>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">#ID</th>
                    <th style="width: 25%;">Cặp thuốc tương tác (A ↔ B)</th>
                    <th style="width: 15%;">Mức độ nghiêm trọng</th>
                    <th>Mô tả tác dụng phụ</th>
                    <th>Khuyến nghị lâm sàng</th>
                    <th style="width: 180px; text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($interactions)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--admin-muted);">
                            <i class="fas fa-shield-alt" style="font-size: 2.5rem; margin-bottom: 10px; display: block; opacity: 0.3; color: #10b981;"></i>
                            Chưa có dữ liệu cảnh báo tương tác thuốc
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($interactions as $i): ?>
                        <tr>
                            <td><span style="font-weight: 700; color: var(--admin-muted); font-size: .8rem;">#<?= $i['interaction_id'] ?></span></td>
                            <td>
                                <div style="font-weight: 600; color: var(--admin-text); white-space: normal; word-break: break-word;"><?= htmlspecialchars($i['drug_a']) ?></div>
                                <div style="color: var(--admin-danger); font-size: .7rem; margin: 2px 0;"><i class="fas fa-random"></i> Tương tác với</div>
                                <div style="font-weight: 600; color: var(--admin-text); white-space: normal; word-break: break-word;"><?= htmlspecialchars($i['drug_b']) ?></div>
                            </td>
                            <td>
                                <?php
                                $severityMap = [
                                    'mild' => ['Nhẹ', 'badge-success'],
                                    'moderate' => ['Trung bình', 'badge-warning'],
                                    'severe' => ['Nghiêm trọng', 'badge-danger'],
                                    'contraindicated' => ['Chống chỉ định', 'badge-purple']
                                ];
                                $sev = $severityMap[$i['severity']] ?? ['Không rõ', 'badge-secondary'];
                                ?>
                                <span class="badge <?= $sev[1] ?>"><?= $sev[0] ?></span>
                            </td>
                            <td>
                                <div style="font-size: .8rem; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($i['description']) ?>">
                                    <?= htmlspecialchars($i['description'] ?: '—') ?>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: .8rem; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($i['recommendation']) ?>">
                                    <?= htmlspecialchars($i['recommendation'] ?: '—') ?>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-admin btn-admin-sm btn-admin-secondary" 
                                        onclick="openModal('edit', <?= htmlspecialchars(json_encode($i)) ?>)">
                                    <i class="fas fa-edit"></i> Sửa
                                </button>
                                
                                <form action="<?= BASE_URL ?>admin/general/deleteInteraction" method="POST" style="display:inline;" id="delForm_<?= $i['interaction_id'] ?>">
                                    <?= $csrf_field ?>
                                    <input type="hidden" name="interaction_id" value="<?= $i['interaction_id'] ?>">
                                    <button type="button" class="btn-admin btn-admin-sm btn-admin-danger" onclick="confirmDelete(<?= $i['interaction_id'] ?>)">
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
<div id="interactionModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: #fff; width: 100%; max-width: 600px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 id="modalTitle" style="margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--admin-text);">Thêm Cảnh báo Tương tác</h3>
            <button type="button" onclick="closeModal()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--admin-muted);"><i class="fas fa-times"></i></button>
        </div>
        <div style="padding: 24px;">
            <form id="interactionForm" action="<?= BASE_URL ?>admin/general/addInteraction" method="POST">
                <?= $csrf_field ?>
                <input type="hidden" name="interaction_id" id="interaction_id">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <!-- Drug A -->
                    <div class="admin-form-group">
                        <label class="admin-label">Thuốc A <span style="color: var(--admin-danger);">*</span></label>
                        <select name="drug_a_id" id="drug_a_id" class="admin-select" required>
                            <option value="">-- Chọn thuốc A --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['product_id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Drug B -->
                    <div class="admin-form-group">
                        <label class="admin-label">Thuốc B <span style="color: var(--admin-danger);">*</span></label>
                        <select name="drug_b_id" id="drug_b_id" class="admin-select" required>
                            <option value="">-- Chọn thuốc B --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['product_id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Severity -->
                    <div class="admin-form-group" style="grid-column: span 2;">
                        <label class="admin-label">Mức độ nghiêm trọng <span style="color: var(--admin-danger);">*</span></label>
                        <select name="severity" id="severity" class="admin-select" required>
                            <option value="mild">Nhẹ (Mild) - Chỉ cần theo dõi</option>
                            <option value="moderate" selected>Trung bình (Moderate) - Cần điều chỉnh liều hoặc tránh dùng chung</option>
                            <option value="severe">Nghiêm trọng (Severe) - Nguy cơ cao đe dọa tính mạng</option>
                            <option value="contraindicated">Chống chỉ định (Contraindicated) - Tuyệt đối không dùng chung</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="admin-form-group" style="grid-column: span 2;">
                        <label class="admin-label">Mô tả tương tác (Cơ chế, tác dụng phụ)</label>
                        <textarea name="description" id="description" class="admin-textarea" rows="2" placeholder="Thuốc A làm tăng nồng độ thuốc B trong máu gây ra..."></textarea>
                    </div>

                    <!-- Recommendation -->
                    <div class="admin-form-group" style="grid-column: span 2;">
                        <label class="admin-label">Khuyến nghị lâm sàng (Hướng xử lý)</label>
                        <textarea name="recommendation" id="recommendation" class="admin-textarea" rows="2" placeholder="Dùng cách xa nhau ít nhất 2 giờ, hoặc thay thế bằng..."></textarea>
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
const modal = document.getElementById('interactionModal');
const form = document.getElementById('interactionForm');
const modalTitle = document.getElementById('modalTitle');
const btnSubmit = document.getElementById('btnSubmit');

function openModal(mode, data = null) {
    if (mode === 'add') {
        modalTitle.textContent = 'Thêm Cảnh báo Tương tác mới';
        form.action = '<?= BASE_URL ?>admin/general/addInteraction';
        form.reset();
        document.getElementById('interaction_id').value = '';
        btnSubmit.innerHTML = '<i class="fas fa-plus"></i> Thêm mới';
    } else {
        modalTitle.textContent = 'Cập nhật Cảnh báo';
        form.action = '<?= BASE_URL ?>admin/general/updateInteraction';
        document.getElementById('interaction_id').value = data.interaction_id;
        document.getElementById('drug_a_id').value = data.drug_a_id;
        document.getElementById('drug_b_id').value = data.drug_b_id;
        document.getElementById('severity').value = data.severity || 'moderate';
        document.getElementById('description').value = data.description || '';
        document.getElementById('recommendation').value = data.recommendation || '';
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
        text: 'Bạn có chắc chắn muốn xóa cảnh báo tương tác này?',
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
