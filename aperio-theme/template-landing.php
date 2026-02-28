<?php
/**
 * Template Name: Landing / Vertical CRM
 *
 * Aperio Theme — template-landing.php
 *
 * Full-width landing page template for vertical CRM and persona pages.
 * Used for: crm.html, financial-services-crm.html, real-estate-crm.html,
 * saas-crm.html, remote-sales-crm.html, insurance-crm.html,
 * inbound-sales.html, outbound-sales.html, startups.html,
 * persona-founder.html, persona-sales-rep.html, etc.
 *
 * Content is managed via the WordPress block editor.  The Webflow CSS
 * classes (g--section, g--container, g--grid, hxl3, etc.) are available
 * globally from the shared stylesheet so editors can use them in
 * Custom HTML blocks.
 *
 * JS bundle: a3cf17f6
 */

get_header();
?>

<?php if ( have_posts() ) : ?>
<?php while ( have_posts() ) : the_post(); ?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'landing-page' ); ?>>
    <?php the_content(); ?>
</article>

<?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>
