<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { exit; }

require_once __DIR__ . '/../config.php';

$start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d', strtotime('-6 days'));
$labels = [];
$amounts = [];

for ($i = 0; $i < 7; $i++) {
    $current_date = date('Y-m-d', strtotime("$start +$i days"));
    $display_label = date('m/d (D)', strtotime($current_date));

    $sql = "SELECT SUM(total) as daily_total FROM orders 
            WHERE DATE(created_at) = '$current_date' AND status != 'Cancelled'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);

    $labels[] = $display_label;
    $amounts[] = (float)($row['daily_total'] ?? 0);
}

header('Content-Type: application/json');
echo json_encode(['labels' => $labels, 'amounts' => $amounts]);
exit;