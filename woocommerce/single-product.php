<?php
/**
 * Single product page — a 1:1 port of src/routes/product.$slug.tsx.
 *
 * Section order, copy, icons and layout match the React route exactly:
 *
 *   1. breadcrumb bar (Home › Shop › Category › Product)
 *   2. gallery + primary info card
 *   3. price / pack size / quantity card
 *   4. assurance strip
 *   5. seven-tab set
 *   6. Product Details + Customer Reviews, two columns
 *   7. FAQ accordion
 *   8. "You May Also Like"
 *   9. sticky add-to-cart bar
 *
 * Two things are deliberately NOT copied from React, both because the React value
 * was invented rather than real:
 *
 *   - MRP and "You save" only render when the product genuinely has a sale price.
 *     React computed `mrp = unitPrice * 1.5`, so every product always claimed a
 *     33% discount against a price that never existed.
 *   - the free-shipping line reads WooCommerce's configured threshold. React
 *     hard-coded $199 here while its cart used $50.
 *
 * No WooCommerce summary hooks are fired. That is what removes the "Compare"
 * button: WPC Smart Compare and friends attach to woocommerce_single_product_summary
 * and the add-to-cart hooks, none of which this template calls.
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

$d                 = powpills_product_data( $product );
$powpills_unit     = powpills_unit_label( $product );
$powpills_terms    = powpills_product_terms( $product->get_id() );
$powpills_primary  = powpills_primary_term( $product->get_id() );
$powpills_specific = powpills_specific_term( $product->get_id() );
$powpills_rating   = (float) $product->get_average_rating();
$powpills_reviews  = (int) $product->get_review_count();
$powpills_break    = powpills_rating_breakdown( $product );
$powpills_facts    = powpills_quick_facts( $d );
$powpills_freeship = powpills_free_shipping_threshold();

// Per-unit price, matching the React "Price per tablet" figure.
$powpills_unit_html = powpills_unit_price_html( $product );
if ( '' === $powpills_unit_html ) {
	$powpills_unit_html = (string) $product->get_price_html();
}

// Real sale figures. Both stay empty when the product is not discounted.
$powpills_mrp  = '';
$powpills_save = '';
if ( $product->is_on_sale() ) {
	$powpills_regular = (float) $product->get_regular_price();
	$powpills_now     = (float) $product->get_price();
	if ( $powpills_regular > $powpills_now && $powpills_now > 0 ) {
		$powpills_mrp     = (string) wc_price( $powpills_regular );
		$powpills_percent = (int) round( ( ( $powpills_regular - $powpills_now ) / $powpills_regular ) * 100 );
		$powpills_save    = sprintf(
			/* translators: 1: money saved, 2: percentage. */
			__( '%1$s (%2$d%%)', 'powpills' ),
			wp_strip_all_tags( (string) wc_price( $powpills_regular - $powpills_now ) ),
			$powpills_percent
		);
	}
}

/**
 * Reassurance items — same four, same copy, same icons as the React route.
 */
$powpills_assurances = array(
	array( 'icon' => 'package-check', 'title' => __( 'Discreet Packaging', 'powpills' ), 'sub' => __( 'Private & unmarked', 'powpills' ) ),
	array( 'icon' => 'truck', 'title' => __( 'Worldwide Shipping', 'powpills' ), 'sub' => __( 'Fast & reliable delivery', 'powpills' ) ),
	array( 'icon' => 'headphones', 'title' => __( '24/7 Customer Support', 'powpills' ), 'sub' => __( "We're here to help", 'powpills' ) ),
	array( 'icon' => 'rotate-ccw', 'title' => __( 'Money Back Guarantee', 'powpills' ), 'sub' => __( 'Hassle-free returns', 'powpills' ) ),
);

// The four spec rows in the info column, then Categories.
$powpills_specs = array(
	array( 'icon' => 'pill', 'label' => __( 'Active Ingredient', 'powpills' ), 'value' => $d['active_ingredient'] ),
	array( 'icon' => 'factory', 'label' => __( 'Manufacturer', 'powpills' ), 'value' => $d['manufacturer'] ),
	array(
		'icon'  => 'circle-check',
		'label' => __( 'Availability', 'powpills' ),
		'value' => $product->is_in_stock() ? __( 'In Stock', 'powpills' ) : __( 'Out of Stock', 'powpills' ),
		'brand' => true,
	),
	array( 'icon' => 'tag', 'label' => __( 'SKU', 'powpills' ), 'value' => $d['sku'] ),
);

/*
 * All seven tabs, always present — exactly as the React <TabsList> did. A tab whose
 * WooCommerce content is missing shows a short line explaining how to add it rather
 * than disappearing, so the tab strip does not change shape from product to product.
 */
$powpills_tabs = array(
	'overview'     => __( 'Overview', 'powpills' ),
	'how'          => __( 'How It Works', 'powpills' ),
	'dosage'       => __( 'Dosage', 'powpills' ),
	'side-effects' => __( 'Side Effects', 'powpills' ),
	'precautions'  => __( 'Precautions', 'powpills' ),
	'reviews'      => sprintf( __( 'Reviews (%d)', 'powpills' ), $powpills_reviews ),
	'faqs'         => __( 'FAQs', 'powpills' ),
);

// Gallery: featured image plus any gallery images, so the dots can be real.
$powpills_images = array();
if ( $product->get_image_id() ) {
	$powpills_images[] = (int) $product->get_image_id();
}
foreach ( $product->get_gallery_image_ids() as $powpills_gid ) {
	$powpills_images[] = (int) $powpills_gid;
}
$powpills_images = array_values( array_unique( array_filter( $powpills_images ) ) );

?>

<div class="pp-single">

	<div class="pp-single__crumbs">
		<div class="pp-container">
			<nav class="pp-crumbs pp-crumbs--chev" aria-label="<?php esc_attr_e( 'Breadcrumb', 'powpills' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'powpills' ); ?></a>
				<span aria-hidden="true">›</span>
				<a href="<?php echo esc_url( powpills_shop_url() ); ?>"><?php esc_html_e( 'Shop', 'powpills' ); ?></a>
				<?php if ( $powpills_primary instanceof WP_Term ) : ?>
					<span aria-hidden="true">›</span>
					<a href="<?php echo esc_url( (string) get_term_link( $powpills_primary ) ); ?>">
						<?php echo esc_html( $powpills_primary->name ); ?>
					</a>
				<?php endif; ?>
				<span aria-hidden="true">›</span>
				<span class="pp-crumbs__current"><?php echo esc_html( $product->get_name() ); ?></span>
			</nav>
		</div>
	</div>

	<div class="pp-container pp-single__stack">

		<?php
		/**
		 * Add-to-cart confirmations and validation errors.
		 *
		 * @hooked woocommerce_output_all_notices - 10
		 */
		do_action( 'woocommerce_before_single_product' );
		?>

		<?php /* ------------------------- gallery + primary info ------------ */ ?>
		<section class="pp-card pp-single__intro" id="product-<?php the_ID(); ?>">
			<div class="pp-single__introgrid">

				<div class="pp-gallery" data-pp-gallery>
					<?php if ( $powpills_images ) : ?>
						<?php foreach ( $powpills_images as $powpills_i => $powpills_image_id ) : ?>
							<?php
							echo wp_get_attachment_image(
								$powpills_image_id,
								'woocommerce_single',
								false,
								array(
									'class'         => 'pp-gallery__img' . ( 0 === $powpills_i ? ' is-active' : '' ),
									'data-pp-slide' => (string) $powpills_i,
									'decoding'      => 'async',
									'loading'       => 0 === $powpills_i ? 'eager' : 'lazy',
								)
							);
							?>
						<?php endforeach; ?>
					<?php else : ?>
						<?php echo wp_kses_post( $product->get_image( 'woocommerce_single', array( 'class' => 'pp-gallery__img is-active' ) ) ); ?>
					<?php endif; ?>

					<?php
					/*
					 * Five dots, as in the React markup. There they were decorative — the
					 * second was hard-coded active. Here they reflect the real gallery: one
					 * dot per image and clickable, with the remainder rendered inert so the
					 * row keeps the same visual weight.
					 */
					$powpills_dots = max( 5, count( $powpills_images ) );
					?>
					<div class="pp-gallery__dots">
						<?php for ( $powpills_dot = 0; $powpills_dot < $powpills_dots; $powpills_dot++ ) : ?>
							<?php if ( $powpills_dot < count( $powpills_images ) && count( $powpills_images ) > 1 ) : ?>
								<button
									type="button"
									class="pp-gallery__dot<?php echo 0 === $powpills_dot ? ' is-active' : ''; ?>"
									data-pp-dot="<?php echo esc_attr( (string) $powpills_dot ); ?>"
									aria-label="<?php echo esc_attr( sprintf( __( 'Show image %d', 'powpills' ), $powpills_dot + 1 ) ); ?>"
								></button>
							<?php else : ?>
								<span class="pp-gallery__dot<?php echo 0 === $powpills_dot && count( $powpills_images ) <= 1 ? ' is-active' : ''; ?>" aria-hidden="true"></span>
							<?php endif; ?>
						<?php endfor; ?>
					</div>
				</div>

				<div class="pp-single__info">
					<?php if ( '—' !== $d['active_ingredient'] ) : ?>
						<?php if ( $powpills_specific instanceof WP_Term ) : ?>
							<a class="pp-pill" href="<?php echo esc_url( (string) get_term_link( $powpills_specific ) ); ?>">
								<?php echo esc_html( $d['active_ingredient'] ); ?>
							</a>
						<?php else : ?>
							<span class="pp-pill"><?php echo esc_html( $d['active_ingredient'] ); ?></span>
						<?php endif; ?>
					<?php endif; ?>

					<h1 class="pp-single__title"><?php the_title(); ?></h1>

					<div class="pp-single__rating">
						<?php powpills_the_stars( $powpills_rating > 0 ? $powpills_rating : 0.0 ); ?>
						<span class="pp-single__ratingcount">(<?php echo esc_html( number_format_i18n( $powpills_reviews ) ); ?>)</span>
					</div>

					<?php if ( '' !== $d['overview'] ) : ?>
						<p class="pp-single__overview"><?php echo esc_html( $d['overview'] ); ?></p>
					<?php endif; ?>

					<ul class="pp-specs">
						<?php foreach ( $powpills_specs as $powpills_spec ) : ?>
							<?php if ( '—' === $powpills_spec['value'] ) { continue; } ?>
							<li>
								<?php powpills_the_icon( $powpills_spec['icon'], 'pp-specs__icon', 16 ); ?>
								<span class="pp-specs__label"><?php echo esc_html( $powpills_spec['label'] ); ?>:</span>
								<span class="<?php echo ! empty( $powpills_spec['brand'] ) ? 'pp-specs__value pp-specs__value--brand' : 'pp-specs__value'; ?>">
									<?php echo esc_html( $powpills_spec['value'] ); ?>
								</span>
							</li>
						<?php endforeach; ?>

						<?php if ( $powpills_terms ) : ?>
							<li>
								<?php powpills_the_icon( 'folder-tree', 'pp-specs__icon', 16 ); ?>
								<span class="pp-specs__label"><?php esc_html_e( 'Categories', 'powpills' ); ?>:</span>
								<span class="pp-specs__value pp-specs__value--links">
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

		<?php /* ------------------ price + pack size + quantity ------------- */ ?>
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
				<p class="pp-buybox__amount" data-pp-unitprice><?php echo wp_kses_post( $powpills_unit_html ); ?></p>

				<?php /* Both lines are hidden unless there is a real sale price. */ ?>
				<p class="pp-buybox__mrp"<?php echo '' === $powpills_mrp ? ' hidden' : ''; ?>>
					<?php esc_html_e( 'MRP:', 'powpills' ); ?>
					<span class="pp-buybox__strike" data-pp-mrp><?php echo wp_kses_post( $powpills_mrp ); ?></span>
				</p>
				<p class="pp-buybox__save"<?php echo '' === $powpills_save ? ' hidden' : ''; ?>>
					<?php esc_html_e( 'You save:', 'powpills' ); ?>
					<span class="pp-buybox__savenum" data-pp-save><?php echo esc_html( $powpills_save ); ?></span>
				</p>
			</div>

			<div class="pp-buybox__cart" data-pp-buybox data-pp-unit="<?php echo esc_attr( $powpills_unit ); ?>">
				<?php
				/*
				 * WooCommerce's own add-to-cart form.
				 *
				 * For a variable product this renders the real variation <select> and the
				 * variation JS that prices and validates it. navigation.js then builds the
				 * React pack-size button grid from that select's options and hides the
				 * select, so the page looks like the React design while the cart still
				 * receives a valid variation. If JavaScript fails, the select is still
				 * there and the product is still buyable.
				 */
				woocommerce_template_single_add_to_cart();
				?>

				<?php if ( '' !== $powpills_freeship ) : ?>
					<p class="pp-buybox__ship">
						<?php powpills_the_icon( 'circle-check', '', 14 ); ?>
						<?php
						printf(
							/* translators: %s: order value, e.g. $199.00. */
							esc_html__( 'Free Shipping on orders over %s', 'powpills' ),
							esc_html( $powpills_freeship )
						);
						?>
					</p>
				<?php endif; ?>
			</div>
		</section>

		<?php /* ---------------------------- assurance strip ---------------- */ ?>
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

		<?php /* --------------------------------- tabs ---------------------- */ ?>
		<section class="pp-card pp-tabs">
			<div class="pp-tabs__bar" role="tablist">
				<?php foreach ( $powpills_tabs as $powpills_key => $powpills_label ) : ?>
					<a
						class="pp-tabs__tab<?php echo 'overview' === $powpills_key ? ' pp-tabs__tab--active' : ''; ?>"
						href="#pp-panel-<?php echo esc_attr( $powpills_key ); ?>"
					>
						<?php echo esc_html( $powpills_label ); ?>
					</a>
				<?php endforeach; ?>
			</div>

			<div class="pp-tabs__panels">

				<?php /* ---- Overview ---- */ ?>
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
						<div>
							<?php if ( '' !== $d['overview'] ) : ?>
								<p class="pp-panel__text">
									<?php
									echo esc_html( $d['overview'] );

									// The React copy appended ingredient, maker and pack in one sentence.
									$powpills_extra = array();
									if ( '—' !== $d['active_ingredient'] ) {
										$powpills_extra[] = sprintf( __( 'It contains %s', 'powpills' ), $d['active_ingredient'] );
									}
									if ( '—' !== $d['manufacturer'] ) {
										$powpills_extra[] = sprintf( __( 'manufactured by %s', 'powpills' ), $d['manufacturer'] );
									}
									if ( '—' !== $d['packaging'] ) {
										$powpills_extra[] = sprintf( __( 'and is supplied as %s', 'powpills' ), $d['packaging'] );
									}
									if ( $powpills_extra ) {
										echo ' ' . esc_html( implode( ', ', $powpills_extra ) ) . '.';
									}
									?>
								</p>
							<?php endif; ?>

							<?php if ( $d['has_description'] ) : ?>
								<details class="pp-readmore">
									<summary class="pp-readmore__toggle"><?php esc_html_e( 'Read more', 'powpills' ); ?></summary>
									<div class="pp-prose pp-readmore__body">
										<?php echo wp_kses_post( wpautop( do_shortcode( $d['description_html'] ) ) ); ?>
										<?php if ( $d['short_is_rich'] ) : ?>
											<?php echo wp_kses_post( wpautop( do_shortcode( $d['short_html'] ) ) ); ?>
										<?php endif; ?>
									</div>
								</details>
							<?php endif; ?>
						</div>

						<div class="pp-facts">
							<?php
							$powpills_fact_tiles = array();
							if ( '' !== $d['onset'] ) {
								$powpills_fact_tiles[] = array( 'icon' => 'timer', 'text' => sprintf( __( 'Starts working in %s', 'powpills' ), $d['onset'] ) );
							}
							if ( '' !== $d['duration'] ) {
								$powpills_fact_tiles[] = array( 'icon' => 'clock', 'text' => sprintf( __( 'Lasts %s', 'powpills' ), strtolower( $d['duration'] ) ) );
							}
							$powpills_fact_tiles[] = array( 'icon' => 'droplets', 'text' => __( 'Take with water', 'powpills' ) );
							$powpills_fact_tiles[] = array( 'icon' => 'circle-x', 'text' => __( 'Do not exceed the daily dose', 'powpills' ) );

							foreach ( $powpills_fact_tiles as $powpills_tile ) :
								?>
								<div class="pp-facts__item">
									<?php powpills_the_icon( $powpills_tile['icon'], '', 24 ); ?>
									<span><?php echo esc_html( $powpills_tile['text'] ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<?php /* ---- How It Works ---- */ ?>
				<div class="pp-panel" id="pp-panel-how">
					<h2 class="pp-panel__title">
						<?php
						printf(
							/* translators: %s: product name. */
							esc_html__( 'How %s Works', 'powpills' ),
							esc_html( $product->get_name() )
						);
						?>
					</h2>
					<?php if ( $d['how_it_works'] ) : ?>
						<ol class="pp-steps-list">
							<?php foreach ( $d['how_it_works'] as $powpills_i => $powpills_step ) : ?>
								<li>
									<span class="pp-steps-list__num"><?php echo esc_html( str_pad( (string) ( $powpills_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
									<span><?php echo esc_html( $powpills_step ); ?></span>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php else : ?>
						<?php powpills_tab_empty( 'How does it work' ); ?>
					<?php endif; ?>

					<?php if ( $powpills_facts ) : ?>
						<div class="pp-quickfacts">
							<h3 class="pp-quickfacts__title"><?php esc_html_e( 'Quick Facts', 'powpills' ); ?></h3>
							<dl class="pp-quickfacts__list">
								<?php foreach ( $powpills_facts as $powpills_fact ) : ?>
									<div>
										<dt><?php echo esc_html( $powpills_fact['label'] ); ?></dt>
										<dd><?php echo esc_html( $powpills_fact['value'] ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						</div>
					<?php endif; ?>
				</div>

				<?php /* ---- Dosage ---- */ ?>
				<div class="pp-panel" id="pp-panel-dosage">
					<h2 class="pp-panel__title">
						<?php
						printf(
							/* translators: %s: product name. */
							esc_html__( '%s Dosage & Administration', 'powpills' ),
							esc_html( $product->get_name() )
						);
						?>
					</h2>
					<?php if ( $d['dosage'] ) : ?>
						<ul class="pp-ticklist">
							<?php foreach ( $d['dosage'] as $powpills_line ) : ?>
								<li><?php powpills_the_icon( 'circle-check', '', 16 ); ?><span><?php echo esc_html( $powpills_line ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<?php powpills_tab_empty( 'Dosage' ); ?>
					<?php endif; ?>
				</div>

				<?php /* ---- Side Effects ---- */ ?>
				<div class="pp-panel" id="pp-panel-side-effects">
					<h2 class="pp-panel__title"><?php esc_html_e( 'Possible Side Effects', 'powpills' ); ?></h2>
					<?php if ( $d['side_effects'] ) : ?>
						<ul class="pp-sidelist">
							<?php foreach ( $d['side_effects'] as $powpills_line ) : ?>
								<li>
									<?php powpills_the_icon( 'circle-x', 'pp-sidelist__icon', 16 ); ?>
									<span><?php echo esc_html( $powpills_line ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
						<p class="pp-panel__note">
							<?php esc_html_e( 'Most side effects are mild and pass on their own. Seek urgent medical care for chest pain, fainting, severe dizziness or vision changes.', 'powpills' ); ?>
						</p>
					<?php else : ?>
						<?php powpills_tab_empty( 'Side Effects' ); ?>
					<?php endif; ?>
				</div>

				<?php /* ---- Precautions ---- */ ?>
				<div class="pp-panel" id="pp-panel-precautions">
					<h2 class="pp-panel__title"><?php esc_html_e( 'Precautions & Warnings', 'powpills' ); ?></h2>
					<?php if ( $d['precautions'] ) : ?>
						<ul class="pp-ticklist">
							<?php foreach ( $d['precautions'] as $powpills_line ) : ?>
								<li><?php powpills_the_icon( 'shield-check', '', 16 ); ?><span><?php echo esc_html( $powpills_line ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<?php powpills_tab_empty( 'Precautions' ); ?>
					<?php endif; ?>
				</div>

				<?php /* ---- Reviews ---- */ ?>
				<div class="pp-panel" id="pp-panel-reviews">
					<?php if ( $powpills_reviews > 0 ) : ?>
						<?php powpills_review_summary( $powpills_rating, $powpills_reviews, $powpills_break ); ?>
					<?php else : ?>
						<h2 class="pp-panel__title"><?php esc_html_e( 'Customer Reviews', 'powpills' ); ?></h2>
						<p class="pp-panel__note">
							<?php esc_html_e( 'No reviews yet. Be the first to review this product.', 'powpills' ); ?>
						</p>
						<a class="pp-btn pp-btn--outline pp-btn--sm" href="#review_form">
							<?php esc_html_e( 'Write a Review', 'powpills' ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php /* ---- FAQs ---- */ ?>
				<div class="pp-panel" id="pp-panel-faqs">
					<h2 class="pp-panel__title"><?php esc_html_e( 'Frequently Asked Questions', 'powpills' ); ?></h2>
					<?php if ( $d['faqs'] ) : ?>
						<?php foreach ( $d['faqs'] as $powpills_faq ) : ?>
							<details class="pp-faq">
								<summary class="pp-faq__q"><?php echo esc_html( $powpills_faq['q'] ); ?></summary>
								<div class="pp-faq__a"><?php echo esc_html( $powpills_faq['a'] ); ?></div>
							</details>
						<?php endforeach; ?>
					<?php else : ?>
						<?php powpills_tab_empty( 'a question', 'h3' ); ?>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<?php /* ------------------ product details + reviews ---------------- */ ?>
		<section class="pp-single__twocol">
			<div class="pp-card">
				<h2 class="pp-card__title">
					<?php powpills_the_icon( 'file-text', '', 16 ); ?>
					<?php esc_html_e( 'Product Details', 'powpills' ); ?>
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

			<div class="pp-card">
				<h2 class="pp-card__title"><?php esc_html_e( 'Customer Reviews', 'powpills' ); ?></h2>
				<?php if ( $powpills_reviews > 0 ) : ?>
					<?php powpills_review_summary( $powpills_rating, $powpills_reviews, $powpills_break ); ?>
				<?php else : ?>
					<p class="pp-panel__note"><?php esc_html_e( 'No reviews yet.', 'powpills' ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<?php /* ----------------------------- FAQ section ------------------- */ ?>
		<?php if ( $d['faqs'] ) : ?>
			<section class="pp-card">
				<h2 class="pp-card__title"><?php esc_html_e( 'Frequently Asked Questions', 'powpills' ); ?></h2>
				<?php foreach ( array_slice( $d['faqs'], 0, 5 ) as $powpills_faq ) : ?>
					<details class="pp-faq">
						<summary class="pp-faq__q"><?php echo esc_html( $powpills_faq['q'] ); ?></summary>
						<div class="pp-faq__a"><?php echo esc_html( $powpills_faq['a'] ); ?></div>
					</details>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>

		<?php /* ---------------------- reviews + review form ---------------- */ ?>
		<section class="pp-card" id="reviews">
			<?php
			/**
			 * Native reviews list and submission form. The React page had a decorative
			 * "Write a Review" button with nothing behind it; this is the real thing, and
			 * it is what the button above scrolls to.
			 */
			comments_template();
			?>
		</section>

		<?php /* --------------------------- You May Also Like --------------- */ ?>
		<?php
		$powpills_related_ids = wc_get_related_products( $product->get_id(), 5, $product->get_upsell_ids() );

		if ( $powpills_related_ids ) :
			?>
			<section class="pp-card">
				<div class="pp-rowhead">
					<h2 class="pp-card__title"><?php esc_html_e( 'You May Also Like', 'powpills' ); ?></h2>
					<a class="pp-rowhead__link" href="<?php echo esc_url( powpills_shop_url() ); ?>">
						<?php esc_html_e( 'View all ›', 'powpills' ); ?>
					</a>
				</div>

				<div class="woocommerce pp-related">
					<ul class="products columns-5">
						<?php
						$powpills_keep = $product;
						foreach ( $powpills_related_ids as $powpills_rel_id ) :
							$powpills_rel = wc_get_product( $powpills_rel_id );
							if ( ! $powpills_rel instanceof WC_Product ) {
								continue;
							}
							// content-product.php reads the global, and marks compact cards.
							$GLOBALS['product']              = $powpills_rel;
							$GLOBALS['powpills_card_compact'] = true;
							wc_get_template_part( 'content', 'product' );
						endforeach;
						unset( $GLOBALS['powpills_card_compact'] );
						$GLOBALS['product'] = $powpills_keep;
						$product            = $powpills_keep;
						?>
					</ul>
				</div>
			</section>
		<?php endif; ?>
	</div>

	<?php /* ------------------------- sticky add to cart ------------------- */ ?>
	<div class="pp-stickybar">
		<div class="pp-container pp-stickybar__inner">
			<div class="pp-stickybar__price">
				<p class="pp-stickybar__amount" data-pp-unitprice><?php echo wp_kses_post( $powpills_unit_html ); ?></p>
				<p class="pp-stickybar__meta">
					<?php
					printf(
						/* translators: %s: unit word, e.g. tablet. */
						esc_html__( 'Per %s', 'powpills' ),
						esc_html( $powpills_unit )
					);
					?>
					<span data-pp-packlabel></span>
				</p>
			</div>

			<a class="pp-btn pp-btn--brand pp-stickybar__cta" href="#product-<?php the_ID(); ?>" data-pp-sticky-add>
				<?php powpills_the_icon( 'cart', '', 16 ); ?>
				<?php esc_html_e( 'Add to Cart', 'powpills' ); ?>
			</a>
		</div>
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
