<?php get_header(); ?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <?php the_title(); ?></div>
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
</section>

<section class="page-content">
    <div class="container container--narrow">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <div class="entry__content">
                <?php the_content(); ?>
            </div>
        <?php endwhile; endif; ?>
    </div>
</section>

<?php get_footer(); ?>
