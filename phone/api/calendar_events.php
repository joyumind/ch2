<?php
require_once '../includes/auth.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$events = [];

try {
    $isClient = isClientLoggedIn();
    $clientId = $_SESSION['client_id'] ?? null;

    // 1. جلب الجلسات
    $sessionQuery = "SELECT s.id, s.session_date, s.session_time, s.location, c.case_number, c.title 
                     FROM Sessions s 
                     JOIN Cases c ON s.case_id = c.id";
    if ($isClient) {
        $sessionQuery .= " WHERE c.client_id = ?";
    }
    
    $stmt = $pdo->prepare($sessionQuery);
    $stmt->execute($isClient ? [$clientId] : []);
    
    while ($row = $stmt->fetch()) {
        $startTime = $row['session_time'] ? ' ' . $row['session_time'] : ' 00:00:00';
        $events[] = [
            'id' => 'session_' . $row['id'],
            'title' => ($isClient ? 'موعد جلسة: ' : 'جلسة: ') . $row['case_number'],
            'start' => $row['session_date'] . $startTime,
            'url' => $isClient ? 'client_case_view.php?id=' . $row['id'] : 'sessions.php?edit=' . $row['id'], // توجيه العميل لصفحة العرض الخاصة به
            'backgroundColor' => '#10b981',
            'borderColor' => '#059669',
            'extendedProps' => [
                'type' => 'جلسة محكمة',
                'case_number' => $row['case_number'],
                'case_title' => $row['title'],
                'location' => $row['location'],
                'time' => $row['session_time'] ?: 'غير محدد',
                'description' => $row['title']
            ]
        ];
    }

    // 2. جلب المهام (للموظفين فقط)
    // لا يسمح للعملاء برؤية المهام الإدارية الداخلية
    if (!$isClient) {
        $stmt = $pdo->query("SELECT t.id, t.description, t.due_date, t.priority, t.status, c.case_number 
                             FROM Tasks t 
                             JOIN Cases c ON t.case_id = c.id 
                             WHERE t.due_date IS NOT NULL AND t.status != 'مكتملة'");
        
        while ($row = $stmt->fetch()) {
            $color = '#3b82f6';
            $borderColor = '#2563eb';
            
            if ($row['priority'] == 'عالية') {
                $color = '#ef4444';
                $borderColor = '#dc2626';
            } elseif ($row['priority'] == 'متوسطة') {
                $color = '#f59e0b';
                $borderColor = '#d97706';
            }

            $events[] = [
                'id' => 'task_' . $row['id'],
                'title' => 'مهمة: ' . $row['case_number'],
                'start' => $row['due_date'],
                'url' => 'tasks.php?edit=' . $row['id'],
                'backgroundColor' => $color,
                'borderColor' => $borderColor,
                'extendedProps' => [
                    'type' => 'مهمة عمل',
                    'case_number' => $row['case_number'],
                    'priority' => $row['priority'],
                    'status' => $row['status'],
                    'description' => $row['description'],
                    'time' => 'طوال اليوم'
                ]
            ];
        }
    }

    echo json_encode($events);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
