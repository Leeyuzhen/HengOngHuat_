<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/paths.php';
$logged = isset($_SESSION['username']);
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$forceLightHeaderPages = [
    'catalogue.php',
    'product_details.php',
    'cart.php',
    'checkout.php',
    'order_history.php',
    'order_confirmation.php',
    'profile_edit.php',
    'about.php',
    'login.php',
    'register.php',
    'user_dashboard.php',
];
$forceLightHeader = in_array($currentPage, $forceLightHeaderPages, true);
$cart_count = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) $cart_count += (int)($c['qty'] ?? 1);
}
?>
<header class="<?php echo $forceLightHeader ? 'scrolled-light' : ''; ?>">
<style>
.nav-bar .nav-item .sub-menu{pointer-events:none}.nav-bar .nav-item.nav-dropdown:hover .sub-menu{pointer-events:auto}
.nav-actions{display:flex;align-items:center;gap:10px}
.nav-action-link{display:inline-flex;align-items:center;gap:8px;padding:9px 12px;border-radius:999px;text-decoration:none;font-weight:600;font-size:0.95rem;line-height:1;color:inherit;border:1px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.05);transition:transform .15s ease, background-color .2s ease, border-color .2s ease, color .2s ease}
.nav-action-link:hover{transform:translateY(-1px);background:rgba(255,255,255,0.12)}
header.scrolled-light .nav-action-link{border-color:rgba(66,53,41,0.18);background:rgba(142,46,62,0.06)}
header.scrolled-light .nav-action-link:hover{background:rgba(142,46,62,0.12)}
.nav-action-link.logout{border-color:rgba(142,46,62,0.35);background:rgba(142,46,62,0.12)}
header.scrolled-light .nav-action-link.logout{border-color:rgba(142,46,62,0.35);background:rgba(142,46,62,0.10)}
</style>
<nav class="nav-bar section-content">
    <h2 class="nav-logo" style="margin:0;"><a href="<?php echo base_url('index.php'); ?>" style="color:inherit;text-decoration:none;">ChapterTwo</a></h2>
    <ul class="nav-menu">
        <li class="nav-item"><a href="<?php echo base_url('index.php'); ?>" class="nav-link">Home</a></li>
        <li class="nav-item nav-dropdown">
            <a href="<?php echo base_url('catalogue.php'); ?>" class="nav-link">Services</a>
            <ul class="sub-menu">
                <li><a href="<?php echo base_url('catalogue.php?c=malay'); ?>">Malay</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=chinese'); ?>">Chinese</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=indian'); ?>">Indian</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=western'); ?>">Western</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=fusion'); ?>">Fusion</a></li>
            </ul>
        </li>
        <li class="nav-item"><a href="<?php echo base_url('about.php'); ?>" class="nav-link">About Us</a></li>
        <li class="nav-item"><a href="<?php echo base_url('index.php'); ?>#contact-section" class="nav-link">Contact</a></li>
    </ul>
    <div class="nav-icons">
        <?php if ($logged): ?>
            <a href="<?php echo base_url('user_dashboard.php'); ?>" class="nav-icon-btn account-btn" aria-label="Account" title="Dashboard">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </a>
            <div class="nav-actions" aria-label="Account actions">
                <a href="<?php echo base_url('order_history.php'); ?>" class="nav-action-link">Orders</a>
                <a href="<?php echo base_url('profile_edit.php'); ?>" class="nav-action-link">Profile</a>
                <a href="<?php echo base_url('logout.php'); ?>" class="nav-action-link logout">Logout</a>
            </div>
        <?php else: ?>
            <a href="<?php echo base_url('login.php'); ?>" class="nav-icon-btn account-btn" aria-label="Login">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </a>
        <?php endif; ?>
        <a href="<?php echo base_url('cart.php'); ?>" class="nav-icon-btn cart-btn" aria-label="Cart">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span class="cart-badge" id="cartBadge"><?php echo $cart_count; ?></span>
        </a>
    </div>
</nav>
</header>
<?php if (!$forceLightHeader && $currentPage !== 'index.php'): ?>
<script>
(function () {
  const h = document.querySelector('header');
  if (!h) return;
  const onScroll = () => {
    if (window.scrollY > 16) h.classList.add('scrolled-light');
    else h.classList.remove('scrolled-light');
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
</script>
<?php endif; ?>
