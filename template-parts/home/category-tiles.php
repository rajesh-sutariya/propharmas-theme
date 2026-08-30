<?php
/**
 * "Shop by Category" tiles — converted from CategoryTiles in HomeSections.tsx.
 *
 * Unlike the React version, categories come live from WooCommerce, so adding a
 * product category in wp-admin makes it appear here automatically. Set a tile
 * image per category in Products → Categories → Thumbnail.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_categories = powpills_product_categories( 8 );

if ( ! $powpills_categories ) {
	return;
}

/**
 * Optional per-slug icon overlay. Unmatched categories fall back to the grid icon.
 * Add your own slugs here as you create categories.
 */
$powpills_cat_icons = array(
	'mens-health'   => 'mars',
	'womens-health' => 'venus',
	'hair-care'     => 'scissors',
	'skin-care'     => 'smile',
	'pain'          => 'sparkles',
	'vitamins'      => 'pill',
	'supplements'   => 'pill',
	'wellness'      => 'heart-pulse',
);
?>
<section class="pp-container pp-section">

	<div class="pp-heading">
		<h2 class="pp-heading__title"><?php esc_html_e( 'Shop by Category', 'powpills' ); ?></h2>
		<p class="pp-heading__subtitle">
			<?php esc_html_e( 'Find the right treatment range for you — every product ships discreetly', 'powpills' ); ?>
		</p>
	</div>

	<div class="pp-cats">
		<?php
		foreach ( $powpills_categories as $powpills_term ) :
			$powpills_icon  = $powpills_cat_icons[ $powpills_term->slug ] ?? 'grid';
			$powpills_image = powpills_category_image( $powpills_term );
			?>
			<a class="pp-cat" href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
				<?php
				/*
				 * No thumbnail set? Show a tinted panel with a large icon rather than the
				 * grey WooCommerce placeholder, which looked broken on the live site.
				 */
				?>
				<div class="pp-cat__media<?php echo $powpills_image ? '' : ' pp-cat__media--empty'; ?>">
					<?php if ( $powpills_image ) : ?>
						<img
							src="<?php echo esc_url( $powpills_image ); ?>"
							alt="<?php echo esc_attr( $powpills_term->name ); ?>"
							loading="lazy"
							decoding="async"
							width="768"
							height="576"
						/>
						<span class="pp-cat__badge">
							<?php powpills_the_icon( $powpills_icon, '', 16 ); ?>
						</span>
					<?php else : ?>
						<span class="pp-cat__glyph">
							<?php powpills_the_icon( $powpills_icon, '', 40 ); ?>
						</span>
					<?php endif; ?>
				</div>

				<div class="pp-cat__body">
					<span class="pp-cat__name"><?php echo esc_html( $powpills_term->name ); ?></span>
					<span class="pp-cat__cta"><?php esc_html_e( 'Shop now →', 'powpills' ); ?></span>
				</div>
			</a>
		<?php endforeach; ?>
	</div>

	<div class="pp-center pp-mt-4">
		<a class="pp-btn pp-btn--outline" href="<?php echo esc_url( powpills_shop_url() ); ?>">
			<?php powpills_the_icon( 'grid', '', 16 ); ?>
			<?php esc_html_e( 'View all products', 'powpills' ); ?>
		</a>
	</div>
</section>
