<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header('Location: login.php'); exit;
}
$current = basename($_SERVER['PHP_SELF'], '.php');
$nav = function($id, $href, $icon, $label) use ($current) {
    $c = ($current === $id) ? ' active' : '';
    return '<a href="'.$href.'" class="'.$c.'"><i class="fas '.$icon.'"></i> '.$label.'</a>';
};
?>
<div class="dashboard-container">
<aside class="sidebar">
    <h2 class="nav-logo"><a href="dashboard.php" style="color:inherit;text-decoration:none;">ChapterTwo</a></h2>
    <nav class="side-menu">
        <?php echo $nav('dashboard', 'dashboard.php', 'fa-chart-line', 'Overview'); ?>
        <?php echo $nav('manage_users', 'manage_users.php', 'fa-users', 'Manage Users'); ?>
        <?php echo $nav('manage_categories', 'manage_categories.php', 'fa-folder', 'Categories'); ?>
        <?php echo $nav('manage_products', 'manage_products.php', 'fa-box', 'Products'); ?>
        <?php echo $nav('manage_bookings', 'manage_bookings.php', 'fa-calendar-alt', 'Bookings'); ?>
        <?php echo $nav('edit_portfolio', 'edit_portfolio.php', 'fa-images', 'Portfolio'); ?>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<main class="main-content">
