<?php
/**
 * Cart totals — the "Order Summary" aside from src/routes/cart.tsx.
 *
 * React showed Subtotal, Shipping and Total. WooCommerce also has coupons, fees and
 * taxes, and omitting them would mean the summary disagrees with what the customer
 * is charged, so each is rendered in the same style and simply absent when it does
 * not apply.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="pp-summary cart_totals <?php echo ( WC()->customer->has_calculated_shipping() ) ? 'calculated_shipping' : ''; ?>">

	<?php do_action( 'woocommerce_before_cart_totals' ); ?>

	<h2 class="pp-summary__title"><?php esc_html_e( 'Order Summary', 'powpills' ); ?></h2>

	<dl class="pp-summary__list">
		<div class="pp-summary__row cart-subtotal">
			<dt><?php esc_html_e( 'Subtotal', 'powpills' ); ?></dt>
			<dd><?php wc_cart_totals_subtotal_html(); ?></dd>
		</div>

		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<div class="pp-summary__row coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
				<dt><?php wc_cart_totals_coupon_label( $coupon ); ?></dt>
				<dd><?php wc_cart_totals_coupon_html( $coupon ); ?></dd>
			</div>
		<?php endforeach; ?>

		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
			<?php do_action( 'woocommerce_cart_totals_before_shipping' ); ?>
			<?php wc_cart_totals_shipping_html(); ?>
			<?php do_action( 'woocommerce_cart_totals_after_shipping' ); ?>
		<?php elseif ( WC()->cart->needs_shipping() && 'yes' === get_option( 'woocommerce_enable_shipping_calc' ) ) : ?>
			<div class="pp-summary__row shipping">
				<dt><?php esc_html_e( 'Shipping', 'powpills' ); ?></dt>
				<dd><?php woocommerce_shipping_calculator(); ?></dd>
			</div>
		<?php endif; ?>

		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
			<div class="pp-summary__row fee">
				<dt><?php echo esc_html( $fee->name ); ?></dt>
				<dd><?php wc_cart_totals_fee_html( $fee ); ?></dd>
			</div>
		<?php endforeach; ?>

		<?php
		if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) {
			$taxable_address = WC()->customer->get_taxable_address();
			$estimated_text  = '';

			if ( WC()->customer->is_customer_outside_base() && ! WC()->customer->has_calculated_shipping() ) {
				$estimated_text = sprintf(
					/* translators: %s: country name. */
					' <small>' . esc_html__( '(estimated for %s)', 'powpills' ) . '</small>',
					WC()->countries->estimated_for_prefix( $taxable_address[0] ) . WC()->countries->countries[ $taxable_address[0] ]
				);
			}

			if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) {
				foreach ( WC()->cart->get_tax_totals() as $code => $tax ) {
					?>
					<div class="pp-summary__row tax-rate tax-rate-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
						<dt><?php echo esc_html( $tax->label ) . wp_kses_post( $estimated_text ); ?></dt>
						<dd><?php echo wp_kses_post( $tax->formatted_amount ); ?></dd>
					</div>
					<?php
				}
			} else {
				?>
				<div class="pp-summary__row tax-total">
					<dt><?php echo esc_html( WC()->countries->tax_or_vat() ) . wp_kses_post( $estimated_text ); ?></dt>
					<dd><?php wc_cart_totals_taxes_total_html(); ?></dd>
				</div>
				<?php
			}
		}
		?>

		<?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>

		<div class="pp-summary__row pp-summary__row--total order-total">
			<dt><?php esc_html_e( 'Total', 'powpills' ); ?></dt>
			<dd><?php wc_cart_totals_order_total_html(); ?></dd>
		</div>

		<?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>
	</dl>

	<div class="wc-proceed-to-checkout pp-summary__cta">
		<?php
		/**
		 * The "Proceed to Checkout" button, plus anything a payment plugin adds
		 * (express checkout buttons, for example).
		 *
		 * @hooked woocommerce_button_proceed_to_checkout - 20
		 */
		do_action( 'woocommerce_proceed_to_checkout' );
		?>
	</div>

	<p class="pp-summary__secure">
		<?php powpills_the_icon( 'lock', '', 12 ); ?>
		<?php esc_html_e( '100% Secure Checkout', 'powpills' ); ?>
	</p>

	<?php do_action( 'woocommerce_after_cart_totals' ); ?>
</div>
