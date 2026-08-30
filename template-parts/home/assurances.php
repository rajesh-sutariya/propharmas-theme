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
		'title' => __( 'Quality Assured', 'powpills' ),
		'sub'   => __( 'Sourced from trusted manufacturers', 'powpills' ),
	),
	array(
		'icon'  => 'tag',
		'title' => __( 'Affordable Prices', 'powpills' ),
		'sub'   => __( 'Best prices on all medicines', 'powpills' ),
	),
	array(
		'icon'  => 'globe',
		'title' => __( 'Worldwide Shipping', 'powpills' ),
		'sub'   => __( 'Delivering to 100+ countries', 'powpills' ),
	),
	array(
		'icon'  => 'credit-card',
		'title' => __( 'Multiple Payment Options', 'powpills' ),
		'sub'   => __( 'Safe & secure payments', 'powpills' ),
	),
	array(
		'icon'  => 'rotate-ccw',
		'title' => __( 'Easy Returns', 'powpills' ),
		'sub'   => __( 'Hassle-free return policy', 'powpills' ),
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
