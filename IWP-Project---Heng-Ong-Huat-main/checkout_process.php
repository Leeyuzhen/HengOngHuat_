<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] !== 'user' || empty($_SESSION['cart'])) {
    header('Location: ' . base_url('login.php')); exit;
}
require_once __DIR__ . '/config.php';

$uid = (int)$_SESSION['user_id'];
$name = mysqli_real_escape_string($conn, trim($_POST['full_name'] ?? ''));
$email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
$phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
$address = mysqli_real_escape_string($conn, trim($_POST['address'] ?? ''));
$city = mysqli_real_escape_string($conn, trim($_POST['city'] ?? ''));
$postcode = mysqli_real_escape_string($conn, trim($_POST['postcode'] ?? ''));
$state = mysqli_real_escape_string($conn, trim($_POST['state'] ?? ''));
$wd = !empty($_POST['wedding_date']) ? mysqli_real_escape_string($conn, $_POST['wedding_date']) : null;

$maxPerUser = 10;
$total = 0;
foreach ($_SESSION['cart'] as $it) {
    $total += (int)($it['price']??0) * (int)($it['qty']??1);
}

if (!$name || !$email || !$phone || !$address || !$city || !$postcode || !$state || $total <= 0) {
    header('Location: ' . base_url('checkout.php?err=missing')); exit;
}

mysqli_begin_transaction($conn);
try {
    // Atomically decrement stock for each cart item (prevents overselling)
    $stmtStock = mysqli_prepare(
        $conn,
        "UPDATE packages p
         INNER JOIN categories c ON c.id = p.culture AND c.status = 'active'
         SET p.stock = p.stock - ?
         WHERE p.id = ? AND p.stock >= ?"
    );
    if (!$stmtStock) throw new Exception('stock_stmt');

    foreach ($_SESSION['cart'] as $it) {
        $pidRaw = (string)($it['id'] ?? '');
        $pid = preg_replace('/[^a-zA-Z0-9_-]/', '', $pidRaw);
        $q = (int)($it['qty'] ?? 1);
        if ($q < 1) $q = 1;
        if ($q > $maxPerUser) $q = $maxPerUser;
        mysqli_stmt_bind_param($stmtStock, "isi", $q, $pid, $q);
        mysqli_stmt_execute($stmtStock);
        if (mysqli_stmt_affected_rows($stmtStock) !== 1) {
            $_SESSION['cart_notice'] = 'Sorry, one of the packages in your cart is no longer available in that quantity. Please update your cart.';
            throw new Exception('out_of_stock');
        }
    }
    mysqli_stmt_close($stmtStock);

    $sql = "INSERT INTO orders (user_id, full_name, email, phone, address, city, postcode, state, wedding_date, total, status) 
            VALUES ($uid, '$name', '$email', '$phone', '$address', '$city', '$postcode', '$state', " . ($wd ? "'$wd'" : "NULL") . ", $total, 'Pending')";
    if (!mysqli_query($conn, $sql)) throw new Exception('order_insert');
    $oid = mysqli_insert_id($conn);

    foreach ($_SESSION['cart'] as $it) {
        $pid = mysqli_real_escape_string($conn, $it['id'] ?? '');
        $tit = mysqli_real_escape_string($conn, $it['title'] ?? '');
        $pr = (float)($it['price'] ?? 0);
        $q = (int)($it['qty'] ?? 1);
        if ($q < 1) $q = 1;
        if ($q > $maxPerUser) $q = $maxPerUser;
        mysqli_query($conn, "INSERT INTO order_items (order_id, package_id, title, price, qty) VALUES ($oid, '$pid', '$tit', $pr, $q)");
    }

    mysqli_commit($conn);
} catch (Exception $e) {
    mysqli_rollback($conn);
    if (($e->getMessage() ?? '') === 'out_of_stock') {
        header('Location: ' . base_url('cart.php')); exit;
    }
    header('Location: ' . base_url('checkout.php?err=db')); exit;
}

$_SESSION['cart'] = [];
$_SESSION['order_success'] = $oid;
header('Location: ' . base_url('order_confirmation.php'));
exit;
