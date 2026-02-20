<?php
require_once 'includes/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("معرف المعاملة غير صالح.");
}

// جلب تفاصيل المعاملة مع بيانات العميل والقضية
$stmt = $pdo->prepare("SELECT t.*, c.case_number, c.title as case_title, cl.full_name as client_name, cl.address as client_address, cl.phone as client_phone 
                       FROM Transactions t 
                       LEFT JOIN Cases c ON t.case_id = c.id 
                       LEFT JOIN Clients cl ON t.client_id = cl.id 
                       WHERE t.id = ?");
$stmt->execute([$id]);
$invoice = $stmt->fetch();

if (!$invoice) {
    die("المعاملة غير موجودة.");
}

$pageTitle = 'فاتورة رقم #' . $invoice['id'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1e293b;
            --secondary-color: #2563eb;
        }
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding: 40px;
            color: var(--primary-color);
            background: #fff;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        .invoice-info {
            text-align: left;
        }
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        .section-title {
            font-weight: 700;
            border-bottom: 1px solid #eee;
            margin-bottom: 10px;
            padding-bottom: 5px;
            color: var(--secondary-color);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table th {
            background: #f8fafc;
            padding: 12px;
            text-align: right;
            border-bottom: 2px solid #eee;
        }
        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .total-box {
            text-align: left;
            margin-top: 20px;
        }
        .total-row {
            font-size: 1.2rem;
            font-weight: 700;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .btn-print {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
        }
        @media print {
            .btn-print { display: none; }
            body { padding: 0; }
            .invoice-box { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>
    <button class="btn-print" onclick="window.print()">
        <i class="fas fa-print"></i> طباعة الفاتورة (PDF)
    </button>

    <div class="invoice-box">
        <div class="header">
            <div class="logo">
                <div style="font-size: 0.8rem; font-weight: 400; color: #64748b;">مكتب المحاماة والخدمات القانونية</div>
                الأستاذ: <?php echo htmlspecialchars($_SESSION['full_name']); ?>
            </div>
            <div class="invoice-info">
                <h2 style="margin: 0; color: var(--secondary-color);">فاتورة ضريبية</h2>
                <div>رقم: #<?php echo str_pad($invoice['id'], 5, '0', STR_PAD_LEFT); ?></div>
                <div>التاريخ: <?php echo $invoice['transaction_date']; ?></div>
            </div>
        </div>

        <div class="details-grid">
            <div class="client-info">
                <div class="section-title">موجه إلى:</div>
                <strong><?php echo htmlspecialchars($invoice['client_name'] ?? 'عميل عام'); ?></strong><br>
                <?php if ($invoice['client_address']): ?>
                    <small><?php echo htmlspecialchars($invoice['client_address']); ?></small><br>
                <?php endif; ?>
                <?php if ($invoice['client_phone']): ?>
                    الهاتف: <?php echo htmlspecialchars($invoice['client_phone']); ?>
                <?php endif; ?>
            </div>
            <div class="case-info">
                <div class="section-title">تفاصيل الملف:</div>
                <?php if ($invoice['case_number']): ?>
                    رقم الملف: <?php echo htmlspecialchars($invoice['case_number']); ?><br>
                    موضوع القضية: <?php echo htmlspecialchars($invoice['case_title']); ?>
                <?php else: ?>
                    خدمات قانونية عامة
                <?php endif; ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>الوصف</th>
                    <th>النوع</th>
                    <th style="text-align: left;">المبلغ</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo htmlspecialchars($invoice['description'] ?: 'تقديم خدمات استشارية / قانونية'); ?></td>
                    <td><?php echo $invoice['transaction_type']; ?></td>
                    <td style="text-align: left; font-weight: 700;"><?php echo number_format($invoice['amount'], 2); ?> د.م.</td>
                </tr>
            </tbody>
        </table>

        <div class="total-box">
            <div style="margin-bottom: 5px;">المجموع الفرعي: <?php echo number_format($invoice['amount'], 2); ?> د.م.</div>
            <div style="margin-bottom: 5px;">الضريبة (0%): 0.00 د.م.</div>
            <div class="total-row">الإجمالي الكلي: <?php echo number_format($invoice['amount'], 2); ?> درهم مغربي</div>
        </div>

        <div style="margin-top: 40px; padding: 15px; background: #f8fafc; border-right: 4px solid var(--secondary-color);">
            <strong>ملاحظات:</strong><br>
            <small>تعتبر هذه الفاتورة سنداً رسمياً بالأتعاب والخدمات القانونية المقدمة.</small>
        </div>

        <div class="footer">
            العنوان: مكتب المحاماة، شارع المملكة، الدار البيضاء | الهاتف: 0522XXXXXX | البريد: office@lawfirm.ma
            <br>
            شكراً لثقتكم بخدماتنا القانونية
        </div>
    </div>
</body>
</html>
