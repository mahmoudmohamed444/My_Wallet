<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php'); exit;
}
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: login.php?err=1'); exit;
}
if (!ctype_digit($username)) {
    header('Location: login.php?err=1'); exit;
}

// Find user
$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: login.php?err=1'); exit;
}

// NOTE: passwords are stored plaintext per spec.
// If you switch to hashed passwords, replace this comparison with password_verify().
if ($password !== $user['password']) {
    header('Location: login.php?err=1'); exit;
}

// success
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['role'] = $user['role'];

if ($user['role'] === 'admin') {
    header('Location: admin.php');
} else {
    header('Location: user.php');
}
exit;