<?php
/**
 * Empty cart — the empty state from src/routes/cart.tsx.
 *
 * React showed the heading, one line of text and a "Shop All Products" button.
 * WooCommerce's default adds a "Return to shop" button and a notice; the notice hook
 * is kept because that is where "coupon removed" style messages appear.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="pp-cart">
	<h1 class="pp-cart__title"><?php esc_html_e( 'Your Cart', 'powpills' ); ?></h1>

	<?php
	/**
	 * @hooked wc_empty_cart_message - 10
	 */
	do_action( 'woocommerce_cart_is_empty' );
	?>

	<div class="pp-card pp-cart__empty">
		<p class="pp-cart__emptytext"><?php esc_html_e( 'Your cart is currently empty.', 'powpills' ); ?></p>
		<a class="pp-btn pp-btn--brand" href="<?php echo esc_url( powpills_shop_url() ); ?>">
			<?php esc_html_e( 'Shop All Products', 'powpills' ); ?>
		</a>
	</div>
</div>
