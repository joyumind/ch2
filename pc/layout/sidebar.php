<?php
$current_page = basename($_SERVER['PHP_SELF']);
$user = getCurrentUser();
?>
<aside class="sidebar h-screen sticky top-0 overflow-y-auto">
    <div class="sidebar-header bg-navy text-white py-8 px-6 flex-shrink-0">
        <div class="flex items-center gap-3 justify-center">
            <div class="w-8 h-8 border-2 border-gold flex items-center justify-center text-gold font-bold text-lg">ل</div>
            <div class="font-bold text-xl tracking-tight">
                شريفة <span class="text-gold font-bold">العمري</span>
            </div>
        </div>
        <p class="text-[10px] uppercase tracking-[0.2em] text-white/50 mt-2">نظام إدارة المكتب</p>
    </div>
    <nav class="nav-menu">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="calendar.php" class="nav-link <?php echo $current_page == 'calendar.php' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>التقويم التفاعلي</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="clients.php" class="nav-link <?php echo $current_page == 'clients.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>العملاء</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="cases.php" class="nav-link <?php echo $current_page == 'cases.php' ? 'active' : ''; ?>">
                    <i class="fas fa-briefcase"></i>
                    <span>القضايا</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="sessions.php" class="nav-link <?php echo $current_page == 'sessions.php' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>الجلسات</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="transactions.php" class="nav-link <?php echo $current_page == 'transactions.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>المعاملات المالية</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="financial_reports.php" class="nav-link <?php echo $current_page == 'financial_reports.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span>التقارير المالية</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="tasks.php" class="nav-link <?php echo $current_page == 'tasks.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tasks"></i>
                    <span>إدارة المهام</span>
                </a>
            </li>
            <?php if ($user && $user['role'] == 'إداري'): ?>
            <li class="nav-item">
                <a href="users.php" class="nav-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-shield"></i>
                    <span>المستخدمين</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="logs.php" class="nav-link <?php echo $current_page == 'logs.php' ? 'active' : ''; ?>">
                    <i class="fas fa-history"></i>
                    <span>سجل النشاطات</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="sidebar-footer flex-shrink-0" style="padding: 1rem; border-top: 1px solid var(--border-color);">
        <a href="logout.php" class="nav-link" style="color: var(--danger);">
            <i class="fas fa-sign-out-alt"></i>
            <span>تسجيل الخروج</span>
        </a>
    </div>
</aside>
