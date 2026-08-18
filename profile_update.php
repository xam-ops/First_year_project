<?php
// profile_update.php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/includes/db.php';

$uid = $_SESSION['user_id'];
$first = trim($_POST['first_name'] ?? '');
$last = trim($_POST['last_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$zip = trim($_POST['zip_code'] ?? '');
$password = $_POST['password'] ?? '';

if (!$first || !$last) {
    header('Location: profile.php?error=missing');
    exit;
}

if ($password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, address=?, zip_code=?, password_hash=? WHERE id=?");
    $stmt->execute([$first, $last, $phone, $address, $zip, $hash, $uid]);
} else {
    $stmt = $pdo->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, address=?, zip_code=? WHERE id=?");
    $stmt->execute([$first, $last, $phone, $address, $zip, $uid]);
}

header('Location: profile.php?success=1');
exit;
