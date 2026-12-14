<?php
/**
 * Template Name: Forgot Password
 */

if ( is_user_logged_in() ) {
    wp_redirect( home_url( '/' ) );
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
                <h1 class="auth-card__title">Reset Password</h1>
                <p class="auth-card__subtitle">Enter your email and we'll send you a link to reset your password</p>
            </div>

            <div class="form-message" id="forgotMessage" role="alert" aria-live="polite"></div>

            <form class="auth-form" id="vehicle-forgot-form" novalidate>
                <div class="form-group">
                    <label for="user_email" class="form-label">Email Address</label>
                    <input type="email" name="user_email" id="user_email" class="form-input" placeholder="you@email.co.uk" required autocomplete="email">
                </div>

                <button type="submit" class="btn btn--primary btn--lg btn--full" id="forgotSubmit">
                    <span class="btn__text">Send Reset Link</span>
                    <span class="btn__spinner"></span>
                </button>
            </form>

            <div class="auth-card__footer">
                <p>Remember your password? <a href="<?php echo esc_url( home_url( '/login' ) ); ?>">Log in</a></p>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
