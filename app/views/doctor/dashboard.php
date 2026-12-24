<?php include __DIR__ . '/../layout/admin_header.php'; ?>
<?php require_once __DIR__ . '/../../../config/pusher_config.php'; ?>

<style>
/* === Pharmacist Workflow Dashboard === */
.workflow-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
  margin-bottom: 14px;
}
.online-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: var(--radius-full);
  background: var(--success-bg);
  border: 1px solid rgba(22,163,74,.15);
  font-size: 11.5px;
  font-weight: 600;
  color: var(--success);
}
.pulse-dot {
  width: 7px; height: 7px;
  border-radius: 50%;
  background: var(--success);
  position: relative;
}
.pulse-dot::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background: var(--success);
  animation: onlinePulse 2s ease infinite;
}
@keyframes onlinePulse {
  0%   { transform: scale(1); opacity: .8; }
  70%  { transform: scale(2.8); opacity: 0; }
  100% { transform: scale(1); opacity: 0; }
}

/* Consultation request card */
.consult-card {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  border-bottom: 1px solid var(--border-muted);
  transition: background var(--transition-fast);
}
.consult-card:last-child { border-bottom: none; }
.consult-card:hover { background: var(--bg-page); }
.consult-avatar {
  width: 36px; height: 36px;
  border-radius: var(--radius-md);
  background: var(--info-bg);
  color: var(--info);
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 14px;
  flex-shrink: 0;
}
.consult-meta { flex: 1; }
.consult-name { font-size: 13px; font-weight: 600; color: var(--text-primary); }
.consult-time { font-size: 11.5px; color: var(--text-muted); margin-top: 1px; }
.consult-actions { display: flex; gap: 6px; }
</style>

<!-- Page header with online status -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Tổng quan — Dược sĩ</h1>
    <p class="admin-page-desc">Xin chào, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>. Quản lý tư vấn và duyệt đơn thuốc.</p>
  </div>
  <div class="admin-page-actions">
    <div class="online-pill">
      <div class="pulse-dot"></div>
      Đang trực tuyến
    </div>
    <a href="<?= BASE_URL ?>doctor/prescriptions" class="btn-admin btn-admin-primary">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      Duyệt đơn thuốc
    </a>
  </div>
</div>

<div class="workflow-grid">

  <!-- Consultation queue -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <div class="admin-card-title">
        <div class="admin-card-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        Yêu cầu tư vấn đang chờ
        <?php if (!empty($pendingRequests)): ?>
          <span class="sidebar-nav-badge"><?= count($pendingRequests) ?></span>
        <?php endif; ?>
      </div>
    </div>
    <div class="admin-card-body p-0">
      <?php if (!empty($pendingRequests)): ?>
        <?php foreach ($pendingRequests as $req): ?>
          <div class="consult-card" id="req-item-<?= $req['id'] ?>">
            <div class="consult-avatar"><?= mb_strtoupper(mb_substr($req['customer_name'], 0, 1, 'UTF-8'), 'UTF-8') ?></div>
            <div class="consult-meta">
              <div class="consult-name"><?= htmlspecialchars($req['customer_name']) ?></div>
              <div class="consult-time"><?= date('H:i — d/m', strtotime($req['created_at'])) ?></div>
            </div>
            <div class="consult-actions">
              <button class="btn-admin btn-admin-primary btn-admin-sm" onclick="respondRequest('accept', <?= $req['id'] ?>)">Chấp nhận</button>
              <button class="btn-admin btn-admin-ghost btn-admin-sm" onclick="respondRequest('reject', <?= $req['id'] ?>)">Từ chối</button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="table-empty">
          <svg class="table-empty-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <div class="table-empty-text">Không có yêu cầu tư vấn nào</div>
          <div class="table-empty-sub">Hệ thống sẽ tự động cập nhật khi có khách hàng mới.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Quick links & Inventory alerts -->
  <div style="display:flex;flex-direction:column;gap:14px;">

    <!-- Last active session -->
    <?php if ($lastConvo): ?>
    <div class="admin-card" style="margin-bottom:0;border-left:3px solid var(--primary);">
      <div class="admin-card-body" style="display:flex;align-items:center;gap:14px;">
        <div style="width:36px;height:36px;border-radius:var(--radius-md);background:var(--primary-light);display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0;">
          <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.1a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.64 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </div>
        <div style="flex:1;">
          <div style="font-size:12px;color:var(--text-muted);">Phiên tư vấn gần nhất</div>
          <div style="font-size:13.5px;font-weight:600;color:var(--text-primary);"><?= htmlspecialchars($lastConvo['customer_name']) ?></div>
        </div>
        <a href="<?= BASE_URL ?>consult?id=<?= $lastConvo['id'] ?>" class="btn-admin btn-admin-secondary btn-admin-sm">Tiếp tục →</a>
      </div>
    </div>
    <?php endif; ?>

    <!-- Quick navigate -->
    <div class="admin-card" style="margin-bottom:0;">
      <div class="admin-card-header"><div class="admin-card-title">Thao tác nhanh</div></div>
      <div class="admin-card-body" style="display:flex;flex-direction:column;gap:8px;padding:12px 16px;">
        <a href="<?= BASE_URL ?>doctor/prescriptions" class="btn-admin btn-admin-secondary" style="justify-content:flex-start;">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Danh sách đơn thuốc chờ duyệt
        </a>
        <a href="<?= BASE_URL ?>admin/order" class="btn-admin btn-admin-secondary" style="justify-content:flex-start;">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          Xử lý đơn hàng
        </a>
        <a href="<?= BASE_URL ?>admin/inventory" class="btn-admin btn-admin-secondary" style="justify-content:flex-start;">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
          Kiểm tra tồn kho
        </a>
      </div>
    </div>

  </div>
</div>

<!-- Guidance card -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <div class="admin-card-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      </div>
      Hướng dẫn tư vấn
    </div>
  </div>
  <div class="admin-card-body">
    <p style="color:var(--text-muted);font-size:13px;line-height:1.7;margin:0;">
      Hệ thống Load Balancer đang tự động phân luồng khách hàng vào hàng đợi. Vui lòng giữ trình duyệt mở.
      Khi có bệnh nhân cần tư vấn WebRTC, hệ thống sẽ hiển thị thông báo chấp nhận ngay bên trên.
    </p>
  </div>
</div>

<script>
function respondRequest(actionType, reqId) {
  const formData = new URLSearchParams();
  formData.append('request_id', reqId);
  formData.append('action', actionType);

  fetch('<?= BASE_URL ?>api/doctor_action.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
      if (data.success && actionType === 'accept') {
        window.location.href = '<?= BASE_URL ?>consult?id=' + data.conversation_id;
      } else {
        const el = document.getElementById('req-item-' + reqId);
        if (el) el.style.opacity = '0.4';
        setTimeout(() => el?.remove(), 400);
      }
    });
}
</script>

<?php include __DIR__ . '/../layout/doctor_alert.php'; ?>
<?php include __DIR__ . '/../layout/admin_footer.php'; ?>
