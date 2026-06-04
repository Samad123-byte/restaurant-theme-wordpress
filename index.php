<?php get_header(); ?>

<main class="container" style="padding: 80px 0;">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

            <article>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>

        <?php endwhile; ?>
    <?php else : ?>

        <h2>No Content Found</h2>

    <?php endif; ?>
</main>

<?php get_footer(); ?>