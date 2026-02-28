<?php
/**
 * Template Name: Customers
 *
 * Aperio Theme — template-customers.php
 *
 * Customer case-study grid with The Loop over the "customer" custom post type.
 * Mirrors the layout of customers.html.
 *
 * Source: customers.html (JS bundle: 094313ac)
 */

$paged       = max( 1, get_query_var( 'paged' ) );
$customers_q = new WP_Query( [
	'post_type'      => 'customer',
	'posts_per_page' => 12,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => 'DESC',
] );

get_header();
?>

<!-- Customers hero -->
<section class="g--section">
<div class="g--container">

    <div class="g--text-center g--max-width-808" style="margin: 0 auto;">
        <h1 class="hxl3"><?php the_title(); ?></h1>
        <?php if ( get_the_content() ) : ?>
        <div class="g--paragraph large text-color--medium">
            <?php the_content(); ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="g--margin-bottom-64"></div>

    <!-- Customer cards grid -->
    <div class="g--max-width-1024 full-width w-dyn-list">
    <div role="list" class="case-study--grid w-dyn-items">

    <?php if ( $customers_q->have_posts() ) : ?>
        <?php
        while ( $customers_q->have_posts() ) :
            $customers_q->the_post();
            $excerpt   = get_the_excerpt();
            $meta_role = get_post_meta( get_the_ID(), 'customer_role', true );
            $meta_co   = get_post_meta( get_the_ID(), 'customer_company', true );
            ?>
            <div id="post-<?php the_ID(); ?>"
                 role="listitem"
                 class="w-dyn-item">
                <a href="<?php the_permalink(); ?>" class="case-study--card w-inline-block">

                    <?php if ( has_post_thumbnail() ) : ?>
                    <div class="case-study--card-photo-wrapper">
                        <?php the_post_thumbnail( 'medium_large', [
                            'class'   => 'case-study--card-photo',
                            'loading' => 'lazy',
                        ] ); ?>
                    </div>
                    <?php endif; ?>

                    <div class="case-study--card-content">
                        <?php if ( $excerpt ) : ?>
                        <div class="case-study--card-quote g--paragraph">
                            &ldquo;<?php echo esc_html( $excerpt ); ?>&rdquo;
                        </div>
                        <?php endif; ?>

                        <div class="case-study--card-meta">
                            <div class="g--paragraph small bold margin-bottom-0"><?php the_title(); ?></div>
                            <?php if ( $meta_role || $meta_co ) : ?>
                            <div class="g--paragraph small g--text-color--light margin-bottom-0">
                                <?php echo esc_html( implode( ', ', array_filter( [ $meta_role, $meta_co ] ) ) ); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </a>
            </div>
        <?php endwhile; wp_reset_postdata(); ?>

        <!-- Pagination -->
        <div class="customers--pagination g--margin-top-48" style="grid-column: 1 / -1;">
            <?php
            echo paginate_links( [
                'total'     => $customers_q->max_num_pages,
                'current'   => $paged,
                'prev_text' => '&larr;',
                'next_text' => '&rarr;',
                'type'      => 'list',
            ] );
            ?>
        </div>

    <?php else : ?>
        <div class="w-dyn-empty">
            <div><?php esc_html_e( 'No customer stories found.', 'aperio' ); ?></div>
        </div>
    <?php endif; ?>

    </div><!-- /.w-dyn-items -->
    </div><!-- /.w-dyn-list -->

</div><!-- /.g--container -->
</section>

<?php get_footer(); ?>
