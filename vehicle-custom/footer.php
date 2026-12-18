</main><!-- .site-main -->

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/logo.webp' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="logo-img">
                </a>
                <p>UK vehicle history reports for private buyers and independent dealers. One payment, one readable PDF.</p>
                <p style="margin-top:8px; font-size:0.8rem;">Independent vehicle data service. Not affiliated with DVLA or DVSA.</p>
            </div>

            <div class="footer-col">
                <h4>Services</h4>
                <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>">Vehicle check</a>
                <a href="<?php echo esc_url( home_url( '/#inspection' ) ); ?>">Inspection report</a>
                <a href="<?php echo esc_url( home_url( '/financing' ) ); ?>">Vehicle financing</a>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a>
            </div>

            <div class="footer-col">
                <h4>Support</h4>
                <a href="mailto:info@motorvalidate.co.uk">General enquiries</a>
                <?php if ( is_user_logged_in() ) : ?>
                    <a href="<?php echo esc_url( vehicle_get_myaccount_url() ); ?>">My Account</a>
                <?php else : ?>
                    <a href="<?php echo esc_url( vehicle_get_myaccount_url() ); ?>">Log In / Register</a>
                <?php endif; ?>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Live chat</a>
            </div>

            <div class="footer-col">
                <h4>Contact</h4>
                <a href="mailto:info@motorvalidate.co.uk">info@motorvalidate.co.uk</a>
                <a>85 Great Portland Street, First Floor, London, W1W 7LT</a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</span>
            <div class="footer-legal">
                <a href="#">Privacy policy</a>
                <a href="#">Terms and conditions</a>
            </div>
        </div>
        <p style="font-size:0.72rem; color:var(--text-muted); margin-top:16px; text-align:center;">Reports are compiled by our team from available official and industry records at the time of the check.</p>
    </div>
</footer>

<!-- Scroll to top -->
<button class="scroll-top" aria-label="Back to top">
    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 14V4M4 8l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
