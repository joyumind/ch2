<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-balance-scale"></i>
            </div>
            <div class="logo-text">
                مكتب <span>العمري</span>
            </div>
        </div>
    </div>
    
    <nav class="nav-menu">
        <a href="index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>الرئيسية</span>
        </a>
        <a href="cases.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'cases.php' ? 'active' : ''; ?>">
            <i class="fas fa-briefcase"></i>
            <span>القضايا</span>
        </a>
        <a href="clients.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'clients.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>العملاء</span>
        </a>
        <a href="sessions.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'sessions.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>الجلسات</span>
        </a>
        <a href="tasks.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'tasks.php' ? 'active' : ''; ?>">
            <i class="fas fa-tasks"></i>
            <span>المهام</span>
        </a>
        <a href="finance.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'finance.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i>
            <span>المالية</span>
        </a>
        <a href="settings.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i>
            <span>الإعدادات</span>
        </a>
    </nav>
    
    <div style="padding: var(--space-md); border-top: 1px solid var(--border);">
        <a href="logout.php" class="nav-item" style="color: var(--danger);">
            <i class="fas fa-sign-out-alt"></i>
            <span>تسجيل الخروج</span>
        </a>
    </div>
</aside>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<button class="menu-toggle" id="menuToggle" onclick="toggleSidebar()" style="display: none;">
    <i class="fas fa-bars"></i>
</button>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('sidebarOverlay').classList.toggle('active');
}

// إظهار زر القائمة في الجوال
if (window.innerWidth <= 1024) {
    document.getElementById('menuToggle').style.display = 'flex';
}
</script>