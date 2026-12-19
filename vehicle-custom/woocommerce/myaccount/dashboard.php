<?php
/**
 * My Account Dashboard — redesigned welcome panel + report order history.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package vehicle-custom
 */

defined( 'ABSPATH' ) || exit;

global $wp;

$current_user  = wp_get_current_user();
$customer_orders = function_exists( 'wc_get_orders' ) ? wc_get_orders( array(
    'customer' => $current_user->ID,
    'limit'    => -1,
    'orderby'  => 'date',
    'order'    => 'DESC',
) ) : array();

$total_orders     = count( $customer_orders );
$completed_orders = 0;
foreach ( $customer_orders as $order ) {
    if ( $order->has_status( array( 'completed', 'processing' ) ) ) {
        $completed_orders++;
    }
}
$last_order_date = $total_orders ? $customer_orders[0]->get_date_created() : null;
$recent_orders    = array_slice( $customer_orders, 0, 6 );
?>

<div class="account-welcome">
    <div>
        <h2>Welcome back, <?php echo esc_html( $current_user->display_name ); ?></h2>
        <p><?php echo esc_html( $current_user->user_email ); ?></p>
    </div>
    <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>" class="btn-primary">Check another vehicle</a>
</div>

<div class="account-stats">
    <div class="account-stat-card">
        <div class="account-stat-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <div>
            <div class="account-stat-num"><?php echo esc_html( $total_orders ); ?></div>
            <div class="account-stat-label">Total reports ordered</div>
        </div>
    </div>
    <div class="account-stat-card">
        <div class="account-stat-icon"><svg viewBox="0 0 24 24"><polyline points="2 6 5 9 10 3"/></svg></div>
        <div>
            <div class="account-stat-num"><?php echo esc_html( $completed_orders ); ?></div>
            <div class="account-stat-label">Completed &amp; in progress</div>
        </div>
    </div>
    <div class="account-stat-card">
        <div class="account-stat-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
        <div>
            <div class="account-stat-num"><?php echo $last_order_date ? esc_html( $last_order_date->date_i18n( 'd M Y' ) ) : '—'; ?></div>
            <div class="account-stat-label">Most recent order</div>
        </div>
    </div>
</div>

<h3 class="account-section-title">Your recent reports</h3>

<?php if ( empty( $recent_orders ) ) : ?>
    <div class="account-empty-state">
        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <p>You haven't ordered a vehicle report yet.</p>
        <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>" class="btn-primary">Check a vehicle</a>
    </div>
<?php else : ?>
    <div class="account-order-list">
        <?php foreach ( $recent_orders as $order ) :
            $reg    = $order->get_meta( '_vehicle_reg_number' );
            $status = $order->get_status();
            ?>
            <div class="account-order-row">
                <div class="account-order-meta">
                    <span class="account-order-reg">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/></svg>
                        <span><?php echo $reg ? esc_html( $reg ) : '—'; ?></span>
                    </span>
                    <span class="account-order-date"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></span>
                </div>
                <div class="account-order-meta">
                    <span class="account-order-status account-order-status--<?php echo esc_attr( $status ); ?>"><?php echo esc_html( wc_get_order_status_name( $status ) ); ?></span>
                    <a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="button">View order</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
