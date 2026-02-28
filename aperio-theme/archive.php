<?php
/**
 * Aperio Theme — archive.php
 *
 * Fallback archive template used for post categories, tags, date archives,
 * and author archives.  The blog listing custom template (template-blog.php)
 * is used for the dedicated blog landing page.
 */

get_header();
?>

<main id="main" class="site-main" role="main">

    <!-- Archive header -->
    <section class="g--section blog--archive-header">
        <div class="g--container">
            <div class="g--max-width-808">
                <?php the_archive_title( '<h1 class="g--heading xlarge">', '</h1>' ); ?>
                <?php the_archive_description( '<div class="g--richtext w-richtext archive-description">', '</div>' ); ?>
            </div>
        </div>
    </section>

    <!-- Post grid -->
    <section class="g--section">
        <div class="g--container">
            <?php if ( have_posts() ) : ?>
            <div class="blog--grid w-dyn-items">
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
                                <?php
                                $cats = get_the_category();
                                if ( $cats ) :
                                    ?>
                                <div class="g--paragraph small bold blog--card-category">
                                    <?php echo esc_html( $cats[0]->name ); ?>
                                </div>
                                <?php endif; ?>

                                <div class="g--paragraph bold blog--card-title"><?php the_title(); ?></div>

                                <div class="blog--card-meta">
                                    <div class="g--paragraph small g--text-color--light">
                                        <?php echo esc_html( get_the_author() ); ?>
                                        &middot;
                                        <?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <nav class="blog--pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'aperio' ); ?>">
                <?php
                the_posts_pagination( [
                    'mid_size'           => 2,
                    'prev_text'          => __( '&larr; Newer', 'aperio' ),
                    'next_text'          => __( 'Older &rarr;', 'aperio' ),
                    'before_page_number' => '<span class="screen-reader-text">' . __( 'Page', 'aperio' ) . ' </span>',
                ] );
                ?>
            </nav>

            <?php else : ?>

            <div class="blog--no-results">
                <p class="g--paragraph"><?php esc_html_e( 'No posts found.', 'aperio' ); ?></p>
            </div>

            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
