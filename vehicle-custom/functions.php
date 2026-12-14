<?php
/**
 * Vehicle Custom Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'VEHICLE_THEME_VERSION', '1.0.0' );
define( 'VEHICLE_THEME_DIR', get_template_directory() );
define( 'VEHICLE_THEME_URI', get_template_directory_uri() );


/* ── Theme Setup ── */
function vehicle_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    add_theme_support( 'woocommerce' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'vehicle-custom' ),
        'footer'  => __( 'Footer Menu', 'vehicle-custom' ),
    ) );
}
add_action( 'after_setup_theme', 'vehicle_theme_setup' );


/* ── Enqueue Styles & Scripts ── */
function vehicle_enqueue_assets() {
    wp_enqueue_style(
        'vehicle-google-fonts',
        'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'vehicle-main-style',
        VEHICLE_THEME_URI . '/assets/css/main.css',
        array(),
        VEHICLE_THEME_VERSION
    );

    wp_enqueue_style(
        'vehicle-style',
        get_stylesheet_uri(),
        array( 'vehicle-main-style' ),
        VEHICLE_THEME_VERSION
    );

    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        array(),
        '3.12.5',
        true
    );

    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        array( 'gsap' ),
        '3.12.5',
        true
    );

    wp_enqueue_script(
        'vehicle-main-js',
        VEHICLE_THEME_URI . '/assets/js/main.js',
        array( 'gsap', 'gsap-scrolltrigger' ),
        VEHICLE_THEME_VERSION,
        true
    );

    wp_localize_script( 'vehicle-main-js', 'vehicleAjax', array(
        'ajaxUrl'            => admin_url( 'admin-ajax.php' ),
        'signupNonce'        => wp_create_nonce( 'vehicle_signup' ),
        'loginNonce'         => wp_create_nonce( 'vehicle_login' ),
        'contactNonce'       => wp_create_nonce( 'vehicle_contact' ),
        'forgotNonce'        => wp_create_nonce( 'vehicle_forgot_password' ),
        'addToCartNonce'     => wp_create_nonce( 'vehicle_add_to_cart' ),
        'isLoggedIn'         => is_user_logged_in(),
        'loginUrl'           => vehicle_get_myaccount_url(),
        'signupUrl'          => vehicle_get_myaccount_url(),
        'myAccountUrl'       => vehicle_get_myaccount_url(),
        'homeUrl'            => home_url( '/' ),
        'checkoutUrl'        => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
    ) );
}
add_action( 'wp_enqueue_scripts', 'vehicle_enqueue_assets' );


/* ── Custom Page Templates ── */
function vehicle_add_page_templates( $templates ) {
    $templates['page-about.php']           = 'About Us';
    $templates['page-contact.php']         = 'Contact';
    $templates['page-login.php']           = 'Login';
    $templates['page-signup.php']          = 'Sign Up';
    $templates['page-forgot-password.php'] = 'Forgot Password';
    return $templates;
}
add_filter( 'theme_page_templates', 'vehicle_add_page_templates' );


/* ── Body Classes ── */
function vehicle_body_classes( $classes ) {
    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }
    if ( function_exists( 'is_account_page' ) && is_account_page() ) {
        $classes[] = 'is-myaccount-page';
    }
    return $classes;
}
add_filter( 'body_class', 'vehicle_body_classes' );


/* ── WooCommerce My Account URL Helper ── */
function vehicle_get_myaccount_url() {
    if ( function_exists( 'wc_get_page_id' ) ) {
        $page_id = wc_get_page_id( 'myaccount' );
        if ( $page_id > 0 ) {
            return get_permalink( $page_id );
        }
    }
    return wp_login_url();
}


/* ── Excerpt Length ── */
function vehicle_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'vehicle_excerpt_length' );


/* ═══════════════════════════════════════════
   AUTHENTICATION — AJAX HANDLERS
   ═══════════════════════════════════════════ */

/* ── Signup ── */
function vehicle_handle_signup() {
    check_ajax_referer( 'vehicle_signup', 'nonce' );

    $first_name       = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
    $last_name        = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
    $username         = sanitize_user( wp_unslash( $_POST['username'] ?? '' ) );
    $email            = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ( empty( $first_name ) || empty( $last_name ) || empty( $username ) || empty( $email ) || empty( $password ) ) {
        wp_send_json_error( array( 'message' => 'All fields are required.' ) );
    }

    if ( strlen( $username ) < 3 ) {
        wp_send_json_error( array( 'message' => 'Username must be at least 3 characters.' ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }

    if ( strlen( $password ) < 8 ) {
        wp_send_json_error( array( 'message' => 'Password must be at least 8 characters.' ) );
    }

    if ( $password !== $password_confirm ) {
        wp_send_json_error( array( 'message' => 'Passwords do not match.' ) );
    }

    if ( username_exists( $username ) ) {
        wp_send_json_error( array( 'message' => 'This username is already taken.' ) );
    }

    if ( email_exists( $email ) ) {
        wp_send_json_error( array( 'message' => 'An account with this email already exists.' ) );
    }

    $user_id = wp_create_user( $username, $password, $email );

    if ( is_wp_error( $user_id ) ) {
        wp_send_json_error( array( 'message' => $user_id->get_error_message() ) );
    }

    wp_update_user( array(
        'ID'         => $user_id,
        'first_name' => $first_name,
        'last_name'  => $last_name,
    ) );

    $creds = array(
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => true,
    );
    $signon = wp_signon( $creds, is_ssl() );

    if ( is_wp_error( $signon ) ) {
        wp_send_json_success( array(
            'message'  => 'Account created. Please log in.',
            'redirect' => home_url( '/login' ),
        ) );
    }

    wp_set_current_user( $user_id );

    wp_send_json_success( array(
        'message'  => 'Account created successfully! Redirecting…',
        'redirect' => home_url( '/' ),
    ) );
}
add_action( 'wp_ajax_nopriv_vehicle_signup', 'vehicle_handle_signup' );


/* ── Login ── */
function vehicle_handle_login() {
    check_ajax_referer( 'vehicle_login', 'nonce' );

    $login    = sanitize_text_field( wp_unslash( $_POST['login'] ?? '' ) );
    $password = $_POST['password'] ?? '';
    $remember = ! empty( $_POST['remember'] );

    if ( empty( $login ) || empty( $password ) ) {
        wp_send_json_error( array( 'message' => 'Please enter your username or email and password.' ) );
    }

    $creds = array(
        'user_login'    => $login,
        'user_password' => $password,
        'remember'      => $remember,
    );

    $user = wp_signon( $creds, is_ssl() );

    if ( is_wp_error( $user ) ) {
        $code = $user->get_error_code();
        if ( in_array( $code, array( 'invalid_username', 'invalid_email' ), true ) ) {
            wp_send_json_error( array( 'message' => 'No account found with that username or email.' ) );
        }
        wp_send_json_error( array( 'message' => 'Incorrect password. Please try again.' ) );
    }

    wp_set_current_user( $user->ID );

    wp_send_json_success( array(
        'message'  => 'Login successful! Redirecting…',
        'redirect' => home_url( '/' ),
    ) );
}
add_action( 'wp_ajax_nopriv_vehicle_login', 'vehicle_handle_login' );


/* ── Forgot Password ── */
function vehicle_handle_forgot_password() {
    check_ajax_referer( 'vehicle_forgot_password', 'nonce' );

    $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

    if ( empty( $email ) || ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }

    $generic_msg = 'If an account exists with that email, we\'ve sent a password reset link.';

    $user = get_user_by( 'email', $email );
    if ( ! $user ) {
        wp_send_json_success( array( 'message' => $generic_msg ) );
        return;
    }

    $key = get_password_reset_key( $user );

    if ( is_wp_error( $key ) ) {
        wp_send_json_error( array( 'message' => 'Could not generate reset link. Please try again later.' ) );
    }

    $reset_url = network_site_url( 'wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode( $user->user_login ), 'login' );

    $subject = 'Password Reset — ' . get_bloginfo( 'name' );
    $body    = '<p>Hello ' . esc_html( $user->first_name ?: $user->user_login ) . ',</p>';
    $body   .= '<p>We received a request to reset your password. Click the link below to set a new one:</p>';
    $body   .= '<p><a href="' . esc_url( $reset_url ) . '">Reset Your Password</a></p>';
    $body   .= '<p>If you didn\'t request this, you can safely ignore this email.</p>';
    $body   .= '<p>— ' . get_bloginfo( 'name' ) . '</p>';

    $headers = array( 'Content-Type: text/html; charset=UTF-8' );
    wp_mail( $user->user_email, $subject, $body, $headers );

    wp_send_json_success( array( 'message' => $generic_msg ) );
}
add_action( 'wp_ajax_nopriv_vehicle_forgot_password', 'vehicle_handle_forgot_password' );


/* ── Contact Form ── */
function vehicle_handle_contact() {
    check_ajax_referer( 'vehicle_contact', 'nonce' );

    $name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
    $email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? 'Website Enquiry' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }

    $to      = get_option( 'admin_email' );
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    $body  = '<h2>New Contact Enquiry</h2>';
    $body .= '<p><strong>Name:</strong> ' . esc_html( $name ) . '</p>';
    $body .= '<p><strong>Email:</strong> ' . esc_html( $email ) . '</p>';
    $body .= '<p><strong>Subject:</strong> ' . esc_html( $subject ) . '</p>';
    $body .= '<p><strong>Message:</strong></p>';
    $body .= '<p>' . nl2br( esc_html( $message ) ) . '</p>';

    $sent = wp_mail( $to, 'Contact: ' . $subject, $body, $headers );

    if ( ! $sent ) {
        wp_send_json_error( array( 'message' => 'There was a problem sending your message. Please try again or email us directly.' ) );
    }

    wp_send_json_success( array( 'message' => 'Thank you! Your message has been sent. We\'ll be in touch shortly.' ) );
}
add_action( 'wp_ajax_vehicle_contact', 'vehicle_handle_contact' );
add_action( 'wp_ajax_nopriv_vehicle_contact', 'vehicle_handle_contact' );


/* ═══════════════════════════════════════════
   WOOCOMMERCE — PRODUCT & ORDER INTEGRATION
   ═══════════════════════════════════════════ */

/* ── Admin Setting: Select Report Product ── */
function vehicle_register_settings() {
    register_setting( 'general', 'vehicle_report_product_id', array(
        'type'              => 'integer',
        'sanitize_callback' => 'absint',
        'default'           => 0,
    ) );

    add_settings_field(
        'vehicle_report_product_id',
        'Vehicle Report Product',
        'vehicle_render_product_setting',
        'general',
        'default'
    );

    register_setting( 'general', 'vehicle_contact_form_shortcode', array(
        'type'              => 'string',
        'sanitize_callback' => 'wp_kses_post',
        'default'           => '',
    ) );

    add_settings_field(
        'vehicle_contact_form_shortcode',
        'Contact Form Shortcode',
        'vehicle_render_contact_form_setting',
        'general',
        'default'
    );
}
add_action( 'admin_init', 'vehicle_register_settings' );

function vehicle_render_product_setting() {
    $selected = get_option( 'vehicle_report_product_id', 0 );

    if ( ! class_exists( 'WooCommerce' ) ) {
        echo '<p>WooCommerce is not active. Please activate WooCommerce to select a report product.</p>';
        return;
    }

    $products = wc_get_products( array(
        'status' => 'publish',
        'limit'  => 100,
        'type'   => 'simple',
    ) );

    echo '<select name="vehicle_report_product_id">';
    echo '<option value="0">— Select a product —</option>';
    foreach ( $products as $product ) {
        printf(
            '<option value="%d"%s>%s (£%s)</option>',
            $product->get_id(),
            selected( $selected, $product->get_id(), false ),
            esc_html( $product->get_name() ),
            esc_html( $product->get_price() )
        );
    }
    echo '</select>';
    echo '<p class="description">Select the WooCommerce product that represents a vehicle history report. Create the product manually in WooCommerce &gt; Products first.</p>';
}

function vehicle_render_contact_form_setting() {
    $shortcode = get_option( 'vehicle_contact_form_shortcode', '' );
    printf(
        '<input type="text" name="vehicle_contact_form_shortcode" value="%s" class="regular-text" placeholder="[wpforms id=&quot;123&quot;]" />',
        esc_attr( $shortcode )
    );
    echo '<p class="description">Paste the WPForms or Contact Form 7 shortcode here. Leave blank to use the built-in contact form.</p>';
}


function vehicle_admin_notice_no_product() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }

    $product_id = get_option( 'vehicle_report_product_id', 0 );
    if ( $product_id && get_post_status( $product_id ) === 'publish' ) {
        return;
    }

    $screen = get_current_screen();
    if ( $screen && in_array( $screen->id, array( 'options-general', 'dashboard' ), true ) ) {
        echo '<div class="notice notice-warning"><p>';
        echo '<strong>Vehicle Report:</strong> No report product is configured. ';
        echo 'Go to <a href="' . esc_url( admin_url( 'options-general.php' ) ) . '">Settings &gt; General</a> and select a product under "Vehicle Report Product".';
        echo '</p></div>';
    }
}
add_action( 'admin_notices', 'vehicle_admin_notice_no_product' );


/* ── Validate UK Registration Number Format (Server-Side) ── */
function vehicle_validate_reg_number( $reg ) {
    $reg = strtoupper( preg_replace( '/[^A-Za-z0-9]/', '', $reg ) );

    if ( strlen( $reg ) < 2 || strlen( $reg ) > 7 ) {
        return false;
    }

    return $reg;
}


/* ── Transfer Cookie Reg to WC Session After Login ── */
function vehicle_transfer_reg_to_session( $user_login, $user ) {
    if ( ! function_exists( 'WC' ) || ! WC()->session ) {
        return;
    }

    $session_reg = WC()->session->get( 'vehicle_reg_number', '' );
    if ( ! empty( $session_reg ) ) {
        return;
    }

    if ( ! empty( $_COOKIE['vehicle_reg_number'] ) ) {
        $cookie_reg = sanitize_text_field( wp_unslash( $_COOKIE['vehicle_reg_number'] ) );
        $validated  = vehicle_validate_reg_number( $cookie_reg );
        if ( $validated ) {
            WC()->session->set( 'vehicle_reg_number', $validated );
        }
    }
}
add_action( 'wp_login', 'vehicle_transfer_reg_to_session', 10, 2 );


/* ── Add Report to Cart via AJAX ── */
function vehicle_add_report_to_cart() {
    check_ajax_referer( 'vehicle_add_to_cart', 'nonce' );

    if ( ! class_exists( 'WooCommerce' ) ) {
        wp_send_json_error( array( 'message' => 'Shop is not available at the moment.' ) );
    }

    $reg_number = sanitize_text_field( wp_unslash( $_POST['reg_number'] ?? '' ) );
    $reg_number = vehicle_validate_reg_number( $reg_number );

    if ( ! $reg_number ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid UK registration number.' ) );
    }

    $product_id = get_option( 'vehicle_report_product_id' );
    if ( ! $product_id || get_post_status( $product_id ) !== 'publish' ) {
        wp_send_json_error( array( 'message' => 'Report product not found. Please contact support.' ) );
    }

    WC()->cart->empty_cart();

    if ( WC()->session ) {
        WC()->session->set( 'vehicle_reg_number', $reg_number );
    }

    $cart_item_key = WC()->cart->add_to_cart( $product_id );

    if ( ! $cart_item_key ) {
        wp_send_json_error( array( 'message' => 'Could not add report to cart. Please try again.' ) );
    }

    wp_send_json_success( array(
        'message'     => 'Redirecting to checkout…',
        'checkoutUrl' => wc_get_checkout_url(),
    ) );
}
add_action( 'wp_ajax_vehicle_add_to_cart', 'vehicle_add_report_to_cart' );
add_action( 'wp_ajax_nopriv_vehicle_add_to_cart', 'vehicle_add_report_to_cart' );


/* ── Display Reg Number on Checkout Page ── */
function vehicle_checkout_reg_display() {
    $reg = '';

    if ( function_exists( 'WC' ) && WC()->session ) {
        $reg = WC()->session->get( 'vehicle_reg_number', '' );
    }

    if ( empty( $reg ) && ! empty( $_COOKIE['vehicle_reg_number'] ) ) {
        $cookie_reg = sanitize_text_field( wp_unslash( $_COOKIE['vehicle_reg_number'] ) );
        $reg = vehicle_validate_reg_number( $cookie_reg );
        if ( $reg && function_exists( 'WC' ) && WC()->session ) {
            WC()->session->set( 'vehicle_reg_number', $reg );
        }
    }

    if ( empty( $reg ) ) {
        return;
    }
    ?>
    <div class="vehicle-checkout-reg">
        <h3>Vehicle Registration</h3>
        <div class="vehicle-checkout-reg__plate">
            <span class="vehicle-checkout-reg__badge">GB</span>
            <span class="vehicle-checkout-reg__number"><?php echo esc_html( $reg ); ?></span>
        </div>
        <p class="vehicle-checkout-reg__note">This registration number will be attached to your order.</p>
    </div>
    <?php
}
add_action( 'woocommerce_before_order_notes', 'vehicle_checkout_reg_display' );


/* ── Save Reg Number as Order Meta (WC session is authoritative) ── */
function vehicle_save_order_reg_meta( $order, $data ) {
    $reg = '';

    if ( function_exists( 'WC' ) && WC()->session ) {
        $reg = WC()->session->get( 'vehicle_reg_number', '' );
    }

    if ( empty( $reg ) && ! empty( $_COOKIE['vehicle_reg_number'] ) ) {
        $cookie_reg = sanitize_text_field( wp_unslash( $_COOKIE['vehicle_reg_number'] ) );
        $reg = vehicle_validate_reg_number( $cookie_reg );
    }

    if ( ! empty( $reg ) ) {
        $validated = vehicle_validate_reg_number( $reg );
        if ( $validated ) {
            $order->update_meta_data( '_vehicle_reg_number', $validated );
        }
    }
}
add_action( 'woocommerce_checkout_create_order', 'vehicle_save_order_reg_meta', 10, 2 );


/* ── Clear Stored Reg After Successful Order ── */
function vehicle_clear_reg_after_order( $order_id ) {
    if ( function_exists( 'WC' ) && WC()->session ) {
        WC()->session->set( 'vehicle_reg_number', '' );
    }
    setcookie( 'vehicle_reg_number', '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), false );
}
add_action( 'woocommerce_thankyou', 'vehicle_clear_reg_after_order' );


/* ── Display Reg on Thank-You Page ── */
function vehicle_thankyou_reg_display( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        return;
    }

    $reg = $order->get_meta( '_vehicle_reg_number' );
    if ( empty( $reg ) ) {
        return;
    }
    ?>
    <div class="vehicle-thankyou-reg">
        <p class="vehicle-thankyou-reg__label">Vehicle Registration Number</p>
        <div class="vehicle-thankyou-reg__plate">
            <span class="vehicle-thankyou-reg__badge">GB</span>
            <span class="vehicle-thankyou-reg__number"><?php echo esc_html( $reg ); ?></span>
        </div>
        <p class="vehicle-thankyou-reg__note">Our team will prepare your report and send it to your email address.</p>
    </div>
    <?php
}
add_action( 'woocommerce_thankyou', 'vehicle_thankyou_reg_display' );


/* ── Display Reg in Admin Order Detail ── */
function vehicle_admin_order_reg_display( $order ) {
    $reg = $order->get_meta( '_vehicle_reg_number' );
    if ( empty( $reg ) ) {
        return;
    }

    echo '<div style="margin-top:16px;padding:12px 16px;background:#fefb00;border:2px solid #111;border-radius:6px;display:inline-block;">';
    echo '<strong>Vehicle Registration:</strong> ';
    echo '<span style="font-family:monospace;font-size:1.15em;font-weight:bold;letter-spacing:0.08em;">' . esc_html( $reg ) . '</span>';
    echo '</div>';
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'vehicle_admin_order_reg_display' );


/* ── Add Reg Column to Admin Orders List ── */
function vehicle_admin_orders_column( $columns ) {
    $reordered = array();
    foreach ( $columns as $key => $label ) {
        $reordered[ $key ] = $label;
        if ( $key === 'order_status' ) {
            $reordered['vehicle_reg'] = 'Vehicle Reg';
        }
    }
    return $reordered;
}
add_filter( 'manage_edit-shop_order_columns', 'vehicle_admin_orders_column' );

function vehicle_admin_orders_column_content( $column, $post_id ) {
    if ( $column !== 'vehicle_reg' ) {
        return;
    }
    $order = wc_get_order( $post_id );
    $reg   = $order ? $order->get_meta( '_vehicle_reg_number' ) : '';
    if ( $reg ) {
        echo '<span style="font-family:monospace;font-weight:bold;letter-spacing:0.05em;">' . esc_html( $reg ) . '</span>';
    } else {
        echo '—';
    }
}
add_action( 'manage_shop_order_posts_custom_column', 'vehicle_admin_orders_column_content', 10, 2 );


/* ── Include Reg Number in WooCommerce Order Emails ── */
function vehicle_email_reg_number( $order, $sent_to_admin, $plain_text ) {
    $reg = $order->get_meta( '_vehicle_reg_number' );
    if ( empty( $reg ) ) {
        return;
    }

    if ( $plain_text ) {
        echo "\nVehicle Registration: " . esc_html( $reg ) . "\n";
        return;
    }

    echo '<div style="margin:16px 0;padding:16px;background:#fefb00;border:2px solid #111;border-radius:8px;text-align:center;">';
    echo '<p style="margin:0 0 4px;font-size:12px;color:#555;">Vehicle Registration Number</p>';
    echo '<p style="margin:0;font-family:monospace;font-size:20px;font-weight:bold;letter-spacing:0.08em;color:#111;">' . esc_html( $reg ) . '</p>';
    echo '</div>';
}
add_action( 'woocommerce_email_after_order_table', 'vehicle_email_reg_number', 10, 3 );


/* ── WooCommerce My Account: redirect after login to home or checkout ── */
function vehicle_wc_login_redirect( $redirect, $user ) {
    if ( function_exists( 'WC' ) && WC()->session && WC()->session->get( 'vehicle_reg_number' ) ) {
        return wc_get_checkout_url();
    }

    if ( isset( $_COOKIE['vehicle_reg_number'] ) && ! empty( $_COOKIE['vehicle_reg_number'] ) ) {
        return home_url( '/' );
    }

    return $redirect;
}
add_filter( 'woocommerce_login_redirect', 'vehicle_wc_login_redirect', 10, 2 );
add_filter( 'woocommerce_registration_redirect', 'vehicle_wc_login_redirect', 10, 2 );


/* ── Redirect wp-login.php to WooCommerce My Account ── */
function vehicle_redirect_login_page() {
    $page = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';

    if ( strpos( $page, 'wp-login.php' ) === false ) {
        return;
    }

    if ( is_user_logged_in() && strpos( $page, 'action=logout' ) === false ) {
        wp_safe_redirect( home_url( '/' ) );
        exit;
    }

    $myaccount_url = vehicle_get_myaccount_url();
    $action        = isset( $_GET['action'] ) ? $_GET['action'] : '';

    if ( empty( $action ) && $_SERVER['REQUEST_METHOD'] === 'GET' ) {
        wp_safe_redirect( $myaccount_url );
        exit;
    }

    if ( $action === 'register' ) {
        wp_safe_redirect( $myaccount_url );
        exit;
    }
}
add_action( 'init', 'vehicle_redirect_login_page' );
