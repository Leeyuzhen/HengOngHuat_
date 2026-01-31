<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/paths.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChapterTwo | Wedding Planner</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main-page.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/home.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900&family=Bonheur+Royale&family=DM+Serif+Text:ital@0;1&family=Nanum+Myeongjo:wght@800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Corinthia:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="index-page">
<?php include 'includes/header_user.php'; ?>

<button id="wm-back-to-top" aria-label="Back to top">
    <div class="btt-background"></div>
    <a class="icon" href="#"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><path fill="none" stroke="#202020" stroke-width="2" d="M32 10v46"/><path fill="none" stroke="#202020" stroke-width="2" d="M50 20 L32 4 14 20"/></svg></a>
</button>

<section class="hero-section">
    <div class="section-content">
        <div class="hero-details">
            <h2 class="title">The Key to Happiness</h2>
            <h3 class="subtitle">Where Dreams Become Forever</h3>
            <p class="description">The first chapter was your story,<br>now begins the celebration of your forever</p>
            <div class="button">
                <a href="<?php echo base_url('register.php'); ?>" class="btn login">Get Started</a>
                <a href="#contact-section" class="btn contact-us">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<section class="portfolio-section-wrapper">
    <div class="section-content">
        <h2 class="section-title">Portfolio</h2>
        <div class="shell">
            <a href="<?php echo base_url('catalogue.php'); ?>" class="box"><img src="<?php echo base_url('assets/images/home/c2.jpg'); ?>" alt=""><span>Indoor Wedding</span></a>
            <a href="<?php echo base_url('catalogue.php'); ?>" class="box"><img src="<?php echo base_url('assets/images/home/w7.jpg'); ?>" alt=""><span>Outdoor Wedding</span></a>
            <a href="<?php echo base_url('catalogue.php?c=malay'); ?>" class="box"><img src="<?php echo base_url('assets/images/home/w10.jpg'); ?>" alt=""><span>Malay Wedding</span></a>
            <a href="<?php echo base_url('catalogue.php?c=chinese'); ?>" class="box"><img src="<?php echo base_url('assets/images/home/w6.jpg'); ?>" alt=""><span>Chinese Wedding</span></a>
            <a href="<?php echo base_url('catalogue.php'); ?>" class="box"><img src="<?php echo base_url('assets/images/home/w3.jpg'); ?>" alt=""><span>Korean Wedding</span></a>
        </div>
        <div class="section-content">
            <div class="hero-details"><br><br><br><br>
                <div class="button"><a href="<?php echo base_url('catalogue.php'); ?>" class="btn login" style="display:inline-block;cursor:pointer;">Explore Packages <i class="fas fa-arrow-right" style="margin-left:8px;font-size:0.9em;"></i></a></div>
            </div>
        </div>
    </div>
</section>

<section class="what-we-do">
    <div class="section-content">
        <h2 class="section-title">What We Do</h2>
        <div class="services-grid">
            <a href="<?php echo base_url('catalogue.php'); ?>" class="service-card" style="text-decoration:none;color:inherit;display:block;"><i class="fas fa-utensils"></i><h3>Gourmet Dining</h3><p>Exquisite culinary experiences tailored to your taste.</p></a>
            <a href="<?php echo base_url('catalogue.php'); ?>" class="service-card" style="text-decoration:none;color:inherit;display:block;"><i class="fas fa-leaf"></i><h3>Botanical Arrangements</h3><p>Stunning floral designs that bring nature's beauty to your venue.</p></a>
            <a href="<?php echo base_url('catalogue.php'); ?>" class="service-card" style="text-decoration:none;color:inherit;display:block;"><i class="fas fa-camera"></i><h3>Memories Captured</h3><p>Professional photography to preserve every precious moment.</p></a>
            <a href="<?php echo base_url('catalogue.php'); ?>" class="service-card" style="text-decoration:none;color:inherit;display:block;"><i class="fas fa-map-marked-alt"></i><h3>Full Coordination</h3><p>Stress-free planning from location curation to the final dance.</p></a>
        </div>
    </div>
</section>

<section class="why-choose-us section-content">
    <h2 class="section-title">Why Choose ChapterTwo</h2>
    <div class="reasons-container">
        <div class="reason-item"><span class="reason-number">01</span><h4>Personalized Packages</h4><p>We craft wedding experiences personalized to tell your unique story.</p></div>
        <div class="reason-item"><span class="reason-number">02</span><h4>Expert Advice</h4><p>Gain access to expert wedding advice and seasonal promotions.</p></div>
        <div class="reason-item"><span class="reason-number">03</span><h4>Total Commitment</h4><p>From 8:30 AM to 7:00 PM on weekdays, we are here to support your journey.</p></div>
    </div>
</section>



<section class="team-bg-wrapper">
    <div class="section-content">
        <h2 class="section-title">Our Team</h2>
        <div class="teams-card">
            <div class="team-member"><img src="<?php echo base_url('assets/images/home/YZ.jpeg'); ?>" alt="Lee Yu Zhen"><h3>Lee Yu Zhen</h3></div>
            <div class="team-member"><img src="<?php echo base_url('assets/images/home/Shannon.jpeg'); ?>" alt="Shannon"><h3>Shannon Yew Jia Chi</h3></div>
            <div class="team-member"><img src="<?php echo base_url('assets/images/home/LX.jpeg'); ?>" alt="Tan Le Xuan"><h3>Tan Le Xuan</h3></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
window.addEventListener('scroll', function() {
    var h = document.querySelector('header');
    var p = document.querySelector('.portfolio-section-wrapper');
    if (p && h) {
        var top = p.offsetTop, ht = p.offsetHeight, s = window.scrollY;
        if (s >= top - 60 && s <= top + ht - 60) h.classList.add('scrolled-light');
        else h.classList.remove('scrolled-light');
    }
});

//portfolio photo edit
<section class="portfolio-section-wrapper">
    <div class="section-content">
        <h2 class="section-title">Portfolio</h2>
        <div class="shell">
            <?php
            require_once 'includes/db.php'; 
            $port_query = mysqli_query($conn, "SELECT * FROM homepage_portfolio ORDER BY id ASC LIMIT 5");
            while($item = mysqli_fetch_assoc($port_query)):
            ?>
                <a href="<?php echo base_url($item['link_url']); ?>" class="box">
                    <img src="<?php echo base_url($item['image_path']); ?>" alt="<?php echo $item['title']; ?>">
                    <span><?php echo htmlspecialchars($item['title']); ?></span>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
</script>
</body>
</html>
