<?php
declare(strict_types=1);

require_once 'includes/auth.php';
requireLogin();

$current_page = basename($_SERVER['PHP_SELF']);
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>القائمة | مكتب الأستاذة شريفة العمري</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&family=Tajawal:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --black-bg: #050505;
            --black-card: #0f0f0f;
            --gold-primary: #d4af37;
            --gold-gradient: linear-gradient(135deg, #d4af37, #f4d03f, #b8860b);
            --text-gray: #a0a0a0;
            --danger: #ff4d4d;
            --transition: all .3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--black-bg);
            color: #fff;
        }

        main {
            max-width: 450px;
            margin: auto;
            min-height: 100vh;
            padding-bottom: 120px;
            border-left: 1px solid #1a1a1a;
            border-right: 1px solid #1a1a1a;
        }

        header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid #1a1a1a;
        }

        header h2 {
            font-family: 'Cairo';
            font-size: 1.4rem;
            margin-bottom: 5px;
        }

        header p {
            color: var(--gold-primary);
            font-size: .8rem;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 20px;
        }

        .menu-card {
            background: var(--black-card);
            border: 1px solid #1a1a1a;
            border-radius: 18px;
            padding: 22px 15px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        .menu-card:hover {
            border-color: var(--gold-primary);
            transform: translateY(-4px);
        }

        .menu-card i {
            font-size: 1.7rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
            margin-bottom: 12px;
        }

        .menu-card h4 {
            font-size: .9rem;
            font-weight: 600;
        }

        .menu-card.logout i,
        .menu-card.logout h4 {
            color: var(--danger);
            -webkit-text-fill-color: var(--danger);
        }

        /* Bottom Nav */
        nav.bottom-nav {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 400px;
            height: 70px;
            background: rgba(30,30,30,.85);
            backdrop-filter: blur(15px);
            border-radius: 35px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            border: 1px solid rgba(255,255,255,.05);
        }

        .nav-item {
            font-size: 1.2rem;
            color: var(--text-gray);
            text-decoration: none;
        }

        .nav-item.active {
            color: var(--gold-primary);
        }
    </style>
</head>

<body>

<main>

    <header>
        <h2>القائمة</h2>
        <p><?php echo htmlspecialchars($user['full_name']); ?></p>
    </header>

    <section class="menu-grid">

        <a href="transactions.php" class="menu-card">
            <i class="fas fa-file-invoice-dollar"></i>
            <h4>المعاملات المالية</h4>
        </a>

        <a href="financial_reports.php" class="menu-card">
            <i class="fas fa-chart-pie"></i>
            <h4>التقارير المالية</h4>
        </a>

        <a href="tasks.php" class="menu-card">
            <i class="fas fa-tasks"></i>
            <h4>إدارة المهام</h4>
        </a>

        <?php if ($user['role'] === 'إداري'): ?>
        <a href="users.php" class="menu-card">
            <i class="fas fa-user-shield"></i>
            <h4>المستخدمين</h4>
        </a>

        <a href="logs.php" class="menu-card">
            <i class="fas fa-history"></i>
            <h4>سجل النشاطات</h4>
        </a>
        <?php endif; ?>

        <a href="logout.php" class="menu-card logout" style="grid-column: span 2;">
            <i class="fas fa-sign-out-alt"></i>
            <h4>تسجيل الخروج</h4>
        </a>

    </section>

</main>

<nav class="bottom-nav">
    <a href="index.php" class="nav-item"><i class="fas fa-chart-line"></i></a>
    <a href="calendar.php" class="nav-item"><i class="fas fa-calendar-check"></i></a>
    <a href="clients.php" class="nav-item"><i class="fas fa-users"></i></a>
    <a href="cases.php" class="nav-item"><i class="fas fa-briefcase"></i></a>
    <a href="menu.php" class="nav-item active"><i class="fas fa-bars"></i></a>
</nav>

</body>
</html>
