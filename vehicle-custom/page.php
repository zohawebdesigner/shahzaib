<?php
get_header();

/* The WooCommerce Checkout and My Account pages are plain WP Pages
 * (holding the [woocommerce_checkout] / [woocommerce_my_account]
 * shortcodes) and fall back to this template. They render their own
 * full layout (the auth split-panel, the account dashboard grid), so
 * no generic page hero/title banner is shown above them — just the
 * page content, directly under the header. */
$vehicle_is_bare_wc_page = ( function_exists( 'is_checkout' ) && is_checkout() ) || ( function_exists( 'is_account_page' ) && is_account_page() );
?>

<?php if ( ! $vehicle_is_bare_wc_page ) : ?>
<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <?php the_title(); ?></div>
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="page-content<?php echo $vehicle_is_bare_wc_page ? ' page-content--bare' : ''; ?>">
    <div class="container<?php echo $vehicle_is_bare_wc_page ? '' : ' container--narrow'; ?>">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <div class="entry__content">
                <?php the_content(); ?>
            </div>
        <?php endwhile; endif; ?>
    </div>
</section>

<?php get_footer(); ?>
