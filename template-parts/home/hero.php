<?php
/**
 * Homepage hero — converted from src/components/home/Hero.tsx.
 *
 * Editable in Appearance → Customize, or by editing the defaults below.
 * Set a hero image via the `powpills_hero_image` theme mod (an attachment URL).
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_hero_image = get_theme_mod( 'powpills_hero_image', '' );

$powpills_hero_title = get_theme_mod(
	'powpills_hero_title',
	__( 'Your trusted online pharmacy & healthcare store', 'powpills' )
);

$powpills_hero_text = get_theme_mod(
	'powpills_hero_text',
	__( 'Quality-assured products from licensed manufacturers, with transparent pricing and tracked delivery.', 'powpills' )
);

/**
 * Trust badges beneath the hero.
 * Icons available: truck, shield-check, headphones, package-check, badge-check.
 */
$powpills_trust = array(
	array(
		'icon'  => 'badge-check',
		'title' => __( 'Quality assured', 'powpills' ),
		'sub'   => __( 'Licensed manufacturers', 'powpills' ),
	),
	array(
		'icon'  => 'shield-check',
		'title' => __( 'Secure', 'powpills' ),
		'sub'   => __( 'Encrypted checkout', 'powpills' ),
	),
	array(
		'icon'  => 'truck',
		'title' => __( 'Trackable', 'powpills' ),
		'sub'   => __( 'Every order tracked', 'powpills' ),
	),
	array(
		'icon'  => 'headphones',
		'title' => __( '24/7', 'powpills' ),
		'sub'   => __( 'Real human support', 'powpills' ),
	),
);
?>
<section class="pp-hero">
	<div class="pp-container pp-hero__inner">

		<?php
		/*
		 * With no hero image the dark scrim rendered over nothing, giving a flat slab of
		 * near-black green (this is what the live site showed). When there is no image the
		 * panel uses the brand gradient instead and the scrim is dropped.
		 */
		?>
		<div class="pp-hero__panel<?php echo $powpills_hero_image ? '' : ' pp-hero__panel--plain'; ?>">
			<?php if ( $powpills_hero_image ) : ?>
				<img
					class="pp-hero__media"
					src="<?php echo esc_url( $powpills_hero_image ); ?>"
					alt=""
					width="1920"
					height="760"
					fetchpriority="high"
					decoding="async"
				/>
				<div class="pp-hero__scrim"></div>
			<?php endif; ?>

			<div class="pp-hero__body">
				<div class="pp-hero__content">

					<?php if ( get_theme_mod( 'powpills_hero_eyebrow', '' ) ) : ?>
						<p class="pp-hero__eyebrow">
							<?php powpills_the_icon( 'star', '', 14 ); ?>
							<?php echo esc_html( get_theme_mod( 'powpills_hero_eyebrow', '' ) ); ?>
						</p>
					<?php endif; ?>

					<h1 class="pp-hero__title"><?php echo esc_html( $powpills_hero_title ); ?></h1>

					<p class="pp-hero__text"><?php echo esc_html( $powpills_hero_text ); ?></p>

					<div class="pp-hero__actions">
						<a class="pp-btn pp-btn--onbrand" href="<?php echo esc_url( powpills_shop_url() ); ?>">
							<?php esc_html_e( 'Shop all products', 'powpills' ); ?>
							<?php powpills_the_icon( 'arrow-right', '', 16 ); ?>
						</a>

						<?php if ( get_option( 'page_for_posts' ) ) : ?>
							<a class="pp-btn pp-btn--ghost-brand" href="<?php echo esc_url( (string) get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>">
								<?php esc_html_e( 'Read health guides', 'powpills' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<ul class="pp-trustrow">
			<?php foreach ( $powpills_trust as $powpills_item ) : ?>
				<li class="pp-trustrow__item">
					<span class="pp-trustrow__icon">
						<?php powpills_the_icon( $powpills_item['icon'], '', 16 ); ?>
					</span>
					<span>
						<span class="pp-trustrow__title"><?php echo esc_html( $powpills_item['title'] ); ?></span>
						<span class="pp-trustrow__sub"><?php echo esc_html( $powpills_item['sub'] ); ?></span>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
