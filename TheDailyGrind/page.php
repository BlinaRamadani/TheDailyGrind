<?php get_header(); ?>

<main class="page-content">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?>>
            <?php if (has_post_thumbnail()) : ?>
            <div class="page-thumb">
                <?php the_post_thumbnail('large'); ?>
            </div>
            <?php else: ?>
            <p>No thumbnail for this page.</p>
            <?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>