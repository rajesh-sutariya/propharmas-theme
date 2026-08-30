<?php
/**
 * Cart page — a port of src/routes/cart.tsx.
 *
 * React rendered a list of cards (thumbnail, name, variant, unit price, quantity
 * stepper, line total, bin icon) with an "Order Summary" aside. WooCommerce's
 * default template is a <table>, so the markup here is rewritten as that list.
 *
 * Everything functional is kept exactly as WooCommerce expects it:
 *
 *   - the form posts to wc_get_cart_url() with the woocommerce-cart nonce
 *   - quantity inputs keep their cart[<key>][qty] names
 *   - every woocommerce_* action fires in its original order and position
 *
 * so coupons, shipping recalculation and third-party cart plugins keep working. The
 * +/- buttons are progressive enhancement: they set the real input and submit the
 * form. With JavaScript off the number input and "Update cart" button still work.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_cart' );
?>

<div class="pp-cart">
	<h1 class="pp-cart__title"><?php esc_html_e( 'Your Cart', 'powpills' ); ?></h1>

	<div class="pp-cart__grid">
		<form class="woocommerce-cart-form pp-cart__items" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
			<?php do_action( 'woocommerce_before_cart_table' ); ?>

			<ul class="pp-cart__list">
				<?php do_action( 'woocommerce_before_cart_contents' ); ?>

				<?php
				foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
					$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

					if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
						continue;
					}

					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
					$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
					?>
					<li class="pp-cartline <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">

						<div class="pp-cartline__media">
							<?php
							if ( $product_permalink ) {
								printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), wp_kses_post( $thumbnail ) );
							} else {
								echo wp_kses_post( $thumbnail );
							}
							?>
						</div>

						<div class="pp-cartline__info">
							<?php
							if ( $product_permalink ) {
								printf(
									'<a class="pp-cartline__name" href="%s">%s</a>',
									esc_url( $product_permalink ),
									esc_html( $product_name )
								);
							} else {
								printf( '<span class="pp-cartline__name">%s</span>', esc_html( $product_name ) );
							}

							/*
							 * The variation / pack size, plus anything a plugin adds. This is the
							 * React card's `{l.variant}` line.
							 *
							 * @hooked wc_get_formatted_cart_item_data
							 */
							echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

							if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
								echo wp_kses_post(
									apply_filters(
										'woocommerce_cart_item_backorder_notification',
										'<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'powpills' ) . '</p>',
										$product_id
									)
								);
							}
							?>
							<p class="pp-cartline__unit">
								<?php
								printf(
									/* translators: %s: formatted unit price. */
									esc_html__( '%s each', 'powpills' ),
									wp_kses_post( apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ) )
								);
								?>
							</p>
						</div>

						<div class="pp-qty" data-pp-qty>
							<?php
							if ( $_product->is_sold_individually() ) {
								$min_quantity = 1;
								$max_quantity = 1;
							} else {
								$min_quantity = 0;
								$max_quantity = $_product->get_max_purchase_quantity();
							}

							$product_quantity = woocommerce_quantity_input(
								array(
									'input_name'   => "cart[{$cart_item_key}][qty]",
									'input_value'  => $cart_item['quantity'],
									'max_value'    => $max_quantity,
									'min_value'    => $min_quantity,
									'product_name' => $product_name,
									'classes'      => array( 'input-text', 'qty', 'text', 'pp-qty__input' ),
								),
								$_product,
								false
							);

							echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>

						<p class="pp-cartline__total">
							<?php
							echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</p>

						<?php
						echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							'woocommerce_cart_item_remove_link',
							sprintf(
								'<a href="%s" class="pp-cartline__remove remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
								esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
								esc_attr( sprintf( __( 'Remove %s from your cart', 'powpills' ), wp_strip_all_tags( $product_name ) ) ),
								esc_attr( $product_id ),
								esc_attr( $_product->get_sku() ),
								powpills_icon( 'trash', '', 16 )
							),
							$cart_item_key
						);
						?>
					</li>
					<?php
				}
				?>

				<?php do_action( 'woocommerce_cart_contents' ); ?>
			</ul>

			<div class="pp-cart__actions">
				<?php if ( wc_coupons_enabled() ) : ?>
					<div class="pp-coupon coupon">
						<label class="screen-reader-text" for="coupon_code"><?php esc_html_e( 'Coupon:', 'powpills' ); ?></label>
						<input
							type="text"
							name="coupon_code"
							class="input-text pp-coupon__input"
							id="coupon_code"
							value=""
							placeholder="<?php esc_attr_e( 'Coupon code', 'powpills' ); ?>"
						/>
						<button type="submit" class="pp-btn pp-btn--outline pp-btn--sm" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'powpills' ); ?>">
							<?php esc_html_e( 'Apply coupon', 'powpills' ); ?>
						</button>
						<?php do_action( 'woocommerce_cart_coupon' ); ?>
					</div>
				<?php endif; ?>

				<button type="submit" class="pp-btn pp-btn--outline pp-btn--sm" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'powpills' ); ?>">
					<?php esc_html_e( 'Update cart', 'powpills' ); ?>
				</button>

				<?php do_action( 'woocommerce_cart_actions' ); ?>
				<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
			</div>

			<?php do_action( 'woocommerce_after_cart_contents' ); ?>
			<?php do_action( 'woocommerce_after_cart_table' ); ?>
		</form>

		<aside class="pp-cart__aside">
			<?php
			/**
			 * Cart totals and cross-sells.
			 *
			 * @hooked woocommerce_cross_sell_display
			 * @hooked woocommerce_cart_totals - 10
			 */
			do_action( 'woocommerce_cart_collaterals' );
			?>
		</aside>
	</div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
