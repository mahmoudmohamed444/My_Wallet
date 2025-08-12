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

$stmt = $pdo->prepare('DELETE FROM users WHERE id = ? AND role = "user"');
$stmt->execute([$id]);

header('Location: admin.php?page=home');
exit;
