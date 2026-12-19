<?php
/**
 * Template Name: Vehicle Details
 *
 * The mandatory step between "sign up / log in" and checkout. Both a
 * brand-new customer and an already-registered one land here with a
 * report already in their cart, and can't reach checkout until this
 * form is submitted — enforced by vehicle_checkout_gate() in functions.php.
 */
get_header();

$reg_number = '';
$full_name  = '';
$email      = '';
$phone      = '';

if ( function_exists( 'WC' ) && WC()->session ) {
    $reg_number = WC()->session->get( 'vehicle_reg_number', '' );
    $full_name  = WC()->session->get( 'vehicle_full_name', '' );
    $email      = WC()->session->get( 'vehicle_email', '' );
    $phone      = WC()->session->get( 'vehicle_phone', '' );
}

if ( empty( $email ) && is_user_logged_in() ) {
    $current_user = wp_get_current_user();
    $email        = $current_user->user_email;
    if ( empty( $full_name ) ) {
        $full_name = trim( $current_user->first_name . ' ' . $current_user->last_name );
        if ( empty( $full_name ) ) {
            $full_name = $current_user->display_name;
        }
    }
}
?>

<section class="page-content page-content--bare">
    <div class="container">
        <div class="vehicle-details-box">
            <h1>Before we check out</h1>
            <p>Confirm your details below so we know where to send your report.</p>

            <?php if ( function_exists( 'wc_print_notices' ) ) : wc_print_notices(); endif; ?>

            <form novalidate method="post" id="vehicle-details-form">
                <?php wp_nonce_field( 'vehicle_details_submit', 'vehicle_details_nonce' ); ?>
                <input type="hidden" name="vehicle_details_submit" value="1">

                <div class="form-group">
                    <label>Full name *</label>
                    <input type="text" name="vehicle_full_name" required value="<?php echo esc_attr( $full_name ); ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email address *</label>
                        <input type="email" name="vehicle_email" required value="<?php echo esc_attr( $email ); ?>">
                        <span class="form-hint">The report is sent here.</span>
                    </div>
                    <div class="form-group">
                        <label>Phone number *</label>
                        <input type="tel" name="vehicle_phone" required value="<?php echo esc_attr( $phone ); ?>">
                        <span class="form-hint">Used if we need to reach you about this order.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Registration *</label>
                    <input type="text" name="vehicle_reg_number" class="vehicle-checkout-reg-field" required placeholder="AB12 CDE" value="<?php echo esc_attr( $reg_number ); ?>">
                    <span class="form-hint">For example, AB12 CDE.</span>
                </div>

                <button type="submit" class="btn-primary vehicle-details-submit">Continue to checkout</button>
            </form>
        </div>
    </div>
</section>

<?php get_footer(); ?>
