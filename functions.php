<?php
/**
 * Snore Free 2k27 theme functions.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the theme text domain for translations.
 */
function sf2k27_setup() {
	load_theme_textdomain( 'sf_2k27', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'sf2k27_setup' );

/**
 * Keep the exported header's unconfigured Navigation block empty.
 *
 * WordPress otherwise substitutes an automatic Page List when a Navigation
 * block has no assigned menu or inner blocks.
 */
add_filter( 'block_core_navigation_render_fallback', '__return_false' );

/**
 * Allow SVG uploads (used for logo and illustration assets).
 *
 * @param array $mimes Mime types keyed by extension.
 * @return array
 */
function sf2k27_enable_svg_upload( $mimes ) {
	if ( current_user_can( 'unfiltered_html' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'sf2k27_enable_svg_upload' );

/**
 * Register block patterns from the patterns/ directory.
 */
function sf2k27_register_patterns() {
	register_block_pattern_category(
		'sf2k27',
		array( 'label' => __( 'Snore Free', 'sf_2k27' ) )
	);

	$pattern_files = glob( get_template_directory() . '/patterns/*.php' );

	if ( ! is_array( $pattern_files ) ) {
		return;
	}

	foreach ( $pattern_files as $file ) {
		require $file;
	}
}
add_action( 'init', 'sf2k27_register_patterns' );

/**
 * Register custom blocks and load the icon registry.
 */
function sf2k27_register_blocks() {
	require_once get_template_directory() . '/inc/icons.php';
	register_block_type( get_template_directory() . '/blocks/icon-card' );
}
add_action( 'init', 'sf2k27_register_blocks' );

/**
 * Enqueue the Icon Card block editor assets and pass the icon set.
 */
function sf2k27_enqueue_icon_card_editor() {
	if ( ! function_exists( 'sf2k27_icon_paths' ) ) {
		require_once get_template_directory() . '/inc/icons.php';
	}

	wp_enqueue_style(
		'sf2k27-icon-card-editor-style',
		get_template_directory_uri() . '/assets/css/icon-card.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/css/icon-card.css' )
	);

	wp_enqueue_script(
		'sf2k27-icon-card-script',
		get_template_directory_uri() . '/blocks/icon-card/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		(string) filemtime( get_template_directory() . '/blocks/icon-card/index.js' ),
		true
	);

	wp_localize_script(
		'sf2k27-icon-card-script',
		'sf2k27IconCard',
		array( 'icons' => sf2k27_icon_paths() )
	);
}
add_action( 'enqueue_block_editor_assets', 'sf2k27_enqueue_icon_card_editor' );

/**
 * Enqueue the theme's main stylesheet (style.css) on all pages.
 */
function sf2k27_enqueue_global_styles() {
	wp_enqueue_style(
		'sf2k27-style',
		get_stylesheet_uri(),
		array(),
		(string) filemtime( get_template_directory() . '/style.css' )
	);

	wp_enqueue_style(
		'sf2k27-icon-card-style',
		get_template_directory_uri() . '/assets/css/icon-card.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/css/icon-card.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'sf2k27_enqueue_global_styles' );

/**
 * Enqueue the causes-slider script on the front page.
 */
function sf2k27_enqueue_assets() {

   	wp_enqueue_style(
		'sf2k27-custom',
		get_template_directory_uri() . '/assets/css/custom.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/css/custom.css' )
	);

	if ( ! is_front_page() ) {
		return;
	}

	wp_enqueue_style(
		'sf2k27-causes-slider',
		get_template_directory_uri() . '/assets/css/causes-slider.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/css/causes-slider.css' )
	);

	wp_enqueue_script(
		'sf2k27-causes-slider',
		get_template_directory_uri() . '/assets/js/causes-slider.js',
		array(),
		(string) filemtime( get_template_directory() . '/assets/js/causes-slider.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sf2k27_enqueue_assets' );
