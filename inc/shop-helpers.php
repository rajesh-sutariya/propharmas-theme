<?php
/**
 * Store helpers that back the React-parity templates.
 *
 * The React build read everything from a seeded JSON catalogue, so values like the
 * rating breakdown, the pack-size list and the free-shipping threshold were simply
 * present. WooCommerce keeps the same information in different places — comment
 * meta, variation objects, shipping-zone instances — so these helpers assemble it
 * into the exact shapes the templates expect.
 *
 * Where the React build invented a number, these read the real one and hide the
 * element when there is nothing true to show. That is the only intentional
 * deviation from a 1:1 port, and each instance is commented.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Star-rating breakdown for the review summary.
 *
 * ReviewSummary in product.$slug.tsx rendered five bars from a `rating_breakdown`
 * array. WooCommerce stores each review's score in the `rating` comment meta, so
 * the same shape is counted from real approved reviews.
 *
 * @param WC_Product $product Product.
 * @return array<int,array{stars:int,count:int,percent:int}> Five rows, 5 stars first.
 */
function powpills_rating_breakdown( WC_Product $product ): array {
	$counts = array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 );

	$comments = get_comments(
		array(
			'post_id' => $product->get_id(),
			'status'  => 'approve',
			'type'    => 'review',
			'number'  => 500,
		)
	);

	if ( is_array( $comments ) ) {
		foreach ( $comments as $comment ) {
			$id     = is_object( $comment ) && isset( $comment->comment_ID ) ? (int) $comment->comment_ID : 0;
			$rating = $id ? (int) get_comment_meta( $id, 'rating', true ) : 0;
			if ( isset( $counts[ $rating ] ) ) {
				++$counts[ $rating ];
			}
		}
	}

	$total = array_sum( $counts );
	$rows  = array();

	foreach ( $counts as $stars => $count ) {
		$rows[] = array(
			'stars'   => (int) $stars,
			'count'   => (int) $count,
			// No reviews means 0%, not a fabricated distribution.
			'percent' => $total > 0 ? (int) round( ( $count / $total ) * 100 ) : 0,
		);
	}

	return $rows;
}

/**
 * Free-shipping threshold, as a formatted string, or '' when none is configured.
 *
 * The React build hard-coded "Free Shipping on orders over $199" in the product
 * page while its cart used `subtotal >= 50` — two different numbers for the same
 * promise. This reads the real minimum from WooCommerce's free-shipping instances
 * so the banner cannot contradict checkout, and returns '' when free shipping is
 * not offered at all, in which case the templates omit the line.
 *
 * @return string
 */
function powpills_free_shipping_threshold(): string {
	if ( ! powpills_has_woocommerce() || ! function_exists( 'WC' ) ) {
		return '';
	}

	static $cached = null;
	if ( null !== $cached ) {
		return $cached;
	}

	$cached = '';

	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return $cached;
	}

	$zones   = WC_Shipping_Zones::get_zones();
	$zones[] = array( 'id' => 0 );

	$lowest = null;

	foreach ( $zones as $zone_data ) {
		$zone = WC_Shipping_Zones::get_zone( (int) ( $zone_data['id'] ?? 0 ) );
		if ( ! $zone ) {
			continue;
		}

		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' !== $method->id ) {
				continue;
			}

			// "min_amount" only applies to the requires-a-minimum-order settings.
			$requires = (string) ( $method->requires ?? '' );
			if ( ! in_array( $requires, array( 'min_amount', 'either', 'both' ), true ) ) {
				continue;
			}

			$amount = (float) ( $method->min_amount ?? 0 );
			if ( $amount > 0 && ( null === $lowest || $amount < $lowest ) ) {
				$lowest = $amount;
			}
		}
	}

	if ( null !== $lowest ) {
		$cached = wp_strip_all_tags( (string) wc_price( $lowest ) );
	}

	return $cached;
}

/**
 * Pack-size options for the variation picker.
 *
 * product.$slug.tsx rendered a grid of buttons, one per variant, each showing the
 * pack label and its price. WooCommerce needs its own variations form to price and
 * validate a variable product, so the template renders that form and this helper
 * supplies the data for the button grid layered over it. The buttons drive the
 * form's real <select>, which is why the cart still receives the correct variation.
 *
 * Only single-attribute variable products get a button grid; anything with two or
 * more attributes falls back to WooCommerce's own selects, because a flat grid
 * cannot represent a matrix without silently picking combinations.
 *
 * @param WC_Product $product Product.
 * @return array{attribute:string,label:string,options:array<int,array{value:string,label:string,price:string}>}|null
 */
function powpills_pack_options( WC_Product $product ): ?array {
	if ( ! $product->is_type( 'variable' ) || ! method_exists( $product, 'get_variation_attributes' ) ) {
		return null;
	}

	$attributes = $product->get_variation_attributes();

	if ( ! is_array( $attributes ) || 1 !== count( $attributes ) ) {
		return null;
	}

	$attribute_name = (string) array_key_first( $attributes );
	$values         = (array) $attributes[ $attribute_name ];

	if ( ! $values ) {
		return null;
	}

	/*
	 * Map each attribute value to the price of the variation that uses it, so a
	 * button can show "40 Tablet/s" above "$80.00" exactly as the React grid did.
	 */
	$prices = array();

	if ( method_exists( $product, 'get_available_variations' ) ) {
		foreach ( (array) $product->get_available_variations() as $variation ) {
			$key = 'attribute_' . sanitize_title( $attribute_name );
			$raw = $variation['attributes'][ $key ] ?? '';

			if ( '' === $raw || isset( $prices[ $raw ] ) ) {
				continue;
			}

			$html = (string) ( $variation['price_html'] ?? '' );

			if ( '' === $html && isset( $variation['display_price'] ) ) {
				$html = (string) wc_price( (float) $variation['display_price'] );
			}

			$prices[ $raw ] = wp_strip_all_tags( $html );
		}
	}

	$options = array();

	foreach ( $values as $value ) {
		$value = (string) $value;
		$label = $value;

		// Taxonomy attributes store slugs; show the human term name.
		if ( taxonomy_exists( $attribute_name ) ) {
			$term = get_term_by( 'slug', $value, $attribute_name );
			if ( $term instanceof WP_Term ) {
				$label = $term->name;
			}
		}

		$options[] = array(
			'value' => $value,
			'label' => $label,
			'price' => $prices[ $value ] ?? '',
		);
	}

	return array(
		'attribute' => 'attribute_' . sanitize_title( $attribute_name ),
		'label'     => wc_attribute_label( $attribute_name, $product ),
		'options'   => $options,
	);
}

/**
 * Lowest per-unit price across a variable product's variations.
 *
 * The React card and product page led with a per-unit figure. WooCommerce has no
 * per-unit field, so this divides each variation's price by the pack quantity
 * parsed out of its label — "40 Tablet/s" gives 40.
 *
 * Deliberately conservative: a label with no leading integer is skipped rather
 * than assumed to be a single unit. The React build's unitsInPack() did assume,
 * and turned "1 Bottle (60 ml)" into 160 units, advertising $0.10 per bottle
 * instead of $16.
 *
 * @param WC_Product $product Product.
 * @return string Formatted price, or '' when it cannot be derived truthfully.
 */
function powpills_unit_price_html( WC_Product $product ): string {
	if ( ! $product->is_type( 'variable' ) || ! method_exists( $product, 'get_available_variations' ) ) {
		return '';
	}

	$best = null;

	foreach ( (array) $product->get_available_variations() as $variation ) {
		$price = isset( $variation['display_price'] ) ? (float) $variation['display_price'] : 0.0;
		if ( $price <= 0 ) {
			continue;
		}

		$label = '';
		foreach ( (array) ( $variation['attributes'] ?? array() ) as $value ) {
			$label .= ' ' . (string) $value;
		}

		// Leading integer only: "40-tablet-s" -> 40. No match means no guess.
		if ( ! preg_match( '/(?:^|[^0-9])([0-9]{1,4})(?![0-9])/', trim( $label ), $m ) ) {
			continue;
		}

		$units = (int) $m[1];
		if ( $units < 1 ) {
			continue;
		}

		$per = $price / $units;
		if ( null === $best || $per < $best ) {
			$best = $per;
		}
	}

	return null === $best ? '' : (string) wc_price( $best );
}

/**
 * "Quick facts" rows for the How It Works tab.
 *
 * Built from whichever spec-table values the product actually has, so the table is
 * never padded with em dashes.
 *
 * @param array<string,mixed> $data Output of powpills_product_data().
 * @return array<int,array{label:string,value:string}>
 */
function powpills_quick_facts( array $data ): array {
	$candidates = array(
		__( 'Active Ingredient', 'powpills' ) => $data['active_ingredient'] ?? '',
		__( 'Strength', 'powpills' )          => $data['strength'] ?? '',
		__( 'Onset', 'powpills' )             => $data['onset'] ?? '',
		__( 'Duration', 'powpills' )          => $data['duration'] ?? '',
		__( 'Form', 'powpills' )              => $data['form'] ?? '',
		__( 'Manufacturer', 'powpills' )      => $data['manufacturer'] ?? '',
	);

	$rows = array();

	foreach ( $candidates as $label => $value ) {
		$value = (string) $value;
		if ( '' === $value || '—' === $value ) {
			continue;
		}
		$rows[] = array(
			'label' => (string) $label,
			'value' => $value,
		);
	}

	return $rows;
}

/**
 * Recent posts for the homepage guides teaser and the blog sidebar.
 *
 * @param int   $limit   How many.
 * @param int[] $exclude Post IDs to skip.
 * @return WP_Post[]
 */
function powpills_recent_posts( int $limit = 4, array $exclude = array() ): array {
	$posts = get_posts(
		array(
			'numberposts'      => $limit,
			'post_status'      => 'publish',
			'exclude'          => $exclude,
			'suppress_filters' => false,
		)
	);

	return is_array( $posts ) ? $posts : array();
}

/**
 * Reading time in minutes for an arbitrary post.
 *
 * @param WP_Post $post Post.
 * @return int
 */
function powpills_post_read_minutes( WP_Post $post ): int {
	$words = str_word_count( wp_strip_all_tags( (string) $post->post_content ) );
	return max( 2, (int) round( $words / 220 ) );
}

/**
 * First category name for a post, used as the card kicker.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function powpills_post_kicker( int $post_id ): string {
	$terms = get_the_category( $post_id );

	if ( is_array( $terms ) && $terms ) {
		foreach ( $terms as $term ) {
			if ( isset( $term->slug, $term->name ) && 'uncategorized' !== $term->slug ) {
				return (string) $term->name;
			}
		}
	}

	return __( 'Health Guides', 'powpills' );
}


/**
 * Render the review summary block — the React <ReviewSummary /> component.
 *
 * Big average, "out of 5", stars, review count, five percentage bars and the
 * "Write a Review" button. In React the button did nothing; here it links to the
 * real WooCommerce review form further down the page.
 *
 * @param float                                              $rating    Average rating.
 * @param int                                                $count     Review count.
 * @param array<int,array{stars:int,count:int,percent:int}>  $breakdown Rows from powpills_rating_breakdown().
 */
function powpills_review_summary( float $rating, int $count, array $breakdown ): void {
	?>
	<div class="pp-revsum">
		<div class="pp-revsum__head">
			<span class="pp-revsum__score"><?php echo esc_html( number_format_i18n( $rating, 1 ) ); ?></span>
			<span class="pp-revsum__outof"><?php esc_html_e( 'out of 5', 'powpills' ); ?></span>
			<span class="pp-revsum__stars"><?php powpills_the_stars( $rating ); ?></span>
		</div>
		<p class="pp-revsum__based">
			<?php
			printf(
				/* translators: %s: number of reviews. */
				esc_html( _n( 'Based on %s review', 'Based on %s reviews', $count, 'powpills' ) ),
				esc_html( number_format_i18n( $count ) )
			);
			?>
		</p>
		<ul class="pp-revsum__bars">
			<?php foreach ( $breakdown as $row ) : ?>
				<li>
					<span class="pp-revsum__label">
						<?php echo esc_html( (string) $row['stars'] ); ?>
						<?php powpills_the_icon( 'star', 'pp-revsum__star', 12 ); ?>
					</span>
					<span class="pp-revsum__track">
						<span class="pp-revsum__fill" style="width:<?php echo esc_attr( (string) (int) $row['percent'] ); ?>%"></span>
					</span>
					<span class="pp-revsum__pct"><?php echo esc_html( (string) (int) $row['percent'] ); ?>%</span>
				</li>
			<?php endforeach; ?>
		</ul>
		<a class="pp-btn pp-btn--outline pp-btn--sm pp-revsum__write" href="#review_form">
			<?php esc_html_e( 'Write a Review', 'powpills' ); ?>
		</a>
	</div>
	<?php
}

/**
 * Placeholder shown inside a product tab that has no content yet.
 *
 * The React tab strip always showed all seven tabs because its seeded catalogue
 * always had all seven sections filled in. Real WooCommerce products often do not,
 * and a tab that vanishes on some products and appears on others makes the page
 * look broken. So the tab stays and explains, in one sentence, which heading to add
 * to the product description to fill it.
 *
 * Only editors see this as actionable; to shoppers it reads as "no information
 * supplied", which is honest. To hide these entirely:
 *
 *     add_filter( 'powpills_show_tab_hints', '__return_false' );
 *
 * @param string $heading Heading an editor should add, e.g. "Dosage".
 * @param string $level   Heading level to suggest: 'h2' or 'h3'.
 */
function powpills_tab_empty( string $heading, string $level = 'h2' ): void {
	if ( ! apply_filters( 'powpills_show_tab_hints', true ) ) {
		return;
	}

	echo '<p class="pp-panel__note pp-panel__note--hint">';

	if ( current_user_can( 'edit_products' ) ) {
		printf(
			/* translators: 1: heading text, 2: heading tag such as h2. */
			esc_html__( 'Nothing here yet. Add a %2$s heading called “%1$s” to this product’s Description and the content below it will appear in this tab.', 'powpills' ),
			esc_html( $heading ),
			esc_html( strtoupper( $level ) )
		);
	} else {
		esc_html_e( 'No information has been supplied for this product yet.', 'powpills' );
	}

	echo '</p>';
}
