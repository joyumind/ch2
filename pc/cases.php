<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'إدارة القضايا';
$message = '';
$error = '';

/**
 * 1. معالجة الحذف
 */
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        // تأكد أن دالة logActivity موجودة وتستخدم اسم الجدول الصحيح 'Cases'
        logActivity('DELETE', 'Cases', $_GET['delete'], 'حذف قضية');
        $stmt = $pdo->prepare("DELETE FROM Cases WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = "تم حذف القضية بنجاح";
    } catch (PDOException $e) {
        $error = "حدث خطأ أثناء محاولة الحذف. قد تكون القضية مرتبطة بجلسات أو فواتير.";
    }
}

/**
 * 2. معالجة الإضافة والتعديل
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }

    $id = $_POST['id'] ?? null;
    $case_number = trim($_POST['case_number']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $client_id = $_POST['client_id'];
    $filing_date = $_POST['filing_date'] ?: null;
    $status = $_POST['status'];
    
    // ملاحظة: الحقول التالية (case_type_id, court_id, assigned_lawyer_id) 
    // يجب التأكد من وجودها في جدول Cases في قاعدة البيانات. 
    // إذا لم تكن موجودة في الـ Schema الأصلي، يرجى إضافتها أو إزالتها من الاستعلام.
    $case_type_id = $_POST['case_type_id'] ?: null;
    $court_id = $_POST['court_id'] ?: null;
    $assigned_lawyer_id = $_POST['assigned_lawyer_id'] ?: null;

    if (!empty($case_number) && !empty($title) && !empty($client_id)) {
        try {
            if ($id) {
                // تعديل (Update) - جدول Cases
                $sql = "UPDATE Cases SET case_number=?, title=?, description=?, client_id=?, filing_date=?, status=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$case_number, $title, $description, $client_id, $filing_date, $status, $id]);
                
                logActivity('EDIT', 'Cases', $id, "تعديل القضية: $case_number");
                $message = "تم تحديث بيانات القضية بنجاح";
            } else {
                // إضافة (Insert) - جدول Cases
                $sql = "INSERT INTO Cases (case_number, title, description, client_id, filing_date, status) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$case_number, $title, $description, $client_id, $filing_date, $status]);
                
                logActivity('ADD', 'Cases', $pdo->lastInsertId(), "إضافة قضية جديدة: $case_number");
                $message = "تم إضافة القضية بنجاح";
            }
        } catch (PDOException $e) {
            $error = "رقم القضية مسجل مسبقاً أو حدث خطأ في النظام: " . $e->getMessage();
        }
    } else {
        $error = "يرجى إكمال جميع الحقول الإجبارية (رقم القضية، العنوان، العميل)";
    }
}

/**
 * 3. جلب البيانات (Queries)
 */

// جلب بيانات قضية للتعديل
$editCase = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM Cases WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editCase = $stmt->fetch();
}

// جلب العملاء (جدول Clients)
$clients = $pdo->query("SELECT id, full_name FROM Clients ORDER BY full_name")->fetchAll();

// جلب المحامين (جدول Users)
$lawyers = $pdo->query("SELECT id, full_name FROM Users WHERE role = 'محامٍ' ORDER BY full_name")->fetchAll();

// ملاحظة: تأكد من وجود جداول CaseTypes و Courts إذا كنت ستستخدمها، وإلا ستظهر أخطاء SQL.
$caseTypes = []; // $pdo->query("SELECT id, name_ar FROM CaseTypes ORDER BY name_ar")->fetchAll();
$courts = [];    // $pdo->query("SELECT id, name_ar FROM Courts ORDER BY name_ar")->fetchAll();

// جلب جميع القضايا مع أسماء العملاء (Join Cases with Clients)
$stmt = $pdo->query("SELECT c.*, cl.full_name as client_name 
                     FROM Cases c 
                     JOIN Clients cl ON c.client_id = cl.id 
                     ORDER BY c.created_at DESC");
$cases = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content bg-[#f8fafc]">
    <header class="top-bar flex items-center justify-between px-8 bg-white border-b border-slate-100 shadow-sm">
        <div class="page-title">
            <h1 class="text-xl font-bold text-navy">إدارة القضايا</h1>
        </div>
        <div class="user-profile flex items-center gap-3">
            <span class="text-sm">مرحباً، <strong class="text-gold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
        </div>
    </header>

    <div class="content-wrapper p-8">
        <?php if ($message): ?>
            <div class="mb-6 p-4 bg-green-50 text-green-700 border border-green-100 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 text-red-700 border border-red-100 rounded-xl flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-5 border-b border-slate-50 bg-slate-50/50">
                    <h3 class="font-bold text-navy">قائمة القضايا</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-right">
                        <thead>
                            <tr class="bg-slate-50/30 text-xs text-slate-400 uppercase">
                                <th class="p-4 border-b">رقم القضية</th>
                                <th class="p-4 border-b">العنوان</th>
                                <th class="p-4 border-b">العميل</th>
                                <th class="p-4 border-b text-center">الحالة</th>
                                <th class="p-4 border-b text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-50">
                            <?php foreach ($cases as $case): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="p-4 font-bold text-navy"><?php echo htmlspecialchars($case['case_number']); ?></td>
                                <td class="p-4"><?php echo htmlspecialchars($case['title']); ?></td>
                                <td class="p-4"><?php echo htmlspecialchars($case['client_name']); ?></td>
                                <td class="p-4 text-center">
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-[10px] font-bold">
                                        <?php echo htmlspecialchars($case['status']); ?>
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="case_attachments.php?case_id=<?php echo $case['id']; ?>" class="text-indigo-500 hover:text-indigo-700" title="المرفقات">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                        <a href="cases.php?edit=<?php echo $case['id']; ?>" class="text-amber-500 hover:text-amber-700" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="cases.php?delete=<?php echo $case['id']; ?>" class="text-red-500 hover:text-red-700" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذه القضية؟')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 h-fit sticky top-24">
                <h3 class="text-lg font-bold text-navy mb-6">
                    <?php echo $editCase ? 'تعديل بيانات القضية' : 'إضافة قضية جديدة'; ?>
                </h3>
                <form action="cases.php" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <?php if ($editCase): ?>
                        <input type="hidden" name="id" value="<?php echo $editCase['id']; ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">رقم القضية *</label>
                        <input type="text" name="case_number" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm" value="<?php echo htmlspecialchars($editCase['case_number'] ?? ''); ?>" required>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">عنوان القضية *</label>
                        <input type="text" name="title" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm" value="<?php echo htmlspecialchars($editCase['title'] ?? ''); ?>" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">العميل *</label>
                        <select name="client_id" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm" required>
                            <option value="">-- اختر العميل --</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?php echo $client['id']; ?>" <?php echo (isset($editCase['client_id']) && $editCase['client_id'] == $client['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($client['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">تاريخ التسجيل</label>
                            <input type="date" name="filing_date" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm" value="<?php echo htmlspecialchars($editCase['filing_date'] ?? ''); ?>">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">الحالة</label>
                            <select name="status" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm">
                                <option value="نشطة" <?php echo (isset($editCase['status']) && $editCase['status'] == 'نشطة') ? 'selected' : ''; ?>>نشطة</option>
                                <option value="معلقة" <?php echo (isset($editCase['status']) && $editCase['status'] == 'معلقة') ? 'selected' : ''; ?>>معلقة</option>
                                <option value="مغلقة" <?php echo (isset($editCase['status']) && $editCase['status'] == 'مغلقة') ? 'selected' : ''; ?>>مغلقة</option>
                                <option value="مؤرشفة" <?php echo (isset($editCase['status']) && $editCase['status'] == 'مؤرشفة') ? 'selected' : ''; ?>>مؤرشفة</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">وصف القضية</label>
                        <textarea name="description" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm" rows="3"><?php echo htmlspecialchars($editCase['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-navy text-white font-bold py-3 rounded-lg hover:bg-gold transition-colors shadow-lg shadow-navy/20">
                        <?php echo $editCase ? 'تحديث البيانات' : 'إضافة القضية'; ?>
                    </button>

                    <?php if ($editCase): ?>
                        <a href="cases.php" class="block text-center text-xs text-slate-400 hover:text-navy underline">إلغاء التعديل</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>