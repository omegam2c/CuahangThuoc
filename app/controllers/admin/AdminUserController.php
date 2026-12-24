<?php

require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../Models/BaseModel.php';
require_once __DIR__ . '/../../Models/UserModel.php';
require_once __DIR__ . '/../../Models/ActivityLogModel.php';

class AdminUserController extends BaseController {
    
    public function __construct() {
        parent::__construct();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect(BASE_URL . 'auth/login');
        }
        $this->checkPermission('manage_pharmacists'); // Ref point 🔴
    }
    
    /**
     * Danh sách người dùng
     */
    public function index() {
        $db = (new BaseModel())->db;
        
        $q = $_GET['q'] ?? '';
        $role_id = $_GET['role_id'] ?? '';
        
        $where = ["1=1"];
        $params = [];
        
        if ($q !== '') {
            $where[] = "(username LIKE :q OR full_name LIKE :q OR email LIKE :q OR phone LIKE :q)";
            $params['q'] = "%$q%";
        }
        
        if ($role_id !== '') {
            $where[] = "role_id = :role_id";
            $params['role_id'] = $role_id;
        }

        // Store Owner (Role 3) can only see Pharmacists (Role 2) and Customers (Role 4)
        if ($_SESSION['role_id'] == 3) {
            $where[] = "role_id IN (2, 4)";
        }
        
        $whereSql = implode(' AND ', $where);
        
        $sql = "SELECT user_id, username, email, full_name, phone, role_id, is_active, created_at, last_login 
                FROM users 
                WHERE $whereSql
                ORDER BY user_id DESC";
                
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $roles = [
            1 => 'Quản trị viên',
            2 => 'Dược sĩ',
            3 => 'Chủ cửa hàng',
            4 => 'Khách hàng'
        ];
        if ($_SESSION['role_id'] == 3) {
            unset($roles[1]);
            unset($roles[3]);
        }
        
        $this->loadView('admin/users/index', [
            'users' => $users,
            'roles' => $roles,
            'q' => $q,
            'role_id' => $role_id,
            'pageTitle' => 'Quản lý người dùng'
        ]);
    }
    
    /**
     * Form thêm người dùng mới
     */
    public function create() {
        // Admin (role 1) tạo tài khoản nội bộ: Admin, Dược sĩ, Chủ cửa hàng
        // Store Owner (role 3) tạo tài khoản Dược sĩ
        if ($_SESSION['role_id'] == 1) {
            $roles = [
                1 => 'Quản trị viên (Kỹ thuật)',
                2 => 'Dược sĩ (Chuyên môn)',
                3 => 'Chủ cửa hàng (Kinh doanh)',
            ];
        } elseif ($_SESSION['role_id'] == 3) {
            $roles = [
                2 => 'Dược sĩ (Chuyên môn)',
            ];
        } else {
            $this->denyAccess(); return;
        }
        
        $this->loadView('admin/users/create', [
            'roles' => $roles,
            'pageTitle' => 'Thêm người dùng mới'
        ]);
    }
    
    /**
     * Xử lý lưu người dùng mới
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $userModel = new UserModel();
            $db = (new BaseModel())->db;
            
            $data = [
                'username' => trim($_POST['username'] ?? ''),
                'email'    => trim($_POST['email'] ?? ''),
                'full_name'=> trim($_POST['full_name'] ?? ''),
                'phone'    => trim($_POST['phone'] ?? ''),
                'address'  => trim($_POST['address'] ?? ''),
                'role_id'  => (int)($_POST['role_id'] ?? 4),
                'password' => $_POST['password'] ?? ''
            ];

            // Security: Kiểm tra quyền tạo tài khoản theo role
            if ($_SESSION['role_id'] == 1 && !in_array($data['role_id'], [1, 2, 3])) {
                $_SESSION['error_message'] = 'Quản trị viên chỉ được tạo tài khoản nội bộ (Admin, Dược sĩ, Chủ cửa hàng).';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }
            if ($_SESSION['role_id'] == 3 && !in_array($data['role_id'], [2])) {
                $_SESSION['error_message'] = 'Chủ cửa hàng chỉ được tạo tài khoản Dược sĩ.';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }

            // Validate bắt buộc
            if (empty($data['username']) || empty($data['email']) || empty($data['password']) || empty($data['full_name'])) {
                $_SESSION['error_message'] = 'Vui lòng điền đầy đủ các trường bắt buộc (*).';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error_message'] = 'Email không đúng định dạng.';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }

            if (strlen($data['password']) < 6) {
                $_SESSION['error_message'] = 'Mật khẩu phải ít nhất 6 ký tự.';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }

            if (!in_array($data['role_id'], [1, 2, 3, 4])) {
                $_SESSION['error_message'] = 'Vai trò không hợp lệ.';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }

            if ($userModel->checkUsernameExists($data['username'])) {
                $_SESSION['error_message'] = 'Tên tài khoản đã tồn tại.';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }

            if ($userModel->checkEmailExists($data['email'])) {
                $_SESSION['error_message'] = 'Email đã tồn tại.';
                $this->redirect(BASE_URL . 'admin/users/create'); return;
            }

            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);

            if ($userModel->createUserWithRole($data, $data['role_id'])) {
                $newUserId = $db->lastInsertId();
                (new ActivityLogModel())->log($_SESSION['user_id'], 'create_user', 'users', $newUserId, 'Tạo người dùng mới: ' . $data['username'] . ' (Role: ' . $data['role_id'] . ')');
                $_SESSION['success_message'] = 'Đã thêm người dùng mới thành công.';
                $this->redirect(BASE_URL . 'admin/users');
            } else {
                $_SESSION['error_message'] = 'Có lỗi xảy ra khi thêm người dùng.';
                $this->redirect(BASE_URL . 'admin/users/create');
            }
        }
    }
    
    /**
     * Cập nhật trạng thái khóa/mở khóa tài khoản
     */
    public function toggleStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            // Chỉ Admin mới khóa/mở khóa
            if ($_SESSION['role_id'] != 1) {
                $_SESSION['error_message'] = 'Chỉ Quản trị viên mới có quyền khóa/mở khóa tài khoản.';
                $this->redirect(BASE_URL . 'admin/users'); return;
            }

            $userId = (int)($_POST['user_id'] ?? 0);
            $db = (new BaseModel())->db;

            if ($userId == $_SESSION['user_id']) {
                $_SESSION['error_message'] = 'Không thể tự khóa tài khoản của bạn.';
                $this->redirect(BASE_URL . 'admin/users'); return;
            }

            $stmt = $db->prepare('SELECT is_active, role_id FROM users WHERE user_id = ?');
            $stmt->execute([$userId]);
            $target = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$target) {
                $_SESSION['error_message'] = 'Không tìm thấy tài khoản.';
                $this->redirect(BASE_URL . 'admin/users'); return;
            }

            // Không cho phép khóa Admin khác
            if ($target['role_id'] == 1 && $_SESSION['role_id'] == 1) {
                $_SESSION['error_message'] = 'Không thể khóa tài khoản Quản trị viên khác.';
                $this->redirect(BASE_URL . 'admin/users'); return;
            }

            $newStatus = $target['is_active'] ? 0 : 1;
            $db->prepare('UPDATE users SET is_active = ? WHERE user_id = ?')->execute([$newStatus, $userId]);

            $action = $newStatus ? 'unlock_user' : 'lock_user';
            (new ActivityLogModel())->log($_SESSION['user_id'], $action, 'users', $userId, ($newStatus ? 'Mở khóa' : 'Khóa') . " tài khoản ID: $userId");

            $_SESSION['success_message'] = $newStatus ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản.';
            $this->redirect(BASE_URL . 'admin/users');
        }
    }
    
    /**
     * Đổi Role của user
     */
    public function updateRole() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            // Chỉ Admin mới đổi role
            if ($_SESSION['role_id'] != 1) {
                $_SESSION['error_message'] = 'Chỉ Quản trị viên mới có quyền đổi vai trò.';
                $this->redirect(BASE_URL . 'admin/users'); return;
            }

            $userId = (int)($_POST['user_id'] ?? 0);
            $roleId = (int)($_POST['role_id'] ?? 4);

            if (!in_array($roleId, [1, 2, 3, 4])) {
                $_SESSION['error_message'] = 'Vai trò không hợp lệ.';
                $this->redirect(BASE_URL . 'admin/users'); return;
            }

            if ($userId == $_SESSION['user_id']) {
                $_SESSION['error_message'] = 'Không thể tự đổi vai trò của bạn.';
                $this->redirect(BASE_URL . 'admin/users'); return;
            }

            $db = (new BaseModel())->db;
            $db->prepare('UPDATE users SET role_id = ? WHERE user_id = ?')->execute([$roleId, $userId]);

            (new ActivityLogModel())->log($_SESSION['user_id'], 'update_role', 'users', $userId, "Cập nhật vai trò (Role ID: $roleId) cho người dùng ID: $userId");

            $_SESSION['success_message'] = 'Đã phân quyền tài khoản thành công.';
            $this->redirect(BASE_URL . 'admin/users');
        }
    }
}
