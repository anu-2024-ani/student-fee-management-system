<?php
require_once __DIR__ . '/../config/auth.php';
require_login();
$page_title = $page_title ?? 'Dashboard';
$flash_message = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | FeeTrack</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="dashboard.php"><span class="brand-mark">₹</span><span>FeeTrack</span></a>
        <div class="side-label">MAIN MENU</div>
        <nav>
            <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">▦ <span>Dashboard</span></a>
            <a href="students.php" class="<?= basename($_SERVER['PHP_SELF']) === 'students.php' ? 'active' : '' ?>">♙ <span>Students</span></a>
            <a href="fee_types.php" class="<?= basename($_SERVER['PHP_SELF']) === 'fee_types.php' ? 'active' : '' ?>">▤ <span>Fee Structure</span></a>
            <a href="payments.php" class="<?= basename($_SERVER['PHP_SELF']) === 'payments.php' ? 'active' : '' ?>">₹ <span>Fee Payments</span></a>
            <a href="installments.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['installments.php','installment_form.php','pay_online.php']) ? 'active' : '' ?>">◷ <span>Installments</span></a>
            <a href="reports.php" class="<?= basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'active' : '' ?>">▥ <span>Reports</span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="admin-mini"><div class="avatar">A</div><div><strong><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></strong><small>Administrator</small></div></div>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button class="logout-link" type="submit">↪ <span>Logout</span></button>
            </form>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div><span class="eyebrow">STUDENT FEE MANAGEMENT</span><h1><?= e($page_title) ?></h1></div>
            <div class="topbar-right"><span class="today"><?= date('d M Y') ?></span><div class="avatar">A</div></div>
        </header>
        <section class="content">
            <?php if ($flash_message): ?>
                <div class="alert <?= e($flash_message['type']) ?>"><?= e($flash_message['message']) ?></div>
            <?php endif; ?>
