<?php
require 'config.php';

$email = 'admin@gmail.com'; // change to your admin email
$newPlainPassword = 'Admin@123';     // new password you will use

$hash = password_hash($newPlainPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
if ($stmt->execute([$hash, $email])) {
    echo "Admin password reset. Use email: $email and password: $newPlainPassword";
} else {
    echo "Error updating admin.";
}
