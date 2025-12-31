<?php
/**
 * The template for displaying the footer.
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>

<footer class="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- Column 1: Logo & About -->
                <div class="footer-col footer-brand">
                    <img src="http://aham-sanatani.local/wp-content/uploads/2025/12/logoahamsanatani.webp" alt="Aham Sanatani" class="footer-logo">
                    <p>Our puja essentials are purity-tested, ethically sourced, and certified for authentic spiritual use.</p>
                </div>

                <!-- Column 2: Website -->
                <div class="footer-col">
                    <h3>Website</h3>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/about">About</a></li>
                        <li><a href="/shop">Shop</a></li>
                        <li><a href="/product-category">Puja Essentials</a></li>
                        <li><a href="/product-category">Ritual Items</a></li>
                        <li><a href="/blog">Blog</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>

                <!-- Column 3: Quick Links -->
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="/about">Know More About Us</a></li>
                        <li><a href="/visit-store">Visit Store</a></li>
                        <li><a href="/contact">Let's Connect</a></li>
                        <li><a href="/locate-stores">Locate Stores</a></li>
                    </ul>
                </div>

                <!-- Column 4: Site Links -->
                <div class="footer-col">
                    <h3>Site Links</h3>
                    <ul>
                        <li><a href="/privacy-policy">Privacy Policy</a></li>
                        <li><a href="/shipping-details">Shipping Details</a></li>
                        <li><a href="/offers">Offers Coupons</a></li>
                        <li><a href="/terms-conditions">Terms & Conditions</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <div class="copyright-text">
                <p>Copyright © 2025 | Aham Sanatani</p>
            </div>
        </div>
    </div>
</footer>

<!-- Floating/Fixed Chat Widget Area -->
<div class="footer-chat-widget">
    <div class="chat-badge">Need Help? <strong>Chat with us</strong></div>
    <a href="https://wa.me/" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>

<?php wp_footer(); ?>
</body>
</html>
