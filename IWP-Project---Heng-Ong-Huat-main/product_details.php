<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/paths.php';
require_once __DIR__ . '/includes/db.php';
$id = isset($_GET['id']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['id']) : '';
$pkg = get_package_by_id($id);
if (!$pkg) { header('Location: ' . base_url('catalogue.php')); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pkg['title']); ?> | ChapterTwo</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/our_package.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/product-details.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/includes/header_user.php'; ?>
<div class="container">
    <a href="<?php echo base_url('catalogue.php'); ?>" class="back-btn">← Back to Packages</a>
    <div class="details-wrapper">
        <div class="details-img"><img src="<?php echo htmlspecialchars($pkg['image']); ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>"></div>
        <div class="details-text">
            <h1><?php echo htmlspecialchars($pkg['title']); ?></h1>
            <p class="price-line">RM <?php echo number_format($pkg['price']); ?></p>
            <p><strong>Culture:</strong> <?php echo ucfirst($pkg['culture']); ?></p>
            <p><strong>Venue:</strong> <?php echo ucfirst($pkg['venue']); ?></p>
            <p><strong>Capacity:</strong> <?php echo ucfirst($pkg['guest_size']); ?></p>
            <h3>Features</h3>
            <div class="feature-list-wrap">
                <?php foreach ((array)$pkg['features'] as $f): ?><span class="feature-tag"><?php echo htmlspecialchars($f); ?></span><?php endforeach; ?>
            </div>
            <form action="<?php echo base_url('cart_add.php'); ?>" method="POST">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($pkg['id']); ?>">
                <input type="hidden" name="title" value="<?php echo htmlspecialchars($pkg['title']); ?>">
                <input type="hidden" name="price" value="<?php echo (int)$pkg['price']; ?>">
                <button type="submit" class="button-details" style="display:block;text-align:center;background:#8E2E3E;color:#fff;padding:14px;border:none;cursor:pointer;border-radius:4px;">Add to Cart</button>
            </form>
        </div>
    </div>
    <?php if (!empty($pkg['gallery'])): ?>
    <div class="gallery-section">
        <h3 class="gallery-title">More Inspiration</h3>
        <div class="scroll-container">
            <?php foreach ((array)$pkg['gallery'] as $img): ?>
            <div class="gallery-item"><img src="<?php echo htmlspecialchars($img); ?>" alt=""></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <section class="extras-section" aria-label="Extra information">
        <h1 class="extras-title">Services</h1>
        <div class="extras-list">
            <div class="extra-row">
                <div class="extra-media">
                    <img src="assets/images/packages/venue.webp" alt="Venue">
                </div>
                <div class="extra-content">
                    <h1>Venue Selection & Decor Production</h1>
                    <p>We provide access to our premium portfolio of versatile event spaces. From grand ballrooms to intimate outdoor settings, our venues are designed to accommodate diverse cultural setups, ensuring the perfect backdrop for your ceremony and reception.Our creative directors handle all aesthetics internally. From custom-built stage backdrops and floral artistry to lighting and traditional draping, we transform our spaces to match your specific cultural vision and color palette.</p>
                </div>
            </div>
            <div class="extra-row">
                <div class="extra-media">
                    <img src="assets/images/packages/photographer.jpg" alt="Photographer">
                </div>
                <div class="extra-content">
                    <h1>Professional Photography & Cinematography</h1>
                    <p>Our in-house media team specializes in cultural storytelling. We don’t just take photos; we capture the significance of every ritual. With a deep understanding of traditional timelines, we ensure no "must-have" moment is ever missed.</p>
                </div>
            </div>
            <div class="extra-row">
                <div class="extra-media">
                    <img src="assets/images/packages/food.jpg" alt="Catering">
                </div>
                <div class="extra-content">
                    <h1>Gourmet In-House Catering</h1>
                    <p>Our culinary team is trained in a vast array of global cuisines. Whether you require a traditional 10-course banquet, authentic family-style platters, or modern fusion dishes, we prepare everything in-house using the finest ingredients to honor your heritage.</p>
                </div>
            </div>
            <div class="extra-row">
                <div class="extra-media">
                    <img src="assets/images/packages/dress.jpg" alt="dress">
                </div>
                <div class="extra-content">
                    <h1>Luxury Bridal Boutique & Attire</h1>
                    <p>Skip the external rentals. We provide an extensive in-house collection of wedding attire, ranging from modern bridal gowns and sharp tuxedos to traditional cultural garments like Saris, Hanboks, and Qipaos. Our stylists handle all fittings, steaming, and customizations to ensure you look flawless from the first photo to the final dance.</p>
                </div>
            </div>
            <div class="extra-row">
                <div class="extra-media">
                    <img src="assets/images/packages/makeup.webp" alt="Make up">
                </div>
                <div class="extra-content">
                    <h1>Professional Hair & Makeup Artistry</h1>
                    <p>Our on-site beauty team specializes in diverse skin tones and cultural aesthetics. Whether you desire a natural "lit-from-within" glow or a bold, traditional ceremonial look, our artists use premium, long-wear products to ensure your hair and makeup stay perfect throughout the entire celebration.</p>
                </div>
            </div>
            <div class="extra-row">
                <div class="extra-media">
                    <img src="assets/images/packages/planner.webp" alt="Make up">
                </div>
                <div class="extra-content">
                    <h1>Dedicated Wedding Planners (Team of 2)</h1>
                    <p>You won't just have one person watching the clock; you’ll have a dedicated duo ensuring your day is flawless. Our lead planners work in tandem to manage every moving part—one focused on the couple and ceremony protocols, the other on venue logistics and guest experience. From managing the "Culture Package" rituals to coordinating with the in-house catering and media teams, they handle the stress so you can focus on the celebration.</p>
                </div>
            </div>
        
    </section>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
