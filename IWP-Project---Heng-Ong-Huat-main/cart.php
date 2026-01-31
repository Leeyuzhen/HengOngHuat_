<?php
session_start();
require_once __DIR__ . '/includes/paths.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$items = $_SESSION['cart'];

// Show notice once
$notice = $_SESSION['cart_notice'] ?? null;
unset($_SESSION['cart_notice']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart | ChapterTwo</title>
<link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
<link rel="stylesheet" href="<?php echo base_url('assets/css/cart.css'); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include 'includes/header_user.php'; ?>

<div class="cart-page">

    <?php if (empty($items)): ?>
        <div class="empty">
            <p>Your cart is empty.</p>
            <a href="<?php echo base_url('catalogue.php'); ?>">Browse packages</a>
        </div>
    <?php else: ?>

        <!-- MAIN CART FORM WITH BORDER -->
        <form action="<?php echo base_url('cart_update.php'); ?>" method="POST" class="cart-form">

            <!-- Shopping Cart Title -->
            <div class="cart-title">Shopping Cart</div>
            <hr class="title-hr">

            <?php if ($notice): ?>
                <div class="notice"><?php echo htmlspecialchars($notice); ?></div>
            <?php endif; ?>

            <!-- Cart Items -->
            <?php foreach ($items as $i => $it): 
                $pid = $it['id']; 
                $tit = $it['title']; 
                $pr = (int)($it['price']); 
                $q = (int)($it['qty'] ?: 1);
            ?>
            <div class="cart-item">
                <span class="item-title"><?php echo htmlspecialchars($tit); ?></span>

                <div class="item-controls" style="display:flex; gap:8px; align-items:center;">

                    <!-- Quantity Update Buttons -->
                    <button type="submit" name="delta[<?php echo $i; ?>]" value="-1">−</button>
                    <input type="text" name="qty[<?php echo $i; ?>]" value="<?php echo $q; ?>" readonly>
                    <button type="submit" name="delta[<?php echo $i; ?>]" value="1">+</button>

                    <!-- Remove Button -->
                    <button type="submit" name="remove[<?php echo $i; ?>]" value="1" class="remove-btn" formaction="<?php echo base_url('cart_remove.php'); ?>">Remove</button>

                </div>

                <span class="item-price">RM <?php echo number_format($pr * $q); ?></span>
            </div>

            <?php if ($i !== array_key_last($items)) echo '<hr>'; ?>
            <?php endforeach; ?>

            <!-- Summary -->
            <?php 
            $sub = 0; 
            foreach ($items as $it) { 
                $sub += (int)($it['price'] ?? 0) * (int)($it['qty'] ?? 1); 
            }
            ?>
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Summary</span>
                    <span>RM <?php echo number_format($sub); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>RM <?php echo number_format($sub); ?></span>
                </div>
                <a href="<?php echo base_url('checkout.php'); ?>" class="pay-btn">PROCEED TO CHECKOUT</a>
            </div>

        </form>
        <!-- END MAIN CART FORM -->

    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
