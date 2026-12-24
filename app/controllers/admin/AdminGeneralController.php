<?php

require_once __DIR__ . '/../BaseController.php';

class AdminGeneralController extends BaseController {
    
    public function __construct() {
        parent::__construct();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect(BASE_URL . 'auth/login');
        }
        $this->checkPermission('manage_categories'); // Ref point 🔴
    }
    
    /**
     * =========================================
     * QUẢN LÝ NHÀ CUNG CẤP
     * =========================================
     */
    public function suppliers() {
        $db = (new BaseModel())->db;
        $suppliers = $db->query("SELECT * FROM suppliers ORDER BY supplier_id DESC")->fetchAll(PDO::FETCH_ASSOC);
        $this->loadView('admin/general/suppliers', ['suppliers' => $suppliers, 'pageTitle' => 'Nhà cung cấp']);
    }

    public function addSupplier() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $name = trim($_POST['supplier_name'] ?? '');
            if (empty($name)) {
                $_SESSION['error_message'] = "Tên nhà cung cấp không được để trống.";
                $this->redirect(BASE_URL . 'admin/general/suppliers');
                return;
            }
            $stmt = $db->prepare("INSERT INTO suppliers (supplier_name, contact_person, phone, email, address, tax_code) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $name,
                $_POST['contact_person'] ?? null,
                $_POST['phone'] ?? null,
                $_POST['email'] ?? null,
                $_POST['address'] ?? null,
                $_POST['tax_code'] ?? null
            ]);
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'create_supplier', 'suppliers', $db->lastInsertId(), "Thêm nhà cung cấp: $name");
            $_SESSION['success_message'] = "Đã thêm nhà cung cấp mới.";
            $this->redirect(BASE_URL . 'admin/general/suppliers');
        }
    }

    public function updateSupplier() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $id = $_POST['supplier_id'] ?? null;
            $name = trim($_POST['supplier_name'] ?? '');
            if (empty($id) || empty($name)) {
                $_SESSION['error_message'] = "Dữ liệu không hợp lệ.";
                $this->redirect(BASE_URL . 'admin/general/suppliers');
                return;
            }
            $stmt = $db->prepare("UPDATE suppliers SET supplier_name=?, contact_person=?, phone=?, email=?, address=?, tax_code=? WHERE supplier_id=?");
            $stmt->execute([
                $name,
                $_POST['contact_person'] ?? null,
                $_POST['phone'] ?? null,
                $_POST['email'] ?? null,
                $_POST['address'] ?? null,
                $_POST['tax_code'] ?? null,
                $id
            ]);
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'update_supplier', 'suppliers', $id, "Cập nhật nhà cung cấp: $name");
            $_SESSION['success_message'] = "Đã cập nhật thông tin.";
            $this->redirect(BASE_URL . 'admin/general/suppliers');
        }
    }

    public function deleteSupplier() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $id = $_POST['supplier_id'] ?? null;
            if ($id) {
                // Check pending stock_receipts
                $check = $db->prepare("SELECT COUNT(*) FROM stock_receipts WHERE supplier_id = ? AND status = 'pending'");
                $check->execute([$id]);
                if ($check->fetchColumn() > 0) {
                    $_SESSION['error_message'] = "Không thể xóa do nhà cung cấp đang có phiếu nhập kho chờ xử lý.";
                } else {
                    $stmtOld = $db->prepare("SELECT supplier_name FROM suppliers WHERE supplier_id = ?");
                    $stmtOld->execute([$id]);
                    $name = $stmtOld->fetchColumn();
                    $stmt = $db->prepare("DELETE FROM suppliers WHERE supplier_id=?");
                    $stmt->execute([$id]);
                    require_once __DIR__ . '/../../Models/ActivityLogModel.php';
                    (new ActivityLogModel())->log($_SESSION['user_id'], 'delete_supplier', 'suppliers', $id, "Xóa nhà cung cấp: $name");
                    $_SESSION['success_message'] = "Đã xóa nhà cung cấp.";
                }
            }
            $this->redirect(BASE_URL . 'admin/general/suppliers');
        }
    }

    /**
     * =========================================
     * QUẢN LÝ NHÀ SẢN XUẤT
     * =========================================
     */
    public function manufacturers() {
        $db = (new BaseModel())->db;
        $manufacturers = $db->query("SELECT * FROM manufacturers ORDER BY manufacturer_id DESC")->fetchAll(PDO::FETCH_ASSOC);
        $this->loadView('admin/general/manufacturers', ['manufacturers' => $manufacturers, 'pageTitle' => 'Nhà sản xuất']);
    }

    public function addManufacturer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $name = trim($_POST['manufacturer_name'] ?? '');
            if (empty($name)) {
                $_SESSION['error_message'] = "Tên nhà sản xuất không được để trống.";
                $this->redirect(BASE_URL . 'admin/general/manufacturers');
                return;
            }
            $stmt = $db->prepare("INSERT INTO manufacturers (manufacturer_name, country, website, contact_info) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $name,
                $_POST['country'] ?? null,
                $_POST['website'] ?? null,
                $_POST['contact_info'] ?? null
            ]);
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'create_manufacturer', 'manufacturers', $db->lastInsertId(), "Thêm nhà sản xuất: $name");
            $_SESSION['success_message'] = "Đã thêm nhà sản xuất mới.";
            $this->redirect(BASE_URL . 'admin/general/manufacturers');
        }
    }

    public function updateManufacturer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $id = $_POST['manufacturer_id'] ?? null;
            $name = trim($_POST['manufacturer_name'] ?? '');
            if (empty($id) || empty($name)) {
                $_SESSION['error_message'] = "Dữ liệu không hợp lệ.";
                $this->redirect(BASE_URL . 'admin/general/manufacturers');
                return;
            }
            $stmt = $db->prepare("UPDATE manufacturers SET manufacturer_name=?, country=?, website=?, contact_info=? WHERE manufacturer_id=?");
            $stmt->execute([
                $name,
                $_POST['country'] ?? null,
                $_POST['website'] ?? null,
                $_POST['contact_info'] ?? null,
                $id
            ]);
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'update_manufacturer', 'manufacturers', $id, "Cập nhật nhà sản xuất: $name");
            $_SESSION['success_message'] = "Đã cập nhật thông tin.";
            $this->redirect(BASE_URL . 'admin/general/manufacturers');
        }
    }

    public function deleteManufacturer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $id = $_POST['manufacturer_id'] ?? null;
            if ($id) {
                // Check if any product is in active orders
                $sql = "SELECT COUNT(*) FROM order_details od 
                        JOIN orders o ON od.order_id = o.order_id 
                        JOIN products p ON od.product_id = p.product_id 
                        WHERE p.manufacturer_id = ? AND o.status NOT IN ('completed', 'cancelled')";
                $check = $db->prepare($sql);
                $check->execute([$id]);
                if ($check->fetchColumn() > 0) {
                    $_SESSION['error_message'] = "Không thể xóa do nhà sản xuất này có sản phẩm đang nằm trong đơn hàng chưa hoàn thành.";
                } else {
                    $stmtOld = $db->prepare("SELECT manufacturer_name FROM manufacturers WHERE manufacturer_id = ?");
                    $stmtOld->execute([$id]);
                    $name = $stmtOld->fetchColumn();
                    $stmt = $db->prepare("DELETE FROM manufacturers WHERE manufacturer_id=?");
                    $stmt->execute([$id]);
                    require_once __DIR__ . '/../../Models/ActivityLogModel.php';
                    (new ActivityLogModel())->log($_SESSION['user_id'], 'delete_manufacturer', 'manufacturers', $id, "Xóa nhà sản xuất: $name");
                    $_SESSION['success_message'] = "Đã xóa nhà sản xuất.";
                }
            }
            $this->redirect(BASE_URL . 'admin/general/manufacturers');
        }
    }

    /**
     * =========================================
     * QUẢN LÝ TƯƠNG TÁC THUỐC
     * =========================================
     */
    public function interactions() {
        $db = (new BaseModel())->db;
        $sql = "SELECT di.*, p1.product_name as drug_a, p2.product_name as drug_b 
                FROM drug_interactions di
                JOIN products p1 ON di.drug_a_id = p1.product_id
                JOIN products p2 ON di.drug_b_id = p2.product_id
                ORDER BY di.interaction_id DESC";
        $interactions = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        
        $products = $db->query("SELECT product_id, product_name FROM products ORDER BY product_name")->fetchAll(PDO::FETCH_ASSOC);
        
        $this->loadView('admin/general/interactions', [
            'interactions' => $interactions, 
            'products' => $products,
            'pageTitle' => 'Tương tác thuốc'
        ]);
    }

    public function addInteraction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $drug_a = $_POST['drug_a_id'] ?? null;
            $drug_b = $_POST['drug_b_id'] ?? null;
            if (empty($drug_a) || empty($drug_b) || $drug_a == $drug_b) {
                $_SESSION['error_message'] = "Dữ liệu không hợp lệ (Hai loại thuốc phải khác nhau).";
                $this->redirect(BASE_URL . 'admin/general/interactions');
                return;
            }
            $stmt = $db->prepare("INSERT INTO drug_interactions (drug_a_id, drug_b_id, severity, description, recommendation) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $drug_a, $drug_b,
                $_POST['severity'] ?? 'moderate',
                $_POST['description'] ?? null,
                $_POST['recommendation'] ?? null
            ]);
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'create_interaction', 'drug_interactions', $db->lastInsertId(), "Thêm cảnh báo tương tác thuốc");
            $_SESSION['success_message'] = "Đã thêm tương tác thuốc mới.";
            $this->redirect(BASE_URL . 'admin/general/interactions');
        }
    }

    public function updateInteraction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $id = $_POST['interaction_id'] ?? null;
            $drug_a = $_POST['drug_a_id'] ?? null;
            $drug_b = $_POST['drug_b_id'] ?? null;
            if (empty($id) || empty($drug_a) || empty($drug_b) || $drug_a == $drug_b) {
                $_SESSION['error_message'] = "Dữ liệu không hợp lệ.";
                $this->redirect(BASE_URL . 'admin/general/interactions');
                return;
            }
            $stmt = $db->prepare("UPDATE drug_interactions SET drug_a_id=?, drug_b_id=?, severity=?, description=?, recommendation=? WHERE interaction_id=?");
            $stmt->execute([
                $drug_a, $drug_b,
                $_POST['severity'] ?? 'moderate',
                $_POST['description'] ?? null,
                $_POST['recommendation'] ?? null,
                $id
            ]);
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'update_interaction', 'drug_interactions', $id, "Cập nhật cảnh báo tương tác");
            $_SESSION['success_message'] = "Đã cập nhật tương tác thuốc.";
            $this->redirect(BASE_URL . 'admin/general/interactions');
        }
    }

    public function deleteInteraction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;
            $id = $_POST['interaction_id'] ?? null;
            if ($id) {
                $stmt = $db->prepare("DELETE FROM drug_interactions WHERE interaction_id=?");
                $stmt->execute([$id]);
                require_once __DIR__ . '/../../Models/ActivityLogModel.php';
                (new ActivityLogModel())->log($_SESSION['user_id'], 'delete_interaction', 'drug_interactions', $id, "Xóa cảnh báo tương tác thuốc");
                $_SESSION['success_message'] = "Đã xóa tương tác thuốc.";
            }
            $this->redirect(BASE_URL . 'admin/general/interactions');
        }
    }
    
    /**
     * Quản lý danh mục
     */
    public function categories() {
        $db = (new BaseModel())->db;
        $sql = "SELECT c1.*, c2.category_name as parent_name 
                FROM categories c1 
                LEFT JOIN categories c2 ON c1.parent_category_id = c2.category_id 
                ORDER BY c1.category_id DESC";
        $categories = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $this->loadView('admin/general/categories', ['categories' => $categories, 'pageTitle' => 'Danh mục sản phẩm']);
    }

    /**
     * Thêm danh mục mới
     */
    public function addCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $name = trim($_POST['category_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $parent_id = !empty($_POST['parent_category_id']) ? $_POST['parent_category_id'] : null;
            
            if (empty($name)) {
                $_SESSION['error_message'] = "Tên danh mục không được để trống.";
                $this->redirect(BASE_URL . 'admin/general/categories');
                return;
            }

            $db = (new BaseModel())->db;

            // Kiểm tra trùng tên danh mục
            $stmtCheck = $db->prepare("SELECT COUNT(*) FROM categories WHERE category_name = ?");
            $stmtCheck->execute([$name]);
            if ($stmtCheck->fetchColumn() > 0) {
                $_SESSION['error_message'] = "Danh mục với tên '{$name}' đã tồn tại.";
                $this->redirect(BASE_URL . 'admin/general/categories');
                return;
            }
            
            $stmt = $db->prepare("INSERT INTO categories (category_name, description, parent_category_id) VALUES (?, ?, ?)");
            $stmt->execute([$name, $description, $parent_id]);
            $newId = $db->lastInsertId();

            // Ghi Audit Log (Ref point 3 - Audit Trail)
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'create_category', 'categories', $newId, "Tạo mới danh mục: $name");

            $_SESSION['success_message'] = "Đã thêm danh mục mới: $name";
            $this->redirect(BASE_URL . 'admin/general/categories');
        }
    }

    /**
     * Cập nhật danh mục
     */
    public function updateCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $id = $_POST['category_id'] ?? null;
            $name = trim($_POST['category_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $parent_id = !empty($_POST['parent_category_id']) ? $_POST['parent_category_id'] : null;
            
            if (empty($name) || empty($id)) {
                $_SESSION['error_message'] = "Tên danh mục không được để trống.";
                $this->redirect(BASE_URL . 'admin/general/categories');
                return;
            }

            $db = (new BaseModel())->db;

            // Kiểm tra xem danh mục có tồn tại không
            $stmtOld = $db->prepare("SELECT * FROM categories WHERE category_id = ?");
            $stmtOld->execute([$id]);
            $oldCat = $stmtOld->fetch(PDO::FETCH_ASSOC);
            if (!$oldCat) {
                $_SESSION['error_message'] = "Không tìm thấy danh mục để cập nhật.";
                $this->redirect(BASE_URL . 'admin/general/categories');
                return;
            }

            // Tránh self-parenting
            if ($parent_id == $id) {
                $_SESSION['error_message'] = "Danh mục cha không thể là chính nó.";
                $this->redirect(BASE_URL . 'admin/general/categories');
                return;
            }

            // Kiểm tra trùng tên với danh mục khác
            $stmtCheck = $db->prepare("SELECT COUNT(*) FROM categories WHERE category_name = ? AND category_id != ?");
            $stmtCheck->execute([$name, $id]);
            if ($stmtCheck->fetchColumn() > 0) {
                $_SESSION['error_message'] = "Tên danh mục '{$name}' đã được sử dụng bởi danh mục khác.";
                $this->redirect(BASE_URL . 'admin/general/categories');
                return;
            }
            
            $stmt = $db->prepare("UPDATE categories SET category_name = ?, description = ?, parent_category_id = ? WHERE category_id = ?");
            $stmt->execute([$name, $description, $parent_id, $id]);

            // Ghi Audit Log (Ref point 3 - Audit Trail)
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'update_category', 'categories', $id, "Cập nhật danh mục: $name (Từ tên cũ: {$oldCat['category_name']})");

            $_SESSION['success_message'] = "Đã cập nhật danh mục: $name";
            $this->redirect(BASE_URL . 'admin/general/categories');
        }
    }

    /**
     * Xóa danh mục
     */
    public function deleteCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $this->requireRole([3]); // Chỉ Chủ cửa hàng mới được quyền xóa danh mục
            $id = $_POST['category_id'] ?? null;
            
            if (!empty($id)) {
                $db = (new BaseModel())->db;

                $stmtOld = $db->prepare("SELECT category_name FROM categories WHERE category_id = ?");
                $stmtOld->execute([$id]);
                $catName = $stmtOld->fetchColumn();

                if (!$catName) {
                    $_SESSION['error_message'] = "Không tìm thấy danh mục để xóa.";
                    $this->redirect(BASE_URL . 'admin/general/categories');
                    return;
                }
                
                // 1. Kiểm tra sản phẩm
                $checkProd = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
                $checkProd->execute([$id]);
                
                // 2. Kiểm tra danh mục con
                $checkChild = $db->prepare("SELECT COUNT(*) FROM categories WHERE parent_category_id = ?");
                $checkChild->execute([$id]);

                if ($checkProd->fetchColumn() > 0) {
                    $_SESSION['error_message'] = "Không thể xóa danh mục này vì vẫn còn sản phẩm thuộc danh mục.";
                } elseif ($checkChild->fetchColumn() > 0) {
                    $_SESSION['error_message'] = "Không thể xóa vì danh mục này đang chứa các danh mục con.";
                } else {
                    $stmt = $db->prepare("DELETE FROM categories WHERE category_id = ?");
                    $stmt->execute([$id]);

                    // Ghi Audit Log (Ref point 3 - Audit Trail)
                    require_once __DIR__ . '/../../Models/ActivityLogModel.php';
                    (new ActivityLogModel())->log($_SESSION['user_id'], 'delete_category', 'categories', $id, "Xóa danh mục: $catName");

                    $_SESSION['success_message'] = "Đã xóa danh mục thành công.";
                }
            }
            $this->redirect(BASE_URL . 'admin/general/categories');
        }
    }
}
