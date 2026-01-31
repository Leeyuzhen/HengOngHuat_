<?php
/**
 * DB helpers: packages and categories from MySQL
 */
if (!defined('DB_LOADED')) {
    require_once __DIR__ . '/../config.php';
    define('DB_LOADED', 1);
}

function get_packages($culture = null) {
    global $conn;
    $sql = "SELECT p.id, p.title, p.culture, p.venue, p.guest_size, p.price, p.stock, p.image, p.features, p.search_tags, p.gallery
            FROM packages p
            INNER JOIN categories c ON c.id = p.culture AND c.status = 'active'
            ORDER BY p.title";
    if ($culture) {
        $c = mysqli_real_escape_string($conn, $culture);
        $sql = "SELECT p.id, p.title, p.culture, p.venue, p.guest_size, p.price, p.stock, p.image, p.features, p.search_tags, p.gallery
                FROM packages p
                INNER JOIN categories c ON c.id = p.culture AND c.status = 'active'
                WHERE p.culture = '$c' ORDER BY p.title";
    }
    $res = mysqli_query($conn, $sql);
    $out = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $row['features'] = json_decode($row['features'], true) ?: [];
        $row['gallery'] = json_decode($row['gallery'], true) ?: [];
        $out[] = $row;
    }
    return $out;
}

function get_package_by_id($id) {
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $res = mysqli_query($conn, "SELECT p.* FROM packages p
            INNER JOIN categories c ON c.id = p.culture AND c.status = 'active'
            WHERE p.id = '$id' LIMIT 1");
    if (!$res || mysqli_num_rows($res) === 0) return null;
    $row = mysqli_fetch_assoc($res);
    $row['features'] = json_decode($row['features'], true) ?: [];
    $row['gallery'] = json_decode($row['gallery'], true) ?: [];
    return $row;
}

function get_categories() {
    global $conn;
    $res = mysqli_query($conn, "SELECT * FROM categories WHERE status = 'active' ORDER BY priority, id");
    $out = [];
    while ($row = mysqli_fetch_assoc($res)) $out[$row['id']] = $row;
    return $out;
}

/** Categories including inactive (for admin edit only) */
function get_categories_all() {
    global $conn;
    $res = mysqli_query($conn, "SELECT * FROM categories ORDER BY priority, id");
    $out = [];
    while ($row = mysqli_fetch_assoc($res)) $out[$row['id']] = $row;
    return $out;
}

function get_category($id) {
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $res = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id' LIMIT 1");
    return $res && mysqli_num_rows($res) ? mysqli_fetch_assoc($res) : null;
}

/** Orders for a user (for order history page) */
function get_orders_by_user($user_id) {
    global $conn;
    $uid = (int) $user_id;
    $res = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $uid ORDER BY created_at DESC");
    $orders = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $oid = $row['id'];
        $itemsRes = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $oid");
        $row['items'] = [];
        while ($item = mysqli_fetch_assoc($itemsRes)) $row['items'][] = $item;
        $orders[] = $row;
    }
    return $orders;
}

/** Single user row by id (for profile edit) */
function get_user_by_id($user_id) {
    global $conn;
    $uid = (int) $user_id;
    $res = mysqli_query($conn, "SELECT id, username, email, phone FROM login WHERE id = $uid LIMIT 1");
    return $res && mysqli_num_rows($res) ? mysqli_fetch_assoc($res) : null;
}
