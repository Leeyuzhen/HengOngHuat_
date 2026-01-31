<?php
session_start();
require_once __DIR__ . '/includes/paths.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['cart'])) {
    header('Location: cart.php'); 
    exit;
}

// Loop over all submitted delta values
if (!empty($_POST['delta']) && is_array($_POST['delta'])) {
    foreach ($_POST['delta'] as $idx => $change) {
        $idx = (int)$idx;
        $change = (int)$change;

        if ($idx >= 0 && $idx < count($_SESSION['cart'])) {
            $currentQty = (int)($_SESSION['cart'][$idx]['qty'] ?? 1);
            $newQty = $currentQty + $change;

            // Minimum 1
            if ($newQty < 1) $newQty = 1;

            // Optional: max per user / stock check
            $maxPerUser = 10;
            require_once __DIR__ . '/includes/db.php';
            $id = $_SESSION['cart'][$idx]['id'] ?? '';
            $pkg = get_package_by_id($id);
            $stock = (int)($pkg['stock'] ?? 0);
            $allowedMax = min($maxPerUser, $stock);

            if ($newQty > $allowedMax) {
                $newQty = $allowedMax;
                $_SESSION['cart_notice'] = "Only {$allowedMax} left for this package.";
            }

            $_SESSION['cart'][$idx]['qty'] = $newQty;
        }
    }
}

header('Location: cart.php'); 
exit;
