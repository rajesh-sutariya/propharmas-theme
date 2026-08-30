<?php
/**
 * Wide promotional banner — a port of PromoBanner in
 * src/components/home/PromoBanner.tsx.
 *
 * This section was missing from the WordPress build entirely, which is one reason the
 * homepage did not match: React has a full-width gradient panel between the popular
 * products grid and the three promo cards.
 *
 * The headline is the store's own marketing claim and is left as the React copy wrote
 * it. The free-shipping sentence is the one exception: React hard-coded $199 while its
 * cart used $50, so that figure is read from WooCommerce and the sentence is dropped
 * when free shipping is not configured.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_freeship = powpills_free_shipping_threshold();

// Second CTA points at the biggest real category rather than a hard-coded slug.
$powpills_categories = powpills_product_categories( 1 );
$powpills_cat        = $powpills_categories[0] ?? null;

$powpills_points = array(
	array(
		'icon' => 'shield-check',
		'text' => __( 'Genuine, batch-checked stock from licensed manufacturers', 'powpills' ),
	),
	array(
		'icon' => 'clock',
		'text' => __( 'Dispatched within 24 hours, tracked worldwide', 'powpills' ),
	),
	array(
		'icon' => 'badge-percent',
		'text' => __( 'Transparent per-unit pricing on every listing', 'powpills' ),
	),
);
?>
<section class="pp-container pp-section">
	<div class="pp-promobanner">
		<div class="pp-promobanner__inner">

			<div class="pp-promobanner__copy">
				<p class="pp-promobanner__pill">
					<?php powpills_the_icon( 'badge-percent', '', 14 ); ?>
					<?php esc_html_e( 'Bigger packs, lower unit price', 'powpills' ); ?>
				</p>

				<h2 class="pp-promobanner__title">
					<?php esc_html_e( 'Save more per tablet on larger pack sizes', 'powpills' ); ?>
				</h2>

				<p class="pp-promobanner__text">
					<?php esc_html_e( 'Every product lists its price per pack, so you can see exactly where the saving is before you buy.', 'powpills' ); ?>
					<?php if ( '' !== $powpills_freeship ) : ?>
						<?php
						printf(
							/* translators: %s: order value, e.g. $199.00. */
							esc_html__( 'Free shipping on orders over %s.', 'powpills' ),
							esc_html( $powpills_freeship )
						);
						?>
					<?php endif; ?>
				</p>

				<div class="pp-promobanner__ctas">
					<a class="pp-btn pp-btn--onbrand" href="<?php echo esc_url( powpills_shop_url() ); ?>">
						<?php esc_html_e( 'Compare pack prices', 'powpills' ); ?>
						<?php powpills_the_icon( 'arrow-right', '', 16 ); ?>
					</a>

					<?php if ( $powpills_cat instanceof WP_Term ) : ?>
						<a class="pp-btn pp-btn--ghostbrand" href="<?php echo esc_url( (string) get_term_link( $powpills_cat ) ); ?>">
							<?php
							printf(
								/* translators: %s: category name. */
								esc_html__( 'Shop %s', 'powpills' ),
								esc_html( $powpills_cat->name )
							);
							?>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<ul class="pp-promobanner__points">
				<?php foreach ( $powpills_points as $powpills_point ) : ?>
					<li>
						<?php powpills_the_icon( $powpills_point['icon'], '', 20 ); ?>
						<span><?php echo esc_html( $powpills_point['text'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
