<?php
/**
 * A single titled product row — a port of ProductRow in
 * src/components/home/ProductShowcase.tsx.
 *
 * Called with arguments, so front-page.php can reproduce the two named rows the
 * React homepage rendered:
 *
 *     get_template_part( 'template-parts/home/product-row', null, array(
 *         'title'     => "Best Sellers in Men's Health",
 *         'shortcode' => '[products limit="5" columns="5" category="mens-health"]',
 *         'link'      => get_term_link( ... ),
 *     ) );
 *
 * React's cards in these rows used `compact`, which drops the "View Pack Sizes"
 * button; $args['compact'] does the same here.
 *
 * @package PowPills
 *
 * @var array $args Row configuration.
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! powpills_has_woocommerce() ) {
	return;
}

$powpills_args = is_array( $args ?? null ) ? $args : array();

$powpills_title     = (string) ( $powpills_args['title'] ?? '' );
$powpills_shortcode = (string) ( $powpills_args['shortcode'] ?? '' );
$powpills_link      = (string) ( $powpills_args['link'] ?? powpills_shop_url() );
$powpills_compact   = ! empty( $powpills_args['compact'] );

if ( '' === $powpills_title || '' === $powpills_shortcode ) {
	return;
}

if ( $powpills_compact ) {
	$GLOBALS['powpills_card_compact'] = true;
}

$powpills_markup = do_shortcode( $powpills_shortcode );

unset( $GLOBALS['powpills_card_compact'] );

// Skip the whole row when the query matched nothing.
if ( false === stripos( $powpills_markup, '<li' ) ) {
	return;
}
?>
<section class="pp-container pp-section">
	<div class="pp-rowhead">
		<h2 class="pp-heading__title pp-heading__title--left"><?php echo esc_html( $powpills_title ); ?></h2>
		<a class="pp-rowhead__link" href="<?php echo esc_url( $powpills_link ); ?>">
			<?php esc_html_e( 'View All →', 'powpills' ); ?>
		</a>
	</div>

	<div class="woocommerce">
		<?php
		echo $powpills_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</div>
</section>
