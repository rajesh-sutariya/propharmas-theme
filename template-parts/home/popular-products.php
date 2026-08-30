<?php
/**
 * "Popular Products Across Our Store" — a port of PopularProducts in
 * src/components/home/ProductShowcase.tsx.
 *
 * React had six client-side tabs over a seeded array. Here every panel is rendered
 * server-side from a WooCommerce query so the products are real and the markup is
 * crawlable, and navigation.js switches between them. Without JavaScript the first
 * panel shows and the rest are reachable as anchors.
 *
 * A tab whose query returns nothing is dropped along with its panel, so the strip
 * never has a tab that opens an empty grid.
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

/*
 * The first three tabs match React's "All Products", "Best Sellers" and
 * "New Arrivals". The remaining tabs in React were hard-coded categories; here they
 * come from the store's own biggest categories, so they cannot point at a category
 * that does not exist.
 */
$powpills_panels = array(
	array(
		'key'       => 'all',
		'label'     => __( 'All Products', 'powpills' ),
		'shortcode' => '[products limit="5" columns="5" orderby="popularity"]',
	),
	array(
		'key'       => 'best-sellers',
		'label'     => __( 'Best Sellers', 'powpills' ),
		'shortcode' => '[products limit="5" columns="5" best_selling="true"]',
	),
	array(
		'key'       => 'new-arrivals',
		'label'     => __( 'New Arrivals', 'powpills' ),
		'shortcode' => '[products limit="5" columns="5" newest="true"]',
	),
);

foreach ( array_slice( powpills_product_categories( 3 ), 0, 3 ) as $powpills_term ) {
	$powpills_panels[] = array(
		'key'       => 'cat-' . $powpills_term->slug,
		'label'     => $powpills_term->name,
		'shortcode' => sprintf(
			'[products limit="5" columns="5" category="%s"]',
			esc_attr( $powpills_term->slug )
		),
	);
}

// Render first, then drop anything empty — a heading over a blank grid looks broken.
$powpills_rendered = array();

foreach ( $powpills_panels as $powpills_panel ) {
	$powpills_markup = do_shortcode( $powpills_panel['shortcode'] );

	if ( false === stripos( $powpills_markup, '<li' ) ) {
		continue;
	}

	$powpills_panel['markup'] = $powpills_markup;
	$powpills_rendered[]      = $powpills_panel;
}

if ( ! $powpills_rendered ) {
	return;
}
?>
<section class="pp-container pp-section pp-popular" data-pp-tabgroup>

	<div class="pp-rowhead">
		<h2 class="pp-heading__title pp-heading__title--left">
			<?php esc_html_e( 'Popular Products Across Our Store', 'powpills' ); ?>
		</h2>
		<a class="pp-rowhead__link" href="<?php echo esc_url( powpills_shop_url() ); ?>">
			<?php esc_html_e( 'View All Products →', 'powpills' ); ?>
		</a>
	</div>

	<div class="pp-ptabs" role="tablist">
		<?php foreach ( $powpills_rendered as $powpills_i => $powpills_panel ) : ?>
			<a
				class="pp-ptabs__tab<?php echo 0 === $powpills_i ? ' pp-ptabs__tab--active' : ''; ?>"
				href="#pp-pop-<?php echo esc_attr( $powpills_panel['key'] ); ?>"
			>
				<?php echo esc_html( $powpills_panel['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>

	<div class="pp-ptabs__panels">
		<?php foreach ( $powpills_rendered as $powpills_i => $powpills_panel ) : ?>
			<div
				class="pp-ptabs__panel<?php echo 0 === $powpills_i ? ' is-active' : ''; ?>"
				id="pp-pop-<?php echo esc_attr( $powpills_panel['key'] ); ?>"
			>
				<div class="woocommerce">
					<?php
					// WooCommerce loop markup, already styled by sections 18 and 20.
					echo $powpills_panel['markup']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
