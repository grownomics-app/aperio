<?php
/**
 * Template Name: Integrations
 *
 * Aperio Theme — template-integrations.php
 *
 * Integrations directory with category sidebar filter and searchable card grid.
 * Replaces all Webflow w-dyn-list blocks with WordPress Loop calls over
 * the "integration" custom post type.
 *
 * Source: integrations.html (JS bundle: a1d26413)
 */

$search_q   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$cat_filter = isset( $_GET['cat'] ) ? sanitize_text_field( wp_unslash( $_GET['cat'] ) ) : '';
$paged      = max( 1, get_query_var( 'paged' ) );

// Category list for the sidebar
$int_cats = get_terms( [
	'taxonomy'   => 'integration_category',
	'hide_empty' => true,
	'orderby'    => 'name',
] );

// Main integration query
$int_args = [
	'post_type'      => 'integration',
	'posts_per_page' => 24,
	'paged'          => $paged,
	'orderby'        => 'title',
	'order'          => 'ASC',
];
if ( $search_q ) {
	$int_args['s'] = $search_q;
}
if ( $cat_filter && ! is_wp_error( get_term_by( 'slug', $cat_filter, 'integration_category' ) ) ) {
	$int_args['tax_query'] = [ [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		'taxonomy' => 'integration_category',
		'field'    => 'slug',
		'terms'    => $cat_filter,
	] ];
}
$int_query = new WP_Query( $int_args );

get_header();
?>

<!-- Integrations hero -->
<div class="g--background-color--black">
<section id="top" class="g--section hero--integrations">
<div class="g--container">
<div class="integrations--hero-flex">

    <div class="integrations--hero-h1-wrapper">
        <h1 class="h2 margin-bottom-0"><?php the_title(); ?></h1>
    </div>

    <!-- Search form -->
    <div class="integrations--form w-form">
        <form method="get" action="<?php echo esc_url( get_permalink() ); ?>" class="integrations--search-form">
            <input type="search"
                   name="s"
                   value="<?php echo esc_attr( $search_q ); ?>"
                   placeholder="<?php esc_attr_e( 'Search integrations...', 'aperio' ); ?>"
                   class="integrations--search-input w-input">
            <button type="submit" class="btn small blue w-button">
                <?php esc_html_e( 'Search', 'aperio' ); ?>
            </button>
            <?php if ( $search_q || $cat_filter ) : ?>
            <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn small w-button">
                <?php esc_html_e( 'Clear', 'aperio' ); ?>
            </a>
            <?php endif; ?>
        </form>
    </div>

</div>
</div>
</section>
</div>

<!-- Main section: sidebar + grid -->
<section class="g--section padding-80">
<div class="g--container">
<div class="w-layout-grid grid--integrations">

    <!-- Category sidebar -->
    <div class="g--sticky">
        <div class="hide-mobile-landscape">
            <div class="w-dyn-list">
            <div role="list" class="integrations--category-list w-dyn-items">

            <?php
            // "All" filter option
            $all_active = ! $cat_filter ? 'integrations--category-flex active' : 'integrations--category-flex';
            ?>
            <div role="listitem" class="w-dyn-item">
                <a href="<?php echo esc_url( get_permalink() ); ?>" class="<?php echo esc_attr( $all_active ); ?>">
                    <div class="g--paragraph small margin-bottom-0"><?php esc_html_e( 'All', 'aperio' ); ?></div>
                </a>
            </div>

            <?php if ( ! is_wp_error( $int_cats ) && ! empty( $int_cats ) ) : ?>
                <?php foreach ( $int_cats as $cat ) :
                    $is_active = ( $cat_filter === $cat->slug );
                    $cat_url   = add_query_arg( 'cat', $cat->slug, get_permalink() );
                    ?>
                    <div role="listitem" class="w-dyn-item">
                        <a href="<?php echo esc_url( $cat_url ); ?>"
                           data-cat="<?php echo esc_attr( $cat->name ); ?>"
                           class="integrations--category-flex<?php echo $is_active ? ' active' : ''; ?>">
                            <?php
                            $cat_icon = get_term_meta( $cat->term_id, 'icon_url', true );
                            if ( $cat_icon ) :
                                ?>
                                <img src="<?php echo esc_url( $cat_icon ); ?>" loading="lazy" alt="">
                            <?php endif; ?>
                            <div class="g--paragraph small margin-bottom-0"><?php echo esc_html( $cat->name ); ?></div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            </div>
            </div>
        </div>
    </div>

    <!-- Integration cards grid -->
    <div>
        <?php if ( $search_q ) : ?>
        <p class="g--paragraph small g--text-color--light">
            <?php
            printf(
                /* translators: %s: search query */
                esc_html__( 'Showing results for: %s', 'aperio' ),
                '<strong>' . esc_html( $search_q ) . '</strong>'
            );
            ?>
        </p>
        <?php endif; ?>

        <div class="w-dyn-list">
        <div role="list" class="integrations--grid w-dyn-items">

        <?php if ( $int_query->have_posts() ) : ?>
            <?php
            while ( $int_query->have_posts() ) :
                $int_query->the_post();
                $description = get_the_excerpt() ?: get_post_meta( get_the_ID(), 'integration_description', true );
                $icon_url    = get_post_meta( get_the_ID(), 'integration_icon', true );
                ?>
                <div role="listitem" class="w-dyn-item">
                    <a href="<?php the_permalink(); ?>" class="integrations--card w-inline-block">
                        <div class="integrations--card-title">
                            <?php if ( $icon_url ) : ?>
                                <img src="<?php echo esc_url( $icon_url ); ?>" loading="lazy" alt="" class="icon--24">
                            <?php elseif ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'thumbnail', [ 'class' => 'icon--24', 'loading' => 'lazy' ] ); ?>
                            <?php endif; ?>
                            <div class="g--paragraph bold margin-bottom-0"><?php the_title(); ?></div>
                        </div>
                        <?php if ( $description ) : ?>
                        <div class="text-color--medium">
                            <div class="g--paragraph small margin-bottom-0"><?php echo esc_html( $description ); ?></div>
                        </div>
                        <?php endif; ?>
                    </a>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>

        <?php else : ?>
            <div class="w-dyn-empty">
                <div><?php esc_html_e( 'No integrations found.', 'aperio' ); ?></div>
            </div>
        <?php endif; ?>

        </div>
        </div>

        <!-- Pagination -->
        <?php if ( $int_query->max_num_pages > 1 ) : ?>
        <div class="integrations--pagination g--margin-top-48">
            <?php
            echo paginate_links( [
                'total'     => $int_query->max_num_pages,
                'current'   => $paged,
                'prev_text' => '&larr;',
                'next_text' => '&rarr;',
                'type'      => 'list',
            ] );
            ?>
        </div>
        <?php endif; ?>
    </div>

</div><!-- /.grid--integrations -->
</div><!-- /.g--container -->
</section>

<?php get_footer(); ?>
