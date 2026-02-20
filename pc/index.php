<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'لوحة التحكم';

/**
 * 1. جلب الإحصائيات (تأكد من مطابقة أسماء الجداول للنمط PascalCase)
 */

// عدد القضايا النشطة
$stmt = $pdo->query("SELECT COUNT(*) FROM Cases WHERE status = 'نشطة'");
$activeCasesCount = $stmt->fetchColumn();

// جلسات اليوم
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) FROM Sessions WHERE session_date = ?");
$stmt->execute([$today]);
$todaySessionsCount = $stmt->fetchColumn();

// إجمالي المقبوضات
$stmt = $pdo->query("SELECT SUM(amount) FROM Transactions WHERE transaction_type = 'دفعة'");
$totalPayments = $stmt->fetchColumn() ?: 0;

// عدد العملاء
$stmt = $pdo->query("SELECT COUNT(*) FROM Clients");
$clientsCount = $stmt->fetchColumn();

// المهام المعلقة
$stmt = $pdo->query("SELECT COUNT(*) FROM Tasks WHERE status NOT IN ('مكتملة', 'ملغاة')");
$pendingTasksCount = $stmt->fetchColumn();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content bg-[#f8fafc]">
    <header class="top-bar flex items-center justify-between px-8 bg-white border-b border-slate-100 shadow-sm sticky top-0 z-10">
        <div class="flex items-center gap-4">
            <div class="menu-toggle md:hidden cursor-pointer text-navy text-xl" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
            <div class="page-title">
                <h1 class="text-xl font-bold text-navy flex items-center gap-3">
                    <i class="fas fa-chart-pie text-gold"></i>
                    لوحة التحكم
                </h1>
            </div>
        </div>
        
        <div class="user-profile flex items-center gap-4 py-2 px-4 rounded-full bg-slate-50 border border-slate-100 hover:bg-slate-100 transition-all duration-300">
            <span class="text-sm font-medium text-navy hidden sm:inline">مرحباً، <strong class="text-gold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
            <div class="w-10 h-10 rounded-full bg-navy flex items-center justify-center text-white border-2 border-gold/20 shadow-sm">
                <i class="fas fa-user-circle text-xl"></i>
            </div>
        </div>
    </header>

    <div class="content-wrapper p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-10">
            <?php
            $stats_data = [
                ['title' => 'القضايا النشطة', 'value' => $activeCasesCount, 'icon' => 'fa-briefcase'],
                ['title' => 'جلسات اليوم', 'value' => $todaySessionsCount, 'icon' => 'fa-calendar-day'],
                ['title' => 'المقبوضات', 'value' => number_format((float)$totalPayments, 2), 'icon' => 'fa-money-bill-wave', 'suffix' => 'د.م'],
                ['title' => 'إجمالي العملاء', 'value' => $clientsCount, 'icon' => 'fa-users'],
                ['title' => 'المهام المعلقة', 'value' => $pendingTasksCount, 'icon' => 'fa-tasks'],
            ];

            foreach ($stats_data as $item):
            ?>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition-all duration-300 hover:border-gold/30">
                <div class="stat-info">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2"><?php echo $item['title']; ?></h3>
                    <div class="text-2xl font-black text-navy group-hover:text-gold transition-colors">
                        <?php echo $item['value']; ?>
                        <?php if(isset($item['suffix'])): ?> <span class="text-[10px]"><?php echo $item['suffix']; ?></span> <?php endif; ?>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center text-xl text-navy group-hover:bg-navy group-hover:text-white transition-all duration-300 shadow-inner">
                    <i class="fas <?php echo $item['icon']; ?>"></i>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-10">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden data-table-container">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-navy flex items-center gap-2">
                        <i class="fas fa-folder-open text-gold"></i> آخر القضايا
                    </h3>
                    <a href="cases.php" class="text-xs font-bold text-gold hover:text-navy transition uppercase">عرض الكل</a>
                </div>
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50/30">
                            <th class="p-4 text-xs font-bold text-slate-400 uppercase">رقم القضية</th>
                            <th class="p-4 text-xs font-bold text-slate-400 uppercase">العميل</th>
                            <th class="p-4 text-xs font-bold text-slate-400 uppercase text-center">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php
                        $stmt = $pdo->query("SELECT c.*, cl.full_name as client_name FROM Cases c JOIN Clients cl ON c.client_id = cl.id ORDER BY c.created_at DESC LIMIT 5");
                        while ($case = $stmt->fetch()):
                        ?>
                        <tr class="hover:bg-slate-50/50 transition-colors text-sm">
                            <td data-label="رقم القضية" class="p-4 font-bold text-navy"><?php echo htmlspecialchars($case['case_number']); ?></td>
                            <td data-label="العميل" class="p-4 text-slate-600"><?php echo htmlspecialchars($case['client_name']); ?></td>
                            <td data-label="الحالة" class="p-4 text-center">
                                <span class="badge badge-success px-3 py-1 bg-green-50 text-green-700 rounded-full text-[10px] font-black italic border border-green-100">
                                    <?php echo htmlspecialchars($case['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden data-table-container">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-navy flex items-center gap-2">
                        <i class="fas fa-hourglass-start text-gold"></i> الجلسات القادمة
                    </h3>
                    <a href="sessions.php" class="text-xs font-bold text-gold hover:text-navy transition uppercase">عرض الكل</a>
                </div>
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50/30">
                            <th class="p-4 text-xs font-bold text-slate-400 uppercase">التاريخ</th>
                            <th class="p-4 text-xs font-bold text-slate-400 uppercase">رقم القضية</th>
                            <th class="p-4 text-xs font-bold text-slate-400 uppercase text-center">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php
                        $stmt = $pdo->query("SELECT s.*, c.case_number FROM Sessions s JOIN Cases c ON s.case_id = c.id WHERE s.session_date >= CURRENT_DATE ORDER BY s.session_date ASC LIMIT 5");
                        while ($session = $stmt->fetch()):
                        ?>
                        <tr class="hover:bg-slate-50/50 transition-colors text-sm">
                            <td data-label="التاريخ" class="p-4 font-bold text-navy"><?php echo htmlspecialchars($session['session_date']); ?></td>
                            <td data-label="رقم القضية" class="p-4 text-slate-500 italic"><?php echo htmlspecialchars($session['case_number']); ?></td>
                            <td data-label="الحالة" class="p-4 text-center">
                                <span class="badge badge-warning px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-[10px] font-black border border-blue-100">
                                    <?php echo htmlspecialchars($session['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div class="overlay" id="sidebar-overlay"></div>

<script>
// التحكم في فتح وإغلاق القائمة في الجوال
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('mobile-menu-btn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (btn) {
        btn.onclick = function() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
    }

    overlay.onclick = function() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    }
});
</script>

<?php include 'layout/footer.php'; ?>