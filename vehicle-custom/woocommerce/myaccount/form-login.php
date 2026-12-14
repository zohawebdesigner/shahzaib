<?php
/**
 * Login / Registration Form — WooCommerce Template Override
 * Styled to match the Vehicle Report UK auth card design.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package vehicle-custom
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

do_action( 'woocommerce_before_customer_login_form' );
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-layout" id="customerLoginForm">

            <?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

            <!-- Two-column layout: Login + Register -->
            <div class="auth-columns">

                <!-- Login Column -->
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h2 class="auth-card__title">Welcome Back</h2>
                        <p class="auth-card__subtitle">Log in to your account to continue.</p>
                    </div>

                    <form class="woocommerce-form woocommerce-form-login login" method="post">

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

                        <button type="submit" class="btn btn--primary btn--full" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>">
                            <?php esc_html_e( 'Log in', 'woocommerce' ); ?>
                        </button>

                        <?php do_action( 'woocommerce_login_form_end' ); ?>

                    </form>
                </div>

                <!-- Register Column -->
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h2 class="auth-card__title">Create Account</h2>
                        <p class="auth-card__subtitle">Sign up to order your vehicle report.</p>
                    </div>

                    <form method="post" class="woocommerce-form woocommerce-form-register register" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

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

                        <button type="submit" class="btn btn--primary btn--full" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>">
                            <?php esc_html_e( 'Register', 'woocommerce' ); ?>
                        </button>

                        <?php do_action( 'woocommerce_register_form_end' ); ?>

                    </form>
                </div>

            </div>

            <?php else : ?>

            <!-- Single column: Login only -->
            <div class="auth-card auth-card--center">
                <div class="auth-card__header">
                    <h2 class="auth-card__title">Welcome Back</h2>
                    <p class="auth-card__subtitle">Log in to your account to continue.</p>
                </div>

                <form class="woocommerce-form woocommerce-form-login login" method="post">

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

                    <button type="submit" class="btn btn--primary btn--full" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>">
                        <?php esc_html_e( 'Log in', 'woocommerce' ); ?>
                    </button>

                    <?php do_action( 'woocommerce_login_form_end' ); ?>

                </form>
            </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
