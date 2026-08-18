<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$first = trim($_POST['first_name'] ?? '');
$last = trim($_POST['last_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$address = trim($_POST['address'] ?? '');
$zip = trim($_POST['zip_code'] ?? '');

if (!$first || !$last || !$email || !$password) {
    header('Location: signup.php?error=missing');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: signup.php?error=invalid_email');
    exit;
}

// check existing email
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header('Location: signup.php?error=exists');
    exit;
}

// hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// insert
$stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, phone, email, password_hash, address, zip_code) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$first, $last, $phone, $email, $hash, $address, $zip]);

// login (store user id in session)
$userId = $pdo->lastInsertId();
$_SESSION['user_id'] = $userId;

header('Location: profile.php');
exit;
