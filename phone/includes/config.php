<?php
/**
 * إعدادات الاتصال بقاعدة البيانات
 */

// تفاصيل الاتصال
$host = 'localhost';
$db   = 'u103929996_law_firm';
$user = 'root'; // الافتراضي في XAMPP
$pass = '';     // الافتراضي في XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // في بيئة التطوير نظهر الخطأ، في الإنتاج يجب إخفاؤه
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// بدء الجلسة في جميع الصفحات التي تستخدم هذا الملف
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * حماية ضد هجمات CSRF
 */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_token() {
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return !empty($token) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
