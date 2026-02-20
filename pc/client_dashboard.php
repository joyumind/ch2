<?php
require_once 'includes/auth.php';
requireClientLogin();

$client_id = $_SESSION['client_id'];
$pageTitle = 'لوحة التحكم - بوابة العميل';

// 1. جلب القضايا الخاصة بالعميل
$stmt = $pdo->prepare("SELECT * FROM Cases WHERE client_id = ? ORDER BY created_at DESC");
$stmt->execute([$client_id]);
$myCases = $stmt->fetchAll();

// 2. جلب الجلسات القادمة
$stmt = $pdo->prepare("SELECT s.*, c.case_number 
                       FROM Sessions s 
                       JOIN Cases c ON s.case_id = c.id 
                       WHERE c.client_id = ? AND s.session_date >= CURRENT_DATE 
                       ORDER BY s.session_date ASC");
$stmt->execute([$client_id]);
$upcomingSessions = $stmt->fetchAll();

// 3. ملخص مالي (إجمالي المدفوع)
$stmt = $pdo->prepare("SELECT SUM(amount) FROM Transactions WHERE client_id = ? AND transaction_type = 'دفعة'");
$stmt->execute([$client_id]);
$totalPaid = $stmt->fetchColumn() ?: 0;

include 'layout/header.php';
include 'layout/client_sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>مرحباً بك، <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
            <p style="color: var(--text-muted); font-size: 0.9rem;">يمكنك متابعة حالة ملفاتك ومواعيد جلساتك من هنا.</p>
        </div>
        <div class="user-profile">
            <i class="fas fa-user-circle fa-2x" style="color: var(--secondary-color);"></i>
        </div>
    </header>

    <div class="content-wrapper">
        <!-- كروت الإحصائيات -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>قضاياي الجارية</h3>
                    <div class="value"><?php echo count($myCases); ?></div>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-briefcase"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>الجلسات القادمة</h3>
                    <div class="value"><?php echo count($upcomingSessions); ?></div>
                </div>
                <div class="stat-icon orange">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>إجمالي المدفوعات</h3>
                    <div class="value"><?php echo number_format($totalPaid, 2); ?> د.م.</div>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 2rem;">
            <!-- جدول القضايا -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">قائمة قضاياي</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>رقم القضية</th>
                            <th>العنوان</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myCases as $case): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($case['case_number']); ?></strong></td>
                            <td><?php echo htmlspecialchars($case['title']); ?></td>
                            <td>
                                <span style="padding: 0.2rem 0.6rem; border-radius: 99px; font-size: 0.75rem; font-weight: 700; background: #dcfce7; color: #166534;">
                                    <?php echo htmlspecialchars($case['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="client_case_view.php?id=<?php echo $case['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.8rem; text-decoration: none; display: inline-block;">
                                    <i class="fas fa-eye"></i> تفاصيل
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; if (empty($myCases)) echo '<tr><td colspan="4" style="text-align:center; padding: 2rem;">لا توجد قضايا مسجلة باسمك حالياً</td></tr>'; ?>
                    </tbody>
                </table>
            </div>

            <!-- الجلسات القادمة -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">الجلسات القادمة</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>رقم القضية</th>
                            <th>المكان</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcomingSessions as $session): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($session['session_date']); ?></td>
                            <td><?php echo htmlspecialchars($session['case_number']); ?></td>
                            <td><?php echo htmlspecialchars($session['location']); ?></td>
                        </tr>
                        <?php endforeach; if (empty($upcomingSessions)) echo '<tr><td colspan="3" style="text-align:center; padding: 2rem;">لا توجد جلسات قادمة محددة</td></tr>'; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
