<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'التقارير المالية والتحليل';

// 1. جلب ملخص الـ 30 يوماً الماضية
$last30Days = date('Y-m-d', strtotime('-30 days'));

// إجمالي المقبوضات (دفعة + فاتورة)
$stmt = $pdo->prepare("SELECT SUM(amount) FROM Transactions WHERE (transaction_type = 'دفعة' OR transaction_type = 'فاتورة') AND transaction_date >= ?");
$stmt->execute([$last30Days]);
$totalIncome = $stmt->fetchColumn() ?: 0;

// إجمالي المصاريف
$stmt = $pdo->prepare("SELECT SUM(amount) FROM Transactions WHERE transaction_type = 'مصروف' AND transaction_date >= ?");
$stmt->execute([$last30Days]);
$totalExpenses = $stmt->fetchColumn() ?: 0;

$netProfit = $totalIncome - $totalExpenses;

// 2. بيانات الرسم البياني (آخر 6 أشهر)
$chartData = [];
for ($i = 5; $i >= 0; $i--) {
    $monthStart = date('Y-m-01', strtotime("-$i months"));
    $monthEnd = date('Y-m-t', strtotime("-$i months"));
    $monthName = date('M', strtotime("-$i months"));
    
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM Transactions WHERE (transaction_type = 'دفعة' OR transaction_type = 'فاتورة') AND transaction_date BETWEEN ? AND ?");
    $stmt->execute([$monthStart, $monthEnd]);
    $inc = $stmt->fetchColumn() ?: 0;
    
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM Transactions WHERE transaction_type = 'مصروف' AND transaction_date BETWEEN ? AND ?");
    $stmt->execute([$monthStart, $monthEnd]);
    $exp = $stmt->fetchColumn() ?: 0;
    
    $chartData[] = [
        'month' => $monthName,
        'income' => $inc,
        'expenses' => $exp
    ];
}

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>التحليل والتقارير المالية</h1>
        </div>
        <div class="user-profile">
            <span>مرحباً، <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
        </div>
    </header>

    <div class="content-wrapper">
        <!-- كروت الملخص -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>مدخول آخر 30 يوم</h3>
                    <div class="value" style="color: var(--accent-color);"><?php echo number_format($totalIncome, 2); ?> د.م.</div>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>مصاريف آخر 30 يوم</h3>
                    <div class="value" style="color: var(--danger);"><?php echo number_format($totalExpenses, 2); ?> د.م.</div>
                </div>
                <div class="stat-icon orange">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>صافي الربح</h3>
                    <div class="value" style="color: <?php echo $netProfit >= 0 ? 'var(--secondary-color)' : 'var(--danger)'; ?>;">
                        <?php echo number_format($netProfit, 2); ?> د.م.
                    </div>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>

        <!-- الرسم البياني -->
        <div class="data-table-container" style="padding: 1.5rem; margin-top: 1.5rem;">
            <h3 style="margin-bottom: 1.5rem; font-weight: 700;">مقارنة الدخل والمصاريف (آخر 6 أشهر)</h3>
            <canvas id="financeChart" style="max-height: 400px; width: 100%;"></canvas>
        </div>

        <!-- جدول تفصيلي للمصاريف الأخيرة -->
        <div class="data-table-container" style="margin-top: 1.5rem;">
            <div style="padding: 1.25rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-weight: 700;">سجل المصاريف الأخيرة</h3>
                <a href="transactions.php" class="btn" style="background: #f1f5f9; font-size: 0.85rem;">إدارة المعاملات</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>الوصف</th>
                        <th>المبلغ</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM Transactions WHERE transaction_type = 'مصروف' ORDER BY transaction_date DESC LIMIT 5");
                    $recentExpenses = $stmt->fetchAll();
                    foreach ($recentExpenses as $e):
                    ?>
                    <tr>
                        <td><?php echo $e['transaction_date']; ?></td>
                        <td><?php echo htmlspecialchars($e['description']); ?></td>
                        <td style="color: var(--danger); font-weight: 700;"><?php echo number_format($e['amount'], 2); ?> د.م.</td>
                        <td><small><?php echo $e['payment_status']; ?></small></td>
                    </tr>
                    <?php endforeach; if (empty($recentExpenses)) echo '<tr><td colspan="4" style="text-align:center; padding: 1.5rem;">لا توجد مصاريف مسجلة مؤخراً</td></tr>'; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('financeChart').getContext('2d');
    const chartData = <?php echo json_encode($chartData); ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.month),
            datasets: [
                {
                    label: 'الدخل (مقبوضات)',
                    data: chartData.map(d => d.income),
                    backgroundColor: '#10b981',
                    borderRadius: 5
                },
                {
                    label: 'المصاريف (مدفوعات)',
                    data: chartData.map(d => d.expenses),
                    backgroundColor: '#ef4444',
                    borderRadius: 5
                }
            ]
        },
        options: {
            indexAxis: 'x', // عرض أفقي
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { family: 'Cairo' } }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { font: { family: 'Cairo' } }
                }
            }
        }
    });
</script>

<?php include 'layout/footer.php'; ?>
