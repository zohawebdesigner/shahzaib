</main><!-- .site-main -->

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer__grid">
            <!-- Brand Column -->
            <div class="footer__col footer__col--brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer__logo">
                    <span class="footer__logo-icon">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                            <rect width="32" height="32" rx="8" fill="var(--clr-primary)"/>
                            <path d="M10 16L14 20L22 12" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="footer__logo-text">VehicleReport<span class="nav__logo-accent">.uk</span></span>
                </a>
                <p class="footer__tagline">Straightforward vehicle history reports for UK motorists. Making informed vehicle decisions simple.</p>
            </div>

            <!-- Quick Links -->
            <div class="footer__col">
                <h4 class="footer__heading">Quick Links</h4>
                <ul class="footer__links">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a></li>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="footer__col">
                <h4 class="footer__heading">Support</h4>
                <ul class="footer__links">
                    <?php if ( ! is_user_logged_in() ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/login' ) ); ?>">Log In</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/signup' ) ); ?>">Create Account</a></li>
                    <?php else : ?>
                        <li><a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>">My Account</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Help &amp; Support</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer__col">
                <h4 class="footer__heading">Contact</h4>
                <ul class="footer__contact">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>[Your UK Business Address]<br>[City, Postcode]</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>[Your UK Phone Number]</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <span>[your@email.co.uk]</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer__bottom">
            <p>&copy; <?php echo date( 'Y' ); ?> VehicleReport.uk — All rights reserved.</p>
            <p class="footer__company">[Your Company Name Ltd] &middot; Company No. [Your Company Number] &middot; Registered in England &amp; Wales</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
