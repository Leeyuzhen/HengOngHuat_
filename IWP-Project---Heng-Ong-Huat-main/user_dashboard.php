<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') {
    header('Location: ' . base_url('login.php')); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/user-dashboard.css'); ?>">
</head>
<body>
<?php include 'includes/header_user.php'; ?>
<main class="dash">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
    <p class="sub">Manage your wedding planning journey</p>
    <div class="cards">
        <a href="<?php echo base_url('catalogue.php'); ?>" class="card"><i class="fas fa-gift"></i><span>Browse Packages</span></a>
        <a href="<?php echo base_url('cart.php'); ?>" class="card"><i class="fas fa-shopping-cart"></i><span>My Cart</span></a>
        <a href="<?php echo base_url('order_history.php'); ?>" class="card"><i class="fas fa-receipt"></i><span>Order History</span></a>
        <a href="<?php echo base_url('profile_edit.php'); ?>" class="card"><i class="fas fa-user-edit"></i><span>Edit Profile</span></a>
        <a href="<?php echo base_url('index.php'); ?>#contact-section" class="card"><i class="fas fa-envelope"></i><span>Contact Us</span></a>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
