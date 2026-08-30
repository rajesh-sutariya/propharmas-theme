<?php
/**
 * PowPills Storefront — theme functions.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'POWPILLS_VERSION' ) ) {
	define( 'POWPILLS_VERSION', '4.0.0' );
}

/* -------------------------------------------------------------------------
 * 1. Theme setup
 * ---------------------------------------------------------------------- */

/**
 * Register theme supports and navigation menus.
 */
function powpills_setup(): void {
	// __DIR__, not get_template_directory(): during a Customizer theme preview a
	// different theme is still active, so get_template_directory() points elsewhere.
	load_theme_textdomain( 'powpills', __DIR__ . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-logo', array(
		'height'      => 40,
		'width'       => 160,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// WooCommerce renders products, cart, checkout and account pages server-side.
	add_theme_support( 'woocommerce', array(
		'product_grid' => array(
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 5,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary'   => __( 'Primary (category bar)', 'powpills' ),
		'info'      => __( 'Information (footer + drawer)', 'powpills' ),
		'customer'  => __( 'Customer service (footer)', 'powpills' ),
		'account'   => __( 'My account (footer)', 'powpills' ),
	) );
}
add_action( 'after_setup_theme', 'powpills_setup' );

/**
 * Content width used by embeds and wide blocks.
 */
function powpills_content_width(): void {
	$GLOBALS['content_width'] = 1280;
}
add_action( 'after_setup_theme', 'powpills_content_width', 0 );

/* -------------------------------------------------------------------------
 * 2. Assets
 * ---------------------------------------------------------------------- */

/**
 * Enqueue fonts, stylesheet and the small progressive-enhancement script.
 */
function powpills_assets(): void {
	// Manrope + Sora, matching the React build's font stack.
	wp_enqueue_style(
		'powpills-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'powpills-style',
		get_stylesheet_uri(),
		array( 'powpills-fonts' ),
		POWPILLS_VERSION
	);

	wp_enqueue_script(
		'powpills-nav',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		POWPILLS_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'powpills_assets' );

/**
 * Is the whole page rendered by this theme's own templates?
 *
 * True for the front page, the blog index, the shop, product category archives
 * and single products. On those pages nothing comes from the page editor, so
 * stylesheets belonging to a page builder or the previous theme have nothing to
 * style and can only interfere.
 */
function powpills_is_theme_controlled_page(): bool {
	if ( is_front_page() || is_home() ) {
		return true;
	}

	if ( ! powpills_has_woocommerce() ) {
		return false;
	}

	return is_shop() || is_product_taxonomy() || is_product();
}

/**
 * Drop stylesheets and scripts left behind by the previous theme.
 *
 * The site still has templatemela-core and templatemela-plugin-healthmart active.
 * Those are companion plugins for the old HealthMart theme: they enqueue that
 * theme's grid, header and product-block CSS on every request. With this theme
 * active, their rules landed on top of ours — old fonts, old container widths,
 * old button colours — which is why the pages looked like two designs at once.
 *
 * Page-builder CSS (Elementor, Slider Revolution) is only dropped on pages this
 * theme renders end to end. Any page you actually built in Elementor keeps its
 * styles, because powpills_is_theme_controlled_page() returns false there.
 *
 * Both lists are filterable, so you can add or remove a plugin without editing
 * the theme:
 *
 *     add_filter( 'powpills_legacy_asset_needles', fn( $n ) => $n );
 *     add_filter( 'powpills_builder_asset_needles', '__return_empty_array' );
 */
function powpills_dequeue_legacy_assets(): void {
	if ( is_admin() ) {
		return;
	}

	/**
	 * Fragments matched against asset URLs on every front-end page.
	 *
	 * @param string[] $needles Case-insensitive URL fragments.
	 */
	$needles = apply_filters(
		'powpills_legacy_asset_needles',
		array(
			'templatemela',
			'plugins/healthmart',
			'healthmart-core',
		)
	);

	if ( powpills_is_theme_controlled_page() ) {
		/**
		 * Fragments matched only on pages this theme renders in full.
		 *
		 * @param string[] $needles Case-insensitive URL fragments.
		 */
		$builder = apply_filters(
			'powpills_builder_asset_needles',
			array(
				'/elementor/assets/css/frontend',
				'/elementor/assets/css/custom-frontend',
				'/elementor/assets/lib/eicons',
				'revslider/public/assets/css',
				'/rs6.css',
				'revslider/public/assets/js',
			)
		);

		$needles = array_merge( $needles, $builder );
	}

	$needles = array_values( array_filter( array_map( 'strval', (array) $needles ) ) );

	if ( ! $needles ) {
		return;
	}

	foreach ( array( wp_styles(), wp_scripts() ) as $registry ) {
		if ( ! $registry instanceof WP_Dependencies ) {
			continue;
		}

		foreach ( $registry->registered as $handle => $dependency ) {
			$src = isset( $dependency->src ) ? (string) $dependency->src : '';

			if ( '' === $src ) {
				continue;
			}

			foreach ( $needles as $needle ) {
				if ( false !== stripos( $src, $needle ) ) {
					/*
					 * Dequeue only — never deregister. Deregistering removes the handle
					 * from the dependency graph, and anything that declared it as a
					 * dependency would then be silently dropped too.
					 */
					$registry->dequeue( $handle );
					break;
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'powpills_dequeue_legacy_assets', 100 );

/**
 * Preconnect to the Google Fonts hosts.
 *
 * @param array  $urls          Resource URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function powpills_resource_hints( array $urls, string $relation_type ): array {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'powpills_resource_hints', 10, 2 );

/* -------------------------------------------------------------------------
 * 3. Inline SVG icons (replaces lucide-react)
 * ---------------------------------------------------------------------- */

/**
 * Return an inline SVG icon.
 *
 * Paths mirror the Lucide icon set used by the React build. Inlining avoids an
 * icon-font request and keeps icons styleable via currentColor.
 *
 * @param string $name  Icon name.
 * @param string $class Optional CSS class.
 * @param int    $size  Pixel size.
 * @return string Escaped SVG markup, or empty string if unknown.
 */
function powpills_icon( string $name, string $class = '', int $size = 16 ): string {
	$paths = array(
		'truck'         => '<path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
		'package-check' => '<path d="m16 16 2 2 4-4"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/>',
		'headphones'    => '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>',
		'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'search'        => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'user'          => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'cart'          => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
		'menu'          => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
		'x'             => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
		'grid'          => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'message'       => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
		'plus'          => '<path d="M5 12h14"/><path d="M12 5v14"/>',
		'star'          => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
		'shield-check'  => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'badge-check'   => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
		'tag'           => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>',
		'globe'         => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
		'credit-card'   => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
		'rotate-ccw'    => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
		'mail'          => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'map-pin'       => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'lock'          => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'users'         => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'thumbs-up'     => '<path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/>',
		'heart-pulse'   => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 13H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/>',
		'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'timer'         => '<line x1="10" x2="14" y1="2" y2="2"/><line x1="12" x2="15" y1="14" y2="11"/><circle cx="12" cy="14" r="8"/>',
		'arrow-right'   => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'package'       => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
		'pill'          => '<path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/>',
		'scissors'      => '<circle cx="6" cy="6" r="3"/><path d="M8.12 8.12 12 12"/><path d="M20 4 8.12 15.88"/><circle cx="6" cy="18" r="3"/><path d="M14.8 14.8 20 20"/>',
		'smile'         => '<circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" x2="9.01" y1="9" y2="9"/><line x1="15" x2="15.01" y1="9" y2="9"/>',
		'sparkles'      => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>',
		'mars'          => '<path d="M16 3h5v5"/><path d="m21 3-6.75 6.75"/><circle cx="10" cy="14" r="6"/>',
		'venus'         => '<path d="M12 15v7"/><path d="M9 19h6"/><circle cx="12" cy="9" r="6"/>',
		'facebook'      => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'twitter'       => '<path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/>',
		'instagram'     => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
		'youtube'       => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',

		/*
		 * Added for the React-parity templates. Every one of these appears in
		 * src/routes or src/components, so the icon beside a label is the same glyph
		 * the React build used rather than an approximation.
		 */
		'minus'         => '<path d="M5 12h14"/>',
		'factory'       => '<path d="M12 16h.01"/><path d="M16 16h.01"/><path d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9.4a1 1 0 0 0-1.5-.9L14 12V5.6a1 1 0 0 0-1.5-.9l-9 5.4A2 2 0 0 0 3 12z"/><path d="M8 16h.01"/>',
		'circle-check'  => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
		'circle-x'      => '<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>',
		'folder-tree'   => '<path d="M20 10a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1h-2.5a1 1 0 0 1-.8-.4l-.9-1.2A1 1 0 0 0 15 3h-2a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z"/><path d="M20 21a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-2.9a1 1 0 0 1-.88-.55l-.42-.85a1 1 0 0 0-.9-.55H13a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z"/><path d="M3 5a2 2 0 0 0 2 2h3"/><path d="M3 3v13a2 2 0 0 0 2 2h3"/>',
		'droplets'      => '<path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/>',
		'file-text'     => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
		'trash'         => '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>',
		'check-circle'  => '<path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/>',
		'banknote'      => '<rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01"/><path d="M18 12h.01"/>',
		'book-open'     => '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>',
		'calendar-days' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/>',
		'arrow-left'    => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
		'badge-percent' => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m15 9-6 6"/><path d="M9 9h.01"/><path d="M15 15h.01"/>',
		'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%2$s" aria-hidden="true" focusable="false">%3$s</svg>',
		$size,
		esc_attr( $class ),
		$paths[ $name ]
	);
}

/**
 * Echo an inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param string $class Optional CSS class.
 * @param int    $size  Pixel size.
 */
function powpills_the_icon( string $name, string $class = '', int $size = 16 ): void {
	// Markup is built from a fixed internal allow-list, so it is safe to print.
	echo powpills_icon( $name, $class, $size ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Render five stars.
 *
 * @param float $rating Rating out of 5.
 */
function powpills_the_stars( float $rating = 5.0 ): void {
	echo '<div class="pp-stars" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'powpills' ), (string) $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		powpills_the_icon( 'star', '', 14 );
	}
	echo '</div>';
}

/**
 * Product data extraction — parses spec tables, description sections and FAQs
 * out of your existing WooCommerce product content.
 */
require_once __DIR__ . '/inc/product-data.php';

/**
 * Store helpers: rating breakdown, pack-size options, free-shipping threshold.
 */
require_once __DIR__ . '/inc/shop-helpers.php';

/* -------------------------------------------------------------------------
 * 4. WooCommerce helpers
 * ---------------------------------------------------------------------- */

/**
 * Unhook the WooCommerce output that this theme's overrides render themselves.
 *
 * Without this you get each block twice: the default tabs plus our tab set, and
 * two catalog-ordering dropdowns on every archive.
 */
function powpills_unhook_woocommerce_defaults(): void {
	// Our single-product.php renders its own tab set from the parsed description.
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );

	/*
	 * Loop defaults. content-product.php no longer fires the shop-loop-item hooks at
	 * all (see the note in that file), but these are still removed so any other code
	 * path that renders a WooCommerce loop — a widget, a block, a shortcode from a
	 * plugin — produces the same card as the rest of the site.
	 */
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

	// single-product.php renders related products itself, in the React 5-across grid.
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

	// archive-product.php calls woocommerce_catalog_ordering() inside the chips row.
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );

	// The archive template prints its own breadcrumb trail.
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
}
add_action( 'init', 'powpills_unhook_woocommerce_defaults' );

/**
 * Clear the hooks third-party plugins use to inject buttons into product pages.
 *
 * This is the fix for the "Compare" button that appears on the single product page
 * and the compare / wishlist / quick-view icons in the product grid. None of them
 * exist in the React design, so on a page that is meant to be an exact copy they
 * are wrong by definition — and they arrive with their own fonts, colours and
 * spacing, which is what made the page look like two designs stitched together.
 *
 * WPC Smart Compare, WPC Smart Wishlist and WPC Smart Quick View all attach to the
 * add-to-cart hooks rather than to the templates, so overriding templates alone
 * does not remove them. Clearing the hooks does.
 *
 * Runs on `wp` so every plugin has finished registering. Scoped to the front end,
 * so the admin product screens are untouched.
 *
 * To let a plugin back in:
 *
 *     add_filter( 'powpills_cleared_product_hooks', '__return_empty_array' );
 */
function powpills_clear_injected_product_hooks(): void {
	if ( is_admin() ) {
		return;
	}

	/**
	 * Hooks emptied on the front end.
	 *
	 * Only hooks whose entire purpose is decoration are listed. Notice output,
	 * variation JS and view tracking live on different hooks and are left alone.
	 *
	 * @param string[] $hooks Hook names.
	 */
	$hooks = apply_filters(
		'powpills_cleared_product_hooks',
		array(
			// Where compare / wishlist / "quick view" buttons attach on a product page.
			'woocommerce_before_add_to_cart_button',
			'woocommerce_after_add_to_cart_button',
			'woocommerce_after_add_to_cart_form',
			'woocommerce_before_add_to_cart_form',
			'woocommerce_product_meta_start',
			'woocommerce_product_meta_end',
			'woocommerce_share',
			// And in the product grid.
			'woocommerce_before_shop_loop_item',
			'woocommerce_after_shop_loop_item',
			'woocommerce_before_shop_loop_item_title',
			'woocommerce_after_shop_loop_item_title',
			'woocommerce_shop_loop_item_title',
		)
	);

	foreach ( (array) $hooks as $hook ) {
		if ( is_string( $hook ) && '' !== $hook ) {
			remove_all_actions( $hook );
		}
	}
}
add_action( 'wp', 'powpills_clear_injected_product_hooks', 99 );

/**
 * Hide leftover plugin markup that renders outside any hook.
 *
 * A few plugins print their buttons from a shortcode inside the product
 * description, or bolt a floating bar onto the page. Those cannot be unhooked, so
 * the stylesheet hides the known offenders; this filter keeps the selector list in
 * one place next to the hook list above.
 *
 * @return string[]
 */
function powpills_hidden_plugin_selectors(): array {
	return apply_filters(
		'powpills_hidden_plugin_selectors',
		array(
			'.woosc-btn',
			'.woosw-btn',
			'.woosq-btn',
			'.woosc-bar',
			'.wpcpq-button',
			'.woocommerce-product-compare',
			'.compare-button',
			'a.compare',
			'.yith-wcwl-add-to-wishlist',
			'.tm-quickview',
			'.templatemela-quickview',
		)
	);
}

/**
 * Print the hiding rules for those selectors.
 *
 * Kept inline rather than in style.css so the list stays filterable in PHP.
 */
function powpills_plugin_hiding_css(): void {
	if ( ! powpills_has_woocommerce() ) {
		return;
	}

	$selectors = array_filter( array_map( 'strval', powpills_hidden_plugin_selectors() ) );

	if ( ! $selectors ) {
		return;
	}

	wp_add_inline_style(
		'powpills-style',
		implode( ",\n", $selectors ) . " {\n\tdisplay: none !important;\n}\n"
	);
}
add_action( 'wp_enqueue_scripts', 'powpills_plugin_hiding_css', 20 );

/**
 * Five products across on the widest breakpoint, matching the React grid.
 */
function powpills_related_products_args( array $args ): array {
	$args['posts_per_page'] = 5;
	$args['columns']        = 5;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'powpills_related_products_args', 20 );

/**
 * Whether WooCommerce is active.
 */
function powpills_has_woocommerce(): bool {
	return class_exists( 'WooCommerce' );
}

/**
 * Product columns in the shop loop.
 */
function powpills_loop_columns(): int {
	return 4;
}
add_filter( 'loop_shop_columns', 'powpills_loop_columns', 20 );

/**
 * Products per page.
 */
function powpills_products_per_page(): int {
	return 24;
}
add_filter( 'loop_shop_per_page', 'powpills_products_per_page', 20 );

/**
 * Cart item count, safe to call when WooCommerce is inactive.
 */
function powpills_cart_count(): int {
	if ( ! powpills_has_woocommerce() || null === WC()->cart ) {
		return 0;
	}
	return (int) WC()->cart->get_cart_contents_count();
}

/**
 * Cart URL, falling back to home when WooCommerce is inactive.
 */
function powpills_cart_url(): string {
	return powpills_has_woocommerce() ? wc_get_cart_url() : home_url( '/' );
}

/**
 * My Account URL, falling back to the WordPress login screen.
 */
function powpills_account_url(): string {
	return powpills_has_woocommerce() ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
}

/**
 * Shop URL, falling back to the posts page.
 */
function powpills_shop_url(): string {
	if ( powpills_has_woocommerce() ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' );
}

/**
 * Top-level product categories, used by the nav, tiles and footer.
 *
 * @param int $limit Maximum terms to return.
 * @return WP_Term[]
 */
function powpills_product_categories( int $limit = 12 ): array {
	if ( ! powpills_has_woocommerce() ) {
		return array();
	}

	$args = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'number'     => $limit,
		'orderby'    => 'count',
		'order'      => 'DESC',
	);

	$terms = get_terms( $args );

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	// Drop the default catch-all bucket.
	$terms = array_values( array_filter(
		$terms,
		static fn( WP_Term $term ): bool => 'uncategorized' !== $term->slug
	) );

	/*
	 * If there are only one or two top-level categories with products — as on the live
	 * site, where everything sat under "Erectile Dysfunction" and "Anti Worm" — the nav
	 * and the category tiles look almost empty. Fall back to including sub-categories
	 * (Sildenafil, Tadalafil and so on) so there is something to browse.
	 */
	if ( count( $terms ) < 3 ) {
		unset( $args['parent'] );
		$all = get_terms( $args );

		if ( ! is_wp_error( $all ) ) {
			$terms = array_values( array_filter(
				$all,
				static fn( WP_Term $term ): bool => 'uncategorized' !== $term->slug
			) );
		}
	}

	return $terms;
}

/**
 * Category thumbnail URL with a sensible fallback.
 *
 * @param WP_Term $term Product category.
 * @return string
 */
function powpills_category_image( WP_Term $term ): string {
	$thumbnail_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );

	if ( $thumbnail_id ) {
		$src = wp_get_attachment_image_url( $thumbnail_id, 'large' );

		/*
		 * Deliberately NOT falling back to wc_placeholder_img_src().
		 *
		 * The live site had no category thumbnails set, so every tile rendered the grey
		 * WooCommerce placeholder — worse looking than no image at all. Returning an
		 * empty string lets the tile show a clean tinted panel with just the icon.
		 */
		if ( $src && false === stripos( (string) $src, 'woocommerce-placeholder' ) ) {
			return (string) $src;
		}
	}

	return '';
}

/**
 * Move the sidebar out of the way — this theme is single-column by design.
 */
function powpills_remove_sidebar(): void {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'init', 'powpills_remove_sidebar' );

/**
 * Wrap WooCommerce content in the theme container.
 */
function powpills_wrapper_start(): void {
	echo '<div class="pp-shop">';
}
add_action( 'woocommerce_before_main_content', 'powpills_wrapper_start', 5 );

/**
 * Close the WooCommerce wrapper.
 */
function powpills_wrapper_end(): void {
	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'powpills_wrapper_end', 50 );

/* -------------------------------------------------------------------------
 * 5. Small content helpers
 * ---------------------------------------------------------------------- */

/**
 * Estimated reading time in minutes for the current post.
 */
function powpills_read_minutes(): int {
	$words = str_word_count( wp_strip_all_tags( (string) get_the_content() ) );
	return max( 2, (int) round( $words / 220 ) );
}

/**
 * Render a breadcrumb trail.
 *
 * @param array<int, array{label:string, url?:string}> $items Trail items.
 */
function powpills_breadcrumbs( array $items ): void {
	echo '<nav class="pp-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'powpills' ) . '">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		if ( $i > 0 ) {
			echo '<span class="pp-crumbs__sep" aria-hidden="true">/</span>';
		}
		if ( $i === $last || empty( $item['url'] ) ) {
			echo '<span>' . esc_html( $item['label'] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		}
	}
	echo '</nav>';
}

/**
 * Fall back to a plain list of pages when a menu has not been assigned.
 *
 * @param string $location Menu location.
 */
function powpills_nav_menu( string $location ): void {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}
	wp_nav_menu( array(
		'theme_location' => $location,
		'container'      => false,
		'items_wrap'     => '%3$s',
		'depth'          => 1,
		'fallback_cb'    => false,
	) );
}

/**
 * Add a body class so CSS can target the storefront pages.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function powpills_body_classes( array $classes ): array {
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'pp-no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'powpills_body_classes' );

/**
 * Point the sitemap and SEO plugins at a sensible excerpt length.
 *
 * @return int
 */
function powpills_excerpt_length(): int {
	return 28;
}
add_filter( 'excerpt_length', 'powpills_excerpt_length', 999 );

/**
 * Replace the excerpt ellipsis.
 *
 * @return string
 */
function powpills_excerpt_more(): string {
	return '…';
}
add_filter( 'excerpt_more', 'powpills_excerpt_more' );
