<?php
/**
 * Product archive — shop page and product category pages.
 *
 * Two distinct layouts, because the React build had two distinct routes:
 *
 *   src/routes/shop.tsx            → plain heading, count line, chips, grid
 *   src/routes/category.$slug.tsx  → brand-tint hero band, chips, grid,
 *                                    highlights, About + FAQ, sidebar
 *
 * The previous version used the category layout for both, so /shop rendered a
 * tinted hero that does not exist in the React design.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header( 'shop' );

$powpills_term       = is_product_category() ? get_queried_object() : null;
$powpills_is_term    = $powpills_term instanceof WP_Term;
$powpills_total      = (int) wc_get_loop_prop( 'total' );
$powpills_categories = powpills_product_categories( 12 );
$powpills_search     = is_search() ? get_search_query() : '';

/**
 * Chips + sort control, shared by both layouts.
 *
 * @param WP_Term[]    $terms   Categories to link.
 * @param WP_Term|null $current Active term, if any.
 */
function powpills_archive_controls( array $terms, ?WP_Term $current ): void {
	?>
	<div class="pp-archive__controls">
		<?php
		foreach ( $terms as $term ) :
			$active = $current instanceof WP_Term && (int) $term->term_id === (int) $current->term_id;
			?>
			<a
				class="pp-chip<?php echo $active ? ' pp-chip--active' : ''; ?>"
				href="<?php echo esc_url( (string) get_term_link( $term ) ); ?>"
				<?php echo $active ? 'aria-current="page"' : ''; ?>
			>
				<?php echo esc_html( $term->name ); ?>
			</a>
		<?php endforeach; ?>

		<label class="pp-archive__sort">
			<span class="pp-archive__sortlabel"><?php esc_html_e( 'Sort by', 'powpills' ); ?></span>
			<?php
			/*
			 * WooCommerce's own ordering form. Its option list is configured in
			 * WooCommerce → Settings → Products, and it keeps pagination and
			 * filters intact — which a hand-rolled <select> would not.
			 */
			woocommerce_catalog_ordering();
			?>
		</label>
	</div>
	<?php
}

if ( $powpills_is_term ) :

	/* ================================================================== *
	 * CATEGORY LAYOUT — src/routes/category.$slug.tsx
	 * ================================================================== */

	$powpills_title       = $powpills_term->name;
	$powpills_description = (string) $powpills_term->description;
	$powpills_image       = powpills_category_image( $powpills_term );

	/*
	 * The React route had hand-written intro / body / FAQ copy per category. The
	 * WooCommerce equivalent is the category description, so it is split the same way
	 * the product description is: the first paragraph becomes the hero intro, the rest
	 * becomes the About prose, and any <h3> blocks become the FAQ accordion.
	 */
	$powpills_intro = '';
	if ( '' !== $powpills_description ) {
		$powpills_paras = preg_split( '/<\/p>|\n{2,}/', $powpills_description );
		$powpills_paras = is_array( $powpills_paras ) ? array_values( array_filter( array_map( 'trim', $powpills_paras ) ) ) : array();
		$powpills_intro = isset( $powpills_paras[0] ) ? powpills_text( $powpills_paras[0] ) : '';
	}

	$powpills_cat_faqs = powpills_faqs( $powpills_description );
	?>

	<section class="pp-archive-hero">
		<div class="pp-container">
			<?php
			powpills_breadcrumbs( array(
				array( 'label' => __( 'Home', 'powpills' ), 'url' => home_url( '/' ) ),
				array( 'label' => __( 'Shop', 'powpills' ), 'url' => powpills_shop_url() ),
				array( 'label' => $powpills_title ),
			) );
			?>

			<div class="pp-archive-hero__grid">
				<div>
					<h1 class="pp-archive-hero__title"><?php echo esc_html( $powpills_title ); ?></h1>

					<?php if ( '' !== $powpills_intro ) : ?>
						<p class="pp-archive-hero__intro"><?php echo esc_html( $powpills_intro ); ?></p>
					<?php endif; ?>

					<ul class="pp-archive-hero__meta">
						<li>
							<?php powpills_the_icon( 'badge-check', '', 16 ); ?>
							<?php
							printf(
								/* translators: %d: number of products. */
								esc_html( _n( '%d product in stock', '%d products in stock', $powpills_total, 'powpills' ) ),
								(int) $powpills_total
							);
							?>
						</li>
						<li>
							<?php powpills_the_icon( 'package-check', '', 16 ); ?>
							<?php esc_html_e( 'Discreet packaging', 'powpills' ); ?>
						</li>
						<li>
							<?php powpills_the_icon( 'truck', '', 16 ); ?>
							<?php esc_html_e( 'Tracked worldwide delivery', 'powpills' ); ?>
						</li>
					</ul>
				</div>

				<?php if ( '' !== $powpills_image ) : ?>
					<img
						class="pp-archive-hero__image"
						src="<?php echo esc_url( $powpills_image ); ?>"
						alt="<?php echo esc_attr( sprintf( __( '%s products available at %s', 'powpills' ), $powpills_title, get_bloginfo( 'name' ) ) ); ?>"
						width="768"
						height="768"
						decoding="async"
					/>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<div class="pp-container pp-archive">

		<?php
		/**
		 * @hooked woocommerce_output_all_notices - 10
		 */
		do_action( 'woocommerce_before_shop_loop' );
		?>

		<?php powpills_archive_controls( $powpills_categories, $powpills_term ); ?>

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
			<?php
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
			foreach ( $powpills_highlights as $powpills_highlight ) :
				?>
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
							/* translators: %s: category name, lower-cased as in the React copy. */
							esc_html__( 'About %s', 'powpills' ),
							esc_html( strtolower( $powpills_title ) )
						);
						?>
					</h2>
					<div class="pp-prose"><?php echo wp_kses_post( wpautop( do_shortcode( $powpills_description ) ) ); ?></div>
				<?php endif; ?>

				<?php if ( $powpills_cat_faqs ) : ?>
					<h2 class="pp-archive__abouttitle pp-mt-8">
						<?php
						printf(
							/* translators: %s: category name. */
							esc_html__( '%s — frequently asked questions', 'powpills' ),
							esc_html( $powpills_title )
						);
						?>
					</h2>
					<?php foreach ( $powpills_cat_faqs as $powpills_faq ) : ?>
						<details class="pp-faq">
							<summary class="pp-faq__q"><?php echo esc_html( $powpills_faq['q'] ); ?></summary>
							<div class="pp-faq__a"><?php echo esc_html( $powpills_faq['a'] ); ?></div>
						</details>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<aside class="pp-archive__aside">
				<?php
				$powpills_related = array_values( array_filter(
					$powpills_categories,
					static fn( WP_Term $t ): bool => (int) $t->term_id !== (int) $powpills_term->term_id
				) );
				$powpills_related = array_slice( $powpills_related, 0, 6 );

				if ( $powpills_related ) :
					?>
					<div class="pp-aside pp-aside--tint">
						<h2 class="pp-aside__title"><?php esc_html_e( 'Related categories', 'powpills' ); ?></h2>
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

				<?php
				// "Read before you buy" — the React version listed matching guides.
				$powpills_guides = powpills_recent_posts( 2 );
				if ( $powpills_guides ) :
					?>
					<div class="pp-aside">
						<h2 class="pp-aside__title"><?php esc_html_e( 'Read before you buy', 'powpills' ); ?></h2>
						<ul class="pp-aside__posts">
							<?php foreach ( $powpills_guides as $powpills_post ) : ?>
								<li>
									<a href="<?php echo esc_url( (string) get_permalink( $powpills_post ) ); ?>">
										<?php echo esc_html( get_the_title( $powpills_post ) ); ?>
									</a>
									<p class="pp-aside__meta">
										<?php
										printf(
											/* translators: %d: minutes. */
											esc_html__( '%d min read', 'powpills' ),
											powpills_post_read_minutes( $powpills_post )
										);
										?>
									</p>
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

<?php else : ?>

	<?php
	/* ================================================================== *
	 * SHOP LAYOUT — src/routes/shop.tsx
	 * ================================================================== */
	?>
	<div class="pp-container pp-shop">

		<h1 class="pp-shop__title">
			<?php
			if ( '' !== $powpills_search ) {
				printf(
					/* translators: %s: search term. */
					esc_html__( 'Search results for "%s"', 'powpills' ),
					esc_html( $powpills_search )
				);
			} else {
				esc_html_e( 'All Products', 'powpills' );
			}
			?>
		</h1>

		<p class="pp-shop__sub">
			<?php
			printf(
				/* translators: %d: number of products. */
				esc_html( _n( '%d product available', '%d products available', $powpills_total, 'powpills' ) ),
				(int) $powpills_total
			);
			?>
			<?php esc_html_e( '· genuine stock, discreet packaging, tracked worldwide delivery', 'powpills' ); ?>
		</p>

		<?php
		/**
		 * @hooked woocommerce_output_all_notices - 10
		 */
		do_action( 'woocommerce_before_shop_loop' );
		?>

		<?php powpills_archive_controls( $powpills_categories, null ); ?>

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
			 * @hooked woocommerce_pagination - 10
			 */
			do_action( 'woocommerce_after_shop_loop' );
			?>
		<?php else : ?>
			<p class="pp-archive__empty">
				<?php esc_html_e( 'No products matched your search. Try a different product, ingredient or condition.', 'powpills' ); ?>
			</p>
		<?php endif; ?>
	</div>

<?php endif; ?>

<?php
get_footer( 'shop' );
