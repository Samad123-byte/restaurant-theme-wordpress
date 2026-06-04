<?php get_header(); ?>

<section class="section-pad">
    <div class="container text-center">

        <span class="section-label">
            Oops!
        </span>

        <h1 class="section-title">
            404 — Page <em>Not Found</em>
        </h1>

        <p class="section-desc">
            Looks like this dish is not on our menu.
            The page you requested could not be found.
        </p>

        <a href="<?php echo home_url(); ?>" class="btn btn-gold">
            Return Home
        </a>

    </div>
</section>

<?php get_footer(); ?>