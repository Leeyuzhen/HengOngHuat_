<?php if (!function_exists('base_url')) { require_once __DIR__ . '/paths.php'; } ?>
<footer id="contact-section">
    <div class="footer-container">
        <div class="footer-section">
            <h2 class="footer-logo">Chapter Two</h2>
            <p>We craft magical beginnings for life's beautiful second chapters. Your dream wedding, personalized to tell the story of your unique journey together.</p>
            <div class="contact-details">
                <p><i class="fas fa-map-marker-alt"></i> 45 Bliss Boulevard, Harmony City, 60750 Ayer Jonker, Melaka</p>
                <p><i class="fas fa-phone"></i> (+60) 12-4567778</p>
                <p><i class="fas fa-envelope"></i> contact@chapter-two.com</p>
            </div>
        </div>
        <div class="footer-section">
            <h3>Navigation</h3>
            <ul class="footer-links">
                <li><a href="<?php echo base_url('index.php'); ?>">Home</a></li>
                <li><a href="<?php echo base_url('catalogue.php'); ?>">Packages</a></li>
                <li><a href="<?php echo base_url('about.php'); ?>">About Us</a></li>
                <li><a href="<?php echo base_url('index.php'); ?>#contact-section">Contact</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>What We Do</h3>
            <ul class="footer-links">
                <li><a href="<?php echo base_url('catalogue.php?c=malay'); ?>">Malay</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=chinese'); ?>">Chinese</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=indian'); ?>">Indian</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=western'); ?>">Western</a></li>
                <li><a href="<?php echo base_url('catalogue.php?c=fusion'); ?>">Fusion</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>Join Our Community</h3>
            <p>Get curated wedding ideas, seasonal promotions, and expert advice delivered to your inbox.</p>
            <div class="join-us">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit"><i class="fas fa-paper-plane"></i> Join</button>
            </div>
            <div class="social-links">
                <a href="https://www.facebook.com/chapter2page" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="#" aria-label="Gmail"><i class="fas fa-envelope"></i></a>
            </div>
            <div class="hours-info">
                <p><strong>Available Hours:</strong><br>Weekdays: 8:30AM-7PM<br>Saturdays: 9AM-3PM</p>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2025 ChapterTwo | <a href="#" class="legal-link">Privacy</a> | <a href="#" class="legal-link">Terms</a></p>
    </div>
</footer>
