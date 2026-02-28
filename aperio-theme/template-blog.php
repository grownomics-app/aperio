<?php
/**
 * Template Name: Blog Listing
 *
 * Aperio Theme — template-blog.php
 *
 * Blog listing page with featured posts, trending posts, category filter,
 * and the main paginated post grid.  Replaces all Webflow w-dyn-list
 * / w-dyn-item Collection blocks with WordPress Loop calls.
 *
 * Source: blog.html (JS bundle: a1d26413)
 *
 * To use: create a WordPress page called "Blog", set its template to
 * "Blog Listing" in the Page Attributes metabox, and set it as the
 * Posts Page under Settings > Reading.
 */

// ── Query helpers ────────────────────────────────────────────────────────────

/**
 * Get featured posts (sticky posts first, then most recent).
 *
 * @param int $count Number of posts to return.
 * @return WP_Post[]
 */
function aperio_get_featured_posts( int $count = 4 ): array {
	$sticky = get_option( 'sticky_posts' );
	$args   = [
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => 0,
		'post_status'         => 'publish',
	];
	if ( ! empty( $sticky ) ) {
		$args['post__in'] = array_slice( $sticky, 0, $count );
	}
	return get_posts( $args ) ?: get_posts( [ 'posts_per_page' => $count ] );
}

/**
 * Get trending posts (most commented, last 30 days, fallback to most recent).
 *
 * @param int $count Number of posts to return.
 * @return WP_Post[]
 */
function aperio_get_trending_posts( int $count = 5 ): array {
	return get_posts( [
		'posts_per_page' => $count,
		'orderby'        => 'comment_count',
		'order'          => 'DESC',
		'date_query'     => [ [ 'after' => '30 days ago' ] ],
	] ) ?: get_posts( [ 'posts_per_page' => $count ] );
}

// ── Paged query for main post grid ───────────────────────────────────────────
$paged     = max( 1, get_query_var( 'paged' ) );
$cat_slug  = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';
$cat_obj   = $cat_slug ? get_category_by_slug( $cat_slug ) : null;

$grid_args = [
	'posts_per_page' => 12,
	'paged'          => $paged,
];
if ( $cat_obj ) {
	$grid_args['cat'] = $cat_obj->term_id;
}
$grid_query = new WP_Query( $grid_args );

// ── Fetch featured + trending ─────────────────────────────────────────────────
$featured_posts = aperio_get_featured_posts( 4 );
$trending_posts = aperio_get_trending_posts( 5 );
$all_cats       = get_categories( [ 'hide_empty' => true ] );

get_header();
?>

<!-- ════════════════════════════════════════════════════════════════
     HERO — Featured posts section
     (mirrors the g--background-color--black hero section in blog.html)
     ════════════════════════════════════════════════════════════════ -->
<div class="g--background-color--black">
<section class="g--section hero--144-128">
<div class="g--container">

    <!-- Blog SVG wordmark (static — from blog.html) -->
    <div class="blog--page-title-wrapper">
        <svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 288 40" fill="none" class="blog--page-title" aria-label="Blog">
            <text x="0" y="32" font-family="Lato, sans-serif" font-size="36" font-weight="900" fill="white">Blog</text>
        </svg>
    </div>

    <div class="g--margin-bottom-48"></div>

    <!-- Featured posts grid -->
    <?php if ( ! empty( $featured_posts ) ) : ?>
    <div class="g--layout-grid blog--featured-cards-wrapper">

        <!-- Secondary featured cards (first 3) -->
        <div id="blog-featured-secondary" class="blog--featured-card-secondary-item w-dyn-list">
        <div role="list" class="blog--featured-card-secondary-list w-dyn-items">
        <?php foreach ( array_slice( $featured_posts, 0, 3 ) as $post ) : setup_postdata( $post ); ?>
            <div role="listitem" class="w-dyn-item">
                <a href="<?php echo esc_url( get_permalink( $post ) ); ?>"
                   class="blog--featured-card-secondary w-inline-block">
                    <?php if ( has_post_thumbnail( $post ) ) : ?>
                    <div class="blog--card-img-wrapper">
                        <?php echo get_the_post_thumbnail( $post, 'medium_large', [ 'class' => 'blog--featured-card-image', 'loading' => 'lazy' ] ); ?>
                    </div>
                    <?php endif; ?>
                    <div class="blog--featured-card-secondary-content">
                        <div class="g--paragraph small bold margin-bottom-0"><?php echo esc_html( get_the_title( $post ) ); ?></div>
                        <div class="blog--featured-card-secondary-meta">
                            <div class="g--paragraph xsmall g--text-color--light margin-bottom-0">
                                <?php echo esc_html( get_the_author_meta( 'display_name', $post->post_author ) ); ?>
                                &middot;
                                <?php echo esc_html( get_the_date( 'M j, Y', $post ) ); ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; wp_reset_postdata(); ?>
        </div>
        </div>

        <!-- Main featured card (largest — first sticky post) -->
        <?php if ( isset( $featured_posts[0] ) ) :
            $main = $featured_posts[0];
            setup_postdata( $main );
            $main_cats = get_the_category( $main->ID );
        ?>
        <div id="blog-featured-main" class="blog--featured-card-main-clw w-dyn-list">
        <div role="list" class="blog--featured-card-main-cl w-dyn-items">
        <div role="listitem" class="blog--featured-card-main-item w-dyn-item">
            <a href="<?php echo esc_url( get_permalink( $main ) ); ?>"
               class="blog--featured-card-secondary w-inline-block">
                <?php if ( has_post_thumbnail( $main ) ) : ?>
                <div class="blog--featured-card-main-image-wrapper">
                    <?php echo get_the_post_thumbnail( $main, 'large', [ 'class' => 'blog--featured-card-main-image', 'loading' => 'lazy' ] ); ?>
                </div>
                <?php endif; ?>
                <div class="blog--featured-card-main-content">
                    <?php if ( $main_cats ) : ?>
                    <div class="g--paragraph xsmall bold g--text-color--pink margin-bottom-0">
                        <?php echo esc_html( $main_cats[0]->name ); ?>
                    </div>
                    <?php endif; ?>
                    <h2 class="g--heading medium"><?php echo esc_html( get_the_title( $main ) ); ?></h2>
                    <div class="g--paragraph small g--text-color--light">
                        <?php echo esc_html( get_the_author_meta( 'display_name', $main->post_author ) ); ?>
                        &middot;
                        <?php echo esc_html( get_the_date( 'M j, Y', $main ) ); ?>
                    </div>
                </div>
            </a>
        </div>
        </div>
        </div>
        <?php wp_reset_postdata(); endif; ?>

    </div><!-- /.blog--featured-cards-wrapper -->

    <div class="g--margin-bottom-64"></div>

    <!-- Trending this week -->
    <?php if ( ! empty( $trending_posts ) ) : ?>
    <div class="blog--trending-wrapper">
        <div class="blog--trending-header">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M3 17l6-6 4 4 8-10" stroke="#FE3B87" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="g--paragraph bold margin-bottom-0">Trending This Week</div>
        </div>
        <div class="g--margin-bottom-32"></div>
        <div class="w-dyn-list">
        <div role="list" class="blog--featured-card-trending-list w-dyn-items">
        <?php foreach ( $trending_posts as $i => $tpost ) : setup_postdata( $tpost ); ?>
            <div role="listitem" class="w-dyn-item">
                <a href="<?php echo esc_url( get_permalink( $tpost ) ); ?>"
                   class="blog--featured-card-trending-item w-inline-block">
                    <div class="blog--featured-card-trending-number"><?php echo esc_html( $i + 1 ); ?></div>
                    <div>
                        <div class="g--paragraph small bold margin-bottom-0"><?php echo esc_html( get_the_title( $tpost ) ); ?></div>
                        <div class="g--paragraph xsmall g--text-color--light"><?php echo esc_html( get_the_date( 'F j, Y', $tpost ) ); ?></div>
                    </div>
                </a>
            </div>
        <?php endforeach; wp_reset_postdata(); ?>
        </div>
        </div>
    </div>
    <?php endif; ?>

    <?php endif; // $featured_posts ?>

</div><!-- /.g--container -->
</section>
</div><!-- /.g--background-color--black -->

<!-- ════════════════════════════════════════════════════════════════
     POSTS SECTION — Category filter + main post grid
     ════════════════════════════════════════════════════════════════ -->
<section id="posts" class="g--section">
<div class="g--container">

    <!-- Category filter -->
    <?php if ( ! empty( $all_cats ) ) : ?>
    <div class="blog--filter-wrapper">
        <form method="get" action="<?php echo esc_url( get_permalink() ); ?>" class="blog--filter-form">
            <div class="blog--filter-inner">
                <div class="g--paragraph small bold margin-bottom-0">Filter by Category</div>
                <nav class="blog--filter-input-dd w-dropdown-list">
                    <div class="w-dyn-list">
                    <div role="list" class="w-dyn-items">
                    <?php foreach ( $all_cats as $cat ) : ?>
                        <div role="listitem" class="w-dyn-item">
                            <label class="w-checkbox blog--filter-category">
                                <input type="checkbox"
                                       name="category[]"
                                       value="<?php echo esc_attr( $cat->slug ); ?>"
                                       class="w-checkbox-input"
                                       <?php checked( $cat_slug, $cat->slug ); ?>>
                                <span class="w-form-label"><?php echo esc_html( $cat->name ); ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    </div>
                </nav>
                <button type="submit" class="btn small blue w-button">
                    <?php esc_html_e( 'Apply', 'aperio' ); ?>
                </button>
                <?php if ( $cat_slug ) : ?>
                <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn small w-button">
                    <?php esc_html_e( 'Clear', 'aperio' ); ?>
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="g--margin-bottom-48"></div>
    <?php endif; ?>

    <!-- Main post grid (The Loop) -->
    <?php if ( $grid_query->have_posts() ) : ?>
    <div class="w-dyn-list">
    <div role="list" class="g--grid--30-30-30 w-dyn-items">
    <?php
    while ( $grid_query->have_posts() ) :
        $grid_query->the_post();
        $post_cats = get_the_category();
        ?>
        <div id="post-<?php the_ID(); ?>"
             role="listitem"
             class="w-dyn-item">
            <a href="<?php the_permalink(); ?>"
               class="blog--featured-card-secondary w-inline-block">
                <?php if ( has_post_thumbnail() ) : ?>
                <div class="blog--card-img-wrapper">
                    <?php the_post_thumbnail( 'medium_large', [ 'class' => 'blog--featured-card-image', 'loading' => 'lazy' ] ); ?>
                </div>
                <?php endif; ?>
                <div class="blog--featured-card-secondary-content">
                    <?php if ( ! empty( $post_cats ) ) : ?>
                    <div class="g--paragraph xsmall bold g--text-color--pink margin-bottom-0">
                        <?php echo esc_html( $post_cats[0]->name ); ?>
                    </div>
                    <?php endif; ?>
                    <div class="g--paragraph bold margin-bottom-0"><?php the_title(); ?></div>
                    <div class="blog--featured-card-secondary-meta">
                        <div class="g--paragraph xsmall g--text-color--light margin-bottom-0">
                            <?php echo esc_html( get_the_author() ); ?>
                            &middot;
                            <?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endwhile; wp_reset_postdata(); ?>
    </div>
    </div>

    <!-- Pagination -->
    <div class="blog--pagination g--margin-top-48">
        <?php
        echo paginate_links( [
            'total'     => $grid_query->max_num_pages,
            'current'   => $paged,
            'prev_text' => '&larr;',
            'next_text' => '&rarr;',
            'type'      => 'list',
        ] );
        ?>
    </div>

    <?php else : ?>
    <div class="w-dyn-list">
        <div class="w-dyn-empty">
            <p class="g--paragraph"><?php esc_html_e( 'No posts found.', 'aperio' ); ?></p>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /.g--container -->
</section>

<?php get_footer(); ?>
