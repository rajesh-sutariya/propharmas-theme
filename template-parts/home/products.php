<?php
/**
 * Featured / best-selling product rows.
 *
 * Replaces PopularProducts and ProductRow from ProductShowcase.tsx. Rather than
 * a bespoke query, this defers to WooCommerce's own `[products]` shortcode, so
 * pricing, variations, stock status, sale badges and "add to cart" behaviour are
 * all handled natively — and the theme's CSS already styles that markup.
 *
 * Mark products as Featured in Products → All Products → the star column.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! powpills_has_woocommerce() ) {
	return;
}

/**
 * Each row: heading + a `[products]` shortcode.
 *
 * Useful attributes:
 *   visibility="featured"      — only featured products
 *   best_selling="true"        — ordered by sales
 *   newest="true"              — most recent first
 *   category="slug,slug"       — restrict to categories
 *   on_sale="true"             — only discounted products
 */
$powpills_rows = array(
	array(
		'title'     => __( 'Featured products', 'powpills' ),
		'shortcode' => '[products limit="5" columns="5" visibility="featured"]',
	),
	array(
		'title'     => __( 'Best sellers', 'powpills' ),
		'shortcode' => '[products limit="5" columns="5" best_selling="true"]',
	),
	array(
		'title'     => __( 'New arrivals', 'powpills' ),
		'shortcode' => '[products limit="5" columns="5" newest="true"]',
	),
);

foreach ( $powpills_rows as $powpills_row ) :

	/*
	 * Render the shortcode first and inspect the result.
	 *
	 * WooCommerce returns an empty <div class="woocommerce columns-5"></div> when a
	 * query matches nothing — for example when no product is flagged Featured. Printing
	 * the heading above that leaves a title with a blank gap under it, which is what
	 * happened on the live site. Skip the whole row instead.
	 */
	$powpills_markup = do_shortcode( $powpills_row['shortcode'] );

	if ( false === stripos( $powpills_markup, '<li' ) ) {
		continue;
	}
	?>
	<section class="pp-container pp-section">
		<div class="pp-rowhead">
			<h2 class="pp-heading__title"><?php echo esc_html( $powpills_row['title'] ); ?></h2>
			<a class="pp-rowhead__link" href="<?php echo esc_url( powpills_shop_url() ); ?>">
				<?php esc_html_e( 'View all →', 'powpills' ); ?>
			</a>
		</div>

		<div class="woocommerce">
			<?php
			// WooCommerce's own loop output; styled by sections 18 and 20 of style.css.
			echo $powpills_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	</section>
	<?php
endforeach;
