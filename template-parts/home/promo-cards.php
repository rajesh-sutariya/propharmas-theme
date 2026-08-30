<?php
/**
 * Three promo cards — converted from PromoCards in HomeSections.tsx.
 *
 * Images are optional. Point each `image` at an uploaded attachment URL, or
 * leave empty for a flat coloured card.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_shop = powpills_shop_url();

$powpills_cards = array(
	array(
		'tone'  => 'pp-promo--tint',
		'icon'  => 'package-check',
		'image' => get_theme_mod( 'powpills_promo_1_image', '' ),
		'title' => __( 'Discreet & Safe Delivery', 'powpills' ),
		'text'  => __( 'Every order ships in plain packaging with no product details on the outside \u2014 only a tracking number in your inbox.', 'powpills' ),
		'cta'   => __( 'How we pack orders', 'powpills' ),
		'url'   => get_theme_mod( 'powpills_promo_1_url', $powpills_shop ),
	),
	array(
		'tone'  => 'pp-promo--blue',
		'icon'  => 'package',
		'image' => get_theme_mod( 'powpills_promo_2_image', '' ),
		'title' => __( 'Save More with Bigger Packs', 'powpills' ),
		'text'  => __( 'Per-pack pricing is shown on every listing, so you can see exactly where the saving is before you buy.', 'powpills' ),
		'cta'   => __( 'Compare pack prices', 'powpills' ),
		'url'   => get_theme_mod( 'powpills_promo_2_url', $powpills_shop ),
	),
	array(
		'tone'  => 'pp-promo--sand',
		'icon'  => 'headphones',
		'image' => get_theme_mod( 'powpills_promo_3_image', '' ),
		'title' => __( 'Need Help Choosing?', 'powpills' ),
		'text'  => __( 'Not sure which strength or salt suits you? Our support team answers by chat, email or phone, 24 hours a day.', 'powpills' ),
		'cta'   => __( 'Talk to support', 'powpills' ),
		'url'   => get_theme_mod( 'powpills_promo_3_url', home_url( '/' ) ),
	),
);
?>
<section class="pp-container pp-section">
	<div class="pp-promos">
		<?php foreach ( $powpills_cards as $powpills_card ) : ?>
			<article class="pp-promo <?php echo esc_attr( $powpills_card['tone'] ); ?>">

				<?php if ( $powpills_card['image'] ) : ?>
					<img
						class="pp-promo__media"
						src="<?php echo esc_url( $powpills_card['image'] ); ?>"
						alt=""
						loading="lazy"
						decoding="async"
						width="1024"
						height="576"
					/>
				<?php endif; ?>

				<div class="pp-promo__body">
					<span class="pp-promo__icon">
						<?php powpills_the_icon( $powpills_card['icon'], '', 20 ); ?>
					</span>

					<h3 class="pp-promo__title"><?php echo esc_html( $powpills_card['title'] ); ?></h3>
					<p class="pp-promo__text"><?php echo esc_html( $powpills_card['text'] ); ?></p>

					<a class="pp-promo__cta" href="<?php echo esc_url( $powpills_card['url'] ); ?>">
						<?php echo esc_html( $powpills_card['cta'] ); ?> →
					</a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
