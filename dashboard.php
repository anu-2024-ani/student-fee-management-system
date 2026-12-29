<?php
require_once __DIR__ . '/config/auth.php'; require_login();
$page_title = 'Dashboard';
$total_students = (int)$pdo->query('SELECT COUNT(*) FROM students WHERE status = "Active"')->fetchColumn();
$total_due = (float)$pdo->query('SELECT COALESCE(SUM(balance),0) FROM students')->fetchColumn();
$total_collected = (float)$pdo->query('SELECT COALESCE(SUM(amount),0) FROM payments')->fetchColumn();
$month_stmt = $pdo->query('SELECT COALESCE(SUM(amount),0) FROM payments WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())');
$month_collected = (float)$month_stmt->fetchColumn();
$recent = $pdo->query('SELECT p.id,p.receipt_no,p.amount,p.payment_date,p.payment_mode,s.name,s.roll_no FROM payments p JOIN students s ON s.id=p.student_id ORDER BY p.id DESC LIMIT 7')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="grid stats">
    <div class="stat"><div class="stat-top">Active Students <span class="stat-icon">♙</span></div><div class="stat-value"><?= number_format($total_students) ?></div><div class="stat-note">Currently enrolled students</div></div>
    <div class="stat"><div class="stat-top">Total Fees Collected <span class="stat-icon">₹</span></div><div class="stat-value">₹<?= number_format($total_collected,2) ?></div><div class="stat-note">All recorded payments</div></div>
    <div class="stat"><div class="stat-top">Outstanding Balance <span class="stat-icon">◷</span></div><div class="stat-value">₹<?= number_format($total_due,2) ?></div><div class="stat-note">Remaining student fee balances</div></div>
    <div class="stat"><div class="stat-top">Collected This Month <span class="stat-icon">↗</span></div><div class="stat-value">₹<?= number_format($month_collected,2) ?></div><div class="stat-note"><?= date('F Y') ?></div></div>
</div>
<div class="grid two-col">
    <div class="panel"><div class="panel-head"><h2>Recent Payments</h2><a class="btn secondary small" href="payments.php">View all</a></div>
        <div class="table-wrap"><table><thead><tr><th>RECEIPT</th><th>STUDENT</th><th>DATE</th><th>AMOUNT</th></tr></thead><tbody>
        <?php if (!$recent): ?><tr><td colspan="4" class="empty">No payments recorded yet.</td></tr><?php endif; ?>
        <?php foreach ($recent as $p): ?><tr><td><?= e($p['receipt_no']) ?></td><td><strong><?= e($p['name']) ?></strong><br><span class="muted"><?= e($p['roll_no']) ?></span></td><td><?= e(date('d M Y',strtotime($p['payment_date']))) ?></td><td><strong>₹<?= number_format($p['amount'],2) ?></strong></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div>
    <div class="panel"><div class="panel-head"><h2>Quick Actions</h2></div><p class="muted">Common tasks for the fee office.</p>
        <div class="quick-actions"><a class="btn" href="student_form.php">＋ Add Student</a><a class="btn secondary" href="payment_form.php">＋ Record Payment</a><a class="btn secondary" href="fee_type_form.php">＋ Add Fee Type</a><a class="btn secondary" href="installments.php">◷ Installments</a><a class="btn secondary" href="reports.php">▥ View Reports</a></div>
        <hr style="border:0;border-top:1px solid var(--line);margin:23px 0">
        <div class="muted" style="font-size:11px">Tip</div><p style="line-height:1.6">Add students and assign their total course fee before recording payments. The outstanding balance updates automatically after each payment.</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
