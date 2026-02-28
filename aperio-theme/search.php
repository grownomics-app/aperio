<?php
/**
 * Aperio Theme — search.php
 *
 * Search results template.  Mirrors the layout of search.html from the
 * source export, using WordPress's native search query output.
 */

get_header();
?>

<main id="main" class="site-main" role="main">

    <!-- Search header (mirrors .section_blog-header from search.html) -->
    <section class="g--section section_blog-header">
        <div class="g--container">
            <div class="g--max-width-808">
                <h1 class="g--heading xlarge">
                    <?php
                    if ( get_search_query() ) {
                        /* translators: %s: search query */
                        printf(
                            esc_html__( 'Search results for: %s', 'aperio' ),
                            '<span class="search-query">' . esc_html( get_search_query() ) . '</span>'
                        );
                    } else {
                        esc_html_e( 'Search', 'aperio' );
                    }
                    ?>
                </h1>

                <!-- Inline search form so users can refine the query -->
                <?php get_search_form(); ?>
            </div>
        </div>
    </section>

    <section class="g--section">
        <div class="g--container">
            <?php if ( have_posts() ) : ?>

            <p class="g--paragraph search-result-count">
                <?php
                global $wp_query;
                printf(
                    /* translators: %d: number of results */
                    esc_html( _n( '%d result found.', '%d results found.', $wp_query->found_posts, 'aperio' ) ),
                    esc_html( number_format_i18n( $wp_query->found_posts ) )
                );
                ?>
            </p>

            <div role="list" class="blog--grid w-dyn-items">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>"
                             <?php post_class( 'blog--card search--result w-dyn-item' ); ?>
                             role="listitem">
                        <a href="<?php the_permalink(); ?>" class="blog--card-link w-inline-block">
                            <?php if ( has_post_thumbnail() ) : ?>
                            <div class="blog--card-image-wrapper">
                                <?php the_post_thumbnail( 'medium_large', [ 'class' => 'blog--card-image' ] ); ?>
                            </div>
                            <?php endif; ?>

                            <div class="blog--card-content">
                                <div class="g--paragraph xsmall bold g--text-color--light">
                                    <?php echo esc_html( ucfirst( get_post_type() ) ); ?>
                                </div>

                                <div class="g--paragraph bold blog--card-title"><?php the_title(); ?></div>

                                <div class="g--paragraph small g--text-color--light">
                                    <?php the_excerpt(); ?>
                                </div>

                                <div class="blog--card-meta">
                                    <div class="g--paragraph small g--text-color--light">
                                        <?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <nav class="blog--pagination" aria-label="<?php esc_attr_e( 'Search results navigation', 'aperio' ); ?>">
                <?php
                the_posts_pagination( [
                    'mid_size'  => 2,
                    'prev_text' => __( '&larr; Previous', 'aperio' ),
                    'next_text' => __( 'Next &rarr;', 'aperio' ),
                ] );
                ?>
            </nav>

            <?php else : ?>

            <div class="blog--no-results">
                <p class="g--paragraph">
                    <?php esc_html_e( 'No results found. Try different keywords or browse the blog.', 'aperio' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="btn blue w-button">
                    <?php esc_html_e( 'Browse the blog', 'aperio' ); ?>
                </a>
            </div>

            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
