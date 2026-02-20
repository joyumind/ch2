<?php
require_once 'includes/auth.php';
requireClientLogin();

$client_id = $_SESSION['client_id'];
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header('Location: client_dashboard.php');
    exit();
}

// جلب تفاصيل القضية مع التحقق من ملكيتها للعميل
$stmt = $pdo->prepare("SELECT * FROM Cases WHERE id = ? AND client_id = ?");
$stmt->execute([$id, $client_id]);
$case = $stmt->fetch();

if (!$case) {
    header('Location: client_dashboard.php?error=unauthorized');
    exit();
}

$pageTitle = 'تفاصيل القضية: ' . $case['case_number'];

// جلب الجلسات المتعلقة
$stmt = $pdo->prepare("SELECT * FROM Sessions WHERE case_id = ? ORDER BY session_date DESC");
$stmt->execute([$id]);
$sessions = $stmt->fetchAll();

// جلب المرفقات المتعلقة
$stmt = $pdo->prepare("SELECT * FROM Attachments WHERE case_id = ? ORDER BY created_at DESC");
$stmt->execute([$id]);
$attachments = $stmt->fetchAll();

include 'layout/header.php';
include 'layout/client_sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>قضية رقم: <?php echo htmlspecialchars($case['case_number']); ?></h1>
            <span style="background: #dbeafe; color: #1e40af; padding: 0.2rem 0.75rem; border-radius: 99px; font-size: 0.8rem; font-weight: 700;">
                <?php echo htmlspecialchars($case['status']); ?>
            </span>
        </div>
        <div class="user-profile">
            <a href="client_dashboard.php" class="btn" style="background: #e2e8f0; margin-left: 1rem; text-decoration: none;">رجوع</a>
        </div>
    </header>

    <div class="content-wrapper">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: start;">
            
            <div class="data-table-container">
                <!-- تفاصيل القضية -->
                <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color);">
                    <h3 style="margin-bottom: 1rem; font-weight: 700;">معلومات الملف</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <small class="text-muted">عنوان القضية:</small>
                            <p><strong><?php echo htmlspecialchars($case['title']); ?></strong></p>
                        </div>
                        <div>
                            <small class="text-muted">تاريخ التسجيل:</small>
                            <p><?php echo htmlspecialchars($case['filing_date']); ?></p>
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <small class="text-muted">وصف القضية:</small>
                        <p style="color: #475569;"><?php echo nl2br(htmlspecialchars($case['description'])); ?></p>
                    </div>
                </div>

                <!-- الجلسات -->
                <div style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 1rem; font-weight: 700;">سجل الجلسات</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>المكان</th>
                                <th>الحالة</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessions as $s): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($s['session_date']); ?></td>
                                <td><?php echo htmlspecialchars($s['location']); ?></td>
                                <td><?php echo htmlspecialchars($s['status']); ?></td>
                                <td><small><?php echo htmlspecialchars($s['notes']); ?></small></td>
                            </tr>
                            <?php endforeach; if (empty($sessions)) echo '<tr><td colspan="4" style="text-align:center; padding: 1rem;">لا توجد جلسات مسجلة</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="data-table-container">
                <div style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 1rem; font-weight: 700;">المستندات والمرفقات</h3>
                    <ul style="list-style: none; padding: 0;">
                        <?php foreach ($attachments as $a): ?>
                        <li style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 0.5rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas <?php echo (strpos($a['file_type'], 'pdf') !== false) ? 'fa-file-pdf' : 'fa-file-image'; ?>" style="color: #6366f1;"></i>
                                <span style="font-size: 0.85rem; max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <?php echo htmlspecialchars($a['file_name']); ?>
                                </span>
                            </div>
                            <a href="uploads/<?php echo $a['file_path']; ?>" download class="btn" style="padding: 0.2rem 0.5rem; font-size: 0.75rem; text-decoration: none;">
                                <i class="fas fa-download"></i>
                            </a>
                        </li>
                        <?php endforeach; if (empty($attachments)) echo '<p class="text-muted" style="text-align:center;">لا توجد ملفات مشتركة</p>'; ?>
                    </ul>
                    <div style="margin-top: 1.5rem; background: #f0f9ff; padding: 1rem; border-radius: 8px; font-size: 0.8rem; color: #0369a1;">
                        <i class="fas fa-info-circle"></i> يمكنك تحميل الوثائق أعلاه لعرضها على جهازك.
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
