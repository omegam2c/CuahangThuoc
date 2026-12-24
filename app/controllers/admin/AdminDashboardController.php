<?php

require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../Models/BaseModel.php';
require_once __DIR__ . '/../../Services/InventoryService.php';

class AdminDashboardController extends BaseController {
    private $inventoryService;

    public function __construct() {
        parent::__construct();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect(BASE_URL . 'auth/login');
        }
        $this->checkPermission('view_business_stats');
        $this->inventoryService = new InventoryService();
    }

    public function index() {
        $db     = (new BaseModel())->db;
        $roleId = (int)($_SESSION['role_id'] ?? 0);

        // ===== SHARED DATA (all roles) =====
        $todayOrders    = $db->query("SELECT COUNT(*) FROM orders WHERE DATE(order_date) = CURDATE()")->fetchColumn();
        $monthlyRevenue = $db->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status='completed' AND MONTH(order_date)=MONTH(CURDATE()) AND YEAR(order_date)=YEAR(CURDATE())")->fetchColumn();
        $lastMonthRevenue = $db->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status='completed' AND MONTH(order_date)=MONTH(DATE_SUB(CURDATE(),INTERVAL 1 MONTH)) AND YEAR(order_date)=YEAR(DATE_SUB(CURDATE(),INTERVAL 1 MONTH))")->fetchColumn();

        $recentOrders = $db->query("
            SELECT o.*, u.full_name as customer_name
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.user_id
            ORDER BY o.order_id DESC LIMIT 8
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Revenue trend percent
        $revTrend = 0;
        if ($lastMonthRevenue > 0) {
            $revTrend = round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        }

        // Revenue chart — 6 months
        $sixMonthsAgo = date('Y-m-01', strtotime('-5 months'));
        $revStmt = $db->prepare("
            SELECT DATE_FORMAT(order_date,'%m/%Y') as month_year,
                   SUM(total_amount) as rev,
                   COUNT(order_id) as cnt
            FROM orders
            WHERE status='completed' AND order_date >= :since
            GROUP BY DATE_FORMAT(order_date,'%m/%Y')
            ORDER BY MIN(order_date) ASC
        ");
        $revStmt->execute(['since' => $sixMonthsAgo]);
        $revenueChartData = [];
        foreach ($revStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $revenueChartData[] = [
                'month'     => 'T' . explode('/', $row['month_year'])[0],
                'revenue'   => round((float)$row['rev'] / 1_000_000, 2),
                'completed' => (int)$row['cnt'],
            ];
        }

        // Order status distribution — current month
        $month = date('m'); $year = date('Y');
        $statusCounts = $db->query("SELECT status, COUNT(*) as cnt FROM orders WHERE MONTH(order_date)=$month AND YEAR(order_date)=$year GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
        $orderStatusData = [
            'completed'  => (int)($statusCounts['completed']  ?? 0),
            'processing' => (int)(($statusCounts['confirmed'] ?? 0) + ($statusCounts['preparing'] ?? 0) + ($statusCounts['shipping'] ?? 0)),
            'pending'    => (int)($statusCounts['pending']    ?? 0),
            'cancelled'  => (int)($statusCounts['cancelled']  ?? 0),
        ];

        // Inventory alerts
        $inventoryAlerts = $this->inventoryService->getAllStockAlerts();

        // ===== ROLE-SPECIFIC DATA =====
        $extraData = [];

        if ($roleId === 3) {
            // OWNER: Business / KPI Dashboard
            $totalProducts = $db->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
            $totalOrders   = $db->query("SELECT COUNT(*) FROM orders WHERE MONTH(order_date)=MONTH(CURDATE()) AND YEAR(order_date)=YEAR(CURDATE())")->fetchColumn();
            $totalCustomers = $db->query("SELECT COUNT(*) FROM users WHERE role_id=4")->fetchColumn();

            // Top bestsellers
            $bestSellers = $db->query("SELECT * FROM v_bestsellers LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);

            // Top categories
            $topCategories = $db->query("
                SELECT c.category_name as name, SUM(oi.quantity * oi.unit_price) as sales
                FROM order_details oi
                JOIN products p ON oi.product_id = p.product_id
                JOIN categories c ON p.category_id = c.category_id
                JOIN orders o ON oi.order_id = o.order_id
                WHERE o.status='completed'
                GROUP BY c.category_id ORDER BY sales DESC LIMIT 5
            ")->fetchAll(PDO::FETCH_ASSOC);

            // Weekly new users (4 weeks)
            $userStmt = $db->prepare("
                SELECT DATE_FORMAT(created_at,'%v') as week_num, COUNT(*) as count, MIN(DATE(created_at)) as week_start
                FROM users WHERE created_at >= :since GROUP BY week_num ORDER BY week_start ASC
            ");
            $userStmt->execute(['since' => date('Y-m-d', strtotime('-4 weeks'))]);
            $weeklyNewUsers = [];
            foreach ($userStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $weeklyNewUsers[] = ['week' => date('d/m', strtotime($row['week_start'])), 'count' => (int)$row['count']];
            }

            $extraData = compact('totalProducts', 'totalOrders', 'totalCustomers', 'bestSellers', 'topCategories', 'weeklyNewUsers');

        } elseif ($roleId === 1) {
            // ADMIN: System Health Dashboard
            $totalUsers    = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();

            // User distribution by role
            $usersByRole = $db->query("
                SELECT r.role_name, COUNT(u.user_id) as cnt
                FROM users u JOIN roles r ON u.role_id = r.role_id
                GROUP BY r.role_id, r.role_name ORDER BY r.role_id
            ")->fetchAll(PDO::FETCH_ASSOC);

            // Recent activity logs
            $recentLogs = $db->query("
                SELECT al.*, u.full_name, u.username
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.user_id
                ORDER BY al.log_id DESC LIMIT 10
            ")->fetchAll(PDO::FETCH_ASSOC);

            // Email queue status
            $emailStats = $db->query("
                SELECT status, COUNT(*) as cnt FROM email_logs GROUP BY status
            ")->fetchAll(PDO::FETCH_KEY_PAIR);

            // Recent email logs
            $recentEmails = $db->query("
                SELECT * FROM email_logs ORDER BY sent_at DESC LIMIT 8
            ")->fetchAll(PDO::FETCH_ASSOC);

            // Server metrics
            $serverMetrics = [
                'PHP Version'       => PHP_VERSION,
                'Server OS'         => PHP_OS,
                'Memory Limit'      => ini_get('memory_limit'),
                'Max Upload'        => ini_get('upload_max_filesize'),
                'Max POST'          => ini_get('post_max_size'),
                'Execution Timeout' => ini_get('max_execution_time') . 's',
            ];

            $extraData = compact('totalUsers', 'totalProducts', 'usersByRole', 'recentLogs', 'emailStats', 'recentEmails', 'serverMetrics');
        }

        // ===== FINAL VIEW DATA =====
        $stats = [
            'todayOrders'     => $todayOrders,
            'monthlyRevenue'  => $monthlyRevenue,
            'revTrend'        => $revTrend,
            'low_stock_count' => count($inventoryAlerts['low_stock']),
            'near_expiry_count' => count($inventoryAlerts['expiry']),
        ];

        $this->loadView('admin/dashboard', array_merge([
            'stats'           => $stats,
            'recentOrders'    => $recentOrders,
            'revenueChartData'=> $revenueChartData,
            'orderStatusData' => $orderStatusData,
            'inventoryAlerts' => $inventoryAlerts,
            'pageTitle'       => 'Tổng quan',
        ], $extraData));
    }
}
