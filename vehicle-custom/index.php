<?php get_header(); ?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
    </div>
</section>

<section class="page-content">
    <div class="container container--narrow">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article class="entry">
                <h2 class="entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="entry__content"><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</section>

<?php get_footer(); ?>
