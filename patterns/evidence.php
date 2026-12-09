<?php
/**
 * Pattern: Evidence.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sf2k27_img = esc_url( get_template_directory_uri() . '/assets/img/placeholder.svg' );

register_block_pattern(
	'sf2k27/evidence',
	array(
		'title'       => __( 'Evidence', 'sf_2k27' ),
		'description' => __( 'Dark band: text + stat tiles on the left, chart in a white card on the right.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"align":"full","backgroundColor":"night","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-night-background-color has-base-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"verticalAlignment":"center"} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Built on speech-therapy expertise</h2>
			<!-- /wp:heading -->
			<!-- wp:separator {"backgroundColor":"accent"} -->
			<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
			<!-- /wp:separator -->
			<!-- wp:paragraph -->
			<p>Our exercises come from decades of logopedic research.</p>
			<!-- /wp:paragraph -->
			<!-- wp:columns -->
			<div class="wp-block-columns">
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"backgroundColor":"accent","textColor":"contrast","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
					<div class="wp-block-group has-accent-background-color has-contrast-color has-text-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":3} -->
						<h3 class="wp-block-heading">94%</h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph -->
						<p>report less snoring</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"backgroundColor":"accent","textColor":"contrast","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
					<div class="wp-block-group has-accent-background-color has-contrast-color has-text-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":3} -->
						<h3 class="wp-block-heading">10 min</h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph -->
						<p>a day</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"backgroundColor":"accent","textColor":"contrast","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
					<div class="wp-block-group has-accent-background-color has-contrast-color has-text-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":3} -->
						<h3 class="wp-block-heading">4.8</h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph -->
						<p>App Store rating</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:group {"backgroundColor":"base","style":{"spacing":{"padding":"var:preset|spacing|40"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-base-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3,"textColor":"contrast"} -->
				<h3 class="wp-block-heading has-contrast-color has-text-color">Snoring intensity over time</h3>
				<!-- /wp:heading -->
				<!-- wp:image {"sizeSlug":"large"} -->
				<figure class="wp-block-image size-large"><img src="' . $sf2k27_img . '" alt=""/></figure>
				<!-- /wp:image -->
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
