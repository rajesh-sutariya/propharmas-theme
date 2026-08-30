<?php
/**
 * Order received — the confirmation screen from src/routes/checkout.tsx.
 *
 * React showed a tick, "Order confirmed", a small details list, a "How to pay" panel
 * and two buttons. This reproduces that, then follows it with WooCommerce's own order
 * details and customer details so the page is a real receipt.
 *
 * The "How to pay" panel is driven by the gateway's own instructions
 * (woocommerce_thankyou_{gateway}), so bank-transfer details appear there when
 * BACS is used and the panel is absent for gateways that take payment immediately.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * WooCommerce passes $order in through the template loader. Defaulting it here means a
 * cache plugin or a direct include cannot turn a missing order into a PHP notice on a
 * customer's receipt.
 *
 * @var WC_Order|false $order
 */
$order = $order ?? false;
?>
<div class="pp-thanks">
	<?php if ( $order instanceof WC_Order ) : ?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>

			<div class="pp-card pp-thanks__card">
				<h1 class="pp-thanks__title"><?php esc_html_e( 'Payment could not be processed', 'powpills' ); ?></h1>
				<p class="pp-thanks__lead">
					<?php esc_html_e( 'Your payment was not completed. Please try again, or use a different payment method.', 'powpills' ); ?>
				</p>
				<div class="pp-thanks__actions">
					<a class="pp-btn pp-btn--brand" href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>">
						<?php esc_html_e( 'Pay again', 'powpills' ); ?>
					</a>
					<?php if ( is_user_logged_in() ) : ?>
						<a class="pp-btn pp-btn--outline" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
							<?php esc_html_e( 'My account', 'powpills' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

		<?php else : ?>

			<div class="pp-card pp-thanks__card">
				<span class="pp-thanks__icon"><?php powpills_the_icon( 'check-circle', '', 48 ); ?></span>

				<h1 class="pp-thanks__title"><?php esc_html_e( 'Order confirmed', 'powpills' ); ?></h1>

				<p class="pp-thanks__lead">
					<?php
					printf(
						/* translators: %s: order number. */
						esc_html__( 'Thanks! Your order %s has been received and our team will confirm it by email shortly.', 'powpills' ),
						'<span class="pp-thanks__number">#' . esc_html( $order->get_order_number() ) . '</span>'
					);
					?>
				</p>

				<dl class="pp-thanks__facts">
					<div>
						<dt><?php esc_html_e( 'Order number', 'powpills' ); ?></dt>
						<dd>#<?php echo esc_html( $order->get_order_number() ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Date', 'powpills' ); ?></dt>
						<dd><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Order total', 'powpills' ); ?></dt>
						<dd><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></dd>
					</div>
					<?php if ( $order->get_payment_method_title() ) : ?>
						<div>
							<dt><?php esc_html_e( 'Payment method', 'powpills' ); ?></dt>
							<dd><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( $order->get_billing_email() ) : ?>
						<div>
							<dt><?php esc_html_e( 'Email', 'powpills' ); ?></dt>
							<dd><?php echo esc_html( $order->get_billing_email() ); ?></dd>
						</div>
					<?php endif; ?>
				</dl>

				<?php
				/*
				 * Gateway instructions — for bank transfer this is where the account details
				 * appear. Captured rather than echoed so the panel can be skipped entirely
				 * when the gateway has nothing to say.
				 */
				ob_start();
				do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() );
				$powpills_instructions = trim( (string) ob_get_clean() );

				if ( '' !== $powpills_instructions ) :
					?>
					<div class="pp-thanks__pay">
						<p class="pp-thanks__paytitle">
							<?php powpills_the_icon( 'banknote', '', 16 ); ?>
							<?php esc_html_e( 'How to pay', 'powpills' ); ?>
						</p>
						<div class="pp-prose"><?php echo wp_kses_post( $powpills_instructions ); ?></div>
					</div>
				<?php endif; ?>

				<div class="pp-thanks__actions">
					<a class="pp-btn pp-btn--brand" href="<?php echo esc_url( powpills_shop_url() ); ?>">
						<?php esc_html_e( 'Continue Shopping', 'powpills' ); ?>
					</a>
					<a class="pp-btn pp-btn--outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
						<?php esc_html_e( 'Contact Support', 'powpills' ); ?>
					</a>
				</div>
			</div>

			<?php
			/*
			 * The itemised receipt and addresses. React had neither, but an order
			 * confirmation without them is a worse page, and customers expect it.
			 */
			do_action( 'woocommerce_thankyou', $order->get_id() );
			?>

		<?php endif; ?>

	<?php else : ?>

		<div class="pp-card pp-thanks__card">
			<h1 class="pp-thanks__title"><?php esc_html_e( 'Thank you', 'powpills' ); ?></h1>
			<p class="pp-thanks__lead"><?php echo esc_html( apply_filters( 'woocommerce_thankyou_order_received_text', __( 'Your order has been received.', 'powpills' ), null ) ); ?></p>
		</div>

	<?php endif; ?>
</div>
