<?php
/**
 * Footer Template
 * Include at the bottom of all frontend pages
 */

// Get footer categories
$footerCategories = fetchAll("SELECT * FROM categories ORDER BY name LIMIT 6");
?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand Column -->
                <div class="footer-col footer-brand">
                    <a href="<?php echo SITE_URL; ?>/" class="footer-logo">
                        <span class="logo-text"><?php echo SITE_NAME; ?></span>
                    </a>
                    <p class="footer-about">Your destination for premium men's fashion. Discover quality clothing, shoes, and accessories that define modern masculinity.</p>
                    <div class="footer-social">
                        <a href="<?php echo SOCIAL_FACEBOOK; ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo SOCIAL_TWITTER; ?>" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo SOCIAL_INSTAGRAM; ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo SOCIAL_PINTEREST; ?>" target="_blank" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                        <a href="<?php echo SOCIAL_YOUTUBE; ?>" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="<?php echo SOCIAL_TIKTOK; ?>" target="_blank" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-col">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>/shop.php">Shop All</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php?featured=1">New Arrivals</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/sale.php">Sale</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Customer Service -->
                <div class="footer-col">
                    <h4 class="footer-title">Customer Service</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>/faq.php">FAQ</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shipping.php">Shipping Info</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/returns.php">Returns & Exchanges</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/size-guide.php">Size Guide</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/track-order.php">Track Order</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div class="footer-col">
                    <h4 class="footer-title">Categories</h4>
                    <ul class="footer-links">
                        <?php foreach ($footerCategories as $cat): ?>
                            <li><a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $cat['slug']; ?>"><?php echo ucfirst($cat['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div class="footer-col footer-newsletter">
                    <h4 class="footer-title">Newsletter</h4>
                    <p>Subscribe to receive updates, access to exclusive deals, and more.</p>
                    <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                        <input type="email" name="email" id="newsletterEmail" placeholder="Your email address" required>
                        <button type="submit"><i class="fas fa-arrow-right"></i></button>
                    </form>
                    <div class="newsletter-success" id="newsletterSuccess" style="display: none;">
                        <i class="fas fa-check-circle"></i> Thank you for subscribing!
                    </div>
                    <div class="newsletter-error" id="newsletterError" style="display: none; color: #dc3545; font-size: 12px; margin-top: 5px;"></div>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p class="copyright">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                    <div class="footer-bottom-links">
                        <a href="<?php echo SITE_URL; ?>/privacy.php">Privacy Policy</a>
                        <a href="<?php echo SITE_URL; ?>/terms.php">Terms of Service</a>
                    </div>
                    <div class="payment-methods">
                        <span class="payment-icon"><i class="fas fa-wallet"></i> JazzCash</span>
                        <span class="payment-icon"><i class="fas fa-mobile-alt"></i> EasyPaisa</span>
                        <span class="payment-icon"><i class="fas fa-money-bill-wave"></i> COD</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Quick View Modal -->
    <div class="modal" id="quickViewModal">
        <div class="modal-overlay" id="quickViewOverlay"></div>
        <div class="modal-content quick-view-modal-content">
            <button class="modal-close" id="quickViewClose"><i class="fas fa-times"></i></button>
            <div class="quick-view-content" id="quickViewContent">
                <!-- Content loaded dynamically -->
            </div>
        </div>
    </div>

    <!-- Size Guide Modal -->
    <div class="modal" id="sizeGuideModal">
        <div class="modal-overlay"></div>
        <div class="modal-content size-guide-modal">
            <button class="modal-close"><i class="fas fa-times"></i></button>
            <h3>Size Guide</h3>
            <div class="size-guide-content">
                <h4>Clothing Size Chart</h4>
                <table class="size-table">
                    <thead>
                        <tr>
                            <th>Size</th>
                            <th>Chest (in)</th>
                            <th>Waist (in)</th>
                            <th>Hips (in)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>S</td><td>36-38</td><td>30-32</td><td>36-38</td></tr>
                        <tr><td>M</td><td>38-40</td><td>32-34</td><td>38-40</td></tr>
                        <tr><td>L</td><td>40-42</td><td>34-36</td><td>40-42</td></tr>
                        <tr><td>XL</td><td>42-44</td><td>36-38</td><td>42-44</td></tr>
                        <tr><td>XXL</td><td>44-46</td><td>38-40</td><td>44-46</td></tr>
                    </tbody>
                </table>
                <p class="size-note">Measure yourself and compare to the chart above. When in doubt, size up.</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
        // Update wishlist and cart badges on load
        document.addEventListener('DOMContentLoaded', function() {
            updateCartBadge(<?php echo getCartCount(); ?>);
        });

        // Newsletter subscription
        async function subscribeNewsletter(event) {
            event.preventDefault();
            const email = document.getElementById('newsletterEmail').value;
            const successDiv = document.getElementById('newsletterSuccess');
            const errorDiv = document.getElementById('newsletterError');
            const form = document.querySelector('.newsletter-form');

            successDiv.style.display = 'none';
            errorDiv.style.display = 'none';

            try {
                const response = await fetch('<?php echo SITE_URL; ?>/api/newsletter.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'email=' + encodeURIComponent(email)
                });
                const data = await response.json();

                if (data.success) {
                    successDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                    successDiv.style.display = 'block';
                    form.reset();
                } else {
                    errorDiv.textContent = data.message;
                    errorDiv.style.display = 'block';
                }
            } catch(e) {
                errorDiv.textContent = 'Something went wrong. Please try again.';
                errorDiv.style.display = 'block';
            }
        }
    </script>
    <?php if (isset($extraScripts)): ?>
        <?php echo $extraScripts; ?>
    <?php endif; ?>
</body>
</html>
