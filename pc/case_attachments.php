<?php
require_once 'includes/auth.php';
requireLogin();

$case_id = $_GET['case_id'] ?? null;
if (!$case_id || !is_numeric($case_id)) {
    header('Location: cases.php');
    exit();
}

// جلب بيانات القضية للتأكد من وجودها
$stmt = $pdo->prepare("SELECT * FROM Cases WHERE id = ?");
$stmt->execute([$case_id]);
$case = $stmt->fetch();

if (!$case) {
    header('Location: cases.php');
    exit();
}

$pageTitle = 'مرفقات القضية: ' . $case['case_number'];
$message = '';
$error = '';

// معالجة رفع الملف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['attachment'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("خطأ في التحقق من صحة الطلب (CSRF Token Invalid)");
    }

    $description = trim($_POST['description']);
    $file = $_FILES['attachment'];

    // فحص الأخطاء
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "حدث خطأ أثناء رفع الملف.";
    } else {
        $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        // التحقق من النوع الحقيقي للملف باستخدام finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($realMime, $allowedMimes)) {
            $error = "نوع الملف غير مدعوم أو أن محتوى الملف لا يطابق امتداده. يرجى رفع ملفات PDF أو صور فقط.";
        } elseif ($file['size'] > $maxSize) {
            $error = "حجم الملف كبير جداً. الحد الأقصى هو 5MB.";
        } else {
            // تجهيز اسم الملف
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $uploadDir = 'uploads/';
            
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $targetPath = $uploadDir . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                // حفظ البيانات في قاعدة البيانات
                $stmt = $pdo->prepare("INSERT INTO Attachments (case_id, uploaded_by, file_name, file_path, file_type, description) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$case_id, $_SESSION['user_id'], $file['name'], $newFileName, $file['type'], $description]);
                
                logActivity('ADD', 'Attachments', $pdo->lastInsertId(), "إضافة مرفق للقضية: " . $case['case_number']);
                $message = "تم رفع الملف بنجاح.";
            } else {
                $error = "فشل نقل الملف إلى مجلد التخزين.";
            }
        }
    }
}

// معالجة حذف الملف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $stmt = $pdo->prepare("SELECT * FROM Attachments WHERE id = ? AND case_id = ?");
    $stmt->execute([$_GET['delete'], $case_id]);
    $attachment = $stmt->fetch();

    if ($attachment) {
        $filePath = 'uploads/' . $attachment['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        $stmt = $pdo->prepare("DELETE FROM Attachments WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        
        logActivity('DELETE', 'Attachments', $_GET['delete'], "حذف مرفق من القضية: " . $case['case_number']);
        $message = "تم حذف المرفق بنجاح.";
    }
}

// جلب قائمة المرفقات
$stmt = $pdo->prepare("SELECT a.*, u.full_name as uploader_name 
                      FROM Attachments a 
                      LEFT JOIN Users u ON a.uploaded_by = u.id 
                      WHERE a.case_id = ? 
                      ORDER BY a.created_at DESC");
$stmt->execute([$case_id]);
$attachments = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>إدارة وثائق القضية: <?php echo htmlspecialchars($case['case_number']); ?></h1>
            <p style="font-size: 0.9rem; color: var(--text-muted);"><?php echo htmlspecialchars($case['title']); ?></p>
        </div>
        <div class="user-profile">
            <a href="cases.php" class="btn" style="background: #e2e8f0; margin-left:1rem;">العودة للقضايا</a>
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
            <!-- قائمة الملفات المرفوعة -->
            <div class="data-table-container">
                <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="font-weight: 700;">المستندات المؤرشفة</h3>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>اسم الملف</th>
                                <th>الوصف</th>
                                <th>بواسطة</th>
                                <th>التاريخ</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attachments as $a): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <?php if (strpos($a['file_type'], 'pdf') !== false): ?>
                                            <i class="fas fa-file-pdf" style="color: #ef4444; font-size: 1.2rem;"></i>
                                        <?php else: ?>
                                            <i class="fas fa-file-image" style="color: #3b82f6; font-size: 1.2rem;"></i>
                                        <?php endif; ?>
                                        <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <strong><?php echo htmlspecialchars($a['file_name']); ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($a['description'] ?: '---'); ?></td>
                                <td><small><?php echo htmlspecialchars($a['uploader_name']); ?></small></td>
                                <td><small><?php echo date('Y-m-d', strtotime($a['created_at'])); ?></small></td>
                                <td>
                                    <a href="uploads/<?php echo $a['file_path']; ?>" target="_blank" style="color: var(--secondary-color); margin-left: 10px;" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="uploads/<?php echo $a['file_path']; ?>" download="<?php echo htmlspecialchars($a['file_name']); ?>" style="color: #166534; margin-left: 10px;" title="تحميل">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <a href="case_attachments.php?case_id=<?php echo $case_id; ?>&delete=<?php echo $a['id']; ?>" 
                                       style="color: var(--danger);" 
                                       onclick="return confirm('هل أنت متأكد من حذف هذا المستند نهائياً؟')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; if (empty($attachments)) echo '<tr><td colspan="5" style="text-align:center; padding: 2rem;">لا توجد مرفقات لهذه القضية</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- نموذج الرفع -->
            <div class="form-card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">رفع مستند جديد</h3>
                <form action="case_attachments.php?case_id=<?php echo $case_id; ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    
                    <div class="form-group">
                        <label>اختر الملف (PDF أو صورة) *</label>
                        <input type="file" name="attachment" class="form-control" required style="padding: 0.5rem;">
                        <small class="text-muted">الحد الأقصى 5MB</small>
                    </div>

                    <div class="form-group">
                        <label>وصف مختصر للمستند</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="مثال: منطوق الحكم الابتدائي، مذكرات الدفاع..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-upload"></i> رفع ومزامنة
                    </button>
                    
                    <div style="margin-top: 1.5rem; background: #fef3c7; border-radius: 8px; padding: 0.75rem; font-size: 0.85rem; color: #92400e;">
                        <i class="fas fa-info-circle"></i> يتم تشفير أسماء الملفات على السيرفر لضمان الأمان والخصوصية.
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
