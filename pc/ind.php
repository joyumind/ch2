<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'لوحة التحكم';

// جلب الإحصائيات الأساسية
$activeCasesCount = $pdo->query("SELECT COUNT(*) FROM Cases WHERE status = 'نشطة'")->fetchColumn();
$todaySessionsCount = $pdo->prepare("SELECT COUNT(*) FROM Sessions WHERE session_date = ?");
$todaySessionsCount->execute([date('Y-m-d')]);
$todaySessionsCount = $todaySessionsCount->fetchColumn();

$totalPayments = $pdo->query("SELECT SUM(amount) FROM Transactions WHERE transaction_type = 'دفعة'")->fetchColumn() ?: 0;
$pendingTasksCount = $pdo->query("SELECT COUNT(*) FROM Tasks WHERE status NOT IN ('مكتملة', 'ملغاة')")->fetchColumn();

// جلب المهام الأخيرة للعرض المباشر
$recentTasks = $pdo->query("SELECT t.*, c.case_number 
                            FROM Tasks t 
                            LEFT JOIN Cases c ON t.case_id = c.id 
                            ORDER BY t.created_at DESC LIMIT 5")->fetchAll();

include 'layout/header.php';
// في نسخة الموبايل لا نحتاج السايدبار التقليدي بل سيتم تضمينه في الـ Layout
?>

<style>
    /* التنسيق الخاص بلوحة التحكم - النمط الفخم */
    .dashboard-container {
        max-width: 500px;
        margin: auto;
        padding: 20px;
        background: var(--black-bg);
        min-height: 100vh;
    }

    .welcome-section {
        padding: 20px 10px;
        margin-bottom: 20px;
    }

    .welcome-section h1 {
        font-family: 'Cairo';
        font-size: 1.6rem;
        color: #fff;
    }

    .welcome-section p {
        color: var(--text-gray);
        font-size: 0.9rem;
    }

    /* كروت الإحصائيات المطورة */
    .stats-card-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 30px;
    }

    .stat-mini-card {
        background: var(--black-card);
        border: 1px solid rgba(255,255,255,0.05);
        padding: 20px 15px;
        border-radius: 24px;
        position: relative;
        overflow: hidden;
    }

    .stat-mini-card i {
        position: absolute;
        left: -10px;
        bottom: -10px;
        font-size: 3rem;
        color: rgba(212, 175, 55, 0.05);
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--gold-primary);
        display: block;
    }

    .stat-label {
        color: var(--text-gray);
        font-size: 0.75rem;
        font-weight: 700;
    }

    /* قائمة المهام (نمط الموبايل) */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding: 0 5px;
    }

    .section-header h3 {
        font-size: 1rem;
        color: #fff;
        font-family: 'Cairo';
    }

    .task-mobile-item {
        background: var(--black-card);
        margin-bottom: 12px;
        padding: 18px;
        border-radius: 20px;
        border-right: 4px solid var(--gold-primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .task-info h4 {
        font-size: 0.9rem;
        color: #eee;
        margin-bottom: 4px;
    }

    .task-info span {
        font-size: 0.75rem;
        color: var(--text-gray);
    }

    .priority-badge {
        font-size: 0.65rem;
        padding: 4px 10px;
        border-radius: 10px;
        font-weight: 800;
    }

    .priority-high { background: rgba(255, 77, 77, 0.1); color: #ff4d4d; }
    .priority-mid { background: rgba(212, 175, 55, 0.1); color: var(--gold-primary); }

    /* زر الإضافة السريع */
    .quick-add-fab {
        position: fixed;
        bottom: 100px;
        left: 25px;
        width: 60px;
        height: 60px;
        background: var(--gold-gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000;
        font-size: 1.5rem;
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
        z-index: 999;
        text-decoration: none;
    }
</style>

<main class="dashboard-container">
    <section class="welcome-section">
        <h1>مرحباً، أستاذة شريفة</h1>
        <p>لديك <strong><?php echo $todaySessionsCount; ?></strong> جلسات مبرمجة اليوم.</p>
    </section>

    <div class="stats-card-grid">
        <div class="stat-mini-card">
            <i class="fas fa-briefcase"></i>
            <span class="stat-value"><?php echo $activeCasesCount; ?></span>
            <span class="stat-label">قضية نشطة</span>
        </div>
        <div class="stat-mini-card">
            <i class="fas fa-calendar-check"></i>
            <span class="stat-value"><?php echo $todaySessionsCount; ?></span>
            <span class="stat-label">جلسات اليوم</span>
        </div>
        <div class="stat-mini-card">
            <i class="fas fa-tasks"></i>
            <span class="stat-value"><?php echo $pendingTasksCount; ?></span>
            <span class="stat-label">مهام معلقة</span>
        </div>
        <div class="stat-mini-card">
            <i class="fas fa-coins"></i>
            <span class="stat-value" style="font-size: 1.1rem;"><?php echo number_format((float)$totalPayments, 0); ?></span>
            <span class="stat-label">درهم (المقبوضات)</span>
        </div>
    </div>

    <div class="section-header">
        <h3>آخر المهام</h3>
        <a href="tasks.php" style="color: var(--gold-primary); font-size: 0.8rem; text-decoration: none;">عرض الكل</a>
    </div>

    <div class="tasks-mobile-list">
        <?php foreach ($recentTasks as $task): ?>
        <div class="task-mobile-item" style="border-right-color: <?php echo $task['priority'] == 'عالية' ? '#ff4d4d' : '#d4af37'; ?>">
            <div class="task-info">
                <h4><?php echo htmlspecialchars(mb_strimwidth($task['description'], 0, 40, "...")); ?></h4>
                <span>قضية رقم: <?php echo htmlspecialchars($task['case_number'] ?? 'عام'); ?></span>
            </div>
            <span class="priority-badge <?php echo $task['priority'] == 'عالية' ? 'priority-high' : 'priority-mid'; ?>">
                <?php echo $task['priority']; ?>
            </span>
        </div>
        <?php endforeach; ?>
        
        <?php if(empty($recentTasks)): ?>
            <p style="text-align: center; color: var(--text-gray); padding: 20px;">لا توجد مهام حالياً</p>
        <?php endif; ?>
    </div>

    <a href="cases.php?action=add" class="quick-add-fab">
        <i class="fas fa-plus"></i>
    </a>
</main>

<nav class="bottom-nav">
    <a href="index.php" class="nav-item active">
        <i class="fas fa-home"></i>
        <span>الرئيسية</span>
    </a>
    <a href="clients.php" class="nav-item">
        <i class="fas fa-users"></i>
        <span>العملاء</span>
    </a>
    <a href="cases.php" class="nav-item">
        <i class="fas fa-briefcase"></i>
        <span>القضايا</span>
    </a>
    <a href="menu.php" class="nav-item">
        <i class="fas fa-th-large"></i>
        <span>المزيد</span>
    </a>
</nav>

<?php // لا نحتاج footer تقليدي في نسخة الموبايل لكي لا يغطي الـ Bottom Nav ?>
</body>
</html>