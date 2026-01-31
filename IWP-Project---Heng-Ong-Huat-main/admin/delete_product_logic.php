<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
if ($id) mysqli_query($conn, "DELETE FROM packages WHERE id='$id'");
header('Location: manage_products.php?status=deleted'); exit;
