<?php
require_once __DIR__ . '/config/database.php';
$email = 'admin@feetrack.com';
$password = 'Admin@123';
$stmt = $pdo->prepare('SELECT id FROM admins WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo 'Demo admin already exists. For security, delete setup_admin.php now.';
    exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO admins (name, email, password) VALUES (?, ?, ?)');
$stmt->execute(['Administrator', $email, $hash]);
echo '<h2>Admin created successfully</h2><p>Email: <b>admin@feetrack.com</b></p><p>Password: <b>Admin@123</b></p><p><b>Important:</b> delete setup_admin.php now, then sign in at login.php and change the demo password in the admins table or create a password-management feature.</p>';
