<?php
/**
 * Front page — assembles the homepage sections in the same order as the
 * React build's src/routes/index.tsx.
 *
 * Each section lives in template-parts/home/ and hides itself when it has
 * nothing to show, so you can reorder or remove lines here freely.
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
get_template_part( 'template-parts/home/products' );
get_template_part( 'template-parts/home/promo-cards' );
get_template_part( 'template-parts/home/trust-stats' );
get_template_part( 'template-parts/home/how-it-works' );
get_template_part( 'template-parts/home/support-banner' );
get_template_part( 'template-parts/home/testimonials' );
get_template_part( 'template-parts/home/faq' );

/*
 * Deliberately NOT rendering the front page's editor content here.
 *
 * Earlier this template printed the_content() beneath the sections. If the page
 * assigned as the front page still held content from a previous theme or page
 * builder, that old markup rendered under the new sections — the "two sites
 * mixed together" symptom. The homepage is composed of the sections above only.
 *
 * To add free-form copy to the homepage, add a section file to
 * template-parts/home/ and include it in the list above.
 */

get_footer();
