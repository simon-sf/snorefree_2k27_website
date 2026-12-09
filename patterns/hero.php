<?php
/**
 * Pattern: Hero.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sf2k27_img = esc_url( get_template_directory_uri() . '/assets/img/placeholder.svg' );

register_block_pattern(
	'sf2k27/hero',
	array(
		'title'       => __( 'Hero', 'sf_2k27' ),
		'description' => __( 'Landing hero with headline, call-to-action and a phone mockup.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"verticalAlignment":"center"} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:paragraph {"textColor":"primary-dark","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="has-primary-dark-color has-text-color" style="font-weight:600">Mouth &amp; throat training</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"var:preset|font-size|xxx-large"}}} -->
			<h1 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--xxx-large)">Quieter nights. Better mornings.</h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|large"}}} -->
			<p style="font-size:var(--wp--preset--font-size--large)">10 minutes of guided exercises a day to help you snore less and sleep deeper.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#download">Download the app</a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#how-it-works">See how it works</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"large"} -->
			<figure class="wp-block-image size-large"><img src="' . $sf2k27_img . '" alt="' . esc_attr__( 'Snore Free app on a phone', 'sf_2k27' ) . '"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
',
	)
);
