<?php
/**
 * Aperio Theme — functions.php
 *
 * Theme setup, asset enqueueing, and WordPress feature registration.
 * All CSS and JS is served from the original Webflow CDN; this file
 * simply registers and conditionally loads each file via the standard
 * WordPress enqueue API so nothing is hardcoded in the templates.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// 1. Theme setup
// ---------------------------------------------------------------------------

add_action( 'after_setup_theme', function () {

	// Make theme strings translatable.
	load_theme_textdomain( 'aperio', get_template_directory() . '/languages' );

	// Title tag managed by WordPress.
	add_theme_support( 'title-tag' );

	// Post thumbnails (featured images) used by blog / customers templates.
	add_theme_support( 'post-thumbnails' );

	// Wide/full-width blocks.
	add_theme_support( 'align-wide' );

	// HTML5 output for core elements.
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'script',
		'style',
	] );

	// Register navigation menu locations.
	register_nav_menus( [
		'primary'  => __( 'Primary Navigation', 'aperio' ),
		'footer'   => __( 'Footer Navigation',  'aperio' ),
	] );
} );

// ---------------------------------------------------------------------------
// 2. CDN asset handles — keeps strings DRY across enqueue calls
// ---------------------------------------------------------------------------

const APERIO_CDN        = 'https://cdn.prod.website-files.com/61717799a852418a278cfa9b/';
const APERIO_CDN_BLOG   = 'https://cdn.prod.website-files.com/619c916dd7a3fa284adc0b27/';
const APERIO_JSDELIVR   = 'https://cdn.jsdelivr.net/gh/';

// ---------------------------------------------------------------------------
// 3. Enqueue stylesheets and scripts
// ---------------------------------------------------------------------------

add_action( 'wp_enqueue_scripts', 'aperio_enqueue_assets' );

function aperio_enqueue_assets() {

	// ---- Stylesheets -------------------------------------------------------

	// Webflow shared stylesheet (covers every page).
	wp_enqueue_style(
		'aperio-webflow-shared',
		APERIO_CDN . 'css/close-website.shared.59277e839.min.css',
		[],
		null   // version managed upstream; set to null to avoid cache-busting
	);

	// Normalize (loaded from the ajax CDN on some pages in the original site).
	wp_enqueue_style(
		'aperio-normalize',
		'https://ajax.googleapis.com/ajax/libs/normalize/8.0.1/normalize.min.css',
		[],
		'8.0.1'
	);

	// Theme-level overrides (edit aperio-theme/assets/theme.css to customise).
	if ( file_exists( get_template_directory() . '/assets/theme.css' ) ) {
		wp_enqueue_style(
			'aperio-theme',
			get_template_directory_uri() . '/assets/theme.css',
			[ 'aperio-webflow-shared' ],
			wp_get_theme()->get( 'Version' )
		);
	}

	// ---- Head scripts ------------------------------------------------------

	// Google WebFont loader (loads Lato).
	wp_enqueue_script(
		'aperio-webfont',
		'https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js',
		[],
		null,
		false  // must load in <head>
	);

	wp_add_inline_script(
		'aperio-webfont',
		"WebFont.load({ google: { families: ['Lato:100,100italic,300,300italic,400,400italic,700,700italic,900,900italic'] } });"
	);

	// Weglot translation widget.
	wp_enqueue_script(
		'aperio-weglot',
		'https://cdn.weglot.com/weglot.min.js?api_key=wg_723a884236fa820c6c2e603dc5f2a8810',
		[],
		null,
		false
	);

	// Navattic SDK.
	wp_enqueue_script(
		'aperio-navattic',
		'https://js.navattic.com/sdk.js',
		[],
		null,
		false
	);

	// ---- Footer scripts (common to every page) -----------------------------

	// jQuery (Webflow CDN copy — preserves SRI hash from original).
	wp_enqueue_script(
		'aperio-jquery',
		'https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=61717799a852418a278cfa9b',
		[],
		null,
		true
	);
	wp_script_add_data( 'aperio-jquery', 'integrity',    'sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=' );
	wp_script_add_data( 'aperio-jquery', 'crossorigin',  'anonymous' );

	// Webflow JS chunks (always loaded, all pages).
	$schunks = [
		'e0c428ff9737f919' => 'sha384-ar82P9eriV3WGOD8Lkag3kPxxkFE9GSaSPalaC0MRlR/5aACGoFQNfyqt0dNuYvt',
		'9848f0e380f0e74b' => 'sha384-Va0MuKTcQSVs/d++ErYXuwOfaQ0VJLYYhBwg/USi/u04kPl4XMSwKaLfFAZmyPc6',
		'f919141e3448519b' => 'sha384-0dpL+rRIdWgp7t4mWakP0H+6RU4n3g9xP4SmJZle+xurEqe4cffHHB2MF1N5SqpQ',
		'121b0d7ff03e0f4a' => 'sha384-xmxYNW5cjPqRkOstIN2AtIcrlQOgIF4k5PmI7WPxkrTXkUGtbSKaezRTaxUTpIEs',
	];

	$prev = 'aperio-jquery';
	foreach ( $schunks as $hash => $integrity ) {
		$handle = 'aperio-schunk-' . substr( $hash, 0, 8 );
		wp_enqueue_script(
			$handle,
			APERIO_CDN . "js/close-website.schunk.{$hash}.js",
			[ $prev ],
			null,
			true
		);
		wp_script_add_data( $handle, 'integrity',   $integrity );
		wp_script_add_data( $handle, 'crossorigin', 'anonymous' );
		$prev = $handle;
	}

	// instant.page preloader.
	wp_enqueue_script( 'aperio-instant-page', '//instant.page/5.1.1', [], null, true );

	// Form validation.
	wp_enqueue_script(
		'aperio-form-validation',
		APERIO_JSDELIVR . 'Wrapp-dev/public-scripts@master/form-validation.min.js',
		[ 'aperio-jquery' ],
		null,
		true
	);

	// Close UTM tracker.
	wp_enqueue_script(
		'aperio-utm',
		APERIO_JSDELIVR . 'closeio/webflow-js@db91aca/utm.min.js',
		[ 'aperio-jquery' ],
		null,
		true
	);

	// Close modals.
	wp_enqueue_script(
		'aperio-modals',
		APERIO_JSDELIVR . 'closeio/webflow-js@db91aca/modals.min.js',
		[ 'aperio-jquery' ],
		null,
		true
	);

	// ---- Page-specific JS bundles ------------------------------------------
	// Each bundle corresponds to a group of pages that share the same
	// Webflow page chunk. We detect the active template and enqueue only
	// the bundle required for that page.

	$bundles = [
		// handle                  hash          integrity                                        deps
		'aperio-bundle-home'    => [ 'b665a732', 'sha384-YFuEcxVIB4/3v4zNM24BOzKEARxz/t2l/bKcQFrx3hK/7VrQFcrq92mbAYpDkFIV', 'close-website.b665a732.d45451a5d89195cd' ],
		'aperio-bundle-feature' => [ 'a3cf17f6', null,                                                                           'close-website.a3cf17f6.be3d3dfdab6f0e1b' ],
		'aperio-bundle-about'   => [ '094313ac', null,                                                                           'close-website.094313ac.2223a96cf3cdaf6e' ],
		'aperio-bundle-general' => [ 'a1d26413', null,                                                                           'close-website.a1d26413.b8a5871bdaf1ae54' ],
	];

	// Determine which bundle to load.
	$active_bundle = 'aperio-bundle-general'; // default

	if ( is_front_page() || is_page( [ 'home', 'de', 'es', 'fr', 'pt' ] ) ) {
		$active_bundle = 'aperio-bundle-home';
	} elseif ( is_page_template( 'template-feature.php' ) ) {
		$active_bundle = 'aperio-bundle-feature';
	} elseif ( is_page_template( 'template-about.php' ) ) {
		$active_bundle = 'aperio-bundle-about';
	}
	// All other pages (blog listing, pricing, legal, changelog, etc.)
	// fall through to the 'general' bundle.

	if ( isset( $bundles[ $active_bundle ] ) ) {
		[ $hash, $integrity, $filename ] = $bundles[ $active_bundle ];
		wp_enqueue_script(
			$active_bundle,
			APERIO_CDN . "js/{$filename}.js",
			[ 'aperio-jquery' ],
			null,
			true
		);
		if ( $integrity ) {
			wp_script_add_data( $active_bundle, 'integrity',   $integrity );
			wp_script_add_data( $active_bundle, 'crossorigin', 'anonymous' );
		}
	}

	// forms.js — loaded on pages that contain embedded forms.
	if ( is_page_template( 'template-blog.php' ) || is_singular( 'post' ) ) {
		wp_enqueue_script(
			'aperio-forms-js',
			APERIO_JSDELIVR . 'closeio/webflow-js@latest/forms.js',
			[ 'aperio-jquery' ],
			null,
			true
		);
	}
}

// ---------------------------------------------------------------------------
// 4. Output SRI attributes on script tags generated by wp_enqueue_script()
// ---------------------------------------------------------------------------

add_filter( 'script_loader_tag', 'aperio_add_sri_attributes', 10, 3 );

function aperio_add_sri_attributes( string $tag, string $handle, string $src ): string {
	$integrity   = wp_scripts()->get_data( $handle, 'integrity' );
	$crossorigin = wp_scripts()->get_data( $handle, 'crossorigin' );

	if ( $integrity ) {
		$tag = str_replace( ' src=', ' integrity="' . esc_attr( $integrity ) . '" crossorigin="' . esc_attr( $crossorigin ?: 'anonymous' ) . '" src=', $tag );
	}

	return $tag;
}

// ---------------------------------------------------------------------------
// 5. Custom excerpt length for blog listings
// ---------------------------------------------------------------------------

add_filter( 'excerpt_length', fn() => 25 );
add_filter( 'excerpt_more',   fn() => '&hellip;' );

// ---------------------------------------------------------------------------
// 6. Theme-level custom post types / taxonomies (extend as needed)
// ---------------------------------------------------------------------------

add_action( 'init', function () {

	// Changelog entries.
	register_post_type( 'changelog', [
		'label'       => __( 'Changelog', 'aperio' ),
		'labels'      => [
			'name'          => __( 'Changelog', 'aperio' ),
			'singular_name' => __( 'Changelog Entry', 'aperio' ),
			'add_new_item'  => __( 'Add New Entry', 'aperio' ),
		],
		'public'      => true,
		'has_archive' => true,
		'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
		'menu_icon'   => 'dashicons-update',
		'rewrite'     => [ 'slug' => 'changelog' ],
		'show_in_rest' => true,
	] );

	// Customer case studies.
	register_post_type( 'customer', [
		'label'       => __( 'Customers', 'aperio' ),
		'labels'      => [
			'name'          => __( 'Customers', 'aperio' ),
			'singular_name' => __( 'Customer', 'aperio' ),
		],
		'public'      => true,
		'has_archive' => true,
		'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
		'menu_icon'   => 'dashicons-groups',
		'rewrite'     => [ 'slug' => 'customers' ],
		'show_in_rest' => true,
	] );

	// Integrations.
	register_post_type( 'integration', [
		'label'       => __( 'Integrations', 'aperio' ),
		'labels'      => [
			'name'          => __( 'Integrations', 'aperio' ),
			'singular_name' => __( 'Integration', 'aperio' ),
		],
		'public'      => true,
		'has_archive' => true,
		'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
		'menu_icon'   => 'dashicons-admin-plugins',
		'rewrite'     => [ 'slug' => 'integrations' ],
		'show_in_rest' => true,
	] );

	// Changelog type taxonomy (e.g. "New Feature", "Improvement", "Bug Fix").
	register_taxonomy( 'changelog_type', 'changelog', [
		'label'        => __( 'Type', 'aperio' ),
		'hierarchical' => false,
		'rewrite'      => [ 'slug' => 'changelog-type' ],
		'show_in_rest' => true,
	] );

	// Integration category taxonomy.
	register_taxonomy( 'integration_category', 'integration', [
		'label'        => __( 'Category', 'aperio' ),
		'hierarchical' => true,
		'rewrite'      => [ 'slug' => 'integration-category' ],
		'show_in_rest' => true,
	] );
} );

// ---------------------------------------------------------------------------
// 7. Helpers available to all templates
// ---------------------------------------------------------------------------

/**
 * Return a human-readable "time ago" string for a post date, or fall back
 * to the formatted date when the post is older than 30 days.
 */
function aperio_post_date( int $post_id = 0 ): string {
	$timestamp = get_post_timestamp( $post_id ?: get_the_ID() );
	$diff      = time() - $timestamp;

	if ( $diff < DAY_IN_SECONDS * 30 ) {
		return human_time_diff( $timestamp ) . ' ' . __( 'ago', 'aperio' );
	}

	return get_the_date( 'F j, Y', $post_id ?: get_the_ID() );
}

/**
 * Output the changelog entry type badge (mirrors the Webflow .tab-text pattern).
 */
function aperio_changelog_badge( int $post_id = 0 ): void {
	$terms = get_the_terms( $post_id ?: get_the_ID(), 'changelog_type' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$type = esc_html( $terms[0]->name );
		echo '<div class="changelog-tab"><div class="tab-text">' . $type . '</div></div>';
	}
}
