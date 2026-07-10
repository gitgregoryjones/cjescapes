<?php
/**
 * Main template file.
 *
 * Required by WordPress for theme installation and used as the fallback
 * template when no more specific template matches the current request.
 */

get_header();
?>
<main id="primary" class="site-main">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : ?>
            <?php the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'site-content' ); ?>>
                <header class="entry-header">
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                </header>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <section class="site-content no-results">
            <h1><?php esc_html_e( 'Nothing Found', 'cjescapes' ); ?></h1>
            <p><?php esc_html_e( 'No content is available yet.', 'cjescapes' ); ?></p>
        </section>
    <?php endif; ?>
</main>
<?php
get_footer();
