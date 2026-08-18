<?php
// authenticate.php
session_start();
require_once __DIR__ . '/includes/db.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header('Location: login.php?error=missing');
    exit;
}

$stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    header('Location: login.php?error=invalid');
    exit;
}

// set session and redirect
$_SESSION['user_id'] = $user['id'];
header('Location: profile.php');
exit;
