<?php
require 'db.php';
session_start();
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php?page=add'); exit;
}
$fullname = trim($_POST['fullname']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$balance = floatval($_POST['balance']);

if ($fullname === '' || $username === '' || $password === '') {
    header('Location: admin.php?page=add&err=1'); exit;
}
if (!ctype_digit($username)) {
    header('Location: admin.php?page=add&err=1'); exit;
}

// Insert user
$stmt = $pdo->prepare('INSERT INTO users (fullname, username, password, balance, role) VALUES (?, ?, ?, ?, "user")');
try {
    $stmt->execute([$fullname, $username, $password, $balance]);
    header('Location: admin.php?page=home&ok=1'); exit;
} catch (Exception $e) {
    // e.g., duplicate username
    header('Location: admin.php?page=add&err=1'); exit;
}
