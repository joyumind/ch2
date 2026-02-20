<?php
declare(strict_types=1);
require_once 'includes/auth.php';
requireLogin();

$user = getCurrentUser();
$current_page = 'menu.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>القائمة | مكتب الأستاذة شريفة العمري</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&family=Tajawal:wght@300;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --black-bg: #050505;
            --black-card: #0f0f0f;
            --gold-primary: #d4af37;
            --gold-gradient: linear-gradient(135deg, #d4af37 0%, #f4d03f 50%, #b8860b 100%);
            --text-gray: #888888;
            --danger: #ff4d4d;
            --radius: 24px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--black-bg);
            color: #fff;
            overflow-x: hidden;
        }

        main {
            max-width: 500px;
            margin: auto;
            min-height: 100vh;
            padding-bottom: 110px;
            background: var(--black-bg);
            position: relative;
        }

        /* رأس الصفحة المطور */
        .user-header {
            padding: 50px 25px 30px;
            text-align: center;
            background: radial-gradient(circle at top, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
        }

        .user-avatar {
            width: 85px; height: 85px;
            background: var(--black-card);
            border: 2px solid var(--gold-primary);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: var(--gold-primary);
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }

        .user-header h2 { font-family: 'Cairo'; font-size: 1.5rem; font-weight: 800; margin-bottom: 5px; }
        .user-header p { color: var(--gold-primary); font-size: 0.8rem; font-weight: 700; letter-spacing: 1px; }

        /* شبكة الأيقونات */
        .menu-section { padding: 0 20px; }
        .section-label { 
            color: var(--text-gray); 
            font-size: 0.75rem; 
            font-weight: 800; 
            margin: 20px 10px 15px;
            display: block;
            text-transform: uppercase;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .menu-card {
            background: var(--black-card);
            border: 1px solid rgba(255,255,255,0.03);
            border-radius: var(--radius);
            padding: 25px 15px;
            text-align: center;
            text-decoration: none;
            color: #fff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .menu-card:active { transform: scale(0.92); background: #1a1a1a; }

        .icon-wrapper {
            width: 55px; height: 55px;
            background: rgba(212, 175, 55, 0.1);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px;
        }

        .menu-card i {
            font-size: 1.5rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .menu-card h4 { font-size: 0.85rem; font-weight: 700; font-family: 'Cairo'; }

        /* تنسيق خاص لتسجيل الخروج */
        .logout-card {
            grid-column: span 2;
            background: rgba(255, 77, 77, 0.05);
            border: 1px solid rgba(255, 77, 77, 0.1);
            display: flex; align-items: center; justify-content: center; gap: 15px;
            padding: 20px;
        }
        .logout-card i, .logout-card h4 { color: var(--danger); -webkit-text-fill-color: var(--danger); }

        /* شريط التنقل السفلي المطور */
        nav.bottom-nav {
            position: fixed;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
            width: 92%;
            max-width: 420px;
            height: 75px;
            background: rgba(20, 20, 20, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 40px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 15px 35px rgba(0,0,0,0.6);
            z-index: 1000;
        }

        .nav-item {
            display: flex; flex-direction: column; align-items: center;
            color: var(--text-gray); text-decoration: none;
            transition: all 0.3s;
        }

        .nav-item i { font-size: 1.4rem; margin-bottom: 4px; }
        .nav-item span { font-size: 0.6rem; font-weight: 700; }
        .nav-item.active { color: var(--gold-primary); transform: translateY(-3px); }

    </style>
</head>

<body>

<main>
    <header class="user-header">
        <div class="user-avatar">
            <i class="fas fa-user-tie"></i>
        </div>
        <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
        <p>مرحباً بك في نظامك القانوني</p>
    </header>

    <div class="menu-section">
        <span class="section-label">الإدارة المالية</span>
        <div class="menu-grid">
            <a href="transactions.php" class="menu-card">
                <div class="icon-wrapper"><i class="fas fa-wallet"></i></div>
                <h4>المعاملات</h4>
            </a>
            <a href="financial_reports.php" class="menu-card">
                <div class="icon-wrapper"><i class="fas fa-chart-line"></i></div>
                <h4>التقارير</h4>
            </a>
        </div>

        <span class="section-label">العمليات اليومية</span>
        <div class="menu-grid">
            <a href="tasks.php" class="menu-card">
                <div class="icon-wrapper"><i class="fas fa-clipboard-list"></i></div>
                <h4>المهام</h4>
            </a>
            <a href="calendar.php" class="menu-card">
                <div class="icon-wrapper"><i class="fas fa-calendar-day"></i></div>
                <h4>المواعيد</h4>
            </a>
        </div>

        <?php if ($user['role'] === 'إداري'): ?>
        <span class="section-label">إدارة النظام (خاص للإدارة)</span>
        <div class="menu-grid">
            <a href="users.php" class="menu-card">
                <div class="icon-wrapper"><i class="fas fa-users-cog"></i></div>
                <h4>الموظفين</h4>
            </a>
            <a href="logs.php" class="menu-card">
                <div class="icon-wrapper"><i class="fas fa-fingerprint"></i></div>
                <h4>السجلات</h4>
            </a>
        </div>
        <?php endif; ?>

        <div class="menu-grid" style="margin-top: 30px;">
            <a href="logout.php" class="menu-card logout-card">
                <i class="fas fa-power-off"></i>
                <h4>تسجيل الخروج الآمن</h4>
            </a>
        </div>
    </div>
</main>

<nav class="bottom-nav">
    <a href="index.php" class="nav-item">
        <i class="fas fa-home"></i>
        <span>الرئيسية</span>
    </a>
    <a href="clients.php" class="nav-item">
        <i class="fas fa-address-book"></i>
        <span>العملاء</span>
    </a>
    <a href="cases.php" class="nav-item">
        <i class="fas fa-briefcase"></i>
        <span>القضايا</span>
    </a>
    <a href="menu.php" class="nav-item active">
        <i class="fas fa-th-large"></i>
        <span>المزيد</span>
    </a>
</nav>

</body>
</html>