<?php
require_once 'includes/auth.php';

// إذا كان المستخدم مسجل الدخول بالفعل، نوجهه للوحة التحكم
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM Users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // تجديد معرف الجلسة لمنع هجمات Session Fixation
            session_regenerate_id(true);
            
            // تسجيل الدخول بنجاح
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            
            logActivity('LOGIN', 'Users', $user['id'], 'قام المستخدم بتسجيل الدخول');

            header('Location: index.php');
            exit();
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    } else {
        $error = 'يرجى ملء جميع الحقول';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - الأستاذة شريفة العمري</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#0f172a',
                        gold: '#d4af37',
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts: Cairo & Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        h1, h2, h3 { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] flex items-center justify-center min-h-screen p-6">
    <div class="bg-white p-10 rounded-2xl shadow-2xl w-full max-w-md border-t-8 border-navy">
        <div class="text-center mb-10">
            <div class="flex items-center gap-3 justify-center mb-6">
                <div class="w-12 h-12 border-2 border-gold flex items-center justify-center text-gold font-bold text-2xl">ل</div>
                <div class="text-navy font-bold text-3xl tracking-tight">
                    شريفة <span class="text-gold">العمري</span>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-navy mb-2">تسجيل دخول الموظفين</h2>
            <p class="text-slate-500 text-sm italic">نظام إدارة المهام القانونية</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 text-sm text-center font-medium border border-red-100">
                <i class="fas fa-exclamation-triangle ml-2"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <div>
                <label for="username" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">اسم المستخدم</label>
                <div class="relative">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-user text-xs"></i>
                    </span>
                    <input type="text" id="username" name="username" 
                           class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/20 focus:border-gold transition-all" 
                           placeholder="اسم المستخدم" required autofocus>
                </div>
            </div>
            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">كلمة المرور</label>
                <div class="relative">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-lock text-xs"></i>
                    </span>
                    <input type="password" id="password" name="password" 
                           class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold/20 focus:border-gold transition-all" 
                           placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" 
                    class="w-full bg-navy text-white py-4 rounded-lg font-bold text-lg hover:bg-gold hover:text-navy transition-all duration-300 shadow-lg shadow-navy/10 transform hover:-translate-y-1">
                تسجيل الدخول
            </button>
        </form>

        <div class="mt-10 pt-6 border-t border-slate-100">
            <div class="flex flex-col items-center gap-4">
                <a href="client_login.php" class="text-gold font-bold hover:underline flex items-center gap-2">
                    <i class="fas fa-user-tie"></i>
                    دخول بوابة العملاء
                </a>
                <p class="text-slate-400 text-xs">حقوق النشر &copy; 2025 الأستاذة شريفة العمري</p>
            </div>
        </div>
    </div>
</body>
</html>
