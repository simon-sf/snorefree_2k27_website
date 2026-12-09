<?php
/**
 * Pattern: How it works.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

register_block_pattern(
	'sf2k27/how-it-works',
	array(
		'title'       => __( 'How it works', 'sf_2k27' ),
		'description' => __( 'Three step cards with number circles and icons.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"anchor":"how-it-works","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" id="how-it-works" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading">How it works</h2>
	<!-- /wp:heading -->
	<!-- wp:separator {"backgroundColor":"accent"} -->
	<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
	<!-- /wp:separator -->
	<!-- wp:paragraph -->
	<p>Just a few minutes a day. A stronger, quieter you.</p>
	<!-- /wp:paragraph -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px","color":"var:preset|color|accent","width":"1px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;border-color:var(--wp--preset--color--accent);border-width:1px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
				<div class="wp-block-group">
					<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
					<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">1</div>
					<!-- /wp:group -->
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Check in</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Answer a few questions so the app builds your plan.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px","color":"var:preset|color|accent","width":"1px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;border-color:var(--wp--preset--color--accent);border-width:1px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
				<div class="wp-block-group">
					<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
					<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">2</div>
					<!-- /wp:group -->
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Daily training</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Follow short guided exercises — about 10 minutes a day.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px","color":"var:preset|color|accent","width":"1px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;border-color:var(--wp--preset--color--accent);border-width:1px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
				<div class="wp-block-group">
					<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
					<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">3</div>
					<!-- /wp:group -->
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Track progress</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Watch your sleep and snoring improve over time.</p>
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
