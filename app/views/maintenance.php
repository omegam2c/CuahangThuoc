<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống đang bảo trì — Nhà thuốc 1985</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #00904a;
            --primary-light: #f0fdf4;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --bg-page: #f8fafc;
        }
        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-page);
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }
        .maintenance-container {
            max-width: 600px;
            padding: 40px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            margin: 20px;
        }
        .logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 20px;
            font-size: 2rem;
            margin-bottom: 24px;
        }
        h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0 0 16px 0;
            line-height: 1.3;
        }
        p {
            font-size: 1.05rem;
            color: var(--text-secondary);
            line-height: 1.6;
            margin: 0 0 32px 0;
        }
        .icon-spin {
            animation: spin 8s linear infinite;
        }
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
        .contact-info {
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            font-size: 0.9rem;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="maintenance-container">
        <div class="logo">
            <i class="fas fa-cog icon-spin"></i>
        </div>
        
        <h1>Hệ thống tạm ngưng hoạt động</h1>
        
        <p>
            <?= htmlspecialchars($maintenance_message ?? 'Hệ thống đang được bảo trì nâng cấp. Vui lòng quay lại sau.') ?>
        </p>

        <div class="contact-info">
            <p style="margin: 0;">Nếu bạn cần hỗ trợ khẩn cấp, vui lòng liên hệ: <br>
            <strong>Hotline: 1900 1985</strong> | <strong>Email: hotro@1985.com</strong></p>
        </div>
    </div>

</body>
</html>
