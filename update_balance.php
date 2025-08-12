<?php
require 'db.php';
session_start();
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php?page=home'); exit;
}
$id = intval($_POST['id']);
$balance = floatval($_POST['balance']);

$stmt = $pdo->prepare('UPDATE users SET balance = ? WHERE id = ? AND role = "user"');
$stmt->execute([$balance, $id]);

header('Location: admin.php?page=home');
exit;
