<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';

$id = trim($_POST['id'] ?? '');
$title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
$price = (int)($_POST['price'] ?? 0);
$culture = mysqli_real_escape_string($conn, trim($_POST['culture'] ?? ''));
$venue = mysqli_real_escape_string($conn, in_array($_POST['venue'] ?? '', ['indoor','outdoor']) ? $_POST['venue'] : 'indoor');
$guestSize = mysqli_real_escape_string($conn, in_array($_POST['guestSize'] ?? '', ['small','medium','large']) ? $_POST['guestSize'] : 'medium');
$features = array_values(array_filter(array_map('trim', explode("\n", $_POST['features'] ?? ''))));
$searchTags = strtolower($title . ' ' . $culture . ' ' . $venue . ' ' . $guestSize);

if (!$title || !$culture || empty($features)) { header('Location: manage_products.php?status=error'); exit; }

$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);

$existing = null;
if ($id) {
    $r = mysqli_query($conn, "SELECT image, gallery FROM packages WHERE id='".mysqli_real_escape_string($conn,$id)."' LIMIT 1");
    if ($r && $row = mysqli_fetch_assoc($r)) $existing = $row;
}

$imagePath = $existing['image'] ?? null;
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
    $fn = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['image']['name']);
    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fn)) $imagePath = 'uploads/' . $fn;
}
if (!$imagePath && !$existing) { header('Location: manage_products.php?status=error&msg=Image+required'); exit; }

$gallery = $existing ? (json_decode($existing['gallery'], true) ?: []) : [];
if (!empty($_FILES['gallery']['name'][0])) {
    foreach ($_FILES['gallery']['tmp_name'] as $i => $tmp) {
        if ($_FILES['gallery']['error'][$i] === 0) {
            $fn = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['gallery']['name'][$i]);
            if (move_uploaded_file($tmp, $uploadDir . $fn)) $gallery[] = 'uploads/' . $fn;
        }
    }
}

$featuresJson = mysqli_real_escape_string($conn, json_encode($features));
$galleryJson = mysqli_real_escape_string($conn, json_encode($gallery));
$imagePath = mysqli_real_escape_string($conn, $imagePath);

if ($existing) {
    mysqli_query($conn, "UPDATE packages SET title='$title', culture='$culture', venue='$venue', guest_size='$guestSize', price=$price, image='$imagePath', features='$featuresJson', search_tags='$searchTags', gallery='$galleryJson' WHERE id='".mysqli_real_escape_string($conn,$id)."'");
} else {
    $id = mysqli_real_escape_string($conn, strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $title)));
    mysqli_query($conn, "INSERT INTO packages (id, title, culture, venue, guest_size, price, image, features, search_tags, gallery) VALUES ('$id', '$title', '$culture', '$venue', '$guestSize', $price, '$imagePath', '$featuresJson', '$searchTags', '$galleryJson')");
}
header('Location: manage_products.php?status=success'); exit;
