<?php
/**
 * My Account page wrapper — adds the two-column dashboard layout.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package vehicle-custom
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="container">
    <div class="account-shell">
        <?php do_action( 'woocommerce_account_navigation' ); ?>

        <div class="woocommerce-MyAccount-content">
            <?php do_action( 'woocommerce_account_content' ); ?>
        </div>
    </div>
</div>
