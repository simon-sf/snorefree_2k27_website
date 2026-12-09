<?php
/**
 * Pattern: Why snoring happens (slider).
 *
 * @package sf_2k27
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sf2k27_img = esc_url( get_template_directory_uri() . '/assets/img/placeholder.svg' );

register_block_pattern(
	'sf2k27/causes-slider',
	array(
		'title'       => __( 'Why snoring happens (slider)', 'sf_2k27' ),
		'description' => __( 'Gradient banner slider of the three causes of snoring.', 'sf_2k27' ),
		'categories'  => array( 'sf2k27' ),
		'content'     => '
<!-- wp:group {"anchor":"why-snoring","align":"full","backgroundColor":"night","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-night-background-color has-base-color has-text-color has-background" id="why-snoring" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"level":2,"className":"sf2k27-slider-title"} -->
	<h2 class="wp-block-heading sf2k27-slider-title">Why snoring happens</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"className":"sf2k27-slider-intro"} -->
	<p class="sf2k27-slider-intro">Three common causes — and how daily training helps.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"sf2k27-slider","layout":{"type":"constrained"}} -->
	<div class="wp-block-group sf2k27-slider">
		<!-- wp:group {"className":"sf2k27-slider__slide"} -->
		<div class="wp-block-group sf2k27-slider__slide">
			<!-- wp:columns {"verticalAlignment":"center"} -->
			<div class="wp-block-columns are-vertically-aligned-center">
				<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Soft palate</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph -->
					<p>A relaxed soft palate can narrow the airway.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
					<!-- wp:image {"sizeSlug":"large"} -->
					<figure class="wp-block-image size-large"><img src="' . $sf2k27_img . '" alt="' . esc_attr__( 'Soft palate', 'sf_2k27' ) . '"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"sf2k27-slider__slide"} -->
		<div class="wp-block-group sf2k27-slider__slide">
			<!-- wp:columns {"verticalAlignment":"center"} -->
			<div class="wp-block-columns are-vertically-aligned-center">
				<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Tongue base</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph -->
					<p>A tongue that falls back can restrict airflow.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
					<!-- wp:image {"sizeSlug":"large"} -->
					<figure class="wp-block-image size-large"><img src="' . $sf2k27_img . '" alt="' . esc_attr__( 'Tongue base', 'sf_2k27' ) . '"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"sf2k27-slider__slide"} -->
		<div class="wp-block-group sf2k27-slider__slide">
			<!-- wp:columns {"verticalAlignment":"center"} -->
			<div class="wp-block-columns are-vertically-aligned-center">
				<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Larynx</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph -->
					<p>A narrowed larynx affects breathing during sleep.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
					<!-- wp:image {"sizeSlug":"large"} -->
					<figure class="wp-block-image size-large"><img src="' . $sf2k27_img . '" alt="' . esc_attr__( 'Larynx', 'sf_2k27' ) . '"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
		</div>
		<!-- /wp:group -->

		<!-- wp:html -->
		<div class="sf2k27-slider__controls">
			<button type="button" class="sf2k27-slider__prev" aria-label="' . esc_attr__( 'Previous slide', 'sf_2k27' ) . '">&#8249;</button>
			<div class="sf2k27-slider__dots" role="group" aria-label="' . esc_attr__( 'Choose slide', 'sf_2k27' ) . '">
				<button type="button" class="sf2k27-slider__dot" aria-label="' . esc_attr__( 'Go to slide 1', 'sf_2k27' ) . '"></button>
				<button type="button" class="sf2k27-slider__dot" aria-label="' . esc_attr__( 'Go to slide 2', 'sf_2k27' ) . '"></button>
				<button type="button" class="sf2k27-slider__dot" aria-label="' . esc_attr__( 'Go to slide 3', 'sf_2k27' ) . '"></button>
			</div>
			<button type="button" class="sf2k27-slider__next" aria-label="' . esc_attr__( 'Next slide', 'sf_2k27' ) . '">&#8250;</button>
		</div>
		<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
',
	)
);
