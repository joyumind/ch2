/**
 * المنطق البرمجي لواجهة المستخدم
 */

document.addEventListener('DOMContentLoaded', function () {
    console.log('Law Firm Management System Loaded');

    // يمكن إضافة منطق إغلاق التنبيهات تلقائياً هنا
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });
});
