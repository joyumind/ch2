<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="<?php echo $_COOKIE['theme'] ?? 'light'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'نظام إدارة المكتب القانوني'; ?> | مكتب الأستاذة شريفة العمري</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (isset($extraCss)): echo $extraCss; endif; ?>
</head>
<body>
    <div class="app-container">