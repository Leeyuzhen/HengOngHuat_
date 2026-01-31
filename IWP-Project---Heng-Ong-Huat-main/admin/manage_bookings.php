<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config.php';

// Update status if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $oid = (int)$_POST['order_id'];
    $st = mysqli_real_escape_string($conn, $_POST['status']);
    if (in_array($st, ['Pending','Confirmed','Processing','Completed','Cancelled']))
        mysqli_query($conn, "UPDATE orders SET status='$st' WHERE id=$oid");
}

$orders = [];
$r = mysqli_query($conn, "SELECT o.*, l.username FROM orders o LEFT JOIN login l ON o.user_id=l.id ORDER BY o.created_at DESC");
while ($row = mysqli_fetch_assoc($r)) $orders[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | ChapterTwo Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>select { padding: 6px 10px; border: 1px solid #ddd; border-radius: 6px; }</style>
</head>
<body>
<?php include __DIR__ . '/../includes/header_admin.php'; ?>

<header class="admin-header"><h1>Bookings / Orders</h1></header>

<section class="table-container">
    <table class="book-table">
        <thead><tr><th>Order #</th><th>Customer</th><th>Email</th><th>Wedding Date</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php if (empty($orders)): ?>
            <tr><td colspan="7" style="text-align:center;padding:40px;">No bookings yet.</td></tr>
            <?php else: ?>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?php echo (int)$o['id']; ?></td>
                <td><?php echo htmlspecialchars($o['full_name']); ?></td>
                <td><?php echo htmlspecialchars($o['email']); ?></td>
                <td><?php echo $o['wedding_date'] ? date('Y-m-d', strtotime($o['wedding_date'])) : '-'; ?></td>
                <td>RM <?php echo number_format($o['total'], 2); ?></td>
                <td><span class="sts <?php echo htmlspecialchars($o['status']); ?>"><?php echo htmlspecialchars($o['status']); ?></span></td>
                <td>
                    <form action="" method="POST" style="display:inline;">
                        <input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>">
                        <select name="status" onchange="this.form.submit()">
                            <option value="Pending" <?php echo $o['status']==='Pending'?'selected':''; ?>>Pending</option>
                            <option value="Confirmed" <?php echo $o['status']==='Confirmed'?'selected':''; ?>>Confirmed</option>
                            <option value="Processing" <?php echo $o['status']==='Processing'?'selected':''; ?>>Processing</option>
                            <option value="Completed" <?php echo $o['status']==='Completed'?'selected':''; ?>>Completed</option>
                            <option value="Cancelled" <?php echo $o['status']==='Cancelled'?'selected':''; ?>>Cancelled</option>
                        </select>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

</main></div>
</body>
</html>
