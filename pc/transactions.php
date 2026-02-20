<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'المعاملات المالية';
$message = '';
$error = '';

// معالجة الحذف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        logActivity('DELETE', 'Transactions', $_GET['delete'], 'حذف معاملة مالية');
        $stmt = $pdo->prepare("DELETE FROM Transactions WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = "تم حذف المعاملة بنجاح";
    } catch (PDOException $e) {
        $error = "حدث خطأ أثناء محاولة الحذف.";
    }
}

// معالجة الإضافة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }
    $case_id = $_POST['case_id'] ?: null;
    $client_id = $_POST['client_id'] ?: null;
    $amount = $_POST['amount'];
    $transaction_type = $_POST['transaction_type'];
    $transaction_date = $_POST['transaction_date'];
    $payment_status = $_POST['payment_status'];
    $description = trim($_POST['description']);

    if (!empty($amount) && !empty($transaction_date)) {
        $stmt = $pdo->prepare("INSERT INTO Transactions (case_id, client_id, amount, transaction_type, transaction_date, payment_status, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$case_id, $client_id, $amount, $transaction_type, $transaction_date, $payment_status, $description]);
        logActivity('ADD', 'Transactions', $pdo->lastInsertId(), "إضافة معاملة: $transaction_type بمبلغ $amount");
        $message = "تم تسجيل المعاملة بنجاح";
    } else {
        $error = "يرجى إدخال المبلغ والتاريخ";
    }
}

// جلب البيانات المساعدة
$cases = $pdo->query("SELECT id, case_number FROM Cases ORDER BY created_at DESC")->fetchAll();
$clients = $pdo->query("SELECT id, full_name FROM Clients ORDER BY full_name")->fetchAll();

// جلب جميع المعاملات
$stmt = $pdo->query("SELECT t.*, c.case_number, cl.full_name as client_name 
                     FROM Transactions t 
                     LEFT JOIN Cases c ON t.case_id = c.id 
                     LEFT JOIN Clients cl ON t.client_id = cl.id 
                     ORDER BY t.transaction_date DESC, t.created_at DESC");
$transactions = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>المعاملات المالية</h1>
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

        <div style="display: grid; grid-template-columns: 1fr 380px; gap: 2rem; align-items: start;">
            <!-- جدول المعاملات -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">سجل المعاملات</h3>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>النوع</th>
                                <th>العميل / القضية</th>
                                <th>المبلغ</th>
                                <th>الحالة</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($t['transaction_date']); ?></td>
                                <td>
                                    <span style="font-weight: 600;">
                                        <?php echo htmlspecialchars($t['transaction_type']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($t['client_name'] ?? '---'); ?><br>
                                    <small><?php echo $t['case_number'] ? 'قضية: ' . htmlspecialchars($t['case_number']) : ''; ?></small>
                                </td>
                                <td style="font-weight: 700; color: <?php echo $t['transaction_type'] == 'مصروف' ? 'var(--danger)' : 'var(--accent-color)'; ?>">
                                    <?php echo number_format($t['amount'], 2); ?> د.م.
                                </td>
                                <td>
                                    <span style="font-size: 0.75rem; font-weight: 700;">
                                        <?php echo htmlspecialchars($t['payment_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($t['transaction_type'] != 'مصروف'): ?>
                                        <a href="print_invoice.php?id=<?php echo $t['id']; ?>" target="_blank" style="color: var(--secondary-color); margin-left: 10px;" title="طباعة الفاتورة">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="transactions.php?delete=<?php echo $t['id']; ?>" style="color: var(--danger);" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; if (empty($transactions)) echo '<tr><td colspan="6" style="text-align:center; padding: 2rem;">لا توجد معاملات مسجلة</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- نموذج إضافة -->
            <div class="form-card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">تسجيل معاملة جديدة</h3>
                <form action="transactions.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <div class="form-group">
                        <label>نوع المعاملة *</label>
                        <select name="transaction_type" class="form-control" required>
                            <option value="دفعة">دفعة (مقبوضات)</option>
                            <option value="فاتورة">فاتورة</option>
                            <option value="مصروف">مصروف (مدفوعات)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>المبلغ *</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>التاريخ *</label>
                        <input type="date" name="transaction_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>العميل (اختياري)</label>
                        <select name="client_id" class="form-control">
                            <option value="">-- اختر العميل --</option>
                            <?php foreach ($clients as $cl): ?>
                                <option value="<?php echo $cl['id']; ?>"><?php echo $cl['full_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>القضية (اختياري)</label>
                        <select name="case_id" class="form-control">
                            <option value="">-- اختر القضية --</option>
                            <?php foreach ($cases as $ca): ?>
                                <option value="<?php echo $ca['id']; ?>"><?php echo $ca['case_number']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>حالة الدفع</label>
                        <select name="payment_status" class="form-control">
                            <option value="مكتملة">مكتملة</option>
                            <option value="معلقة">معلقة</option>
                            <option value="ملغاة">ملغاة</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>الوصف / ملاحظات</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">حفظ المعاملة</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
