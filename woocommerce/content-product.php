<?php
/**
 * Product card in the loop — a 1:1 port of src/components/store/ProductCard.tsx.
 *
 * Badge pill, image on a tinted well, title, short description, stars with count,
 * "From"/"Price" label, price, stock line and the "View Pack Sizes" button. The
 * compact variant drops the button, exactly as `<ProductCard compact />` did on the
 * related-products row and the homepage product rows.
 *
 * NOTE ON HOOKS
 * This template deliberately fires none of the woocommerce_*_shop_loop_item hooks.
 * The React card has no compare, wishlist or quick-view control, and those plugins
 * inject through exactly those hooks — so on a page meant to be an exact copy of the
 * React design, firing them would be wrong. functions.php also empties the hooks, so
 * any loop rendered by other code matches this card.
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
$powpills_permalink = (string) get_permalink( $product->get_id() );
$powpills_in_stock  = $product->is_in_stock();
$powpills_compact   = ! empty( $GLOBALS['powpills_card_compact'] );

/*
 * "From" when the price varies across variations, "Price" otherwise — the same
 * test the React card made with `product.variants.length > 1`.
 */
$powpills_from = $product->is_type( 'variable' )
	|| ( '' !== (string) $product->get_regular_price() && $product->get_price() !== $product->get_regular_price() );
?>
<li <?php wc_product_class( 'pp-pcard' . ( $powpills_compact ? ' pp-pcard--compact' : '' ), $product ); ?>>

	<?php if ( '' !== $powpills_badge ) : ?>
		<span class="pp-badge <?php echo esc_attr( powpills_badge_class( $powpills_badge ) ); ?>">
			<?php echo esc_html( $powpills_badge ); ?>
		</span>
	<?php endif; ?>

	<a
		class="pp-pcard__media"
		href="<?php echo esc_url( $powpills_permalink ); ?>"
		aria-label="<?php echo esc_attr( $product->get_name() ); ?>"
	>
		<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ); ?>
	</a>

	<div class="pp-pcard__body">

		<a class="pp-pcard__title" href="<?php echo esc_url( $powpills_permalink ); ?>">
			<?php echo esc_html( $product->get_name() ); ?>
		</a>

		<?php if ( '' !== $powpills_short ) : ?>
			<p class="pp-pcard__desc"><?php echo esc_html( wp_trim_words( $powpills_short, 14, '…' ) ); ?></p>
		<?php endif; ?>

		<div class="pp-pcard__rating">
			<?php powpills_the_stars( $powpills_rating ); ?>
			<span class="pp-pcard__count">(<?php echo esc_html( number_format_i18n( $powpills_count ) ); ?>)</span>
		</div>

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
					<?php esc_html_e( 'In stock · ships in 24h', 'powpills' ); ?>
				</p>
			<?php else : ?>
				<p class="pp-pcard__stock pp-pcard__stock--out">
					<?php esc_html_e( 'Out of stock', 'powpills' ); ?>
				</p>
			<?php endif; ?>

			<?php if ( ! $powpills_compact ) : ?>
				<a class="pp-pcard__cta" href="<?php echo esc_url( $powpills_permalink ); ?>">
					<?php
					echo $product->is_type( 'variable' )
						? esc_html__( 'View Pack Sizes', 'powpills' )
						: esc_html__( 'View Product', 'powpills' );
					?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</li>
