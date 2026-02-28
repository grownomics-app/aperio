<?php
/**
 * Aperio Theme — index.php
 *
 * This is the mandatory WordPress fallback template.  It is loaded when no
 * more specific template is found in the template hierarchy.  In practice,
 * front-page.php handles the homepage and the other template-*.php files
 * handle named pages, so this file should rarely fire.
 *
 * When it does fire (e.g. for a date archive that has no archive.php match)
 * it renders a simple post loop so the site never shows a blank page.
 */

get_header();
?>

<main id="main" class="site-main" role="main">
    <section class="g--section">
        <div class="g--container">

            <?php if ( have_posts() ) : ?>

            <?php if ( is_home() && ! is_front_page() ) : ?>
                <header class="g--margin-bottom-48">
                    <h1 class="g--heading xlarge"><?php single_post_title(); ?></h1>
                </header>
            <?php endif; ?>

            <div role="list" class="blog--grid w-dyn-items">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>"
                             <?php post_class( 'blog--card w-dyn-item' ); ?>
                             role="listitem">
                        <a href="<?php the_permalink(); ?>" class="blog--card-link w-inline-block">
                            <?php if ( has_post_thumbnail() ) : ?>
                            <div class="blog--card-image-wrapper">
                                <?php the_post_thumbnail( 'medium_large', [ 'class' => 'blog--card-image' ] ); ?>
                            </div>
                            <?php endif; ?>

                            <div class="blog--card-content">
                                <div class="g--paragraph bold blog--card-title"><?php the_title(); ?></div>
                                <div class="blog--card-meta">
                                    <span class="g--paragraph small g--text-color--light">
                                        <?php echo esc_html( get_the_author() ); ?>
                                        &middot;
                                        <?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <nav class="blog--pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'aperio' ); ?>">
                <?php
                the_posts_pagination( [
                    'mid_size'  => 2,
                    'prev_text' => __( '&larr;', 'aperio' ),
                    'next_text' => __( '&rarr;', 'aperio' ),
                ] );
                ?>
            </nav>

            <?php else : ?>

            <p class="g--paragraph">
                <?php esc_html_e( 'Nothing found here.', 'aperio' ); ?>
            </p>

            <?php endif; ?>

        </div>
    </section>
</main>

<?php get_footer(); ?>
