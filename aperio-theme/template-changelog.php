<?php
/**
 * Template Name: Changelog
 *
 * Aperio Theme — template-changelog.php
 *
 * Lists all changelog entries (custom post type "changelog") using The Loop,
 * matching the layout from changelog.html.
 *
 * Source: changelog.html (JS bundle: a1d26413)
 */

$paged         = max( 1, get_query_var( 'paged' ) );
$changelog_q   = new WP_Query( [
	'post_type'      => 'changelog',
	'posts_per_page' => 20,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => 'DESC',
] );

get_header();
?>

<!-- Changelog hero -->
<div class="changelog-hero">
<div class="hero-wrapper-changelog">
    <h1 class="heading-style-h2"><?php the_title(); ?></h1>
    <div class="changelog-main-paragraph">
        <?php
        if ( get_the_content() ) {
            the_content();
        } else {
            esc_html_e( "See what's new in Close — features, improvements, and fixes shipped by our team.", 'aperio' );
        }
        ?>
    </div>

    <!-- Changelog loop -->
    <div class="changelog-flex-wrapper w-dyn-list">
    <div role="list" class="w-dyn-items">

    <?php if ( $changelog_q->have_posts() ) : ?>
        <?php
        while ( $changelog_q->have_posts() ) :
            $changelog_q->the_post();
            $terms = get_the_terms( get_the_ID(), 'changelog_type' );
            $type  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
            ?>
            <div role="listitem" class="w-dyn-item">
                <div class="changelog-contain">

                    <!-- Left column: date + badge -->
                    <div class="changelog-left-contain">
                        <a href="<?php the_permalink(); ?>" class="text-color-black text-style-link w-inline-block">
                            <div class="changelog-date"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></div>
                        </a>
                        <?php if ( $type ) : ?>
                        <div class="changelog-tab">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'thumbnail', [ 'class' => 'contain', 'loading' => 'lazy' ] ); ?>
                            <?php endif; ?>
                            <div class="tab-text"><?php echo esc_html( $type ); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Right column: title + excerpt/content -->
                    <div class="changelog-right-contain">
                        <div class="changelog-rich-text w-richtext">
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <?php
                            if ( has_excerpt() ) {
                                the_excerpt();
                            } else {
                                the_content( __( 'Read more &rarr;', 'aperio' ) );
                            }
                            ?>
                        </div>
                    </div>

                </div><!-- /.changelog-contain -->
            </div><!-- /.w-dyn-item -->
        <?php endwhile; wp_reset_postdata(); ?>

        <!-- Pagination -->
        <div class="changelog--pagination g--margin-top-48">
            <?php
            echo paginate_links( [
                'total'     => $changelog_q->max_num_pages,
                'current'   => $paged,
                'prev_text' => '&larr; ' . __( 'Newer', 'aperio' ),
                'next_text' => __( 'Older', 'aperio' ) . ' &rarr;',
                'type'      => 'list',
            ] );
            ?>
        </div>

    <?php else : ?>
        <div class="w-dyn-empty">
            <div><?php esc_html_e( 'No updates found.', 'aperio' ); ?></div>
        </div>
    <?php endif; ?>

    </div><!-- /.w-dyn-items -->
    </div><!-- /.w-dyn-list -->

</div><!-- /.hero-wrapper-changelog -->
</div><!-- /.changelog-hero -->

<?php get_footer(); ?>
