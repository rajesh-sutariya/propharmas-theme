<?php
/**
 * Product card in the loop.
 *
 * WooCommerce template override. Reproduces src/components/store/ProductCard.tsx:
 * badge pill, contained square image on a tinted well, title, short description,
 * star rating with count, "From" price range, stock line, and the
 * "View Pack Sizes" call to action.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}

$powpills_badge     = powpills_product_badge( $product );
$powpills_rating    = (float) $product->get_average_rating();
$powpills_count     = (int) $product->get_review_count();
$powpills_short     = powpills_card_excerpt( $product );
$powpills_permalink = get_permalink( $product->get_id() );
$powpills_in_stock  = $product->is_in_stock();

// "From" when the price varies across variations, matching the React card.
$powpills_from = $product->is_type( 'variable' ) || $product->get_price() !== $product->get_regular_price();
?>
<li <?php wc_product_class( 'pp-pcard', $product ); ?>>

	<?php
	/**
	 * Kept so wishlist / quick-view plugins can still inject here.
	 *
	 * @hooked woocommerce_show_product_loop_sale_flash - 10
	 */
	do_action( 'woocommerce_before_shop_loop_item' );
	?>

	<?php if ( '' !== $powpills_badge ) : ?>
		<span class="pp-badge <?php echo esc_attr( powpills_badge_class( $powpills_badge ) ); ?>">
			<?php echo esc_html( $powpills_badge ); ?>
		</span>
	<?php endif; ?>

	<a
		class="pp-pcard__media"
		href="<?php echo esc_url( (string) $powpills_permalink ); ?>"
		aria-label="<?php echo esc_attr( $product->get_name() ); ?>"
	>
		<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ); ?>
	</a>

	<div class="pp-pcard__body">

		<a class="pp-pcard__title" href="<?php echo esc_url( (string) $powpills_permalink ); ?>">
			<?php echo esc_html( $product->get_name() ); ?>
		</a>

		<?php if ( '' !== $powpills_short ) : ?>
			<p class="pp-pcard__desc"><?php echo esc_html( wp_trim_words( $powpills_short, 14, '…' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $powpills_count > 0 || $powpills_rating > 0 ) : ?>
			<div class="pp-pcard__rating">
				<?php powpills_the_stars( $powpills_rating > 0 ? $powpills_rating : 5.0 ); ?>
				<?php if ( $powpills_count > 0 ) : ?>
					<span class="pp-pcard__count">(<?php echo esc_html( (string) $powpills_count ); ?>)</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="pp-pcard__foot">
			<p class="pp-pcard__pricelabel">
				<?php echo $powpills_from ? esc_html__( 'From', 'powpills' ) : esc_html__( 'Price', 'powpills' ); ?>
			</p>

			<p class="pp-pcard__price">
				<?php echo wp_kses_post( (string) $product->get_price_html() ); ?>
			</p>

			<?php if ( $powpills_in_stock ) : ?>
				<p class="pp-pcard__stock">
					<?php powpills_the_icon( 'shield-check', '', 14 ); ?>
					<?php esc_html_e( 'In stock', 'powpills' ); ?>
				</p>
			<?php else : ?>
				<p class="pp-pcard__stock pp-pcard__stock--out">
					<?php esc_html_e( 'Out of stock', 'powpills' ); ?>
				</p>
			<?php endif; ?>

			<a class="pp-pcard__cta" href="<?php echo esc_url( (string) $powpills_permalink ); ?>">
				<?php
				echo $product->is_type( 'variable' )
					? esc_html__( 'View Pack Sizes', 'powpills' )
					: esc_html__( 'View Product', 'powpills' );
				?>
			</a>
		</div>
	</div>

	<?php
	/**
	 * Kept for plugin compatibility.
	 *
	 * @hooked woocommerce_template_loop_product_link_close - 5
	 */
	do_action( 'woocommerce_after_shop_loop_item' );
	?>
</li>
