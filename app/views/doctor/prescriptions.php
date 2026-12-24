<?php include __DIR__ . '/../layout/admin_header.php'; ?>

<!-- Page Header -->
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="fas fa-file-prescription" style="color: var(--primary); margin-right: 8px;"></i>Phê duyệt đơn thuốc</h1>
        <p class="admin-page-desc">Quản lý và phê duyệt các đơn hàng có toa thuốc từ khách hàng</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>doctor/createPrescription" class="btn-admin btn-admin-primary" style="background: var(--success); border-color: var(--success);">
            <i class="fas fa-plus"></i> Kê đơn thuốc mới
        </a>
    </div>
</div>

<div class="animate-fade-up">
    <?php if (empty($orders)): ?>
        <div class="admin-card">
            <div class="admin-card-body" style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-check-circle" style="font-size: 3rem; color: var(--border-soft); margin-bottom: 16px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; color: var(--text-primary);">Hoàn tất công việc</h3>
                <p style="color: var(--text-muted); margin: 0;">Hiện không có đơn hàng nào cần xử lý toa thuốc.</p>
            </div>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <?php foreach ($orders as $o): ?>
                <?php 
                    $borderColor = 'var(--border-soft)';
                    if ($o['status'] == 'cancelled') $borderColor = 'var(--danger)';
                    elseif ($o['prescription_verified']) $borderColor = 'var(--success)';
                    else $borderColor = 'var(--warning)';
                ?>
                <div class="admin-card" style="border-left: 4px solid <?= $borderColor ?>; margin-bottom: 0;">
                    <div class="admin-card-body" style="display: grid; grid-template-columns: 200px 1fr 220px; gap: 24px; align-items: start; padding: 24px;">
                        
                        <!-- Ảnh đơn thuốc -->
                        <div>
                            <div style="background: var(--bg-page); border: 1px solid var(--border-soft); border-radius: 12px; padding: 8px; text-align: center;">
                                <img src="<?= BASE_URL ?>prescription/view?file=<?= htmlspecialchars($o['prescription_image']) ?>" alt="Đơn thuốc" style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; cursor: zoom-in;" onclick="window.open(this.src)">
                            </div>
                            <div style="text-align: center; margin-top: 10px; font-size: 0.8rem; color: var(--text-muted);">
                                <i class="fas fa-image" style="margin-right: 4px;"></i>Ảnh toa thuốc
                            </div>
                        </div>

                        <!-- Thông tin đơn hàng -->
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                                <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Đơn hàng #<?= $o['order_id'] ?></h3>
                                <?php if ($o['status'] == 'cancelled'): ?>
                                    <span class="badge badge-danger">Đã từ chối</span>
                                <?php elseif ($o['prescription_verified']): ?>
                                    <span class="badge badge-success">Đã phê duyệt</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Chờ xử lý</span>
                                <?php endif; ?>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                                <div style="font-size: 0.95rem;">
                                    <span style="color: var(--text-muted);"><i class="fas fa-user" style="width: 16px; margin-right: 4px;"></i>Khách:</span> 
                                    <strong style="color: var(--text-primary);"><?= htmlspecialchars($o['customer_name']) ?></strong> (<?= htmlspecialchars($o['customer_phone']) ?>)
                                </div>
                                <div style="font-size: 0.95rem;">
                                    <span style="color: var(--text-muted);"><i class="fas fa-clock" style="width: 16px; margin-right: 4px;"></i>Ngày gửi:</span> 
                                    <strong style="color: var(--text-primary);"><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></strong>
                                </div>
                                <div style="font-size: 0.95rem; grid-column: span 2;">
                                    <span style="color: var(--text-muted);"><i class="fas fa-map-marker-alt" style="width: 16px; margin-right: 4px;"></i>Giao đến:</span> 
                                    <strong style="color: var(--text-primary);"><?= htmlspecialchars($o['shipping_address']) ?></strong>
                                </div>
                            </div>
                        
                            <div style="background: var(--bg-page); border-radius: 12px; padding: 16px; border: 1px solid var(--border-soft);">
                                <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                                    <span><i class="fas fa-box-open" style="margin-right: 6px;"></i>Sản phẩm chọn mua</span>
                                    <span style="color: var(--primary);">Tổng: <?= number_format($o['total_amount']) ?>đ</span>
                                </div>
                                
                                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
                                    <?php foreach ($o['items'] as $item): ?>
                                        <li style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 8px; border-bottom: 1px dashed var(--border-soft); font-size: 0.95rem;">
                                            <span style="color: var(--text-primary); font-weight: 500;"><?= htmlspecialchars($item['product_name']) ?></span>
                                            <span class="badge badge-info" style="font-size: 0.8rem;">x<?= $item['quantity'] ?> <?= $item['unit'] ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                    <?php if (empty($o['items'])): ?>
                                        <li style="color: var(--text-muted); font-style: italic; font-size: 0.9rem; text-align: center; padding: 10px 0;">
                                            Khách chỉ gửi toa, chưa chọn sản phẩm
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>

                            <?php if ($o['status'] == 'cancelled'): ?>
                                <div style="margin-top: 12px; padding: 10px 14px; background: var(--danger-bg); border-left: 3px solid var(--danger); border-radius: 4px; color: var(--danger); font-size: 0.9rem;">
                                    <strong>Lý do từ chối:</strong> <?= htmlspecialchars($o['admin_note']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Hành động -->
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <?php if (!$o['prescription_verified'] && $o['status'] != 'cancelled'): ?>
                                
                                <!-- Chấp nhận nhanh -->
                                <form action="<?= BASE_URL ?>doctor/verify" method="POST" style="margin: 0;">
                                    <?= $csrf_field ?>
                                    <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn-admin" style="width: 100%; background: var(--success); color: white; border: none; height: 42px; font-weight: 600;">
                                        <i class="fas fa-check"></i> Chấp nhận toa
                                    </button>
                                </form>

                                <!-- Chuyển sang kê toa chi tiết nếu cần -->
                                <a href="<?= BASE_URL ?>doctor/createPrescription?user_id=<?= $o['user_id'] ?>&order_id=<?= $o['order_id'] ?>" class="btn-admin btn-admin-secondary" style="width: 100%; height: 42px; justify-content: center;">
                                    <i class="fas fa-edit"></i> Kê toa chi tiết
                                </a>

                                <hr style="border: 0; border-top: 1px solid var(--border-soft); margin: 4px 0;">

                                <!-- Từ chối -->
                                <form action="<?= BASE_URL ?>doctor/verify" method="POST" style="margin: 0;" onsubmit="return confirm('Bạn có chắc chắn muốn TỪ CHỐI đơn thuốc này không?');">
                                    <?= $csrf_field ?>
                                    <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn-admin" style="width: 100%; background: transparent; border: 1px solid var(--danger); color: var(--danger); height: 42px;">
                                        <i class="fas fa-times"></i> Từ chối đơn
                                    </button>
                                </form>

                            <?php else: ?>
                                <div style="text-align: center; padding: 20px 0;">
                                    <i class="fas <?= $o['status'] == 'cancelled' ? 'fa-ban' : 'fa-check-double' ?>" style="font-size: 2.5rem; color: var(--border-soft); margin-bottom: 12px;"></i>
                                    <div style="font-weight: 600; color: var(--text-muted);">Đã hoàn tất xử lý</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layout/admin_footer.php'; ?>