<?php
/**
 * Four-step "How It Works" — converted from HowItWorks in HomeSections.tsx.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_steps = array(
	array(
		'icon'  => 'search',
		'title' => __( 'Browse & select', 'powpills' ),
		'text'  => __( 'Search by brand, salt or condition and pick the pack size that suits you.', 'powpills' ),
	),
	array(
		'icon'  => 'lock',
		'title' => __( 'Secure checkout', 'powpills' ),
		'text'  => __( 'Pay through an encrypted checkout with the method you prefer.', 'powpills' ),
	),
	array(
		'icon'  => 'truck',
		'title' => __( 'Discreet delivery', 'powpills' ),
		'text'  => __( 'We pack in plain boxes and send a tracking number the same day.', 'powpills' ),
	),
	array(
		'icon'  => 'heart-pulse',
		'title' => __( 'Stay on track', 'powpills' ),
		'text'  => __( 'Reorder in one tap, and reach support 24/7 if anything changes.', 'powpills' ),
	),
);
?>
<section class="pp-steps-wrap">
	<div class="pp-container">

		<div class="pp-heading">
			<h2 class="pp-heading__title"><?php esc_html_e( 'How It Works', 'powpills' ); ?></h2>
			<p class="pp-heading__subtitle">
				<?php esc_html_e( 'Four simple steps from browsing to your doorstep', 'powpills' ); ?>
			</p>
		</div>

		<ol class="pp-steps">
			<span class="pp-steps__rule" aria-hidden="true"></span>

			<?php foreach ( $powpills_steps as $powpills_index => $powpills_step ) : ?>
				<li class="pp-step">
					<span class="pp-step__icon">
						<?php powpills_the_icon( $powpills_step['icon'], '', 24 ); ?>
						<span class="pp-step__num"><?php echo esc_html( (string) ( $powpills_index + 1 ) ); ?></span>
					</span>
					<p class="pp-step__title"><?php echo esc_html( $powpills_step['title'] ); ?></p>
					<p class="pp-step__text"><?php echo esc_html( $powpills_step['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
