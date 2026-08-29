<?php
/**
 * Assurance strip — converted from AssuranceStrip in HomeSections.tsx.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Five short promises. Edit the copy to match terms you can actually honour —
 * returns and shipping claims here should mirror your WooCommerce settings and
 * your published policy pages.
 */
$powpills_assurances = array(
	array(
		'icon'  => 'badge-check',
		'title' => __( 'Quality assured', 'powpills' ),
		'sub'   => __( 'Sourced from licensed manufacturers', 'powpills' ),
	),
	array(
		'icon'  => 'tag',
		'title' => __( 'Transparent pricing', 'powpills' ),
		'sub'   => __( 'Clear price on every listing', 'powpills' ),
	),
	array(
		'icon'  => 'globe',
		'title' => __( 'Wide delivery', 'powpills' ),
		'sub'   => __( 'See checkout for your region', 'powpills' ),
	),
	array(
		'icon'  => 'credit-card',
		'title' => __( 'Secure payments', 'powpills' ),
		'sub'   => __( 'Encrypted, PCI-compliant checkout', 'powpills' ),
	),
	array(
		'icon'  => 'rotate-ccw',
		'title' => __( 'Clear returns', 'powpills' ),
		'sub'   => __( 'See our returns policy', 'powpills' ),
	),
);
?>
<section class="pp-container pp-section">
	<ul class="pp-assurances">
		<?php foreach ( $powpills_assurances as $powpills_item ) : ?>
			<li class="pp-assurances__item">
				<span class="pp-assurances__icon">
					<?php powpills_the_icon( $powpills_item['icon'], '', 16 ); ?>
				</span>
				<span>
					<span class="pp-assurances__title"><?php echo esc_html( $powpills_item['title'] ); ?></span>
					<span class="pp-assurances__sub"><?php echo esc_html( $powpills_item['sub'] ); ?></span>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
