<?php
/**
 * Pattern: Testimonials.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sf2k27_img = esc_url( get_template_directory_uri() . '/assets/img/placeholder.svg' );

register_block_pattern(
	'sf2k27/testimonials',
	array(
		'title'       => __( 'Testimonials', 'sf_2k27' ),
		'description' => __( 'Three testimonial cards.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">What people say</h2>
	<!-- /wp:heading -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|40"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--40)">
				<!-- wp:image {"width":56,"height":56,"className":"is-style-rounded"} -->
				<figure class="wp-block-image is-resized is-style-rounded"><img src="' . $sf2k27_img . '" alt="" style="width:56px;height:56px"/></figure>
				<!-- /wp:image -->
				<!-- wp:paragraph -->
				<p>"I finally sleep through the night again."</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
				<p style="font-weight:700">Alex, 42</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|40"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--40)">
				<!-- wp:image {"width":56,"height":56,"className":"is-style-rounded"} -->
				<figure class="wp-block-image is-resized is-style-rounded"><img src="' . $sf2k27_img . '" alt="" style="width:56px;height:56px"/></figure>
				<!-- /wp:image -->
				<!-- wp:paragraph -->
				<p>"Short and easy — I do it with my morning coffee."</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
				<p style="font-weight:700">Maria, 35</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|40"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--40)">
				<!-- wp:image {"width":56,"height":56,"className":"is-style-rounded"} -->
				<figure class="wp-block-image is-resized is-style-rounded"><img src="' . $sf2k27_img . '" alt="" style="width:56px;height:56px"/></figure>
				<!-- /wp:image -->
				<!-- wp:paragraph -->
				<p>"My partner noticed the difference within weeks."</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
				<p style="font-weight:700">Sam, 48</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
',
	)
);
