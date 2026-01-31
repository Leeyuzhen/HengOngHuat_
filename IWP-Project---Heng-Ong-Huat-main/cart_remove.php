<?php
session_start();
require_once __DIR__ . '/includes/paths.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['cart'])) {
    header('Location: ' . base_url('cart.php'));
    exit;
}

// $_POST['remove'] is an array with keys as idx
if (!empty($_POST['remove']) && is_array($_POST['remove'])) {
    foreach ($_POST['remove'] as $idx => $val) {
        $idx = (int)$idx;
        if ($idx >= 0 && $idx < count($_SESSION['cart'])) {
            array_splice($_SESSION['cart'], $idx, 1);
        }
    }
}

header('Location: ' . base_url('cart.php'));
exit;
