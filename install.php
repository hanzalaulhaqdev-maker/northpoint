<?php
// Run once in the browser to create the admin account, then DELETE this file.
require_once __DIR__ . '/config/db.php';

$username = 'admin';
$password = 'ChangeMe!2026'; // change immediately after first login

$stmt = db()->prepare('SELECT COUNT(*) FROM admin_users WHERE username = ?');
$stmt->execute([$username]);
if ($stmt->fetchColumn() > 0) {
    exit('Admin already exists. Delete this file.');
}
$hash = password_hash($password, PASSWORD_DEFAULT);
db()->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)')
    ->execute([$username, $hash]);

echo '<p>Admin created. Username <b>admin</b>. Now <b>delete install.php</b> and log in at <a href="admin/login.php">admin/login.php</a>.</p>';
