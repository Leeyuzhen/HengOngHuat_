<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';
$id = isset($_GET['id']) ? preg_replace('/[^a-z0-9_]/', '', $_GET['id']) : '';
if ($id) mysqli_query($conn, "UPDATE categories SET status = 'inactive' WHERE id = '" . mysqli_real_escape_string($conn, $id) . "'");
header('Location: manage_categories.php?status=deleted'); exit;
