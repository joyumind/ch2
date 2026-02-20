<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'إدارة الجلسات';
$message = '';
$error = '';

// معالجة الحذف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        logActivity('DELETE', 'Sessions', $_GET['delete'], 'حذف جلسة');
        $stmt = $pdo->prepare("DELETE FROM Sessions WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = "تم حذف الجلسة بنجاح";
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
    $session_date = $_POST['session_date'];
    $session_time = $_POST['session_time'] ?: null;
    $location = trim($_POST['location']);
    $notes = trim($_POST['notes']);
    $status = $_POST['status'];

    if (!empty($case_id) && !empty($session_date)) {
        if ($id) {
            // تعديل
            $stmt = $pdo->prepare("UPDATE Sessions SET case_id=?, session_date=?, session_time=?, location=?, notes=?, status=? WHERE id=?");
            $stmt->execute([$case_id, $session_date, $session_time, $location, $notes, $status, $id]);
            logActivity('EDIT', 'Sessions', $id, "تعديل جلسة بتاريخ $session_date");
            $message = "تم تحديث بيانات الجلسة بنجاح";
        } else {
            // إضافة
            $stmt = $pdo->prepare("INSERT INTO Sessions (case_id, session_date, session_time, location, notes, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$case_id, $session_date, $session_time, $location, $notes, $status]);
            logActivity('ADD', 'Sessions', $pdo->lastInsertId(), "إضافة جلسة جديدة بتاريخ $session_date");
            $message = "تم إضافة الجلسة بنجاح";
        }
    } else {
        $error = "يرجى اختيار القضية وتحديد التاريخ";
    }
}

// جلب بيانات جلسة للتعديل
$editSession = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM Sessions WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editSession = $stmt->fetch();
}

// جلب القضايا للقائمة المنسدلة
$casesList = $pdo->query("SELECT id, case_number, title FROM Cases ORDER BY created_at DESC")->fetchAll();

// جلب جميع الجلسات مع أرقام القضايا
$stmt = $pdo->query("SELECT s.*, c.case_number, c.title as case_title 
                     FROM Sessions s 
                     JOIN Cases c ON s.case_id = c.id 
                     ORDER BY s.session_date DESC, s.session_time DESC");
$sessions = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>إدارة الجلسات</h1>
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

        <div style="display: grid; grid-template-columns: 1fr 380px; gap: 2rem; align-items: start;">
            <!-- جدول الجلسات -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">سجل الجلسات</h3>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>رقم القضية</th>
                                <th>التاريخ والوقت</th>
                                <th>المكان</th>
                                <th>الحالة</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessions as $session): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($session['case_number']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($session['case_title']); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($session['session_date']); ?><br>
                                    <small><?php echo htmlspecialchars($session['session_time'] ?: '--:--'); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($session['location']); ?></td>
                                <td>
                                    <?php 
                                    $statusClass = '';
                                    if ($session['status'] == 'مجدولة') $statusClass = 'background: #fef08a; color: #854d0e;';
                                    elseif ($session['status'] == 'مكتملة') $statusClass = 'background: #dcfce7; color: #166534;';
                                    elseif ($session['status'] == 'مؤجلة') $statusClass = 'background: #fed7aa; color: #9a3412;';
                                    else $statusClass = 'background: #fee2e2; color: #991b1b;';
                                    ?>
                                    <span style="padding: 0.2rem 0.6rem; border-radius: 99px; font-size: 0.75rem; font-weight: 700; <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($session['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="sessions.php?edit=<?php echo $session['id']; ?>" style="color: var(--secondary-color); margin-left: 10px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="sessions.php?delete=<?php echo $session['id']; ?>" style="color: var(--danger);" onclick="return confirm('هل أنت متأكد؟')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; if (empty($sessions)) echo '<tr><td colspan="5" style="text-align:center; padding: 2rem;">لا توجد جلسات مجدولة</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- نموذج إضافة/تعديل -->
            <div class="form-card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">
                    <?php echo $editSession ? 'تعديل بيانات جلسة' : 'إضافة جلسة جديدة'; ?>
                </h3>
                <form action="sessions.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <?php if ($editSession): ?>
                        <input type="hidden" name="id" value="<?php echo $editSession['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>القضية *</label>
                        <select name="case_id" class="form-control" required>
                            <option value="">-- اختر القضية --</option>
                            <?php foreach ($casesList as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo (isset($editSession['case_id']) && $editSession['case_id'] == $c['id']) ? 'selected' : ''; ?>>
                                    <?php echo $c['case_number'] . ' - ' . $c['title']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>التاريخ *</label>
                            <input type="date" name="session_date" class="form-control" value="<?php echo htmlspecialchars($editSession['session_date'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>الوقت</label>
                            <input type="time" name="session_time" class="form-control" value="<?php echo htmlspecialchars($editSession['session_time'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>المكان / القاعة</label>
                        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($editSession['location'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>الحالة</label>
                        <select name="status" class="form-control">
                            <option value="مجدولة" <?php echo (isset($editSession['status']) && $editSession['status'] == 'مجدولة') ? 'selected' : ''; ?>>مجدولة</option>
                            <option value="مكتملة" <?php echo (isset($editSession['status']) && $editSession['status'] == 'مكتملة') ? 'selected' : ''; ?>>مكتملة</option>
                            <option value="مؤجلة" <?php echo (isset($editSession['status']) && $editSession['status'] == 'مؤجلة') ? 'selected' : ''; ?>>مؤجلة</option>
                            <option value="ملغاة" <?php echo (isset($editSession['status']) && $editSession['status'] == 'ملغاة') ? 'selected' : ''; ?>>ملغاة</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>ملاحظات الجلسة</label>
                        <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($editSession['notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <?php echo $editSession ? 'تحديث الجلسة' : 'حفظ الجلسة'; ?>
                    </button>
                    <?php if ($editSession): ?>
                        <a href="sessions.php" class="btn" style="display: block; text-align: center; margin-top: 0.5rem; background: #e2e8f0;">إلغاء</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
