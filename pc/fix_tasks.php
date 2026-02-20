<?php
require_once 'includes/config.php';

echo "<body dir='rtl' style='font-family: sans-serif; padding: 20px;'>";
echo "<h1>تحديث قاعدة البيانات - إضافة جدول المهام</h1>";

try {
    // التحقق من وجود الجداول الاعتمادية أولاً
    $stmt = $pdo->query("SHOW TABLES LIKE 'Cases'");
    if ($stmt->rowCount() == 0) {
        throw new Exception("جدول القضايا (Cases) غير موجود. يرجى التأكد من استيراد ملف SQL الأصلي أولاً.");
    }

    $sql = "CREATE TABLE IF NOT EXISTS Tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        case_id INT NOT NULL,
        assigned_to INT,
        description TEXT NOT NULL,
        due_date DATE,
        priority ENUM('منخفضة', 'متوسطة', 'عالية') DEFAULT 'متوسطة',
        status ENUM('قيد الانتظار', 'قيد التنفيذ', 'مكتملة', 'ملغاة') DEFAULT 'قيد الانتظار',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (case_id) REFERENCES Cases(id) ON DELETE CASCADE,
        FOREIGN KEY (assigned_to) REFERENCES Users(id) ON DELETE SET NULL
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;";

    $pdo->exec($sql);
    echo "<p style='color:green;'><b>تم إنشاء جدول المهام (Tasks) بنجاح!</b></p>";
    echo "<p>يمكنك الآن استخدام صفحة <a href='tasks.php'>إدارة المهام</a>.</p>";
    echo "<p style='color:orange;'>يرجى حذف هذا الملف بعد التأكد من عمل الصفحة بنجاح.</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'>خطأ: " . $e->getMessage() . "</p>";
}
echo "</body>";
?>
