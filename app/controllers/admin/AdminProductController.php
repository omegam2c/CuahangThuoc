<?php

require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../Models/ProductModel.php';

class AdminProductController extends BaseController {
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect(BASE_URL . 'auth/login');
        }
        $this->checkPermission('manage_prices_vouchers'); // Ref point 🔴
        $this->productModel = new ProductModel();
    }
    
    /**
     * Danh sách sản phẩm
     */
    public function index() {
        $db = (new BaseModel())->db;
        
        $q = $_GET['q'] ?? '';
        $category_id = $_GET['category_id'] ?? '';
        $is_rx = $_GET['is_rx'] ?? '';
        
        $where = ["1=1"];
        $params = [];
        
        if ($q !== '') {
            $where[] = "(p.product_name LIKE :q OR p.product_id = :qid)";
            $params['q'] = "%$q%";
            $params['qid'] = $q;
        }
        
        if ($category_id !== '') {
            $where[] = "(p.category_id = :cat_id OR p.category_id IN (SELECT category_id FROM categories WHERE parent_category_id = :cat_id))";
            $params['cat_id'] = $category_id;
        }

        if ($is_rx !== '') {
            $where[] = "p.is_prescription_required = :is_rx";
            $params['is_rx'] = (int)$is_rx;
        }
        
        $whereSql = implode(' AND ', $where);
        
        $sql = "SELECT p.*, c.category_name, m.manufacturer_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.category_id 
                LEFT JOIN manufacturers m ON p.manufacturer_id = m.manufacturer_id 
                WHERE $whereSql
                ORDER BY p.product_id DESC";
                
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
        
        $this->loadView('admin/product/index', [
            'products' => $products,
            'categories' => $categories,
            'pageTitle' => 'Quản lý sản phẩm',
            'q' => $q,
            'category_id' => $category_id,
            'is_rx' => $is_rx
        ]);
    }
    
    /**
     * Thêm sản phẩm mới
     */
    public function create() {
        $db = (new BaseModel())->db;
        $categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
        $manufacturers = $db->query("SELECT * FROM manufacturers")->fetchAll(PDO::FETCH_ASSOC);
        
        $this->loadView('admin/product/create', [
            'categories' => $categories,
            'manufacturers' => $manufacturers,
            'pageTitle' => 'Thêm sản phẩm mới'
        ]);
    }
    
    /**
     * Lưu sản phẩm
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $db = (new BaseModel())->db;

            // === SERVER-SIDE VALIDATION ===
            $name = trim($_POST['product_name'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $discount = (int)($_POST['discount_percent'] ?? 0);
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $manufacturerId = (int)($_POST['manufacturer_id'] ?? 0);
            $saleType = $_POST['sale_type'] ?? 'otc';

            if (empty($name)) {
                $_SESSION['error_message'] = 'Tên sản phẩm không được để trống.';
                $this->redirect(BASE_URL . 'admin/product/create'); return;
            }
            if ($price <= 0) {
                $_SESSION['error_message'] = 'Giá bán phải lớn hơn 0.';
                $this->redirect(BASE_URL . 'admin/product/create'); return;
            }
            if ($discount < 0 || $discount > 100) {
                $_SESSION['error_message'] = 'Phần trăm giảm giá phải từ 0 đến 100.';
                $this->redirect(BASE_URL . 'admin/product/create'); return;
            }
            if (!$categoryId) {
                $_SESSION['error_message'] = 'Vui lòng chọn danh mục.';
                $this->redirect(BASE_URL . 'admin/product/create'); return;
            }
            if (!$manufacturerId) {
                $_SESSION['error_message'] = 'Vui lòng chọn nhà sản xuất.';
                $this->redirect(BASE_URL . 'admin/product/create'); return;
            }
            if (!in_array($saleType, ['prescription', 'otc'])) {
                $saleType = 'otc';
            }

            // Xử lý upload ảnh (Ref point 🎨)
            $imageUrl = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../../public/img/products/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0700, true);
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = finfo_file($finfo, $_FILES['image']['tmp_name']);
                finfo_close($finfo);
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                if (in_array($mime, $allowedMimes)) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $imageUrl = bin2hex(random_bytes(10)) . '.' . $ext;
                    move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageUrl);
                } else {
                    $_SESSION['error_message'] = 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
                    $this->redirect(BASE_URL . 'admin/product/create'); return;
                }
            }

            $isRx  = ($saleType === 'prescription') ? 1 : 0;
            $isOtc = ($saleType === 'otc') ? 1 : 0;

            $sql = 'INSERT INTO products (product_name, category_id, manufacturer_id, price, discount_percent,
                                        generic_name, dosage_form, unit, indications, sale_type,
                                        is_prescription_required, is_otc, image_url)
                    VALUES (:name, :cat_id, :m_id, :price, :discount, :generic, :dosage, :unit, :indications,
                            :sale_type, :is_rx, :is_otc, :img)';
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'name'        => $name,
                'cat_id'      => $categoryId,
                'm_id'        => $manufacturerId,
                'price'       => $price,
                'discount'    => $discount,
                'generic'     => trim($_POST['generic_name'] ?? ''),
                'dosage'      => trim($_POST['dosage_form'] ?? ''),
                'unit'        => trim($_POST['unit'] ?? 'Viên'),
                'indications' => trim($_POST['indications'] ?? ''),
                'sale_type'   => $saleType,
                'is_rx'       => $isRx,
                'is_otc'      => $isOtc,
                'img'         => $imageUrl
            ]);

            $productId = $db->lastInsertId();
            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            (new ActivityLogModel())->log($_SESSION['user_id'], 'create_product', 'products', $productId, 'Tạo mới sản phẩm: ' . $name . ' | Giá: ' . number_format($price));

            $_SESSION['success_message'] = 'Thêm sản phẩm thành công.';
            $this->redirect(BASE_URL . 'admin/product');
        }
    }

    /**
     * Sửa sản phẩm
     */
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $db = (new BaseModel())->db;
        
        $product = $db->query("SELECT * FROM products WHERE product_id = " . intval($id))->fetch(PDO::FETCH_ASSOC);
        if (!$product) {
            $this->redirect(BASE_URL . 'admin/product');
        }
        
        $categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
        $manufacturers = $db->query("SELECT * FROM manufacturers")->fetchAll(PDO::FETCH_ASSOC);
        
        $this->loadView('admin/product/edit', [
            'product' => $product,
            'categories' => $categories,
            'manufacturers' => $manufacturers,
            'pageTitle' => 'Sửa sản phẩm'
        ]);
    }

    /**
     * Cập nhật sản phẩm
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $id = (int)($_POST['product_id'] ?? 0);
            $db = (new BaseModel())->db;

            // Lấy dữ liệu cũ
            $oldProduct = $db->query('SELECT price, discount_percent, product_name FROM products WHERE product_id = ' . $id)->fetch(PDO::FETCH_ASSOC);
            if (!$oldProduct) {
                $_SESSION['error_message'] = 'Không tìm thấy sản phẩm.';
                $this->redirect(BASE_URL . 'admin/product'); return;
            }

            // === SERVER-SIDE VALIDATION ===
            $name     = trim($_POST['product_name'] ?? '');
            $price    = (float)($_POST['price'] ?? 0);
            $discount = (int)($_POST['discount_percent'] ?? 0);
            $categoryId     = (int)($_POST['category_id'] ?? 0);
            $manufacturerId = (int)($_POST['manufacturer_id'] ?? 0);
            $saleType = $_POST['sale_type'] ?? 'otc';

            if (empty($name)) {
                $_SESSION['error_message'] = 'Tên sản phẩm không được để trống.';
                $this->redirect(BASE_URL . "admin/product/edit?id=$id"); return;
            }
            if ($price <= 0) {
                $_SESSION['error_message'] = 'Giá bán phải lớn hơn 0.';
                $this->redirect(BASE_URL . "admin/product/edit?id=$id"); return;
            }
            if ($discount < 0 || $discount > 100) {
                $_SESSION['error_message'] = 'Phần trăm giảm giá phải từ 0 đến 100.';
                $this->redirect(BASE_URL . "admin/product/edit?id=$id"); return;
            }
            if (!in_array($saleType, ['prescription', 'otc'])) { $saleType = 'otc'; }

            // Xử lý upload ảnh (có kiểm tra MIME)
            $imageUrl = $_POST['old_image'] ?? null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../../public/img/products/';
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = finfo_file($finfo, $_FILES['image']['tmp_name']);
                finfo_close($finfo);
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                if (in_array($mime, $allowedMimes)) {
                    // Xóa ảnh cũ nếu tồn tại
                    if ($imageUrl && file_exists($uploadDir . $imageUrl)) {
                        unlink($uploadDir . $imageUrl);
                    }
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $imageUrl = bin2hex(random_bytes(10)) . '.' . $ext;
                    move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageUrl);
                } else {
                    $_SESSION['error_message'] = 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
                    $this->redirect(BASE_URL . "admin/product/edit?id=$id"); return;
                }
            }

            $isRx  = ($saleType === 'prescription') ? 1 : 0;
            $isOtc = ($saleType === 'otc') ? 1 : 0;

            $sql = 'UPDATE products SET
                    product_name = :name, category_id = :cat_id, manufacturer_id = :m_id,
                    price = :price, discount_percent = :discount, generic_name = :generic,
                    dosage_form = :dosage, unit = :unit, indications = :indications,
                    sale_type = :sale_type, is_prescription_required = :is_rx, is_otc = :is_otc, image_url = :img
                    WHERE product_id = :id';
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'name'        => $name,
                'cat_id'      => $categoryId,
                'm_id'        => $manufacturerId,
                'price'       => $price,
                'discount'    => $discount,
                'generic'     => trim($_POST['generic_name'] ?? ''),
                'dosage'      => trim($_POST['dosage_form'] ?? ''),
                'unit'        => trim($_POST['unit'] ?? 'Viên'),
                'indications' => trim($_POST['indications'] ?? ''),
                'sale_type'   => $saleType,
                'is_rx'       => $isRx,
                'is_otc'      => $isOtc,
                'img'         => $imageUrl,
                'id'          => $id
            ]);

            require_once __DIR__ . '/../../Models/ActivityLogModel.php';
            $logModel = new ActivityLogModel();
            $changes = [];
            if ($oldProduct['price'] != $price) {
                $changes[] = 'Giá: ' . number_format($oldProduct['price']) . ' → ' . number_format($price);
            }
            if ($oldProduct['discount_percent'] != $discount) {
                $changes[] = 'Giảm giá: ' . $oldProduct['discount_percent'] . '% → ' . $discount . '%';
            }
            $logMsg = empty($changes)
                ? 'Cập nhật thông tin: ' . $name
                : 'Cập nhật giá ' . $name . ' | ' . implode(', ', $changes);
            $logModel->log($_SESSION['user_id'], empty($changes) ? 'update_product' : 'update_price', 'products', $id, $logMsg);

            $_SESSION['success_message'] = 'Cập nhật sản phẩm thành công.';
            $this->redirect(BASE_URL . 'admin/product');
        }
    }

    /**
     * Thay đổi trạng thái hiển thị của sản phẩm (Hiển thị/Ẩn)
     */
    public function toggleStatus() {
        // Sử dụng POST + CSRF để bảo mật
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . 'admin/product'); return;
        }
        $this->validateCsrf();
        $this->requireRole([3]); // Chỉ Chủ cửa hàng mới được quyền ẩn/hiện sản phẩm
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) {
            $this->redirect(BASE_URL . 'admin/product'); return;
        }

        $db = (new BaseModel())->db;
        $stmt = $db->prepare('SELECT is_active, product_name FROM products WHERE product_id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $this->redirect(BASE_URL . 'admin/product'); return;
        }

        $newStatus = $product['is_active'] ? 0 : 1;

        // Nếu ẩn sản phẩm, kiểm tra đơn hàng đang xử lý
        if ($newStatus == 0) {
            $stmtCheck = $db->prepare(
                "SELECT COUNT(*) FROM order_details od
                 JOIN orders o ON od.order_id = o.order_id
                 WHERE od.product_id = ? AND o.status IN ('pending', 'confirmed', 'preparing', 'shipping')"
            );
            $stmtCheck->execute([$id]);
            if ($stmtCheck->fetchColumn() > 0) {
                $_SESSION['error_message'] = 'Không thể ngừng kinh doanh sản phẩm đang có trong đơn hàng chưa hoàn tất.';
                $this->redirect(BASE_URL . 'admin/product'); return;
            }
        }

        $db->prepare('UPDATE products SET is_active = ? WHERE product_id = ?')->execute([$newStatus, $id]);

        require_once __DIR__ . '/../../Models/ActivityLogModel.php';
        $action     = $newStatus ? 'activate_product' : 'deactivate_product';
        $actionText = $newStatus ? 'Kích hoạt lại' : 'Ngừng kinh doanh';
        (new ActivityLogModel())->log($_SESSION['user_id'], $action, 'products', $id, "$actionText sản phẩm: " . $product['product_name']);

        $_SESSION['success_message'] = "Đã " . mb_strtolower($actionText) . ' sản phẩm "' . $product['product_name'] . '".';
        $this->redirect(BASE_URL . 'admin/product');
    }

}
