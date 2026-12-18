<?php get_header(); ?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / Blog</div>
            <h1><?php bloginfo( 'name' ); ?></h1>
        </div>
    </div>
</section>

<section class="page-content">
    <div class="container container--narrow">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article class="entry" style="margin-bottom:32px; padding-bottom:32px; border-bottom:1px solid var(--border);">
                <h2 class="entry__title" style="font-size:1.4rem; margin-bottom:8px;"><a href="<?php the_permalink(); ?>" style="color:var(--navy);"><?php the_title(); ?></a></h2>
                <div class="entry__content"><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</section>

<?php get_footer(); ?>
