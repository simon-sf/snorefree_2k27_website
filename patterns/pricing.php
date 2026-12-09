<?php
/**
 * Pattern: Pricing.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

register_block_pattern(
	'sf2k27/pricing',
	array(
		'title'       => __( 'Pricing', 'sf_2k27' ),
		'description' => __( 'Three pricing tiers with a highlighted plan.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","alignItems":"flex-end","flexWrap":"wrap"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Choose your plan</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p>A quieter, brighter you starts today.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|40"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Monthly</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><strong>€9.99</strong> / month</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p>Cancel anytime.</p>
				<!-- /wp:paragraph -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Get started</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"accent","textColor":"contrast","style":{"spacing":{"padding":"var:preset|spacing|40"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-accent-background-color has-contrast-color has-text-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--40)">
				<!-- wp:group {"backgroundColor":"primary-dark","textColor":"base","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-group has-primary-dark-background-color has-base-color has-text-color has-background" style="border-radius:999px">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem"}}} -->
					<p style="font-size:0.75rem">Most popular</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Annual</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><strong>€59.99</strong> / year</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p>Save 50%</p>
				<!-- /wp:paragraph -->
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Get started</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|40"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Lifetime</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><strong>€149.99</strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p>One-time payment.</p>
				<!-- /wp:paragraph -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Get started</a></div>
				<!-- /wp:button -->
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
