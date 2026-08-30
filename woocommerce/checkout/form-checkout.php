<?php
/**
 * Checkout — the layout of src/routes/checkout.tsx.
 *
 * React's checkout was a hand-built form that posted to a server function and
 * supported bank transfer only. WooCommerce's checkout supports real gateways,
 * validates addresses, calculates tax and shipping, and is what the store actually
 * needs. So this template reproduces the React *layout* — two columns, cards, the
 * lock note, the Order Summary aside — around WooCommerce's own fields and payment
 * methods.
 *
 * Every checkout action fires in its original order, so gateways, address
 * autocomplete and checkout plugins behave normally. The field markup itself is
 * WooCommerce's; section 26 of style.css restyles it to match the React inputs.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var WC_Checkout $checkout */
$checkout = WC()->checkout();

do_action( 'woocommerce_before_checkout_form', $checkout );

// Registration may be required before checkout is allowed.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'powpills' ) ) );
	return;
}
?>

<div class="pp-checkout">
	<h1 class="pp-checkout__title"><?php esc_html_e( 'Secure Checkout', 'powpills' ); ?></h1>
	<p class="pp-checkout__note">
		<?php powpills_the_icon( 'lock', '', 12 ); ?>
		<?php esc_html_e( 'Your details are encrypted and never shared.', 'powpills' ); ?>
	</p>

	<form name="checkout" method="post" class="checkout woocommerce-checkout pp-checkout__grid" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

		<div class="pp-checkout__main">
			<?php if ( $checkout->get_checkout_fields() ) : ?>

				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

				<div class="pp-card pp-checkout__section" id="customer_details">
					<?php
					/**
					 * Billing fields — email, phone, name and address.
					 *
					 * @hooked woocommerce_checkout_billing - 10
					 */
					do_action( 'woocommerce_checkout_billing' );
					?>
				</div>

				<div class="pp-card pp-checkout__section">
					<?php
					/**
					 * Shipping fields and the order-notes textarea.
					 *
					 * @hooked woocommerce_checkout_shipping - 10
					 */
					do_action( 'woocommerce_checkout_shipping' );
					?>
				</div>

				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

			<?php endif; ?>

			<div class="pp-checkout__payment pp-card pp-card--tint">
				<h2 class="pp-checkout__heading" id="order_review_heading">
					<?php esc_html_e( 'Payment', 'powpills' ); ?>
				</h2>

				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php
					/**
					 * Payment methods, the terms checkbox and the "Place order" button.
					 *
					 * @hooked woocommerce_order_review - 10
					 * @hooked woocommerce_checkout_payment - 20
					 */
					do_action( 'woocommerce_checkout_order_review' );
					?>
				</div>

				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</div>
		</div>

		<aside class="pp-checkout__aside">
			<div class="pp-summary">
				<h2 class="pp-summary__title"><?php esc_html_e( 'Order Summary', 'powpills' ); ?></h2>

				<ul class="pp-summary__items">
					<?php
					foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
						$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );

						if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) {
							continue;
						}
						?>
						<li class="pp-summary__item">
							<span class="pp-summary__thumb">
								<?php echo wp_kses_post( $_product->get_image( 'woocommerce_gallery_thumbnail' ) ); ?>
							</span>
							<span class="pp-summary__meta">
								<span class="pp-summary__name"><?php echo esc_html( $_product->get_name() ); ?></span>
								<span class="pp-summary__variant">
									<?php
									$powpills_data = wp_strip_all_tags( (string) wc_get_formatted_cart_item_data( $cart_item, true ) );
									if ( '' !== $powpills_data ) {
										echo esc_html( $powpills_data ) . ' × ';
									}
									echo esc_html( (string) $cart_item['quantity'] );
									?>
								</span>
							</span>
							<span class="pp-summary__linetotal">
								<?php echo wp_kses_post( WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ) ); ?>
							</span>
						</li>
						<?php
					}

					if ( 0 === WC()->cart->get_cart_contents_count() ) {
						?>
						<li class="pp-summary__empty">
							<?php esc_html_e( 'Nothing here yet —', 'powpills' ); ?>
							<a href="<?php echo esc_url( powpills_shop_url() ); ?>"><?php esc_html_e( 'browse products', 'powpills' ); ?></a>.
						</li>
						<?php
					}
					?>
				</ul>

				<dl class="pp-summary__list pp-summary__list--divided">
					<div class="pp-summary__row">
						<dt><?php esc_html_e( 'Subtotal', 'powpills' ); ?></dt>
						<dd><?php wc_cart_totals_subtotal_html(); ?></dd>
					</div>

					<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
						<div class="pp-summary__row">
							<dt><?php wc_cart_totals_coupon_label( $coupon ); ?></dt>
							<dd><?php wc_cart_totals_coupon_html( $coupon ); ?></dd>
						</div>
					<?php endforeach; ?>

					<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
						<?php wc_cart_totals_shipping_html(); ?>
					<?php endif; ?>

					<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
						<div class="pp-summary__row">
							<dt><?php echo esc_html( $fee->name ); ?></dt>
							<dd><?php wc_cart_totals_fee_html( $fee ); ?></dd>
						</div>
					<?php endforeach; ?>

					<?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
						<div class="pp-summary__row">
							<dt><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></dt>
							<dd><?php wc_cart_totals_taxes_total_html(); ?></dd>
						</div>
					<?php endif; ?>

					<div class="pp-summary__row pp-summary__row--total">
						<dt><?php esc_html_e( 'Total', 'powpills' ); ?></dt>
						<dd><?php wc_cart_totals_order_total_html(); ?></dd>
					</div>
				</dl>

				<p class="pp-summary__secure">
					<?php powpills_the_icon( 'package-check', '', 12 ); ?>
					<?php esc_html_e( 'Shipped in plain, discreet packaging', 'powpills' ); ?>
				</p>
			</div>
		</aside>
	</form>
</div>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
