-- =====================================================
-- Migration 13: RBAC Permission Cleanup
-- Ngày: 2026-05-22
-- Mô tả: Điều chỉnh phân quyền theo đúng thiết kế nghiệp vụ:
--   - Chủ cửa hàng: bỏ view_audit_logs (nhật ký chỉ dành cho Admin)
--   - Thêm permission manage_emails nếu chưa có (đã thêm trước đó bằng tay)
--   - Thêm permission view_orders nếu chưa có
-- =====================================================

-- 1. Đảm bảo permission manage_emails tồn tại
INSERT IGNORE INTO permissions (permission_name, description)
VALUES ('manage_emails', 'Quản lý và theo dõi nhật ký gửi email hệ thống');

-- 2. Đảm bảo permission view_orders tồn tại
INSERT IGNORE INTO permissions (permission_name, description)
VALUES ('view_orders', 'Chỉ xem danh sách và chi tiết đơn hàng');

-- 3. Cấp manage_emails cho Admin (nếu chưa có)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 1, permission_id FROM permissions WHERE permission_name = 'manage_emails';

-- 4. Cấp view_orders cho Chủ cửa hàng (nếu chưa có)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 3, permission_id FROM permissions WHERE permission_name = 'view_orders';

-- 5. Thu hồi view_audit_logs khỏi Chủ cửa hàng
--    (Nhật ký hệ thống chỉ dành cho Admin kỹ thuật)
DELETE rp FROM role_permissions rp
JOIN permissions p ON rp.permission_id = p.permission_id
WHERE rp.role_id = 3
  AND p.permission_name = 'view_audit_logs';

-- Xác nhận kết quả
SELECT r.role_name, GROUP_CONCAT(p.permission_name ORDER BY p.permission_name SEPARATOR ', ') AS permissions
FROM role_permissions rp
JOIN roles r ON rp.role_id = r.role_id
JOIN permissions p ON rp.permission_id = p.permission_id
GROUP BY r.role_id, r.role_name
ORDER BY r.role_id;
