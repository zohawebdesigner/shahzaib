<?php
/**
 * Template Name: Sign Up
 */

if ( is_user_logged_in() ) {
    wp_redirect( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ?: home_url( '/' ) );
    exit;
}

get_header();
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-card" data-anim="fade-up">
            <div class="auth-card__header">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="auth-card__logo">
                    <svg width="36" height="36" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="var(--clr-primary)"/>
                        <path d="M10 16L14 20L22 12" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <h1 class="auth-card__title">Create an Account</h1>
                <p class="auth-card__subtitle">Sign up to order your vehicle report</p>
            </div>

            <form class="auth-form" name="registerform" id="vehicle-signup-form" action="<?php echo esc_url( site_url( 'wp-login.php?action=register', 'login_post' ) ); ?>" method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" name="first_name" id="first_name" class="form-input" placeholder="John" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" name="last_name" id="last_name" class="form-input" placeholder="Smith" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="user_login" class="form-label">Username</label>
                    <input type="text" name="user_login" id="user_login" class="form-input" placeholder="Choose a username" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="user_email" class="form-label">Email Address</label>
                    <input type="email" name="user_email" id="user_email" class="form-input" placeholder="you@email.co.uk" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="user_pass" class="form-label">Password</label>
                    <div class="form-input-wrap">
                        <input type="password" name="user_pass" id="user_pass" class="form-input" placeholder="Create a password" required autocomplete="new-password">
                        <button type="button" class="form-input__toggle" aria-label="Toggle password visibility" data-toggle-password="user_pass">
                            <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="terms" required>
                        <span class="form-checkbox__mark"></span>
                        I agree to the <a href="#" target="_blank">Terms of Service</a> and <a href="#" target="_blank">Privacy Policy</a>
                    </label>
                </div>

                <input type="hidden" name="redirect_to" value="<?php echo esc_url( home_url( '/login' ) ); ?>">

                <button type="submit" name="wp-submit" class="btn btn--primary btn--lg btn--full">
                    Create Account
                </button>
            </form>

            <div class="auth-card__footer">
                <p>Already have an account? <a href="<?php echo esc_url( home_url( '/login' ) ); ?>">Log in</a></p>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
