<?php
/**
 * مساعدات نظام المصادقة والصلاحيات
 */

require_once 'config.php';

/**
 * التحقق مما إذا كان الموظف مسجل الدخول
 */
function isStaffLoggedIn() {
    return isset($_SESSION['user_id']) && !isset($_SESSION['is_client']);
}

/**
 * التحقق مما إذا كان العميل مسجل الدخول
 */
function isClientLoggedIn() {
    return isset($_SESSION['client_id']) && isset($_SESSION['is_client']);
}

/**
 * التحقق مما إذا كان أي مستخدم مسجل الدخول
 */
function isLoggedIn() {
    return isStaffLoggedIn() || isClientLoggedIn();
}

/**
 * إعادة التوجيه إلى صفحة تسجيل الدخول للموظفين
 */
function requireLogin() {
    if (!isStaffLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * إعادة التوجيه إلى صفحة تسجيل الدخول للعملاء
 */
function requireClientLogin() {
    if (!isClientLoggedIn()) {
        header('Location: client_login.php');
        exit();
    }
}

/**
 * التحقق من دور المستخدم (RBAC)
 * 
 * @param array $allowedRoles الأدوار المسموح لها بالدخول
 */
function checkRole($allowedRoles) {
    requireLogin();
    if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], $allowedRoles)) {
        header('Location: index.php?error=unauthorized');
        exit();
    }
}

/**
 * الحصول على بيانات المستخدم الحالي
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'full_name' => $_SESSION['full_name'],
        'role' => $_SESSION['user_role']
    ];
}

/**
 * تسجيل نشاط المستخدم في قاعدة البيانات
 * 
 * @param string $action (ADD, EDIT, DELETE, LOGIN)
 * @param string $table اسم الجدول المتأثر
 * @param int $recordId معرف السجل
 * @param string $details تفاصيل إضافية (اختياري)
 */
function logActivity($action, $table, $recordId, $details = '') {
    global $pdo;
    if (!isLoggedIn()) return;

    $userId = $_SESSION['user_id'] ?? null;
    $clientId = $_SESSION['client_id'] ?? null;
    
    // ملاحظة: جدول AuditLogs صمم أساساً للموظفين، 
    // ولكن يمكن توسيعه مستقبلاً ليشمل عمود client_id
    // حالياً، سنقوم بتسجيل دخول العميل في التفاصيل إذا لزم الأمر
    
    try {
        $stmt = $pdo->prepare("INSERT INTO AuditLogs (user_id, action, table_name, record_id, details) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $table, $recordId, $details]);
    } catch (PDOException $e) {
        // تجاهل الأخطاء لضمان استمرارية التطبيق
    }
}
?>
