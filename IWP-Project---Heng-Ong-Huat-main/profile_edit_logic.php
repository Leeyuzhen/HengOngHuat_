<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') {
    header('Location: ' . base_url('login.php')); exit;
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

$user_id = (int)($_SESSION['user_id'] ?? 0);
if (!$user_id) {
    header('Location: ' . base_url('profile_edit.php?err=1')); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('profile_edit.php')); exit;
}

$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirmation = $_POST['password_confirmation'] ?? '';

$err = '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = 'Valid email required.';
} elseif ($password !== '' && strlen($password) < 8) {
    $err = 'Password must be at least 8 characters.';
} elseif ($password !== '' && $password !== $password_confirmation) {
    $err = 'Passwords do not match.';
}

if ($err) {
    header('Location: ' . base_url('profile_edit.php?err=' . urlencode($err))); exit;
}

$email = mysqli_real_escape_string($conn, $email);
$phone = mysqli_real_escape_string($conn, $phone);

$dup = mysqli_query($conn, "SELECT id FROM login WHERE email = '$email' AND id != $user_id LIMIT 1");
if ($dup && mysqli_num_rows($dup) > 0) {
    header('Location: ' . base_url('profile_edit.php?err=Email+already+in+use')); exit;
}

if ($password !== '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE login SET email = '$email', phone = '$phone', password = '$hash' WHERE id = $user_id";
} else {
    $sql = "UPDATE login SET email = '$email', phone = '$phone' WHERE id = $user_id";
}

if (mysqli_query($conn, $sql)) {
    header('Location: ' . base_url('profile_edit.php?saved=1')); exit;
}

header('Location: ' . base_url('profile_edit.php?err=1')); exit;
