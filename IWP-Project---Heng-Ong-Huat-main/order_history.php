<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') {
    header('Location: ' . base_url('login.php')); exit;
}
require_once __DIR__ . '/includes/db.php';
$user_id = (int)($_SESSION['user_id'] ?? 0);
$orders = $user_id ? get_orders_by_user($user_id) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/order-history.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/includes/header_user.php'; ?>

<main class="order-history-main">
    <h1 class="order-history-heading">Order History</h1>
    <p class="order-history-sub">Your past bookings with ChapterTwo</p>

    <?php if (empty($orders)): ?>
    <div class="order-history-empty">
        <i class="fas fa-receipt"></i>
        <p>You have no orders yet.</p>
        <a href="<?php echo base_url('catalogue.php'); ?>" class="btn-primary">Browse Packages</a>
    </div>
    <?php else: ?>
    <div class="order-list">
        <?php foreach ($orders as $o): ?>
        <div class="order-card">
            <div class="order-card-header">
                <span class="order-id">Order #<?php echo (int)$o['id']; ?></span>
                <span class="order-date"><?php echo date('d M Y', strtotime($o['created_at'])); ?></span>
                <span class="order-status status-<?php echo strtolower(htmlspecialchars($o['status'])); ?>"><?php echo htmlspecialchars($o['status']); ?></span>
            </div>
            <div class="order-card-body">
                <p class="order-meta"><strong>Event date:</strong> <?php echo $o['wedding_date'] ? date('d M Y', strtotime($o['wedding_date'])) : '—'; ?></p>
                <p class="order-meta"><strong>Total:</strong> RM <?php echo number_format($o['total'], 2); ?></p>
                <ul class="order-items">
                    <?php foreach ($o['items'] as $it): ?>
                    <li><?php echo htmlspecialchars($it['title']); ?> × <?php echo (int)$it['qty']; ?> — RM <?php echo number_format($it['price'] * $it['qty'], 2); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
