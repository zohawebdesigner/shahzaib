<?php
/**
 * Vehicle Custom Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'VEHICLE_THEME_VERSION', '2.1.0' );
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
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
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
        'contactNonce'       => wp_create_nonce( 'vehicle_contact' ),
        'addToCartNonce'     => wp_create_nonce( 'vehicle_add_to_cart' ),
        'isLoggedIn'         => is_user_logged_in(),
        'loginUrl'           => vehicle_get_myaccount_url(),
        'signupUrl'          => add_query_arg( 'register', '1', vehicle_get_myaccount_url() ),
        'myAccountUrl'       => vehicle_get_myaccount_url(),
        'homeUrl'            => home_url( '/' ),
        'checkoutUrl'        => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
    ) );

    vehicle_enqueue_chat_widget();
}
add_action( 'wp_enqueue_scripts', 'vehicle_enqueue_assets' );


/* ── Chat Widget (separate Node.js assistant, see
 * General Settings > Chat Widget API URL) ──
 * The widget is a small bubble fixed to the bottom-right corner,
 * closed by default. It talks to a separately-hosted Node service —
 * nothing it calls runs inside WordPress. Leaving the API URL setting
 * blank hides the widget entirely rather than showing a broken one. */
function vehicle_enqueue_chat_widget() {
    $api_url = trim( (string) get_option( 'vehicle_chat_widget_api_url', '' ) );

    if ( empty( $api_url ) ) {
        return;
    }

    wp_enqueue_style(
        'vehicle-chat-widget',
        VEHICLE_THEME_URI . '/assets/css/chat-widget.css',
        array(),
        VEHICLE_THEME_VERSION
    );

    wp_enqueue_script(
        'vehicle-chat-widget',
        VEHICLE_THEME_URI . '/assets/js/chat-widget.js',
        array(),
        VEHICLE_THEME_VERSION,
        true
    );

    wp_add_inline_script(
        'vehicle-chat-widget',
        'window.MOTORVALIDATE_CHAT_API = ' . wp_json_encode( esc_url_raw( $api_url ) ) . ';',
        'before'
    );
}


/* ── Custom Page Templates ── */
function vehicle_add_page_templates( $templates ) {
    $templates['page-about.php']           = 'About Us';
    $templates['page-contact.php']         = 'Contact';
    $templates['page-vehicle-details.php'] = 'Vehicle Details';
    return $templates;
}
add_filter( 'theme_page_templates', 'vehicle_add_page_templates' );


/* ── Auto-create the About and Contact pages on theme activation ──
 * Without this, the "About"/"Contact" links in the menu 404 until
 * someone manually creates a Page with that slug in wp-admin and
 * assigns the matching template. Creating them here makes the
 * theme work immediately after activation. */
function vehicle_create_default_pages() {
    $pages = array(
        'about'   => array(
            'title'    => 'About',
            'template' => 'page-about.php',
        ),
        'contact' => array(
            'title'    => 'Contact',
            'template' => 'page-contact.php',
        ),
        'your-details' => array(
            'title'    => 'Your Details',
            'template' => 'page-vehicle-details.php',
        ),
    );

    foreach ( $pages as $slug => $page ) {
        $existing = get_page_by_path( $slug );

        if ( $existing instanceof WP_Post ) {
            update_post_meta( $existing->ID, '_wp_page_template', $page['template'] );
            continue;
        }

        $page_id = wp_insert_post( array(
            'post_title'   => $page['title'],
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ) );

        if ( $page_id && ! is_wp_error( $page_id ) ) {
            update_post_meta( $page_id, '_wp_page_template', $page['template'] );
        }
    }
}
add_action( 'after_switch_theme', 'vehicle_create_default_pages' );

/* Give the chat widget a working API URL immediately. add_option()
 * only writes the value if the option doesn't already exist, so this
 * never overwrites a URL the site owner later changes in Settings. */
function vehicle_create_default_chat_widget_option() {
    add_option( 'vehicle_chat_widget_api_url', 'https://chatgot-tit2.onrender.com/api/chat' );
}
add_action( 'after_switch_theme', 'vehicle_create_default_chat_widget_option' );

/* Also run once on normal init in case the theme was already active
 * when these defaults were added (e.g. updated from an older version
 * of the theme that didn't set them), without re-running every
 * request. The flag value is bumped whenever a new default page is
 * added, so an already-active site still picks it up. */
function vehicle_ensure_default_pages() {
    if ( get_option( 'vehicle_default_pages_checked' ) === '2' ) {
        return;
    }
    vehicle_create_default_pages();
    vehicle_create_default_chat_widget_option();
    update_option( 'vehicle_default_pages_checked', '2' );
}
add_action( 'init', 'vehicle_ensure_default_pages' );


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


/* ── "Your Details" page URL — the mandatory stop between sign-up/login
 * and checkout for every customer, signed-in or brand new. ── */
function vehicle_get_details_url() {
    $page = get_page_by_path( 'your-details' );
    if ( $page instanceof WP_Post ) {
        return get_permalink( $page );
    }
    return home_url( '/your-details/' );
}


/* ── Dynamic Report Price (never hardcode the price in templates) ── */
function vehicle_get_report_price( $with_symbol = true ) {
    $product_id = get_option( 'vehicle_report_product_id' );

    if ( $product_id && function_exists( 'wc_get_product' ) ) {
        $product = wc_get_product( $product_id );
        if ( $product ) {
            $price = $product->get_price();
            if ( $price !== '' ) {
                return $with_symbol ? '£' . number_format( (float) $price, 2 ) : number_format( (float) $price, 2 );
            }
        }
    }

    return $with_symbol ? '£[price]' : '[price]';
}


/* ── Excerpt Length ── */
function vehicle_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'vehicle_excerpt_length' );


/* ═══════════════════════════════════════════
   CONTACT FORM — AJAX HANDLER (Fallback)
   Kept until WPForms/CF7 plugin is configured.
   ═══════════════════════════════════════════ */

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

    $to = vehicle_get_notification_email();

    $body  = '<h2>New Contact Enquiry</h2>';
    $body .= '<p><strong>Name:</strong> ' . esc_html( $name ) . '</p>';
    $body .= '<p><strong>Email:</strong> ' . esc_html( $email ) . '</p>';
    $body .= '<p><strong>Subject:</strong> ' . esc_html( $subject ) . '</p>';
    $body .= '<p><strong>Message:</strong></p>';
    $body .= '<p>' . nl2br( esc_html( $message ) ) . '</p>';

    $sent = vehicle_send_via_resend( $to, 'Contact: ' . $subject, $body, '', $email );

    if ( ! $sent ) {
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'Reply-To: ' . $name . ' <' . $email . '>',
        );
        $sent = wp_mail( $to, 'Contact: ' . $subject, $body, $headers );
    }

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

    register_setting( 'general', 'vehicle_chat_widget_api_url', array(
        'type'              => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default'           => 'https://chatgot-tit2.onrender.com/api/chat',
    ) );

    add_settings_field(
        'vehicle_chat_widget_api_url',
        'Chat Widget API URL',
        'vehicle_render_chat_widget_setting',
        'general',
        'default'
    );

    register_setting( 'general', 'vehicle_resend_api_key', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ) );
    add_settings_field(
        'vehicle_resend_api_key',
        'Resend API Key',
        'vehicle_render_resend_key_setting',
        'general',
        'default'
    );

    register_setting( 'general', 'vehicle_resend_from_email', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ) );
    add_settings_field(
        'vehicle_resend_from_email',
        'Resend "From" Address',
        'vehicle_render_resend_from_setting',
        'general',
        'default'
    );

    register_setting( 'general', 'vehicle_resend_to_email', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ) );
    add_settings_field(
        'vehicle_resend_to_email',
        'Notifications Go To',
        'vehicle_render_resend_to_setting',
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

function vehicle_render_chat_widget_setting() {
    $url = get_option( 'vehicle_chat_widget_api_url', 'https://chatgot-tit2.onrender.com/api/chat' );
    printf(
        '<input type="url" name="vehicle_chat_widget_api_url" value="%s" class="regular-text" placeholder="https://your-chatbot.onrender.com/api/chat" />',
        esc_attr( $url )
    );
    echo '<p class="description">The chat assistant\'s API endpoint. Leave blank to hide the chat widget entirely.</p>';
}

function vehicle_render_resend_key_setting() {
    $key = get_option( 'vehicle_resend_api_key', '' );
    printf(
        '<input type="password" name="vehicle_resend_api_key" value="%s" class="regular-text" autocomplete="off" placeholder="re_xxxxxxxxxxxxxxxxxxxxxxxx" />',
        esc_attr( $key )
    );
    echo '<p class="description">From resend.com &gt; API Keys. The contact form and pre-checkout notification email both use this. Leave blank to fall back to the server\'s normal email sending (wp_mail).</p>';
}

function vehicle_render_resend_from_setting() {
    $from = get_option( 'vehicle_resend_from_email', '' );
    printf(
        '<input type="text" name="vehicle_resend_from_email" value="%s" class="regular-text" placeholder="MotorValidate &lt;no-reply@motorvalidate.co.uk&gt;" />',
        esc_attr( $from )
    );
    echo '<p class="description">Must be on a domain verified in your Resend account, or sending will fail. Leave blank to use the site name and admin email.</p>';
}

function vehicle_render_resend_to_setting() {
    $to = get_option( 'vehicle_resend_to_email', '' );
    printf(
        '<input type="text" name="vehicle_resend_to_email" value="%s" class="regular-text" placeholder="info@motorvalidate.co.uk" />',
        esc_attr( $to )
    );
    echo '<p class="description">Where contact enquiries and pre-checkout notifications are delivered. Leave blank to use the site\'s admin email.</p>';
}

/* ── Send an email through the Resend API (https://resend.com).
 * Returns true on success, false on any failure (caller should fall
 * back to wp_mail()). Does nothing — safely — if no API key is
 * configured in Settings > General. ── */
function vehicle_send_via_resend( $to, $subject, $html, $text = '', $reply_to = '' ) {
    $api_key = trim( (string) get_option( 'vehicle_resend_api_key', '' ) );
    if ( empty( $api_key ) || empty( $to ) ) {
        return false;
    }

    $from = trim( (string) get_option( 'vehicle_resend_from_email', '' ) );
    if ( empty( $from ) ) {
        $from = get_bloginfo( 'name' ) . ' <' . get_option( 'admin_email' ) . '>';
    }

    $payload = array(
        'from'    => $from,
        'to'      => array( $to ),
        'subject' => $subject,
        'html'    => $html,
    );
    if ( ! empty( $text ) ) {
        $payload['text'] = $text;
    }
    if ( ! empty( $reply_to ) && is_email( $reply_to ) ) {
        $payload['reply_to'] = $reply_to;
    }

    $response = wp_remote_post( 'https://api.resend.com/emails', array(
        'headers' => array(
            'Authorization' => 'Bearer ' . $api_key,
            'Content-Type'  => 'application/json',
        ),
        'body'    => wp_json_encode( $payload ),
        'timeout' => 20,
    ) );

    if ( is_wp_error( $response ) ) {
        return false;
    }

    $code = wp_remote_retrieve_response_code( $response );
    return $code >= 200 && $code < 300;
}

/* Where contact/pre-checkout notification emails are delivered. */
function vehicle_get_notification_email() {
    $to = trim( (string) get_option( 'vehicle_resend_to_email', '' ) );
    return $to ? $to : get_option( 'admin_email' );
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

/* WooCommerce logs a newly-registered customer in directly (it does not
 * always fire the 'wp_login' action), so the cookie → session transfer
 * is repeated here on successful registration as well. This is what
 * carries the registration number from the hero input, through sign-up,
 * to the checkout page. */
function vehicle_transfer_reg_to_session_on_register( $customer_id ) {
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
add_action( 'woocommerce_created_customer', 'vehicle_transfer_reg_to_session_on_register', 10, 1 );


/* ── Add the report product to the cart for a given, already-validated
 * registration number. Shared by the AJAX "check vehicle" handler and
 * the post-signup/login redirect, so the cart actually has the report
 * in it by the time a brand-new customer reaches checkout. ── */
function vehicle_add_report_product_to_cart( $reg_number ) {
    if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
        return false;
    }

    $product_id = get_option( 'vehicle_report_product_id' );
    if ( ! $product_id || get_post_status( $product_id ) !== 'publish' ) {
        return false;
    }

    WC()->cart->empty_cart();

    if ( WC()->session ) {
        WC()->session->set( 'vehicle_reg_number', $reg_number );
    }

    return (bool) WC()->cart->add_to_cart( $product_id );
}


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

    if ( ! vehicle_add_report_product_to_cart( $reg_number ) ) {
        wp_send_json_error( array( 'message' => 'Could not add report to cart. Please try again.' ) );
    }

    wp_send_json_success( array(
        'message'     => 'Redirecting…',
        'checkoutUrl' => vehicle_get_details_url(),
    ) );
}
add_action( 'wp_ajax_vehicle_add_to_cart', 'vehicle_add_report_to_cart' );
add_action( 'wp_ajax_nopriv_vehicle_add_to_cart', 'vehicle_add_report_to_cart' );


/* ── Required Checkout Fields ──
 * Full name and email are already required by WooCommerce by default.
 * Phone is made required too. The vehicle registration itself is no
 * longer collected on this page — it's gathered, along with name/email/
 * phone, on the separate mandatory "Your Details" step that every
 * customer (new or returning) must pass through first; see
 * vehicle_checkout_gate() below. */
function vehicle_checkout_fields( $fields ) {
    if ( isset( $fields['billing']['billing_phone'] ) ) {
        $fields['billing']['billing_phone']['required'] = true;
    }
    return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'vehicle_checkout_fields' );


/* ── Save Reg Number as Order Meta ──
 * Captured on the mandatory "Your Details" step before checkout, and
 * held in the WC session from there. */
function vehicle_save_order_reg_meta( $order, $data ) {
    $reg = function_exists( 'WC' ) && WC()->session ? WC()->session->get( 'vehicle_reg_number', '' ) : '';

    $validated = vehicle_validate_reg_number( $reg );
    if ( $validated ) {
        $order->update_meta_data( '_vehicle_reg_number', $validated );
    }
}
add_action( 'woocommerce_checkout_create_order', 'vehicle_save_order_reg_meta', 10, 2 );


/* ── Mandatory "Your Details" form (name, email, phone, registration) ──
 * Handles its own submission and gates checkout behind it, for both a
 * brand-new customer and one who is already signed in — neither can
 * reach checkout without passing through this step first. */
function vehicle_handle_details_form_submit() {
    if ( empty( $_POST['vehicle_details_submit'] ) ) {
        return;
    }

    if ( ! isset( $_POST['vehicle_details_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['vehicle_details_nonce'] ), 'vehicle_details_submit' ) ) {
        wc_add_notice( 'Your session expired — please try again.', 'error' );
        return;
    }

    $full_name = sanitize_text_field( wp_unslash( $_POST['vehicle_full_name'] ?? '' ) );
    $email     = sanitize_email( wp_unslash( $_POST['vehicle_email'] ?? '' ) );
    $phone     = sanitize_text_field( wp_unslash( $_POST['vehicle_phone'] ?? '' ) );
    $reg       = vehicle_validate_reg_number( sanitize_text_field( wp_unslash( $_POST['vehicle_reg_number'] ?? '' ) ) );

    if ( empty( $full_name ) ) {
        wc_add_notice( 'Please enter your full name.', 'error' );
    }
    if ( empty( $email ) || ! is_email( $email ) ) {
        wc_add_notice( 'Please enter a valid email address.', 'error' );
    }
    if ( empty( $phone ) ) {
        wc_add_notice( 'Please enter a phone number.', 'error' );
    }
    if ( empty( $reg ) ) {
        wc_add_notice( 'Please enter a valid UK registration number.', 'error' );
    }

    if ( wc_notice_count( 'error' ) > 0 ) {
        return;
    }

    if ( ! vehicle_add_report_product_to_cart( $reg ) ) {
        wc_add_notice( 'Could not add the report to your cart. Please try again.', 'error' );
        return;
    }

    if ( WC()->session ) {
        WC()->session->set( 'vehicle_full_name', $full_name );
        WC()->session->set( 'vehicle_email', $email );
        WC()->session->set( 'vehicle_phone', $phone );
        WC()->session->set( 'vehicle_details_complete', 1 );
    }

    if ( WC()->customer ) {
        $name_parts = explode( ' ', $full_name, 2 );
        WC()->customer->set_billing_first_name( $name_parts[0] );
        WC()->customer->set_billing_last_name( $name_parts[1] ?? '' );
        WC()->customer->set_billing_email( $email );
        WC()->customer->set_billing_phone( $phone );
        WC()->customer->save();
    }

    wp_safe_redirect( wc_get_checkout_url() );
    exit;
}
add_action( 'template_redirect', 'vehicle_handle_details_form_submit' );


/* ── Gate checkout behind the "Your Details" step ──
 * Applies equally to a signed-in customer and a brand-new one: neither
 * reaches the checkout page until the mandatory details form has been
 * submitted in this session. */
function vehicle_checkout_gate() {
    if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) ) {
        return;
    }

    if ( ! empty( $_POST['vehicle_details_submit'] ) ) {
        return;
    }

    if ( WC()->session && WC()->session->get( 'vehicle_details_complete' ) ) {
        return;
    }

    wp_safe_redirect( vehicle_get_details_url() );
    exit;
}
add_action( 'template_redirect', 'vehicle_checkout_gate', 20 );


/* ── Notify the business by email (via Resend) the moment a checkout
 * is submitted — this is the "must-fill form" notification, sent
 * regardless of payment outcome, since it's about the enquiry/order
 * itself rather than confirmed payment. ── */
function vehicle_notify_new_checkout( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        return;
    }

    $to  = vehicle_get_notification_email();
    $reg = $order->get_meta( '_vehicle_reg_number' );

    $rows = array(
        array( 'Name', $order->get_formatted_billing_full_name() ),
        array( 'Email', $order->get_billing_email() ),
        array( 'Phone', $order->get_billing_phone() ?: '—' ),
        array( 'Vehicle Registration', $reg ?: '—' ),
        array( 'Order', '#' . $order->get_order_number() ),
    );

    $html = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:600px;">';
    $html .= '<h2 style="margin:0 0 4px;">New checkout submitted</h2>';
    $html .= '<p style="margin:0 0 18px;color:#666;">Via the checkout form on ' . esc_html( get_bloginfo( 'name' ) ) . '</p>';
    $html .= '<table style="border-collapse:collapse;font-size:14px;width:100%;">';
    foreach ( $rows as $r ) {
        $html .= '<tr><td style="padding:8px 14px;border:1px solid #eee;background:#f8f6f1;font-weight:600;white-space:nowrap;">' . esc_html( $r[0] ) . '</td><td style="padding:8px 14px;border:1px solid #eee;">' . esc_html( $r[1] ) . '</td></tr>';
    }
    $html .= '</table></div>';

    vehicle_send_via_resend( $to, 'New checkout: ' . $order->get_formatted_billing_full_name() . ' (' . ( $reg ?: 'no reg' ) . ')', $html, '', $order->get_billing_email() );
}
add_action( 'woocommerce_checkout_order_processed', 'vehicle_notify_new_checkout', 20, 1 );


/* ── Clear Stored Reg After Successful Order ── */
function vehicle_clear_reg_after_order( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order || $order->has_status( array( 'failed', 'cancelled' ) ) ) {
        return;
    }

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

    echo '<div style="margin-top:16px;padding:12px 16px;background:#e8f9f0;border:2px solid #0b1a2b;border-radius:8px;display:inline-block;">';
    echo '<strong style="color:#0b1a2b;">Vehicle Registration:</strong> ';
    echo '<span style="font-family:monospace;font-size:1.15em;font-weight:bold;letter-spacing:0.08em;color:#0b1a2b;">' . esc_html( $reg ) . '</span>';
    echo '</div>';
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'vehicle_admin_order_reg_display' );


/* ── Declare HPOS Compatibility ── */
function vehicle_declare_hpos_compat() {
    if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
}
add_action( 'before_woocommerce_init', 'vehicle_declare_hpos_compat' );


/* ── Add Reg Column to Admin Orders List (Legacy + HPOS) ── */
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
add_filter( 'manage_woocommerce_page_wc-orders_columns', 'vehicle_admin_orders_column' );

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

function vehicle_hpos_orders_column_content( $column, $order ) {
    if ( $column !== 'vehicle_reg' ) {
        return;
    }
    $reg = $order->get_meta( '_vehicle_reg_number' );
    if ( $reg ) {
        echo '<span style="font-family:monospace;font-weight:bold;letter-spacing:0.05em;">' . esc_html( $reg ) . '</span>';
    } else {
        echo '—';
    }
}
add_action( 'manage_woocommerce_page_wc-orders_custom_column', 'vehicle_hpos_orders_column_content', 10, 2 );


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

    echo '<div style="margin:16px 0;padding:16px;background:#e8f9f0;border:2px solid #0b1a2b;border-radius:10px;text-align:center;">';
    echo '<p style="margin:0 0 4px;font-size:12px;color:#555;">Vehicle Registration Number</p>';
    echo '<p style="margin:0;font-family:monospace;font-size:20px;font-weight:bold;letter-spacing:0.08em;color:#0b1a2b;">' . esc_html( $reg ) . '</p>';
    echo '</div>';
}
add_action( 'woocommerce_email_after_order_table', 'vehicle_email_reg_number', 10, 3 );


/* ── WooCommerce My Account: redirect after login/signup straight to checkout ──
 * This is the "input a reg number → sign up → checkout" journey. The WC
 * session is the authoritative place the reg number lives once it's
 * there, but on the very request that creates the session (immediately
 * after signup) a browser may not have round-tripped the session cookie
 * yet, so the plain cookie set at the hero input is trusted here too —
 * it was set moments earlier in the same browser and is the signal that
 * a report purchase is in progress. Either source sends the customer to
 * checkout instead of back to My Account. */
function vehicle_wc_login_redirect( $redirect, $user = null ) {
    if ( ! function_exists( 'WC' ) ) {
        return $redirect;
    }

    $reg_number = '';

    if ( WC()->session && WC()->session->get( 'vehicle_reg_number' ) ) {
        $reg_number = WC()->session->get( 'vehicle_reg_number' );
    } elseif ( ! empty( $_COOKIE['vehicle_reg_number'] ) ) {
        $reg_number = sanitize_text_field( wp_unslash( $_COOKIE['vehicle_reg_number'] ) );
    }

    $reg_number = vehicle_validate_reg_number( $reg_number );

    if ( $reg_number && is_user_logged_in() && vehicle_add_report_product_to_cart( $reg_number ) ) {
        return vehicle_get_details_url();
    }

    return $redirect;
}
add_filter( 'woocommerce_login_redirect', 'vehicle_wc_login_redirect', 10, 2 );
add_filter( 'woocommerce_registration_redirect', 'vehicle_wc_login_redirect', 10, 2 );

/* Make sure a new customer is logged straight in after signing up
 * (rather than being sent back to the login form), since the checkout
 * redirect above only helps a customer who is actually authenticated. */
add_filter( 'woocommerce_registration_auth_new_customers', '__return_true' );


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
