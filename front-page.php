<?php
/**
 * Front page — the same sections, in the same order, as src/routes/index.tsx.
 *
 * React order, for reference:
 *   Hero, AssuranceStrip, CategoryTiles, PopularProducts, PromoBanner, PromoCards,
 *   TrustStats, HowItWorks, ProductRow (men's), ProductRow (wellness), GuidesTeaser,
 *   SupportBanner, Testimonials, Faq
 *
 * The editor content of whichever page is set as the front page is deliberately NOT
 * rendered. Earlier this template called the_content(), which dumped the previous
 * theme's page builder output — sliders, old banners, old blocks — underneath these
 * sections. That was the "two sites mixed together" symptom.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/assurances' );
get_template_part( 'template-parts/home/category-tiles' );
get_template_part( 'template-parts/home/popular-products' );
get_template_part( 'template-parts/home/promo-banner' );
get_template_part( 'template-parts/home/promo-cards' );
get_template_part( 'template-parts/home/trust-stats' );
get_template_part( 'template-parts/home/how-it-works' );

/*
 * The two named product rows.
 *
 * React hard-coded "Best Sellers in Men's Health" and "Wellness, Hair & Skin
 * Essentials" because its catalogue was seeded with those groups. Titles here are
 * built from the store's two largest real categories, so a row can never advertise a
 * category that does not exist — which is what would happen on this catalogue, where
 * the top categories are Erectile Dysfunction and Anti Worm.
 */
$powpills_row_cats = powpills_product_categories( 2 );

if ( isset( $powpills_row_cats[0] ) ) {
	get_template_part(
		'template-parts/home/product-row',
		null,
		array(
			'title'     => sprintf(
				/* translators: %s: product category name. */
				__( 'Best Sellers in %s', 'powpills' ),
				$powpills_row_cats[0]->name
			),
			'shortcode' => sprintf(
				'[products limit="5" columns="5" best_selling="true" category="%s"]',
				esc_attr( $powpills_row_cats[0]->slug )
			),
			'link'      => (string) get_term_link( $powpills_row_cats[0] ),
			'compact'   => true,
		)
	);
}

if ( isset( $powpills_row_cats[1] ) ) {
	get_template_part(
		'template-parts/home/product-row',
		null,
		array(
			'title'     => sprintf(
				/* translators: %s: product category name. */
				__( '%s Essentials', 'powpills' ),
				$powpills_row_cats[1]->name
			),
			'shortcode' => sprintf(
				'[products limit="5" columns="5" category="%s"]',
				esc_attr( $powpills_row_cats[1]->slug )
			),
			'link'      => (string) get_term_link( $powpills_row_cats[1] ),
			'compact'   => true,
		)
	);
}

get_template_part( 'template-parts/home/guides-teaser' );
get_template_part( 'template-parts/home/support-banner' );
get_template_part( 'template-parts/home/testimonials' );
get_template_part( 'template-parts/home/faq' );

get_footer();
