<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h2>بوابة العميل</h2>
    </div>
    <nav class="nav-menu">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="client_dashboard.php" class="nav-link <?php echo $current_page == 'client_dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i>
                    <span>الرئيسية</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="logout.php" class="nav-link" style="color: var(--danger); margin-top: 2rem;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
