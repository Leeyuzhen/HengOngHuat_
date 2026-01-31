<?php
session_start();
require_once __DIR__ . '/includes/paths.php';
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') { header('Location: ' . base_url('login.php')); exit; }
if (empty($_SESSION['cart'])) { header('Location: ' . base_url('cart.php')); exit; }
require_once __DIR__ . '/includes/db.php';
$user_id = (int)($_SESSION['user_id'] ?? 0);
$userProfile = $user_id ? get_user_by_id($user_id) : null;
$total = 0;
foreach ($_SESSION['cart'] as $it) { $total += (int)($it['price']??0) * (int)($it['qty']??1); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/checkout.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include 'includes/header_user.php'; ?>

<div class="chk-container">
    <div class="form-box">
        <form action="<?php echo base_url('checkout_process.php'); ?>" method="POST">
            <h2>Billing & Event Details</h2>
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Your name" value="<?php echo $userProfile ? htmlspecialchars($_SESSION['username']) : ''; ?>" required>
            <label>Email</label>
            <input type="email" name="email" placeholder="your@email.com" value="<?php echo $userProfile ? htmlspecialchars($userProfile['email'] ?? '') : ''; ?>" required>
            <label>Phone</label>
            <input type="text" name="phone" placeholder="012-3456789" value="<?php echo $userProfile ? htmlspecialchars($userProfile['phone'] ?? '') : ''; ?>" required>
            <label>Wedding Date</label>
            <input type="date" name="wedding_date">
            <label>Address</label>
            <input type="text" name="address" placeholder="Street address" required>
            <div class="row">
                <div><label>City</label><input type="text" name="city" placeholder="e.g. Melaka" required></div>
                <div><label>Postcode</label><input type="text" name="postcode" placeholder="75000" required></div>
            </div>
            <label>State</label>
            <input type="text" name="state" placeholder="e.g. Melaka" required>

            <h2>Payment (Demo)</h2>
            <p style="color:#888;font-size:13px;">This is a demo. No real payment is processed.</p>
            <label>Name on Card</label>
            <input type="text" name="card_name" placeholder="Name on card">
            <label>Card Number</label>
            <input type="text" name="card_number" placeholder="1111 2222 3333 4444">

            <button type="submit" class="btn-confirm">Confirm & Place Booking</button>
        </form>
    </div>

    <div class="summary-box">
        <h3>Order Summary</h3>
        <?php foreach ($_SESSION['cart'] as $it): ?>
        <div class="item">
            <span><?php echo htmlspecialchars($it['title']??''); ?> × <?php echo (int)($it['qty']??1); ?></span>
            <span>RM <?php echo number_format((int)($it['price']??0) * (int)($it['qty']??1)); ?></span>
        </div>
        <?php endforeach; ?>
        <hr style="margin:16px 0;border:none;border-top:1px solid #eee;">
        <div class="item total">
            <span>Total</span>
            <span>RM <?php echo number_format($total); ?></span>
        </div>
        <p class="note">* Demo project. No real charge.</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
