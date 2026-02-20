<?php
require_once 'includes/auth.php';

// التحقق من أن المستخدم إداري فقط
checkRole(['إداري']);

$pageTitle = 'إدارة المستخدمين';
$message = '';
$error = '';

// معالجة الحذف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    // منع المستخدم من حذف نفسه
    if ($_GET['delete'] == $_SESSION['user_id']) {
        $error = "لا يمكنك حذف حسابك الحالي.";
    } else {
        try {
            logActivity('DELETE', 'Users', $_GET['delete'], 'حذف مستخدم');
            $stmt = $pdo->prepare("DELETE FROM Users WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $message = "تم حذف المستخدم بنجاح";
        } catch (PDOException $e) {
            $error = "حدث خطأ أثناء محاولة الحذف.";
        }
    }
}

// معالجة الإضافة والتعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }
    $id = $_POST['id'] ?? null;
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $role = $_POST['role'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($full_name) && !empty($role)) {
        if ($id) {
            // تعديل
            if (!empty($password)) {
                // تعديل مع تغيير كلمة المرور
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE Users SET username=?, full_name=?, role=?, email=?, password_hash=? WHERE id=?");
                $stmt->execute([$username, $full_name, $role, $email, $hashed_password, $id]);
                logActivity('EDIT', 'Users', $id, "تعديل بيانات المستخدم وكلمة المرور: $username");
            } else {
                // تعديل بدون تغيير كلمة المرور
                $stmt = $pdo->prepare("UPDATE Users SET username=?, full_name=?, role=?, email=? WHERE id=?");
                $stmt->execute([$username, $full_name, $role, $email, $id]);
                logActivity('EDIT', 'Users', $id, "تعديل بيانات المستخدم: $username");
            }
            $message = "تم تحديث بيانات المستخدم بنجاح";
        } else {
            // إضافة مستخدم جديد
            if (!empty($password)) {
                try {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO Users (username, password_hash, role, full_name, email) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$username, $hashed_password, $role, $full_name, $email]);
                    logActivity('ADD', 'Users', $pdo->lastInsertId(), "إضافة مستخدم جديد: $username - $role");
                    $message = "تم إضافة المستخدم بنجاح";
                } catch (PDOException $e) {
                    $error = "اسم المستخدم أو البريد الإلكتروني مسجل مسبقاً.";
                }
            } else {
                $error = "يرجى إدخال كلمة المرور للمستخدم الجديد";
            }
        }
    } else {
        $error = "يرجى إكمال جميع الحقول الإجبارية";
    }
}

// جلب بيانات مستخدم للتعديل
$editUser = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT id, username, full_name, role, email FROM Users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch();
}

// جلب جميع المستخدمين
$stmt = $pdo->query("SELECT id, username, full_name, role, email, created_at FROM Users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>إدارة المستخدمين</h1>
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
            <!-- جدول المستخدمين -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">قائمة موظفي المكتب</h3>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>الاسم الكامل</th>
                                <th>اسم المستخدم</th>
                                <th>الدور</th>
                                <th>البريد الإلكتروني</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                                <td><code><?php echo htmlspecialchars($u['username']); ?></code></td>
                                <td>
                                    <span style="padding: 0.2rem 0.6rem; border-radius: 99px; font-size: 0.75rem; font-weight: 700; background: #f1f5f9; color: #475569;">
                                        <?php echo htmlspecialchars($u['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($u['email'] ?? ''); ?></td>
                                <td>
                                    <a href="users.php?edit=<?php echo $u['id']; ?>" style="color: var(--secondary-color); margin-left: 10px;">
                                        <i class="fas fa-user-edit"></i>
                                    </a>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <a href="users.php?delete=<?php echo $u['id']; ?>" style="color: var(--danger);" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                        <i class="fas fa-user-times"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- نموذج إضافة/تعديل -->
            <div class="form-card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">
                    <?php echo $editUser ? 'تعديل بيانات المستخدم' : 'إضافة مستخدم جديد'; ?>
                </h3>
                <form action="users.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <?php if ($editUser): ?>
                        <input type="hidden" name="id" value="<?php echo $editUser['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>الاسم الكامل *</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($editUser['full_name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>اسم المستخدم *</label>
                        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($editUser['username'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>الدور *</label>
                        <select name="role" class="form-control" required>
                            <option value="محامٍ" <?php echo (isset($editUser['role']) && $editUser['role'] == 'محامٍ') ? 'selected' : ''; ?>>محامٍ</option>
                            <option value="مساعد قانوني" <?php echo (isset($editUser['role']) && $editUser['role'] == 'مساعد قانوني') ? 'selected' : ''; ?>>مساعد قانوني</option>
                            <option value="إداري" <?php echo (isset($editUser['role']) && $editUser['role'] == 'إداري') ? 'selected' : ''; ?>>إداري</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($editUser['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>
                            كلمة المرور 
                            <?php if ($editUser): ?>
                                <small style="color: var(--text-muted); font-weight: normal;">(اتركها فارغة إذا لم ترد التغيير)</small>
                            <?php else: ?>
                                *
                            <?php endif; ?>
                        </label>
                        <input type="password" name="password" class="form-control" <?php echo $editUser ? '' : 'required'; ?>>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <?php echo $editUser ? 'تحديث المستخدم' : 'إضافة المستخدم'; ?>
                    </button>
                    <?php if ($editUser): ?>
                        <a href="users.php" class="btn" style="display: block; text-align: center; margin-top: 0.5rem; background: #e2e8f0;">إلغاء</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
