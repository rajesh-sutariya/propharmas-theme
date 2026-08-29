<?php
/**
 * Product data extraction.
 *
 * PHP port of the parsing that src/lib/woo.server.ts performed in the React
 * build. WooCommerce has no native fields for "How it works", "Dosage",
 * "Side effects" and so on, so the React storefront derived them by parsing the
 * product's own HTML:
 *
 *   - short description  -> a <tr>/<td> spec table (Active Ingredient, Strength…)
 *   - long description   -> <h2> sections become the product tabs
 *   - long description   -> <h3> blocks become the FAQ accordion
 *
 * Reproducing the same parsing here means your existing WooCommerce product
 * content populates the same places it did on the React site, with no data entry.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Strip tags and normalise whitespace/entities.
 *
 * @param string $html Raw HTML.
 * @return string
 */
function powpills_text( string $html ): string {
	$text = wp_strip_all_tags( $html );
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * Read the key/value spec table WooCommerce stores in the short description.
 *
 * Mirrors specTable() in woo.server.ts. Keys are lower-cased.
 *
 * @param string $html Short description HTML.
 * @return array<string,string>
 */
function powpills_spec_table( string $html ): array {
	$out = array();

	if ( ! preg_match_all( '/<tr[\s\S]*?<\/tr>/i', $html, $rows ) ) {
		return $out;
	}

	foreach ( $rows[0] as $row ) {
		if ( ! preg_match_all( '/<t[dh][\s\S]*?<\/t[dh]>/i', $row, $cells ) ) {
			continue;
		}
		if ( count( $cells[0] ) < 2 ) {
			continue;
		}
		$key   = strtolower( powpills_text( $cells[0][0] ) );
		$value = powpills_text( $cells[0][1] );
		if ( '' !== $key && '' !== $value ) {
			$out[ $key ] = $value;
		}
	}

	return $out;
}

/**
 * Split the long description on <h2> into titled sections.
 *
 * Mirrors sections() in woo.server.ts.
 *
 * @param string $html Long description HTML.
 * @return array<int,array{heading:string,items:string[],text:string}>
 */
function powpills_description_sections( string $html ): array {
	$parts = preg_split( '/<h2[^>]*>/i', $html );

	if ( ! is_array( $parts ) || count( $parts ) < 2 ) {
		return array();
	}

	$sections = array();

	foreach ( array_slice( $parts, 1 ) as $part ) {
		$close = stripos( $part, '</h2>' );
		if ( false === $close ) {
			continue;
		}

		$heading = powpills_text( substr( $part, 0, $close ) );
		$body    = substr( $part, $close + 5 );

		$items = array();
		if ( preg_match_all( '/<li[\s\S]*?<\/li>/i', $body, $li ) ) {
			foreach ( $li[0] as $item ) {
				$clean = powpills_text( $item );
				if ( '' !== $clean ) {
					$items[] = $clean;
				}
			}
		}

		$paras = array();
		if ( preg_match_all( '/<p[\s\S]*?<\/p>/i', $body, $p ) ) {
			foreach ( $p[0] as $para ) {
				$clean = powpills_text( $para );
				if ( '' !== $clean ) {
					$paras[] = $clean;
				}
			}
		}

		if ( '' === $heading ) {
			continue;
		}

		$sections[] = array(
			'heading' => $heading,
			'items'   => $items,
			'text'    => implode( ' ', $paras ),
		);
	}

	return $sections;
}

/**
 * Find the first section whose heading contains any of the given needles.
 *
 * @param array  $sections Parsed sections.
 * @param string ...$needles Lower-case substrings to match.
 * @return array{heading:string,items:string[],text:string}|null
 */
function powpills_find_section( array $sections, string ...$needles ): ?array {
	foreach ( $sections as $section ) {
		$heading = strtolower( $section['heading'] );
		foreach ( $needles as $needle ) {
			if ( false !== strpos( $heading, $needle ) ) {
				return $section;
			}
		}
	}
	return null;
}

/**
 * Bullet list for a section, falling back to its paragraph text.
 *
 * Mirrors bullets() in woo.server.ts.
 *
 * @param array  $sections Parsed sections.
 * @param string ...$needles Heading substrings.
 * @return string[]
 */
function powpills_bullets( array $sections, string ...$needles ): array {
	$section = powpills_find_section( $sections, ...$needles );

	if ( null === $section ) {
		return array();
	}
	if ( $section['items'] ) {
		return $section['items'];
	}
	return '' !== $section['text'] ? array( $section['text'] ) : array();
}

/**
 * Build the FAQ list from <h3> question blocks in the long description.
 *
 * Mirrors faqsFrom() in woo.server.ts.
 *
 * @param string $html Long description HTML.
 * @param int    $limit Maximum questions.
 * @return array<int,array{q:string,a:string}>
 */
function powpills_faqs( string $html, int $limit = 8 ): array {
	$blocks = preg_split( '/<h3[^>]*>/i', $html );

	if ( ! is_array( $blocks ) || count( $blocks ) < 2 ) {
		return array();
	}

	$out = array();

	foreach ( array_slice( $blocks, 1 ) as $block ) {
		$close = stripos( $block, '</h3>' );
		if ( false === $close ) {
			continue;
		}

		$question = powpills_text( substr( $block, 0, $close ) );
		$question = (string) preg_replace( '/^Q\.\s*/i', '', $question );

		$rest   = substr( $block, $close + 5 );
		$answer = '';
		if ( preg_match( '/<p[\s\S]*?<\/p>/i', $rest, $p ) ) {
			$answer = powpills_text( $p[0] );
		}

		if ( '' !== $question && '' !== $answer ) {
			$out[] = array(
				'q' => $question,
				'a' => $answer,
			);
		}

		if ( count( $out ) >= $limit ) {
			break;
		}
	}

	return $out;
}

/**
 * Everything the product templates need, assembled once per product.
 *
 * Values fall back to WooCommerce attributes, then to an em dash, so a template
 * never prints "Array" or an empty label.
 *
 * @param WC_Product $product Product.
 * @return array<string,mixed>
 */
function powpills_product_data( WC_Product $product ): array {
	$short = (string) $product->get_short_description();
	$long  = (string) $product->get_description();

	/*
	 * Parse the spec table from BOTH descriptions.
	 *
	 * The React build read it from the short description. Checking the live site's
	 * rendered HTML showed the opposite: the "Active Ingredient / Manufacturer /
	 * Packaging / Strength / Delivery Time / SKU" table sits in the LONG description,
	 * while the short description holds a promotional box. Searching both means the
	 * table is found wherever it happens to live.
	 */
	$spec     = powpills_spec_table( $short . "\n" . $long );
	$sections = powpills_description_sections( $long );

	/**
	 * Read a value from the parsed spec table, then a product attribute, then a default.
	 *
	 * @param string $key  Spec-table key.
	 * @param string $attr Attribute slug to try.
	 * @return string
	 */
	$pick = static function ( string $key, string $attr = '' ) use ( $spec, $product ): string {
		if ( isset( $spec[ $key ] ) && '' !== $spec[ $key ] ) {
			return $spec[ $key ];
		}
		if ( '' !== $attr ) {
			$value = $product->get_attribute( $attr );
			if ( is_string( $value ) && '' !== $value ) {
				return $value;
			}
		}
		return '';
	};

	$dash = '—';

	$overview_section = powpills_find_section( $sections, 'what is', 'overview', 'about' );
	$overview         = $overview_section ? $overview_section['text'] : '';

	/*
	 * Is the short description rich markup rather than a sentence?
	 *
	 * On the live site the short description is a "Why Choose Us!" promo <div> of
	 * icons and one-word benefits. The React build assumed a plain sentence and
	 * flattened it, so the product page printed "Why Choose Us! Genuine medicines
	 * 100% secure payment Fast delivery" as the product's intro paragraph. When the
	 * short description carries block-level markup we keep it as HTML and render it
	 * in its own highlights block instead of squashing it into a paragraph.
	 */
	$short_is_rich = (bool) preg_match( '/<(table|div|ul|ol|h[1-6])\b/i', $short );

	if ( '' === $overview && ! $short_is_rich ) {
		$overview = powpills_text( $short );
	}

	// Last resort: the opening paragraph of the long description.
	if ( '' === $overview && preg_match( '/<p[\s\S]*?<\/p>/i', $long, $powpills_first_p ) ) {
		$overview = powpills_text( $powpills_first_p[0] );
	}

	$active = $pick( 'active ingredient', 'active-ingredient' );
	if ( '' === $active ) {
		$active = $pick( 'chemical name', 'chemical-name' );
	}

	/*
	 * SKU: prefer the real WooCommerce field, but fall back to the spec table.
	 * On the live site get_sku() is empty for several products while the table
	 * carries a value, which is why WooCommerce was printing "SKU: N/A".
	 */
	$sku = (string) $product->get_sku();
	if ( '' === $sku ) {
		$sku = $spec['sku'] ?? '';
	}

	return array(
		// Raw HTML, kept so templates can render the author's own markup
		// (promo boxes, spec tables) rather than a flattened string.
		'short_html'        => $short,
		'short_is_rich'     => $short_is_rich,
		'description_html'  => $long,
		'overview'          => $overview,
		'has_description'   => powpills_has_content( $long ),
		'active_ingredient' => '' !== $active ? $active : $dash,
		'manufacturer'      => ( $m = $pick( 'manufacturer', 'manufacturer' ) ) !== '' ? $m : $dash,
		'strength'          => ( $s = $pick( 'strength', 'strength' ) ) !== '' ? $s : $dash,
		'packaging'         => ( $p = $pick( 'packaging', 'pack-size' ) ) !== '' ? $p : $dash,
		'form'              => ( $f = $pick( 'form', 'form' ) ) !== '' ? $f : $dash,
		'treatment'         => ( $t = $pick( 'treatment', 'treatment' ) ) !== '' ? $t : $dash,
		'delivery_time'     => ( $dt = $pick( 'delivery time', 'delivery-time' ) ) !== '' ? $dt : $dash,
		'onset'             => ( $o = $pick( 'onset', 'onset' ) ) !== '' ? $o : '',
		'duration'          => ( $du = $pick( 'duration', 'duration' ) ) !== '' ? $du : '',
		'sku'               => '' !== $sku ? $sku : $dash,
		'sections'          => $sections,
		'how_it_works'      => powpills_bullets( $sections, 'how does', 'how it works', 'how is' ),
		'dosage'            => powpills_bullets( $sections, 'dosage', 'how to use' ),
		'side_effects'      => powpills_bullets( $sections, 'side effect' ),
		'precautions'       => powpills_bullets( $sections, 'precaution', 'caution', 'warning', 'interact' ),
		'faqs'              => powpills_faqs( $long ),
	);
}

/**
 * Promotional badge for a product card.
 *
 * Mirrors badgeFor() in woo.server.ts — derived from real WooCommerce data
 * (featured flag, sales count, rating, publish date) rather than hard-coded.
 *
 * @param WC_Product $product Product.
 * @return string Badge label, or '' for none.
 */
function powpills_product_badge( WC_Product $product ): string {
	if ( $product->is_featured() ) {
		return __( 'Best Seller', 'powpills' );
	}

	if ( (int) $product->get_total_sales() > 20 ) {
		return __( 'Popular', 'powpills' );
	}

	if ( (float) $product->get_average_rating() >= 4.7 ) {
		return __( 'Top Rated', 'powpills' );
	}

	$created = $product->get_date_created();
	if ( $created && ( time() - $created->getTimestamp() ) < 60 * DAY_IN_SECONDS ) {
		return __( 'New Arrival', 'powpills' );
	}

	return '';
}

/**
 * CSS modifier for a badge label.
 *
 * @param string $badge Badge label.
 * @return string
 */
function powpills_badge_class( string $badge ): string {
	$map = array(
		'Best Seller' => 'pp-badge--dark',
		'New Arrival' => 'pp-badge--dark',
		'Popular'     => 'pp-badge--brand',
		'Top Rated'   => 'pp-badge--sale',
	);
	return $map[ $badge ] ?? 'pp-badge--brand';
}

/**
 * Singular unit word for per-unit pricing, inferred from variation names.
 *
 * Mirrors unitLabelFor() in woo.server.ts.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function powpills_unit_label( WC_Product $product ): string {
	$haystack = strtolower( $product->get_name() );

	/*
	 * Attribute values (e.g. a "Pack Size" attribute with "40 Tablet/s" options).
	 *
	 * get_options() is not uniform: for a *custom* product attribute it returns the
	 * option strings, but for a *global* (taxonomy) attribute — which is what
	 * pa_pack-size is on the live site — it returns term IDs. Imploding those gave
	 * a haystack of numbers, so no unit word was ever matched and every product
	 * silently fell through to "tablet". Resolve taxonomy attributes to their term
	 * names instead.
	 */
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute instanceof WC_Product_Attribute ) {
			continue;
		}

		$names = array();

		if ( $attribute->is_taxonomy() ) {
			$terms = $attribute->get_terms();
			if ( is_array( $terms ) ) {
				foreach ( $terms as $term ) {
					if ( is_object( $term ) && isset( $term->name ) ) {
						$names[] = (string) $term->name;
					}
				}
			}
			// get_terms() returns null when the taxonomy is not registered yet.
			if ( ! $names ) {
				$names = array( (string) $attribute->get_name() );
			}
		} else {
			foreach ( $attribute->get_options() as $option ) {
				if ( is_scalar( $option ) ) {
					$names[] = (string) $option;
				}
			}
		}

		$haystack .= ' ' . strtolower( implode( ' ', $names ) );
	}

	// Variation names for variable products.
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $child_id ) {
			$child = wc_get_product( $child_id );
			if ( $child ) {
				$haystack .= ' ' . strtolower( $child->get_name() );
			}
		}
	}

	foreach ( array( 'sachet', 'capsule', 'bottle', 'tube', 'vial', 'jelly' ) as $unit ) {
		if ( false !== strpos( $haystack, $unit ) ) {
			return 'jelly' === $unit ? 'sachet' : $unit;
		}
	}

	return 'tablet';
}


/**
 * Depth of a product category, 0 for a top-level term.
 *
 * Walks the parent chain rather than calling get_ancestors() so it works even
 * when the term cache is cold, and is capped so a corrupt parent loop in the
 * database cannot hang the page.
 *
 * @param WP_Term $term Term.
 * @return int
 */
function powpills_term_depth( WP_Term $term ): int {
	$depth  = 0;
	$parent = (int) $term->parent;

	while ( $parent > 0 && $depth < 10 ) {
		++$depth;
		$next = get_term( $parent, $term->taxonomy );
		if ( ! $next instanceof WP_Term ) {
			break;
		}
		$parent = (int) $next->parent;
	}

	return $depth;
}

/**
 * Product categories ordered shallowest first.
 *
 * get_the_terms() returns terms in alphabetical order, which on the live site
 * put the CHILD category first: a product in "Erectile Dysfunction > Avanafil"
 * came back as [Avanafil, Erectile Dysfunction], so taking element 0 as the
 * "primary" category produced a breadcrumb of Home / Shop / Avanafil and hid the
 * real section. Sorting by depth makes element 0 the broadest category and the
 * last element the most specific one.
 *
 * @param int $product_id Product ID.
 * @return WP_Term[]
 */
function powpills_product_terms( int $product_id ): array {
	$terms = get_the_terms( $product_id, 'product_cat' );

	if ( ! is_array( $terms ) ) {
		return array();
	}

	$terms = array_values(
		array_filter(
			$terms,
			static fn( $term ): bool => $term instanceof WP_Term
		)
	);

	$depths = array();
	foreach ( $terms as $index => $term ) {
		$depths[ $index ] = powpills_term_depth( $term );
	}

	// Stable sort: compare depth, then fall back to the original position so
	// same-level siblings keep their alphabetical order.
	uksort(
		$depths,
		static function ( $a, $b ) use ( $depths ): int {
			return $depths[ $a ] === $depths[ $b ] ? $a <=> $b : $depths[ $a ] <=> $depths[ $b ];
		}
	);

	$sorted = array();
	foreach ( array_keys( $depths ) as $index ) {
		$sorted[] = $terms[ $index ];
	}

	return $sorted;
}

/**
 * Broadest product category — the section a product belongs to.
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function powpills_primary_term( int $product_id ): ?WP_Term {
	$terms = powpills_product_terms( $product_id );
	return $terms[0] ?? null;
}

/**
 * Most specific product category — usually the active-ingredient sub-category.
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function powpills_specific_term( int $product_id ): ?WP_Term {
	$terms = powpills_product_terms( $product_id );
	return $terms ? $terms[ count( $terms ) - 1 ] : null;
}

/**
 * Whether a description contains renderable body content.
 *
 * Used to decide if the fallback "Description" tab is worth showing: a
 * description made only of whitespace or empty tags should not create a tab.
 *
 * @param string $html HTML.
 * @return bool
 */
function powpills_has_content( string $html ): bool {
	if ( '' === trim( $html ) ) {
		return false;
	}
	// A table or image counts as content even though it has no text of its own.
	if ( preg_match( '/<(table|img|iframe|ul|ol)\b/i', $html ) ) {
		return true;
	}
	return '' !== powpills_text( $html );
}


/**
 * One-line description for a product card.
 *
 * The React card printed the short description. On the live site every product's
 * short description is the same "Why Choose Us!" promo block, so the whole grid
 * read "Why Choose Us! Genuine medicines 100% secure payment Fast delivery" on
 * every card — identical text 22 times over. When the short description is
 * boilerplate markup rather than a sentence, fall back to the opening paragraph
 * of the long description, and print nothing if there isn't one.
 *
 * @param WC_Product $product Product.
 * @return string Plain text, or '' when there is nothing worth showing.
 */
function powpills_card_excerpt( WC_Product $product ): string {
	$short = (string) $product->get_short_description();

	$is_rich = (bool) preg_match( '/<(table|div|ul|ol|h[1-6])\b/i', $short );

	if ( ! $is_rich ) {
		$text = powpills_text( $short );
		if ( '' !== $text ) {
			return $text;
		}
	}

	$long = (string) $product->get_description();

	if ( preg_match_all( '/<p[\s\S]*?<\/p>/i', $long, $paragraphs ) ) {
		foreach ( $paragraphs[0] as $paragraph ) {
			$text = powpills_text( $paragraph );
			// Skip the stub paragraphs wpautop leaves around tables and images.
			if ( strlen( $text ) > 24 ) {
				return $text;
			}
		}
	}

	return '';
}
