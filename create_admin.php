<?php
require 'config.php';

$name = "Admin";
$email = "admin@gmail.com";
$password = "Admin@123"; // password to login

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, email_verified) VALUES (?, ?, ?, 'admin', 1)");

if ($stmt->execute([$name, $email, $hash])) {
    echo "Admin created successfully<br>";
    echo "Email: $email<br>Password: $password";
} else {
    echo "Error creating admin";
}
