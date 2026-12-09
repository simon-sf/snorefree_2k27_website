<?php
/**
 * Pattern: Features.
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

register_block_pattern(
	'sf2k27/features',
	array(
		'title'       => __( 'Features', 'sf_2k27' ),
		'description' => __( 'Six benefit cards with circular icons.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading">More than quiet nights</h2>
	<!-- /wp:heading -->
	<!-- wp:separator {"backgroundColor":"accent"} -->
	<hr class="wp-block-separator has-text-color has-accent-color has-alpha-channel-opacity has-accent-background-color has-background"/>
	<!-- /wp:separator -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Reduces snoring</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Noticeably quieter nights for you and your partner.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Better sleep quality</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Fall asleep faster and wake up more refreshed.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Simple daily routine</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Just 10 minutes a day, anytime, anywhere.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Drug-free and natural</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Real results through natural muscle training.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Guided in the app</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Clear instructions and progress tracking.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"surface","style":{"spacing":{"padding":"var:preset|spacing|30"},"border":{"radius":"14px"}}} -->
			<div class="wp-block-group has-surface-background-color has-background" style="border-radius:14px;padding:var(--wp--preset--spacing--30)">
				<!-- wp:group {"backgroundColor":"accent","textColor":"primary-dark","style":{"border":{"radius":"999px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-group has-accent-background-color has-primary-dark-color has-text-color has-background" style="border-radius:999px">
					<!-- wp:html -->
					<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
					<!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">A happier you (and them)</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>More energy, better mood, stronger relationships.</p>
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
