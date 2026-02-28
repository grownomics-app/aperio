<?php
/**
 * Aperio Theme — page.php
 *
 * Default template for WordPress pages that do not match a more specific
 * template (front-page.php, or any template-*.php file).
 *
 * Content is managed entirely through the WordPress block editor (Gutenberg)
 * or the Classic Editor.  The Webflow CSS classes are available globally
 * via the shared stylesheet, so editors can use class="g--container",
 * class="g--section", etc. in Custom HTML blocks.
 */

get_header();
?>

<main id="main" class="site-main" role="main">
<?php
if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <?php if ( get_the_title() ) : ?>
            <section class="g--section">
                <div class="g--container">
                    <h1 class="g--heading large"><?php the_title(); ?></h1>
                </div>
            </section>
            <?php endif; ?>

            <section class="g--section">
                <div class="g--container">
                    <div class="g--richtext w-richtext">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    wp_link_pages( [
                        'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'aperio' ) . '">',
                        'after'  => '</nav>',
                    ] );
                    ?>
                </div>
            </section>

        </article>
        <?php
    endwhile;
endif;
?>
</main>

<?php get_footer(); ?>
