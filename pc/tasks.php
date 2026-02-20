<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'إدارة المهام';
$message = '';
$error = '';

// معالجة الحذف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        logActivity('DELETE', 'Tasks', $_GET['delete'], 'حذف مهمة');
        $stmt = $pdo->prepare("DELETE FROM Tasks WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = "تم حذف المهمة بنجاح";
    } catch (PDOException $e) {
        $error = "حدث خطأ أثناء محاولة الحذف.";
    }
}

// معالجة الإضافة والتعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }

    $id = $_POST['id'] ?? null;
    $case_id = $_POST['case_id'];
    $assigned_to = $_POST['assigned_to'] ?: null;
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'] ?: null;
    $priority = $_POST['priority'];
    $status = $_POST['status'];

    if (!empty($case_id) && !empty($description)) {
        if ($id) {
            // تعديل
            $stmt = $pdo->prepare("UPDATE Tasks SET case_id=?, assigned_to=?, description=?, due_date=?, priority=?, status=? WHERE id=?");
            $stmt->execute([$case_id, $assigned_to, $description, $due_date, $priority, $status, $id]);
            logActivity('EDIT', 'Tasks', $id, "تعديل المهمة: " . substr($description, 0, 50));
            $message = "تم تحديث المهمة بنجاح";
        } else {
            // إضافة
            $stmt = $pdo->prepare("INSERT INTO Tasks (case_id, assigned_to, description, due_date, priority, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$case_id, $assigned_to, $description, $due_date, $priority, $status]);
            logActivity('ADD', 'Tasks', $pdo->lastInsertId(), "إضافة مهمة جديدة: " . substr($description, 0, 50));
            $message = "تم إضافة المهمة بنجاح";
        }
    } else {
        $error = "يرجى اختيار القضية وكتابة وصف المهمة";
    }
}

// جلب بيانات مهمة للتعديل
$editTask = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM Tasks WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editTask = $stmt->fetch();
}

// جلب القضايا والمستخدمين (للقوائم المنسدلة)
$cases = $pdo->query("SELECT id, case_number, title FROM Cases ORDER BY created_at DESC")->fetchAll();
$users = $pdo->query("SELECT id, full_name, role FROM Users ORDER BY full_name")->fetchAll();

// جلب جميع المهام مع تفاصيل العميل والقضية والمكلف بها
$stmt = $pdo->query("SELECT t.*, c.case_number, u.full_name as assignee_name 
                     FROM Tasks t 
                     JOIN Cases c ON t.case_id = c.id 
                     LEFT JOIN Users u ON t.assigned_to = u.id 
                     ORDER BY t.due_date ASC, t.priority DESC");
$tasks = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>إدارة المهام</h1>
        </div>
        <div class="user-profile">
            <span>مرحباً، <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
        </div>
    </header>

    <div class="content-wrapper">
        <?php if ($message): ?>
            <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem; align-items: start;">
            <!-- جدول المهام -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">قائمة المهام المطلوب إنجازها</h3>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>المهمة</th>
                                <th>القضية</th>
                                <th>المكلف بها</th>
                                <th>الأولوية</th>
                                <th>الحالة</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $t): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($t['description']); ?></strong><br>
                                    <small class="text-muted">الموعد: <?php echo $t['due_date'] ?: 'غير محدد'; ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($t['case_number']); ?></td>
                                <td><?php echo htmlspecialchars($t['assignee_name'] ?? 'غير معين'); ?></td>
                                <td>
                                    <?php 
                                    $pColor = $t['priority'] == 'عالية' ? '#ef4444' : ($t['priority'] == 'متوسطة' ? '#f59e0b' : '#3b82f6');
                                    ?>
                                    <span style="color: <?php echo $pColor; ?>; font-weight: bold;">
                                        <i class="fas fa-flag"></i> <?php echo $t['priority']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $sClass = '';
                                    if ($t['status'] == 'مكتملة') $sClass = 'background: #dcfce7; color: #166534;';
                                    elseif ($t['status'] == 'قيد التنفيذ') $sClass = 'background: #dbeafe; color: #1e40af;';
                                    elseif ($t['status'] == 'قيد الانتظار') $sClass = 'background: #fef3c7; color: #92400e;';
                                    else $sClass = 'background: #f1f5f9; color: #475569;';
                                    ?>
                                    <span style="padding: 0.2rem 0.6rem; border-radius: 99px; font-size: 0.75rem; font-weight: 700; <?php echo $sClass; ?>">
                                        <?php echo $t['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="tasks.php?edit=<?php echo $t['id']; ?>" style="color: var(--secondary-color); margin-left: 10px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="tasks.php?delete=<?php echo $t['id']; ?>" style="color: var(--danger);" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; if (empty($tasks)) echo '<tr><td colspan="6" style="text-align:center; padding: 2rem;">لا توجد مهام حالياً</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- نموذج إضافة/تعديل -->
            <div class="form-card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">
                    <?php echo $editTask ? 'تعديل بيانات مهمة' : 'إضافة مهمة جديدة'; ?>
                </h3>
                <form action="tasks.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <?php if ($editTask): ?>
                        <input type="hidden" name="id" value="<?php echo $editTask['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>القضية المرتبطة *</label>
                        <select name="case_id" class="form-control" required>
                            <option value="">-- اختر القضية --</option>
                            <?php foreach ($cases as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo (isset($editTask['case_id']) && $editTask['case_id'] == $c['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['case_number'] . ' - ' . $c['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>وصف المهمة *</label>
                        <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($editTask['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>إسناد إلى (الموظف)</label>
                        <select name="assigned_to" class="form-control">
                            <option value="">-- غير محدد --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u['id']; ?>" <?php echo (isset($editTask['assigned_to']) && $editTask['assigned_to'] == $u['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($u['full_name'] . ' (' . $u['role'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>تاريخ الاستحقاق</label>
                            <input type="date" name="due_date" class="form-control" value="<?php echo $editTask['due_date'] ?? ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>الأولوية</label>
                            <select name="priority" class="form-control">
                                <option value="منخفضة" <?php echo (isset($editTask['priority']) && $editTask['priority'] == 'منخفضة') ? 'selected' : ''; ?>>منخفضة</option>
                                <option value="متوسطة" <?php echo (isset($editTask['priority']) && $editTask['priority'] == 'متوسطة') ? 'selected' : ''; ?>>متوسطة</option>
                                <option value="عالية" <?php echo (isset($editTask['priority']) && $editTask['priority'] == 'عالية') ? 'selected' : ''; ?>>عالية</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>الحالة</label>
                        <select name="status" class="form-control">
                            <option value="قيد الانتظار" <?php echo (isset($editTask['status']) && $editTask['status'] == 'قيد الانتظار') ? 'selected' : ''; ?>>قيد الانتظار</option>
                            <option value="قيد التنفيذ" <?php echo (isset($editTask['status']) && $editTask['status'] == 'قيد التنفيذ') ? 'selected' : ''; ?>>قيد التنفيذ</option>
                            <option value="مكتملة" <?php echo (isset($editTask['status']) && $editTask['status'] == 'مكتملة') ? 'selected' : ''; ?>>مكتملة</option>
                            <option value="ملغاة" <?php echo (isset($editTask['status']) && $editTask['status'] == 'ملغاة') ? 'selected' : ''; ?>>ملغاة</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <?php echo $editTask ? 'تحديث المهمة' : 'حفظ المهمة'; ?>
                    </button>
                    <?php if ($editTask): ?>
                        <a href="tasks.php" class="btn" style="display: block; text-align: center; margin-top: 0.5rem; background: #e2e8f0;">إلغاء</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
