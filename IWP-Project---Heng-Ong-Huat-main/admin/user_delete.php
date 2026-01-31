<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config.php';

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $r = mysqli_query($conn, "SELECT usertype FROM login WHERE id = $id");

    if ($r && ($row = mysqli_fetch_assoc($r)) && $row['usertype'] === 'user') {
        mysqli_query($conn, "DELETE FROM login WHERE id = $id");
    }
}

header('Location: manage_users.php');
exit;
