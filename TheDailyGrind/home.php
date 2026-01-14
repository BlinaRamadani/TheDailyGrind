<?php get_header(); ?>

<main class="blog-list">
    <h1 class="blog-title">Latest blog posts</h1>

    <?php if ( have_posts()) :?>
        <?php while(have_posts()) : the_post(); ?>
            <article <?php post_class('blog-item'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                <div class="blog-thumb">
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
                </div>
                <?php else: ?>
                <p>No thumbnail</p>
                <?php endif; ?>
                <h2 class="blog-item-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <p class="blog-item-excerpt">
                    <?php the_excerpt(); ?>
                </p>
            </article>
        <?php endwhile; ?>

         <?php else : ?> 
            <p>No posts found.</p>  
        <?php endif; ?>
</main>

<?php get_footer(); ?>