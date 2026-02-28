<?php
/**
 * Template Name: Legal Page
 *
 * Aperio Theme — template-legal.php
 *
 * Generic template for legal/policy pages: Terms of Service, Privacy Policy,
 * GDPR, CCPA.  Content is managed entirely via the WordPress block editor
 * so legal text can be updated without touching theme files.
 *
 * Assign this template to the ToS, Privacy, GDPR, and CCPA pages.
 * Source pages: tos.html, privacy.html, gdpr.html, ccpa.html
 * JS bundle: a1d26413
 */

get_header();
?>

<section class="g--section">
<div class="g--container">
<div class="g--max-width-808" style="margin: 0 auto;">

    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <header class="g--margin-bottom-48">
                    <h1 class="g--heading xlarge"><?php the_title(); ?></h1>

                    <?php
                    // Show last-modified date for legal pages.
                    $modified = get_the_modified_date( 'F j, Y' );
                    if ( $modified ) :
                        ?>
                        <p class="g--paragraph small g--text-color--light">
                            <?php
                            /* translators: %s: date */
                            printf( esc_html__( 'Last updated: %s', 'aperio' ), esc_html( $modified ) );
                            ?>
                        </p>
                    <?php endif; ?>
                </header>

                <div class="g--richtext w-richtext">
                    <?php the_content(); ?>
                </div>

                <?php
                wp_link_pages( [
                    'before' => '<nav class="page-links">',
                    'after'  => '</nav>',
                ] );
                ?>

            </article>
        <?php endwhile; ?>
    <?php endif; ?>

</div><!-- /.g--max-width-808 -->
</div><!-- /.g--container -->
</section>

<?php get_footer(); ?>
