<?php
/**
 * Pattern: FAQ.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

register_block_pattern(
	'sf2k27/faq',
	array(
		'title'       => __( 'FAQ', 'sf_2k27' ),
		'description' => __( 'Two-column accordion of frequently asked questions.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","alignItems":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Frequently asked questions</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><a href="#">More questions?</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:details {"summary":"How long does it take to see results?"} -->
			<details class="wp-block-details">
				<summary>How long does it take to see results?</summary>
				<!-- wp:paragraph -->
				<p>Many users notice a difference within a few weeks of daily training.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
			<!-- wp:details {"summary":"Is Snore Free suitable for everyone?"} -->
			<details class="wp-block-details">
				<summary>Is Snore Free suitable for everyone?</summary>
				<!-- wp:paragraph -->
				<p>Snore Free is a wellness app for adults. If you suspect you have sleep apnea, please consult a physician.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
			<!-- wp:details {"summary":"Are the exercises difficult?"} -->
			<details class="wp-block-details">
				<summary>Are the exercises difficult?</summary>
				<!-- wp:paragraph -->
				<p>No — the exercises are short, gentle, and easy to follow.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:details {"summary":"Do I need any equipment?"} -->
			<details class="wp-block-details">
				<summary>Do I need any equipment?</summary>
				<!-- wp:paragraph -->
				<p>No — just your phone and a few quiet minutes.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
			<!-- wp:details {"summary":"Can I use the app with a partner?"} -->
			<details class="wp-block-details">
				<summary>Can I use the app with a partner?</summary>
				<!-- wp:paragraph -->
				<p>Yes — you train on your own schedule, and a partner can join in.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
			<!-- wp:details {"summary":"Can I cancel anytime?"} -->
			<details class="wp-block-details">
				<summary>Can I cancel anytime?</summary>
				<!-- wp:paragraph -->
				<p>Yes, you can cancel your subscription anytime.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
',
	)
);
