<?php
/**
 * Trust stats + featured review — converted from TrustStats in HomeSections.tsx.
 *
 * The React version hard-coded "10,000+ customers" and similar figures. Those
 * are left blank here on purpose: publish numbers you can substantiate, or leave
 * the section out. Set them in Appearance → Customize.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_stats = array_values( array_filter( array(
	array(
		'icon'  => 'users',
		'value' => get_theme_mod( 'powpills_stat_customers', '' ),
		'label' => __( 'Happy Customers', 'powpills' ),
	),
	array(
		'icon'  => 'shield-check',
		'value' => get_theme_mod( 'powpills_stat_products', '' ),
		'label' => __( 'Quality Products', 'powpills' ),
	),
	array(
		'icon'  => 'map-pin',
		'value' => get_theme_mod( 'powpills_stat_countries', '' ),
		'label' => __( 'Countries Delivered', 'powpills' ),
	),
	array(
		'icon'  => 'thumbs-up',
		'value' => get_theme_mod( 'powpills_stat_feedback', '' ),
		'label' => __( 'Positive Feedback', 'powpills' ),
	),
), static fn( array $stat ): bool => '' !== $stat['value'] ) );

$powpills_quote        = get_theme_mod( 'powpills_review_quote', '' );
$powpills_quote_name   = get_theme_mod( 'powpills_review_name', '' );
$powpills_quote_avatar = get_theme_mod( 'powpills_review_avatar', '' );

// Nothing configured yet — skip the whole section rather than render empty boxes.
if ( ! $powpills_stats && ! $powpills_quote ) {
	return;
}
?>
<section class="pp-container pp-section">
	<div class="pp-trust">

		<?php if ( $powpills_stats ) : ?>
			<div class="pp-trust__panel">
				<h2 class="pp-trust__title">
					<?php
					echo esc_html(
						get_theme_mod(
							'powpills_trust_title',
							__( 'Trusted by thousands of customers worldwide', 'powpills' )
						)
					);
					?>
				</h2>
				<p class="pp-trust__sub">
					<?php esc_html_e( 'Genuine medicines, honest pricing and tracked delivery — since day one.', 'powpills' ); ?>
				</p>

				<ul class="pp-trust__stats">
					<?php foreach ( $powpills_stats as $powpills_stat ) : ?>
						<li class="pp-trust__stat">
							<?php powpills_the_icon( $powpills_stat['icon'], '', 20 ); ?>
							<span class="pp-trust__value"><?php echo esc_html( $powpills_stat['value'] ); ?></span>
							<span class="pp-trust__label"><?php echo esc_html( $powpills_stat['label'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( $powpills_quote ) : ?>
			<figure class="pp-quote">
				<?php powpills_the_stars( 5.0 ); ?>

				<blockquote class="pp-quote__body"><?php echo esc_html( $powpills_quote ); ?></blockquote>

				<figcaption class="pp-quote__foot">
					<?php if ( $powpills_quote_avatar ) : ?>
						<img
							class="pp-quote__avatar"
							src="<?php echo esc_url( $powpills_quote_avatar ); ?>"
							alt=""
							loading="lazy"
							decoding="async"
							width="88"
							height="88"
						/>
					<?php endif; ?>
					<span>
						<span class="pp-quote__name"><?php echo esc_html( $powpills_quote_name ); ?></span>
						<span class="pp-quote__role"><?php esc_html_e( 'Verified buyer', 'powpills' ); ?></span>
					</span>
				</figcaption>
			</figure>
		<?php endif; ?>
	</div>
</section>
