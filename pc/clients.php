<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'إدارة العملاء';
$message = '';
$error = '';

// معالجة الحذف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        logActivity('DELETE', 'Clients', $_GET['delete'], 'حذف عميل');
        $stmt = $pdo->prepare("DELETE FROM Clients WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = "تم حذف العميل بنجاح";
    } catch (PDOException $e) {
        $error = "لا يمكن حذف العميل لوجود قضايا مرتبطة به.";
    }
}

// معالجة الإضافة والتعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }
    $id = $_POST['id'] ?? null;
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $cin = trim($_POST['cin']);
    $ice = trim($_POST['ice']);
    $password = $_POST['password'] ?? '';

    if (!empty($full_name)) {
        if ($id) {
            // تعديل
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE Clients SET full_name=?, email=?, phone=?, address=?, cin=?, ice=?, password_hash=? WHERE id=?");
                $stmt->execute([$full_name, $email, $phone, $address, $cin, $ice, $hashed_password, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE Clients SET full_name=?, email=?, phone=?, address=?, cin=?, ice=? WHERE id=?");
                $stmt->execute([$full_name, $email, $phone, $address, $cin, $ice, $id]);
            }
            logActivity('EDIT', 'Clients', $id, "تعديل بيانات العميل: $full_name");
            $message = "تم تحديث بيانات العميل بنجاح";
        } else {
            // إضافة
            try {
                $hashed_password = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;
                $stmt = $pdo->prepare("INSERT INTO Clients (full_name, email, phone, address, cin, ice, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$full_name, $email, $phone, $address, $cin, $ice, $hashed_password]);
                logActivity('ADD', 'Clients', $pdo->lastInsertId(), "إضافة عميل جديد: $full_name");
                $message = "تم إضافة العميل بنجاح";
            } catch (PDOException $e) {
                $error = "حدث خطأ: قد يكون البريد الإلكتروني أو رقم البطاقة مسجلاً مسبقاً.";
            }
        }
    } else {
        $error = "يرجى إدخال اسم العميل";
    }
}

// جلب بيانات عميل للتعديل
$editClient = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM Clients WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editClient = $stmt->fetch();
}

// جلب جميع العملاء
$stmt = $pdo->query("SELECT * FROM Clients ORDER BY created_at DESC");
$clients = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>إدارة العملاء</h1>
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

        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem; align-items: start;">
            <!-- جدول العملاء -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">قائمة العملاء</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>الاسم الكامل</th>
                            <th>الهاتف</th>
                            <th>الرقم الوطني (CIN)</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($client['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($client['phone']); ?></td>
                            <td><?php echo htmlspecialchars($client['cin']); ?></td>
                            <td>
                                <a href="clients.php?edit=<?php echo $client['id']; ?>" style="color: var(--secondary-color); margin-left: 10px;" title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="clients.php?delete=<?php echo $client['id']; ?>" style="color: var(--danger);" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذا العميل؟')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; if (empty($clients)) echo '<tr><td colspan="4" style="text-align:center; padding: 2rem;">لا يوجد عملاء مسجلين</td></tr>'; ?>
                    </tbody>
                </table>
            </div>

            <!-- نموذج إضافة/تعديل -->
            <div class="form-card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">
                    <?php echo $editClient ? 'تعديل بيانات عميل' : 'إضافة عميل جديد'; ?>
                </h3>
                <form action="clients.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <?php if ($editClient): ?>
                        <input type="hidden" name="id" value="<?php echo $editClient['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>الاسم الكامل</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($editClient['full_name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($editClient['email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>الهاتف</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($editClient['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>الرقم الوطني (CIN)</label>
                        <input type="text" name="cin" class="form-control" value="<?php echo htmlspecialchars($editClient['cin'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>التعريف الضريبي (ICE)</label>
                        <input type="text" name="ice" class="form-control" value="<?php echo htmlspecialchars($editClient['ice'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>العنوان</label>
                        <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($editClient['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>كـلمة المـرور للبوابة</label>
                        <input type="password" name="password" class="form-control" placeholder="<?php echo $editClient ? 'اتركها فارغة لعدم التغيير' : 'اختياري لتمكين الدخول'; ?>">
                        <small class="text-muted">العميل سيستخدم بريده الإلكتروني وكلمة المرور هذه للدخول.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <?php echo $editClient ? 'تحديث البيانات' : 'حفظ العميل'; ?>
                    </button>
                    <?php if ($editClient): ?>
                        <a href="clients.php" class="btn" style="display: block; text-align: center; margin-top: 0.5rem; background: #e2e8f0;">إلغاء</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
