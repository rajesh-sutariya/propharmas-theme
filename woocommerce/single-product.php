<?php
/**
 * Single product page.
 *
 * WooCommerce template override reproducing src/routes/product.$slug.tsx: the
 * breadcrumb bar, gallery + primary info card, the price / pack-size / quantity
 * card, the reassurance strip, the tab set, product details, reviews, FAQ,
 * related products and the sticky bottom bar.
 *
 * The add-to-cart form is WooCommerce's own (woocommerce_template_single_add_to_cart),
 * NOT a hand-rolled pack-size picker. That is deliberate: variable products need
 * WooCommerce's variation JS to price and validate correctly, and a custom form
 * that looks right but adds the wrong variation to the cart is far worse than one
 * that looks slightly different and works.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header( 'shop' );

global $product;

if ( ! $product instanceof WC_Product ) {
	$product = wc_get_product( get_the_ID() );
}

if ( ! $product instanceof WC_Product ) {
	get_footer( 'shop' );
	return;
}

$d             = powpills_product_data( $product );
$powpills_unit = powpills_unit_label( $product );

/*
 * Categories, broadest first. get_the_terms() alone returns them alphabetically,
 * which put the "Avanafil" sub-category ahead of its "Erectile Dysfunction"
 * parent and produced a breadcrumb that skipped the section entirely.
 */
$powpills_terms    = powpills_product_terms( $product->get_id() );
$powpills_primary  = powpills_primary_term( $product->get_id() );
$powpills_specific = powpills_specific_term( $product->get_id() );
$powpills_rating   = (float) $product->get_average_rating();
$powpills_reviews  = (int) $product->get_review_count();

/**
 * Reassurance items. Edit to match terms you can actually honour.
 */
$powpills_assurances = array(
	array( 'icon' => 'package-check', 'title' => __( 'Careful packaging', 'powpills' ), 'sub' => __( 'Packed to arrive intact', 'powpills' ) ),
	array( 'icon' => 'truck', 'title' => __( 'Tracked shipping', 'powpills' ), 'sub' => __( 'Tracking on every order', 'powpills' ) ),
	array( 'icon' => 'headphones', 'title' => __( '24/7 support', 'powpills' ), 'sub' => __( 'We are here to help', 'powpills' ) ),
	array( 'icon' => 'rotate-ccw', 'title' => __( 'Clear returns', 'powpills' ), 'sub' => __( 'See our returns policy', 'powpills' ) ),
);

// Spec rows for the info column.
$powpills_specs = array(
	array( 'icon' => 'pill', 'label' => __( 'Active Ingredient', 'powpills' ), 'value' => $d['active_ingredient'] ),
	array( 'icon' => 'package', 'label' => __( 'Manufacturer', 'powpills' ), 'value' => $d['manufacturer'] ),
	array(
		'icon'  => 'badge-check',
		'label' => __( 'Availability', 'powpills' ),
		'value' => $product->is_in_stock() ? __( 'In Stock', 'powpills' ) : __( 'Out of Stock', 'powpills' ),
		'brand' => true,
	),
	array( 'icon' => 'tag', 'label' => __( 'SKU', 'powpills' ), 'value' => $d['sku'] ),
);

// Tabs, built from the parsed description. Empty ones are dropped.
$powpills_tabs = array();

if ( '' !== $d['overview'] ) {
	$powpills_tabs['overview'] = __( 'Overview', 'powpills' );
}

/*
 * Fallback Description tab.
 *
 * The React build built every tab by splitting the long description on <h2> and
 * <h3>. The live products have neither: the whole description is a single
 * <table class="bordered"> of specifications. With nothing to split on, every tab
 * came out empty and the description — the only real content on the page — was
 * never rendered at all. So when none of the structured tabs could be parsed, show
 * the description as-is.
 */
$powpills_structured = $d['how_it_works'] || $d['dosage'] || $d['side_effects'] || $d['precautions'] || $d['faqs'];

if ( ! $powpills_structured && $d['has_description'] ) {
	$powpills_tabs['description'] = __( 'Description', 'powpills' );
}

if ( $d['how_it_works'] ) {
	$powpills_tabs['how'] = __( 'How It Works', 'powpills' );
}
if ( $d['dosage'] ) {
	$powpills_tabs['dosage'] = __( 'Dosage', 'powpills' );
}
if ( $d['side_effects'] ) {
	$powpills_tabs['side'] = __( 'Side Effects', 'powpills' );
}
if ( $d['precautions'] ) {
	$powpills_tabs['precautions'] = __( 'Precautions', 'powpills' );
}
if ( $d['faqs'] ) {
	$powpills_tabs['faqs'] = __( 'FAQs', 'powpills' );
}

$powpills_first_tab = (string) array_key_first( $powpills_tabs );
?>

<div class="pp-single">

	<div class="pp-single__crumbs">
		<div class="pp-container">
			<?php
			$powpills_trail = array(
				array( 'label' => __( 'Home', 'powpills' ), 'url' => home_url( '/' ) ),
				array( 'label' => __( 'Shop', 'powpills' ), 'url' => powpills_shop_url() ),
			);
			if ( $powpills_primary instanceof WP_Term ) {
				$powpills_trail[] = array(
					'label' => $powpills_primary->name,
					'url'   => (string) get_term_link( $powpills_primary ),
				);
			}
			$powpills_trail[] = array( 'label' => $product->get_name() );
			powpills_breadcrumbs( $powpills_trail );
			?>
		</div>
	</div>

	<div class="pp-container pp-single__stack">

		<?php
		/**
		 * Notices — add-to-cart success and validation errors appear here.
		 *
		 * @hooked woocommerce_output_all_notices - 10
		 */
		do_action( 'woocommerce_before_single_product' );
		?>

		<?php /* ---------------------------- gallery + primary info --------- */ ?>
		<section class="pp-card pp-single__intro" id="product-<?php the_ID(); ?>">
			<div class="pp-single__introgrid">
				<div class="pp-single__gallery">
					<?php
					/**
					 * WooCommerce gallery — keeps zoom, lightbox and thumbnails working.
					 *
					 * @hooked woocommerce_show_product_sale_flash - 10
					 * @hooked woocommerce_show_product_images - 20
					 */
					do_action( 'woocommerce_before_single_product_summary' );
					?>
				</div>

				<div class="pp-single__info">
					<?php if ( '—' !== $d['active_ingredient'] ) : ?>
						<?php
						// The pill names the active ingredient, so it links to the most
						// specific category (the per-ingredient one) when there is one.
						if ( $powpills_specific instanceof WP_Term ) :
							?>
							<a class="pp-pill" href="<?php echo esc_url( (string) get_term_link( $powpills_specific ) ); ?>">
								<?php echo esc_html( $d['active_ingredient'] ); ?>
							</a>
						<?php else : ?>
							<span class="pp-pill"><?php echo esc_html( $d['active_ingredient'] ); ?></span>
						<?php endif; ?>
					<?php endif; ?>

					<h1 class="pp-single__title"><?php the_title(); ?></h1>

					<?php if ( $powpills_reviews > 0 || $powpills_rating > 0 ) : ?>
						<div class="pp-single__rating">
							<?php powpills_the_stars( $powpills_rating > 0 ? $powpills_rating : 5.0 ); ?>
							<?php if ( $powpills_reviews > 0 ) : ?>
								<a href="#reviews" class="pp-single__reviewlink">
									<?php
									printf(
										/* translators: %d: review count. */
										esc_html( _n( '(%d review)', '(%d reviews)', $powpills_reviews, 'powpills' ) ),
										$powpills_reviews
									);
									?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $d['overview'] ) : ?>
						<p class="pp-single__overview">
							<?php echo esc_html( wp_trim_words( $d['overview'], 45, '…' ) ); ?>
						</p>
					<?php endif; ?>

					<ul class="pp-specs">
						<?php foreach ( $powpills_specs as $powpills_spec ) : ?>
							<?php if ( '—' === $powpills_spec['value'] ) { continue; } ?>
							<li>
								<?php powpills_the_icon( $powpills_spec['icon'], '', 16 ); ?>
								<span class="pp-specs__label"><?php echo esc_html( $powpills_spec['label'] ); ?>:</span>
								<span class="<?php echo ! empty( $powpills_spec['brand'] ) ? 'pp-specs__value pp-specs__value--brand' : 'pp-specs__value'; ?>">
									<?php echo esc_html( $powpills_spec['value'] ); ?>
								</span>
							</li>
						<?php endforeach; ?>

						<?php if ( $powpills_terms ) : ?>
							<li>
								<?php powpills_the_icon( 'grid', '', 16 ); ?>
								<span class="pp-specs__label"><?php esc_html_e( 'Categories', 'powpills' ); ?>:</span>
								<span class="pp-specs__value">
									<?php
									$powpills_links = array();
									foreach ( $powpills_terms as $powpills_t ) {
										$powpills_links[] = '<a href="' . esc_url( (string) get_term_link( $powpills_t ) ) . '">'
											. esc_html( $powpills_t->name ) . '</a>';
									}
									echo wp_kses_post( implode( ', ', $powpills_links ) );
									?>
								</span>
							</li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</section>

		<?php /* --------------------- price + pack size + add to cart ------- */ ?>
		<section class="pp-card pp-buybox">
			<div class="pp-buybox__price">
				<p class="pp-buybox__label">
					<?php
					printf(
						/* translators: %s: unit word, e.g. tablet. */
						esc_html__( 'Price per %s', 'powpills' ),
						esc_html( $powpills_unit )
					);
					?>
				</p>
				<p class="pp-buybox__amount"><?php echo wp_kses_post( (string) $product->get_price_html() ); ?></p>

				<?php if ( $product->is_on_sale() ) : ?>
					<p class="pp-buybox__save"><?php esc_html_e( 'Sale price applied', 'powpills' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="pp-buybox__form">
				<?php
				/**
				 * WooCommerce's own add-to-cart form. For variable products this renders
				 * the variation selects (your pack sizes) and wires up the price JS.
				 *
				 * @hooked woocommerce_template_single_add_to_cart - 30
				 */
				woocommerce_template_single_add_to_cart();
				?>

				<p class="pp-buybox__note">
					<?php powpills_the_icon( 'badge-check', '', 14 ); ?>
					<?php esc_html_e( 'Shipping calculated at checkout', 'powpills' ); ?>
				</p>
			</div>
		</section>

		<?php /* ----------------------------- reassurance strip -------------- */ ?>
		<section class="pp-card pp-assure">
			<?php foreach ( $powpills_assurances as $powpills_a ) : ?>
				<div class="pp-assure__item">
					<span class="pp-assure__icon"><?php powpills_the_icon( $powpills_a['icon'], '', 20 ); ?></span>
					<span>
						<span class="pp-assure__title"><?php echo esc_html( $powpills_a['title'] ); ?></span>
						<span class="pp-assure__sub"><?php echo esc_html( $powpills_a['sub'] ); ?></span>
					</span>
				</div>
			<?php endforeach; ?>
		</section>

		<?php /* ----------------------------------- tab set ------------------ */ ?>
		<?php if ( $powpills_tabs ) : ?>
			<section class="pp-card pp-tabs">
				<div class="pp-tabs__bar" role="tablist">
					<?php foreach ( $powpills_tabs as $powpills_key => $powpills_label ) : ?>
						<a
							class="pp-tabs__tab<?php echo $powpills_key === $powpills_first_tab ? ' pp-tabs__tab--active' : ''; ?>"
							href="#pp-panel-<?php echo esc_attr( $powpills_key ); ?>"
						>
							<?php echo esc_html( $powpills_label ); ?>
						</a>
					<?php endforeach; ?>
				</div>

				<div class="pp-tabs__panels">

					<?php if ( isset( $powpills_tabs['overview'] ) ) : ?>
						<div class="pp-panel" id="pp-panel-overview">
							<h2 class="pp-panel__title">
								<?php
								printf(
									/* translators: %s: product name. */
									esc_html__( 'What is %s?', 'powpills' ),
									esc_html( $product->get_name() )
								);
								?>
							</h2>
							<div class="pp-panel__grid">
								<p class="pp-panel__text"><?php echo esc_html( $d['overview'] ); ?></p>

								<?php if ( '' !== $d['onset'] || '' !== $d['duration'] ) : ?>
									<div class="pp-facts">
										<?php if ( '' !== $d['onset'] ) : ?>
											<div>
												<?php powpills_the_icon( 'timer', '', 24 ); ?>
												<span><?php
													printf(
														/* translators: %s: onset time. */
														esc_html__( 'Starts working in %s', 'powpills' ),
														esc_html( $d['onset'] )
													);
												?></span>
											</div>
										<?php endif; ?>
										<?php if ( '' !== $d['duration'] ) : ?>
											<div>
												<?php powpills_the_icon( 'clock', '', 24 ); ?>
												<span><?php
													printf(
														/* translators: %s: duration. */
														esc_html__( 'Lasts %s', 'powpills' ),
														esc_html( strtolower( $d['duration'] ) )
													);
												?></span>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( isset( $powpills_tabs['description'] ) ) : ?>
						<div class="pp-panel" id="pp-panel-description">
							<h2 class="pp-panel__title">
								<?php
								printf(
									/* translators: %s: product name. */
									esc_html__( 'About %s', 'powpills' ),
									esc_html( $product->get_name() )
								);
								?>
							</h2>
							<div class="pp-prose">
								<?php
								/*
								 * wpautop( do_shortcode() ) rather than apply_filters( 'the_content' ).
								 *
								 * The full the_content chain is where plugins bolt on related-product
								 * rows, share buttons and newsletter forms. Running it here would drop
								 * that furniture into the middle of the product page — more of the
								 * borrowed-from-another-theme look we are getting rid of. Shortcodes
								 * and paragraph handling are all this needs; wp_kses_post strips
								 * anything unsafe.
								 */
								echo wp_kses_post( wpautop( do_shortcode( $d['description_html'] ) ) );
								?>
							</div>

							<?php if ( $d['short_is_rich'] ) : ?>
								<div class="pp-prose pp-prose--muted">
									<?php echo wp_kses_post( wpautop( do_shortcode( $d['short_html'] ) ) ); ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( isset( $powpills_tabs['how'] ) ) : ?>
						<div class="pp-panel" id="pp-panel-how">
							<h2 class="pp-panel__title">
								<?php
								printf(
									/* translators: %s: product name. */
									esc_html__( 'How %s works', 'powpills' ),
									esc_html( $product->get_name() )
								);
								?>
							</h2>
							<ol class="pp-steps-list">
								<?php foreach ( $d['how_it_works'] as $powpills_i => $powpills_step ) : ?>
									<li>
										<span class="pp-steps-list__num"><?php echo esc_html( str_pad( (string) ( $powpills_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
										<span><?php echo esc_html( $powpills_step ); ?></span>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>
					<?php endif; ?>

					<?php if ( isset( $powpills_tabs['dosage'] ) ) : ?>
						<div class="pp-panel" id="pp-panel-dosage">
							<h2 class="pp-panel__title"><?php esc_html_e( 'Dosage & administration', 'powpills' ); ?></h2>
							<ul class="pp-ticklist">
								<?php foreach ( $d['dosage'] as $powpills_line ) : ?>
									<li><?php powpills_the_icon( 'badge-check', '', 16 ); ?><span><?php echo esc_html( $powpills_line ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( isset( $powpills_tabs['side'] ) ) : ?>
						<div class="pp-panel" id="pp-panel-side">
							<h2 class="pp-panel__title"><?php esc_html_e( 'Possible side effects', 'powpills' ); ?></h2>
							<ul class="pp-sidelist">
								<?php foreach ( $d['side_effects'] as $powpills_line ) : ?>
									<li><?php echo esc_html( $powpills_line ); ?></li>
								<?php endforeach; ?>
							</ul>
							<p class="pp-panel__note">
								<?php esc_html_e( 'Most side effects are mild and pass on their own. Seek urgent medical care for chest pain, fainting, severe dizziness or vision changes.', 'powpills' ); ?>
							</p>
						</div>
					<?php endif; ?>

					<?php if ( isset( $powpills_tabs['precautions'] ) ) : ?>
						<div class="pp-panel" id="pp-panel-precautions">
							<h2 class="pp-panel__title"><?php esc_html_e( 'Precautions & warnings', 'powpills' ); ?></h2>
							<ul class="pp-ticklist">
								<?php foreach ( $d['precautions'] as $powpills_line ) : ?>
									<li><?php powpills_the_icon( 'shield-check', '', 16 ); ?><span><?php echo esc_html( $powpills_line ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( isset( $powpills_tabs['faqs'] ) ) : ?>
						<div class="pp-panel" id="pp-panel-faqs">
							<h2 class="pp-panel__title"><?php esc_html_e( 'Frequently asked questions', 'powpills' ); ?></h2>
							<?php foreach ( $d['faqs'] as $powpills_faq ) : ?>
								<details class="pp-faq">
									<summary class="pp-faq__q"><?php echo esc_html( $powpills_faq['q'] ); ?></summary>
									<div class="pp-faq__a"><?php echo esc_html( $powpills_faq['a'] ); ?></div>
								</details>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php /* --------------------- product details + reviews ------------- */ ?>
		<section class="pp-single__twocol">
			<div class="pp-card">
				<h2 class="pp-card__title">
					<?php powpills_the_icon( 'tag', '', 16 ); ?>
					<?php esc_html_e( 'Product details', 'powpills' ); ?>
				</h2>
				<dl class="pp-dl">
					<?php
					$powpills_details = array(
						__( 'Active Ingredient', 'powpills' ) => $d['active_ingredient'],
						__( 'Strength', 'powpills' )          => $d['strength'],
						__( 'Form', 'powpills' )              => $d['form'],
						__( 'Treatment', 'powpills' )         => $d['treatment'],
						__( 'Packaging', 'powpills' )         => $d['packaging'],
						__( 'Delivery Time', 'powpills' )     => $d['delivery_time'],
					);
					foreach ( $powpills_details as $powpills_label => $powpills_value ) :
						if ( '—' === $powpills_value ) {
							continue;
						}
						?>
						<div>
							<dt><?php echo esc_html( (string) $powpills_label ); ?></dt>
							<dd><?php echo esc_html( (string) $powpills_value ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>

				<?php if ( $powpills_primary instanceof WP_Term ) : ?>
					<a class="pp-card__link" href="<?php echo esc_url( (string) get_term_link( $powpills_primary ) ); ?>">
						<?php
						printf(
							/* translators: %s: category name. */
							esc_html__( 'View more in %s', 'powpills' ),
							esc_html( $powpills_primary->name )
						);
						?>
					</a>
				<?php endif; ?>
			</div>

			<div class="pp-card" id="reviews">
				<?php
				/**
				 * Native reviews — real WooCommerce reviews and the review form,
				 * rather than a decorative summary with no submission path.
				 */
				comments_template();
				?>
			</div>
		</section>

		<?php
		/**
		 * Upsells and related products.
		 *
		 * @hooked woocommerce_upsell_display - 15
		 * @hooked woocommerce_output_related_products - 20
		 */
		do_action( 'woocommerce_after_single_product_summary' );
		?>
	</div>

	<?php
	/**
	 * @hooked wc_track_product_view - 10
	 */
	do_action( 'woocommerce_after_single_product' );
	?>
</div>

<?php
get_footer( 'shop' );
