<?php
/**
 * Login / Registration Form — WooCommerce Template Override
 * Professional split-panel design matching the MotorValidate brand.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package vehicle-custom
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* Signing up is core to this site's purchase flow (check a reg number →
 * create an account → checkout), so the Create Account tab is always
 * shown here regardless of the separate WooCommerce admin setting
 * "Enable customer registration on the My Account page". */
$vehicle_registration_enabled = true;

do_action( 'woocommerce_before_customer_login_form' );
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-shell" id="customerLoginForm">

            <!-- Brand panel -->
            <div class="auth-brand-panel">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/logo.webp' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="logo-img">
                </a>
                <div class="auth-brand-copy">
                    <h2>One registration. One readable report.</h2>
                    <p>Sign in to pick up where you left off, or create a free account to order your first vehicle history check.</p>
                </div>
                <div class="auth-brand-points">
                    <div class="auth-brand-point">
                        <svg viewBox="0 0 18 18" fill="none"><path d="M9 1.5l5.25 2.25v4.5c0 3.75-2.25 6.75-5.25 8.25-3-1.5-5.25-4.5-5.25-8.25v-4.5L9 1.5z"/></svg>
                        Secure WooCommerce checkout
                    </div>
                    <div class="auth-brand-point">
                        <svg viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="7"/><path d="M9 5v4l2.5 1.5"/></svg>
                        Track every report you've ordered
                    </div>
                    <div class="auth-brand-point">
                        <svg viewBox="0 0 18 18" fill="none"><path d="M3 9l4.5 4.5L15 4.5"/></svg>
                        No subscription, ever
                    </div>
                </div>
            </div>

            <!-- Form panel -->
            <div class="auth-form-panel">

                <?php if ( $vehicle_registration_enabled ) : ?>
                    <div class="auth-tabs">
                        <a href="#" class="auth-tab is-active" data-auth-tab="login">Log In</a>
                        <a href="#" class="auth-tab" data-auth-tab="register">Create Account</a>
                    </div>
                <?php endif; ?>

                <!-- Login -->
                <div class="auth-card" data-auth-panel="login">
                    <div class="auth-card__header">
                        <h2 class="auth-card__title">Welcome back</h2>
                        <p class="auth-card__subtitle">Log in to your account to continue.</p>
                    </div>

                    <form class="woocommerce-form woocommerce-form-login login auth-form" method="post">

                        <?php do_action( 'woocommerce_login_form_start' ); ?>

                        <div class="form-group">
                            <label for="username" class="form-label"><?php esc_html_e( 'Username or email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
                            <input type="text" class="form-input" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" />
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
                            <input class="form-input" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
                        </div>

                        <?php do_action( 'woocommerce_login_form' ); ?>

                        <div class="form-group form-group--inline">
                            <label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                                <input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
                                <span><?php esc_html_e( 'Remember me', 'woocommerce' ); ?></span>
                            </label>
                            <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="auth-card__link">Forgot password?</a>
                        </div>

                        <?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>

                        <button type="submit" class="auth-submit" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>">
                            <?php esc_html_e( 'Log in', 'woocommerce' ); ?>
                        </button>

                        <?php do_action( 'woocommerce_login_form_end' ); ?>

                    </form>

                    <?php if ( $vehicle_registration_enabled ) : ?>
                        <p class="auth-switch">New here? <a href="#" data-auth-switch="register">Create an account</a></p>
                    <?php endif; ?>
                </div>

                <?php if ( $vehicle_registration_enabled ) : ?>
                <!-- Register -->
                <div class="auth-card" data-auth-panel="register" style="display:none;">
                    <div class="auth-card__header">
                        <h2 class="auth-card__title">Create your account</h2>
                        <p class="auth-card__subtitle">Sign up to order your vehicle report.</p>
                    </div>

                    <form method="post" class="woocommerce-form woocommerce-form-register register auth-form" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

                        <?php do_action( 'woocommerce_register_form_start' ); ?>

                        <?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
                            <div class="form-group">
                                <label for="reg_username" class="form-label"><?php esc_html_e( 'Username', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
                                <input type="text" class="form-input" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" />
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="reg_email" class="form-label"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
                            <input type="email" class="form-input" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required aria-required="true" />
                        </div>

                        <?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
                            <div class="form-group">
                                <label for="reg_password" class="form-label"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
                                <input type="password" class="form-input" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
                            </div>
                        <?php endif; ?>

                        <?php do_action( 'woocommerce_register_form' ); ?>

                        <?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>

                        <button type="submit" class="auth-submit" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>">
                            <?php esc_html_e( 'Create account', 'woocommerce' ); ?>
                        </button>

                        <?php do_action( 'woocommerce_register_form_end' ); ?>

                    </form>

                    <p class="auth-switch">Already registered? <a href="#" data-auth-switch="login">Log in</a></p>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php if ( $vehicle_registration_enabled ) : ?>
<script>
(function () {
    var tabs = document.querySelectorAll('[data-auth-tab]');
    var switches = document.querySelectorAll('[data-auth-switch]');
    var panels = document.querySelectorAll('[data-auth-panel]');

    function showPanel(name) {
        panels.forEach(function (p) {
            p.style.display = p.getAttribute('data-auth-panel') === name ? '' : 'none';
        });
        tabs.forEach(function (t) {
            t.classList.toggle('is-active', t.getAttribute('data-auth-tab') === name);
        });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            showPanel(tab.getAttribute('data-auth-tab'));
        });
    });

    switches.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            showPanel(link.getAttribute('data-auth-switch'));
        });
    });

    <?php if ( ! empty( $_GET['register'] ) || ! empty( $_POST['register'] ) ) : ?>
    showPanel('register');
    <?php endif; ?>
})();
</script>
<?php endif; ?>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
