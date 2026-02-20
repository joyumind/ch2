<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'includes/auth.php';
// التحقق من أن المستخدم إداري فقط للوصول للسجلات
checkRole(['إداري']);

$pageTitle = 'سجل النشاطات';

// معالجة الفلاتر
$where = [];
$params = [];

if (!empty($_GET['user_id'])) {
    $where[] = "a.user_id = ?";
    $params[] = $_GET['user_id'];
}

if (!empty($_GET['action'])) {
    $where[] = "a.action = ?";
    $params[] = $_GET['action'];
}

$whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// جلب السجلات مع ربطها بجدول المستخدمين
$query = "SELECT a.*, u.full_name, u.username 
          FROM AuditLogs a 
          LEFT JOIN Users u ON a.user_id = u.id 
          $whereSql 
          ORDER BY a.created_at DESC 
          LIMIT 500";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// جلب قائمة المستخدمين للفلاتر
$usersList = $pdo->query("SELECT id, full_name FROM Users ORDER BY full_name")->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content bg-[#f8fafc]">
    <header class="top-bar flex items-center justify-between px-8 bg-white border-b border-slate-100 shadow-sm">
        <div class="page-title">
            <h1 class="text-xl font-bold text-navy">سجل نشاطات النظام</h1>
        </div>
        <div class="user-profile flex items-center gap-3">
            <span class="text-sm">مرحباً الإداري، <strong class="text-gold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
        </div>
    </header>

    <div class="content-wrapper p-8">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 mb-6">
            <form method="GET" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-bold text-slate-500 mb-2">تصفية حسب المستخدم</label>
                    <select name="user_id" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-gold/20">
                        <option value="">-- جميع المستخدمين --</option>
                        <?php foreach ($usersList as $u): ?>
                            <option value="<?php echo $u['id']; ?>" <?php echo (isset($_GET['user_id']) && $_GET['user_id'] == $u['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($u['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-bold text-slate-500 mb-2">نوع العملية</label>
                    <select name="action" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-gold/20">
                        <option value="">-- جميع العمليات --</option>
                        <option value="ADD" <?php echo (isset($_GET['action']) && $_GET['action'] == 'ADD') ? 'selected' : ''; ?>>إضافة (ADD)</option>
                        <option value="EDIT" <?php echo (isset($_GET['action']) && $_GET['action'] == 'EDIT') ? 'selected' : ''; ?>>تعديل (EDIT)</option>
                        <option value="DELETE" <?php echo (isset($_GET['action']) && $_GET['action'] == 'DELETE') ? 'selected' : ''; ?>>حذف (DELETE)</option>
                        <option value="LOGIN" <?php echo (isset($_GET['action']) && $_GET['action'] == 'LOGIN') ? 'selected' : ''; ?>>دخول (LOGIN)</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-2.5 bg-navy text-white rounded-lg text-sm font-bold hover:bg-gold transition-colors">
                        <i class="fas fa-filter ml-1"></i> تصفية
                    </button>
                    <a href="logs.php" class="px-6 py-2.5 bg-slate-100 text-slate-600 rounded-lg text-sm font-bold hover:bg-slate-200 transition-colors">
                        إعادة تعيين
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-5 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                <h3 class="font-bold text-navy text-sm"><i class="fas fa-history ml-2 text-gold"></i> آخر 500 عملية مراقبة</h3>
                <span class="text-[10px] bg-navy/5 text-navy px-2 py-1 rounded-md font-bold">نظام الأمان نشط</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50/30 text-[11px] text-slate-400 uppercase tracking-wider">
                            <th class="p-4 border-b">التوقيت</th>
                            <th class="p-4 border-b">المستخدم</th>
                            <th class="p-4 border-b text-center">العملية</th>
                            <th class="p-4 border-b">الجدول</th>
                            <th class="p-4 border-b">المعرف</th>
                            <th class="p-4 border-b">التفاصيل</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50">
                        <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 text-[11px] text-slate-500 font-mono">
                                <?php echo date('Y-m-d H:i:s', strtotime($log['created_at'])); ?>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-navy"><?php echo htmlspecialchars($log['full_name'] ?? 'نظام آلي'); ?></span>
                                    <span class="text-[10px] text-slate-400">@<?php echo htmlspecialchars($log['username'] ?? 'system'); ?></span>
                                </div>
                            </td>
                            <td class="p-4 text-center">
                                <?php 
                                $badgeClass = 'bg-slate-100 text-slate-600';
                                if ($log['action'] == 'ADD') $badgeClass = 'bg-green-50 text-green-700 border-green-100';
                                elseif ($log['action'] == 'EDIT') $badgeClass = 'bg-blue-50 text-blue-700 border-blue-100';
                                elseif ($log['action'] == 'DELETE') $badgeClass = 'bg-red-50 text-red-700 border-red-100';
                                elseif ($log['action'] == 'LOGIN') $badgeClass = 'bg-amber-50 text-amber-700 border-amber-100';
                                ?>
                                <span class="px-2.5 py-1 rounded text-[10px] font-black border <?php echo $badgeClass; ?>">
                                    <?php echo $log['action']; ?>
                                </span>
                            </td>
                            <td class="p-4 font-mono text-xs text-indigo-600"><?php echo htmlspecialchars($log['table_name']); ?></td>
                            <td class="p-4 text-slate-400 font-bold">#<?php echo $log['record_id']; ?></td>
                            <td class="p-4 text-xs text-slate-600 max-w-[300px] leading-relaxed">
                                <?php echo htmlspecialchars($log['details']); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="p-20 text-center">
                                <div class="flex flex-col items-center gap-2 opacity-20">
                                    <i class="fas fa-shield-alt text-5xl"></i>
                                    <p class="font-bold">لا توجد سجلات مطابقة للبحث</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>