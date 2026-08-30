<?php
/**
 * Support banner — converted from SupportBanner in HomeSections.tsx.
 *
 * Channels render only when the matching contact detail is set in
 * Appearance → Customize, so the section never shows a dead link.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_email    = get_theme_mod( 'powpills_email', '' );
$powpills_phone    = get_theme_mod( 'powpills_phone', '' );
$powpills_whatsapp = get_theme_mod( 'powpills_whatsapp', '' );

$powpills_channels = array();

if ( $powpills_whatsapp ) {
	$powpills_channels[] = array(
		'icon'     => 'message',
		'title'    => __( 'WhatsApp & live chat', 'powpills' ),
		'sub'      => __( 'Fastest replies, usually under 5 minutes', 'powpills' ),
		'href'     => 'https://api.whatsapp.com/send?phone=' . rawurlencode( preg_replace( '/[^0-9]/', '', (string) $powpills_whatsapp ) ?? '' ),
		'external' => true,
	);
}

if ( $powpills_email ) {
	$powpills_channels[] = array(
		'icon'     => 'mail',
		'title'    => __( 'Email support', 'powpills' ),
		'sub'      => $powpills_email,
		'href'     => 'mailto:' . $powpills_email,
		'external' => false,
	);
}

if ( $powpills_phone ) {
	$powpills_channels[] = array(
		'icon'     => 'phone',
		'title'    => __( 'Call us', 'powpills' ),
		'sub'      => $powpills_phone,
		'href'     => 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $powpills_phone ),
		'external' => false,
	);
}

if ( ! $powpills_channels ) {
	return;
}
?>
<section class="pp-container pp-section">
	<div class="pp-support">

		<div>
			<p class="pp-support__eyebrow">
				<?php powpills_the_icon( 'headphones', '', 14 ); ?>
				<?php esc_html_e( '24/7 support', 'powpills' ); ?>
			</p>

			<h2 class="pp-support__title"><?php esc_html_e( 'Need help? We\u2019re here for you', 'powpills' ); ?></h2>

			<p class="pp-support__text">
				<?php esc_html_e( 'Questions about a product, a pack size or an order already on its way? Our team answers every message, every day of the year.', 'powpills' ); ?>
			</p>
		</div>

		<ul class="pp-support__list">
			<?php foreach ( $powpills_channels as $powpills_channel ) : ?>
				<li>
					<a
						class="pp-support__card"
						href="<?php echo esc_url( $powpills_channel['href'] ); ?>"
						<?php if ( $powpills_channel['external'] ) : ?>
							target="_blank" rel="noopener noreferrer"
						<?php endif; ?>
					>
						<?php powpills_the_icon( $powpills_channel['icon'], '', 20 ); ?>
						<span class="pp-support__cardtitle"><?php echo esc_html( $powpills_channel['title'] ); ?></span>
						<span class="pp-support__cardsub"><?php echo esc_html( $powpills_channel['sub'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
