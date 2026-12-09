<?php
/**
 * Pattern: Final call-to-action.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sf2k27_img = esc_url( get_template_directory_uri() . '/assets/img/placeholder.svg' );

register_block_pattern(
	'sf2k27/cta',
	array(
		'title'       => __( 'Call to action', 'sf_2k27' ),
		'description' => __( 'Final download call-to-action with app-store badges.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"anchor":"download","align":"full","backgroundColor":"primary-dark","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-dark-background-color has-base-color has-text-color has-background" id="download" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">Quieter nights start tonight</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center">Download Snore Free and start your daily training.</p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:image {"width":160} -->
		<figure class="wp-block-image is-resized"><img src="' . $sf2k27_img . '" alt="' . esc_attr__( 'Download on the App Store', 'sf_2k27' ) . '" style="width:160px"/></figure>
		<!-- /wp:image -->
		<!-- wp:image {"width":160} -->
		<figure class="wp-block-image is-resized"><img src="' . $sf2k27_img . '" alt="' . esc_attr__( 'Get it on Google Play', 'sf_2k27' ) . '" style="width:160px"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
',
	)
);
