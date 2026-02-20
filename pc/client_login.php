<?php
require_once 'includes/auth.php';

// إذا كان العميل مسجل الدخول بالفعل، توجه للوحة التحكم الخاصة به
if (isClientLoggedIn()) {
    header('Location: client_dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM Clients WHERE email = ?");
        $stmt->execute([$email]);
        $client = $stmt->fetch();

        if ($client && $client['password_hash'] && password_verify($password, $client['password_hash'])) {
            // تسجيل الدخول بنجاح
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['full_name'] = $client['full_name'];
            $_SESSION['is_client'] = true;
            
            // تسجيل الدخول في السجل (كعميل)
            logActivity('LOGIN', 'Clients', $client['id'], "دخول العميل: " . $client['full_name']);

            header('Location: client_dashboard.php');
            exit();
        } else {
            $error = "بيانات الدخول غير صحيحة أو لم يتم تفعيل حسابك بعد.";
        }
    } else {
        $error = "يرجى إدخال البريد الإلكتروني وكلمة المرور.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول العملاء - مكتب المحاماة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #f8fafc;
            --card-bg: #ffffff;
            --primary-color: #1e293b;
            --secondary-color: #2563eb;
            --text-muted: #64748b;
            --danger: #ef4444;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--primary-bg);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-card {
            background: var(--card-bg);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 400px;
        }
        .login-header { text-align: center; margin-bottom: 2rem; }
        .login-header img { width: 64px; margin-bottom: 1rem; }
        .login-header h1 { font-size: 1.5rem; margin: 0; color: var(--primary-color); }
        .login-header p { color: var(--text-muted); font-size: 0.9rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.9rem; }
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .btn {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            background: var(--secondary-color);
            color: white;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.9; }
        .error-msg {
            background: #fee2e2;
            color: var(--danger);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            text-align: center;
        }
        .footer-links { text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted); }
        .footer-links a { color: var(--secondary-color); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-user-tie fa-3x" style="color: var(--secondary-color); margin-bottom: 1rem;"></i>
            <h1>بوابة العميل</h1>
            <p>تابع قضاياك وجلساتك بكل سهولة</p>
        </div>

        <?php if ($error): ?>
            <div class="error-msg">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="client_login.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" placeholder="example@mail.com" required autofocus>
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn">تسجيل الدخول</button>
        </form>

        <div class="footer-links">
            <p>هل نسيت كلمة المرور؟ <a href="#">اتصل بالمكتب</a></p>
            <p><a href="login.php" style="color: var(--text-muted);">دخول الموظفين</a></p>
        </div>
    </div>
</body>
</html>
