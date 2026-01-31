<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: manage_categories.php'); exit; }

$cultureKey = isset($_POST['culture_key']) ? preg_replace('/[^a-z0-9_]/', '', $_POST['culture_key']) : '';
$cultureName = trim($_POST['culture_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$themeColor = isset($_POST['theme_color']) ? preg_replace('/[^#a-fA-F0-9]/', '', $_POST['theme_color']) : '#8E2E3E';
$priority = (int)($_POST['priority'] ?? 2);
$status = isset($_POST['status']) && $_POST['status'] === 'inactive' ? 'inactive' : 'active';

if (!$cultureName) { header('Location: manage_categories.php?status=error'); exit; }

$cultureKey = $cultureKey ?: strtolower(preg_replace('/[^a-z0-9]+/', '_', $cultureName));
$cultureKey = trim($cultureKey, '_') ?: 'category';
$name = mysqli_real_escape_string($conn, $cultureName);
$desc = mysqli_real_escape_string($conn, $description);
$theme = mysqli_real_escape_string($conn, $themeColor);
$id = mysqli_real_escape_string($conn, $cultureKey);

$existing = mysqli_query($conn, "SELECT id FROM categories WHERE id = '$id' LIMIT 1");
$isNew = !($existing && mysqli_num_rows($existing));

if ($isNew) {
    $sql = "INSERT INTO categories (id, name, description, theme_color, priority, status) VALUES ('$id', '$name', '$desc', '$theme', $priority, '$status')";
} else {
    $sql = "UPDATE categories SET name = '$name', description = '$desc', theme_color = '$theme', priority = $priority, status = '$status' WHERE id = '$id'";
}

if (mysqli_query($conn, $sql)) {
    header('Location: manage_categories.php?status=saved');
} else {
    header('Location: manage_categories.php?status=error');
}
exit;
