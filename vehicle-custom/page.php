<?php get_header(); ?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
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
