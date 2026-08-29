<?php
/**
 * Product archive — shop page and product category pages.
 *
 * WooCommerce template override reproducing src/routes/category.$slug.tsx:
 * tinted hero band with breadcrumb, H1, intro and meta row; category chips with
 * a sort control; the 5-across product grid; highlight cards; an About section
 * with the category copy; and the sidebar.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header( 'shop' );

$powpills_term        = is_product_category() ? get_queried_object() : null;
$powpills_is_term     = $powpills_term instanceof WP_Term;
$powpills_title       = $powpills_is_term ? $powpills_term->name : woocommerce_page_title( false );
$powpills_description = $powpills_is_term ? (string) $powpills_term->description : '';
$powpills_total       = (int) wc_get_loop_prop( 'total' );
$powpills_categories  = powpills_product_categories( 12 );

// First paragraph doubles as the intro; the rest becomes the About prose.
$powpills_intro = '';
if ( '' !== $powpills_description ) {
	$powpills_paras = array_values( array_filter( array_map( 'trim', preg_split( '/<\/p>|\n{2,}/', $powpills_description ) ?: array() ) ) );
	$powpills_intro = isset( $powpills_paras[0] ) ? powpills_text( $powpills_paras[0] ) : '';
}

/**
 * Reassurance cards beneath the grid. Edit this copy to match your real terms.
 */
$powpills_highlights = array(
	array(
		'title' => __( 'Genuine, batch-checked stock', 'powpills' ),
		'text'  => __( 'Every pack is sourced from a licensed manufacturer and checked against its batch and expiry before dispatch.', 'powpills' ),
	),
	array(
		'title' => __( 'Clear pricing on every listing', 'powpills' ),
		'text'  => __( 'Each pack size shows its own price, so you can compare options before you add anything to the cart.', 'powpills' ),
	),
	array(
		'title' => __( 'Tracked delivery', 'powpills' ),
		'text'  => __( 'Every order gets a tracking number, with support available if a delivery stalls.', 'powpills' ),
	),
);
?>

<section class="pp-archive-hero">
	<div class="pp-container">

		<?php
		powpills_breadcrumbs( array(
			array(
				'label' => __( 'Home', 'powpills' ),
				'url'   => home_url( '/' ),
			),
			array(
				'label' => __( 'Shop', 'powpills' ),
				'url'   => powpills_shop_url(),
			),
			array( 'label' => (string) $powpills_title ),
		) );
		?>

		<div class="pp-archive-hero__grid">
			<div>
				<h1 class="pp-archive-hero__title"><?php echo esc_html( (string) $powpills_title ); ?></h1>

				<?php if ( '' !== $powpills_intro ) : ?>
					<p class="pp-archive-hero__intro"><?php echo esc_html( $powpills_intro ); ?></p>
				<?php endif; ?>

				<ul class="pp-archive-hero__meta">
					<li>
						<?php powpills_the_icon( 'badge-check', '', 16 ); ?>
						<?php
						printf(
							/* translators: %d: number of products. */
							esc_html( _n( '%d product available', '%d products available', $powpills_total, 'powpills' ) ),
							$powpills_total
						);
						?>
					</li>
					<li>
						<?php powpills_the_icon( 'shield-check', '', 16 ); ?>
						<?php esc_html_e( 'Quality-assured stock', 'powpills' ); ?>
					</li>
					<li>
						<?php powpills_the_icon( 'truck', '', 16 ); ?>
						<?php esc_html_e( 'Tracked delivery', 'powpills' ); ?>
					</li>
				</ul>
			</div>

			<?php
			if ( $powpills_is_term ) :
				$powpills_image = powpills_category_image( $powpills_term );
				if ( '' !== $powpills_image ) :
					?>
					<img
						class="pp-archive-hero__image"
						src="<?php echo esc_url( $powpills_image ); ?>"
						alt="<?php echo esc_attr( (string) $powpills_title ); ?>"
						width="768"
						height="768"
						decoding="async"
					/>
					<?php
				endif;
			endif;
			?>
		</div>
	</div>
</section>

<div class="pp-container pp-archive">

	<?php
	/**
	 * Notices (add-to-cart confirmations, errors).
	 *
	 * @hooked woocommerce_output_all_notices - 10
	 */
	do_action( 'woocommerce_before_shop_loop' );
	?>

	<div class="pp-archive__controls">
		<?php
		foreach ( $powpills_categories as $powpills_cat ) :
			$powpills_active = $powpills_is_term && (int) $powpills_cat->term_id === (int) $powpills_term->term_id;
			?>
			<a
				class="pp-chip<?php echo $powpills_active ? ' pp-chip--active' : ''; ?>"
				href="<?php echo esc_url( (string) get_term_link( $powpills_cat ) ); ?>"
				<?php echo $powpills_active ? 'aria-current="page"' : ''; ?>
			>
				<?php echo esc_html( $powpills_cat->name ); ?>
			</a>
		<?php endforeach; ?>

		<div class="pp-archive__sort">
			<?php woocommerce_catalog_ordering(); ?>
		</div>
	</div>

	<?php if ( woocommerce_product_loop() ) : ?>

		<?php woocommerce_product_loop_start(); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			wc_get_template_part( 'content', 'product' );
		endwhile;
		?>

		<?php woocommerce_product_loop_end(); ?>

		<?php
		/**
		 * Pagination.
		 *
		 * @hooked woocommerce_pagination - 10
		 */
		do_action( 'woocommerce_after_shop_loop' );
		?>

	<?php else : ?>
		<p class="pp-archive__empty">
			<?php esc_html_e( 'No products found in this category yet.', 'powpills' ); ?>
		</p>
	<?php endif; ?>

	<section class="pp-highlights">
		<?php foreach ( $powpills_highlights as $powpills_highlight ) : ?>
			<div class="pp-highlight">
				<h2 class="pp-highlight__title"><?php echo esc_html( $powpills_highlight['title'] ); ?></h2>
				<p class="pp-highlight__text"><?php echo esc_html( $powpills_highlight['text'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</section>

	<section class="pp-archive__about">
		<div>
			<?php if ( '' !== $powpills_description ) : ?>
				<h2 class="pp-archive__abouttitle">
					<?php
					printf(
						/* translators: %s: category name. */
						esc_html__( 'About %s', 'powpills' ),
						esc_html( (string) $powpills_title )
					);
					?>
				</h2>
				<div class="pp-prose"><?php echo wp_kses_post( wpautop( $powpills_description ) ); ?></div>
			<?php endif; ?>
		</div>

		<aside class="pp-archive__aside">
			<?php
			// Sibling categories, excluding the one being viewed.
			$powpills_current_id = $powpills_is_term ? (int) $powpills_term->term_id : 0;

			$powpills_related = array_values( array_filter(
				$powpills_categories,
				static fn( WP_Term $t ): bool => (int) $t->term_id !== $powpills_current_id
			) );
			$powpills_related = array_slice( $powpills_related, 0, 6 );

			if ( $powpills_related ) :
				?>
				<div class="pp-aside pp-aside--tint">
					<h2 class="pp-aside__title"><?php esc_html_e( 'Other categories', 'powpills' ); ?></h2>
					<ul class="pp-aside__list">
						<?php foreach ( $powpills_related as $powpills_rel ) : ?>
							<li>
								<a href="<?php echo esc_url( (string) get_term_link( $powpills_rel ) ); ?>">
									<?php echo esc_html( $powpills_rel->name ); ?> →
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<p class="pp-aside pp-aside--note">
				<strong><?php esc_html_e( 'Please note:', 'powpills' ); ?></strong>
				<?php esc_html_e( 'product information on this page is for general guidance only and is not a substitute for advice from a qualified healthcare professional.', 'powpills' ); ?>
			</p>
		</aside>
	</section>
</div>

<?php
get_footer( 'shop' );
