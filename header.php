<?php
/**
 * Site header — converted from src/components/site/Header.tsx and Logo.tsx.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_categories = powpills_product_categories();
$powpills_cart_count = powpills_cart_count();

/**
 * Utility-bar promises. Edit these to match your real shipping and support terms.
 */
$powpills_utility = array(
	array( 'icon' => 'truck', 'label' => __( 'Tracked worldwide delivery', 'powpills' ) ),
	array( 'icon' => 'shield-check', 'label' => __( 'Secure checkout', 'powpills' ) ),
	array( 'icon' => 'headphones', 'label' => __( '24/7 support', 'powpills' ) ),
);

$powpills_phone_display = get_theme_mod( 'powpills_phone', '' );
$powpills_phone_href    = preg_replace( '/[^0-9+]/', '', (string) $powpills_phone_display );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="theme-color" content="#1a5c3d" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'pp-site' ); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#pp-content">
	<?php esc_html_e( 'Skip to content', 'powpills' ); ?>
</a>

<header class="pp-header">

	<?php /* ---------------------------------------------------- utility bar */ ?>
	<div class="pp-utility">
		<div class="pp-container pp-utility__inner">
			<ul class="pp-utility__list">
				<?php foreach ( $powpills_utility as $powpills_item ) : ?>
					<li class="pp-utility__item">
						<?php powpills_the_icon( $powpills_item['icon'], '', 14 ); ?>
						<span><?php echo esc_html( $powpills_item['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( $powpills_phone_display ) : ?>
				<div class="pp-utility__actions">
					<a href="<?php echo esc_url( 'tel:' . $powpills_phone_href ); ?>" class="pp-utility__phone">
						<?php powpills_the_icon( 'phone', '', 14 ); ?>
						<span class="pp-hide-sm"><?php echo esc_html( $powpills_phone_display ); ?></span>
						<span class="pp-only-sm"><?php esc_html_e( 'Call us', 'powpills' ); ?></span>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php /* ------------------------------------------------------- main bar */ ?>
	<div class="pp-headerbar">
		<div class="pp-container pp-headerbar__inner">

			<button
				type="button"
				class="pp-iconbtn pp-iconbtn--menu"
				data-pp-drawer-open
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Open menu', 'powpills' ); ?>"
			>
				<?php powpills_the_icon( 'menu', '', 20 ); ?>
			</button>

			<?php /* Logo — uses the WordPress custom logo when one is set. */ ?>
			<?php if ( has_custom_logo() ) : ?>
				<div class="pp-logo"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<a class="pp-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="pp-logo__mark"><?php powpills_the_icon( 'plus', '', 20 ); ?></span>
					<span>
						<span class="pp-logo__name">
							<?php
							// Split the site title so the second half picks up the brand colour.
							$powpills_name  = get_bloginfo( 'name' );
							$powpills_split = preg_split( '/(?=[A-Z])/', $powpills_name, 2, PREG_SPLIT_NO_EMPTY );
							if ( is_array( $powpills_split ) && count( $powpills_split ) === 2 ) {
								echo esc_html( $powpills_split[0] ) . '<em>' . esc_html( $powpills_split[1] ) . '</em>';
							} else {
								echo esc_html( $powpills_name );
							}
							?>
						</span>
						<?php if ( get_bloginfo( 'description' ) ) : ?>
							<span class="pp-logo__tagline"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></span>
						<?php endif; ?>
					</span>
				</a>
			<?php endif; ?>

			<?php /* Desktop search — posts to WooCommerce product search. */ ?>
			<form role="search" method="get" class="pp-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="pp-search-field" class="sr-only"><?php esc_html_e( 'Search products', 'powpills' ); ?></label>
				<input
					type="search"
					id="pp-search-field"
					class="pp-search__input"
					name="s"
					value="<?php echo esc_attr( get_search_query() ); ?>"
					placeholder="<?php esc_attr_e( 'Search by name, ingredient or condition…', 'powpills' ); ?>"
				/>
				<?php if ( powpills_has_woocommerce() ) : ?>
					<input type="hidden" name="post_type" value="product" />
				<?php endif; ?>
				<button type="submit" class="pp-search__submit" aria-label="<?php esc_attr_e( 'Search', 'powpills' ); ?>">
					<?php powpills_the_icon( 'search', '', 16 ); ?>
				</button>
			</form>

			<?php /* Account + cart */ ?>
			<div class="pp-actions">
				<button
					type="button"
					class="pp-iconbtn pp-iconbtn--search"
					data-pp-search-toggle
					aria-expanded="false"
					aria-controls="pp-mobile-search"
					aria-label="<?php esc_attr_e( 'Toggle search', 'powpills' ); ?>"
				>
					<?php powpills_the_icon( 'search', '', 20 ); ?>
				</button>

				<a class="pp-actions__link" href="<?php echo esc_url( powpills_account_url() ); ?>">
					<?php powpills_the_icon( 'user', 'pp-actions__icon', 20 ); ?>
					<span class="pp-actions__label">
						<strong><?php esc_html_e( 'My Account', 'powpills' ); ?></strong>
						<span>
							<?php
							echo is_user_logged_in()
								? esc_html__( 'View account', 'powpills' )
								: esc_html__( 'Login / Register', 'powpills' );
							?>
						</span>
					</span>
				</a>

				<a class="pp-actions__link" href="<?php echo esc_url( powpills_cart_url() ); ?>">
					<span class="pp-cart">
						<?php powpills_the_icon( 'cart', 'pp-actions__icon', 20 ); ?>
						<span class="pp-cart__count"><?php echo esc_html( (string) $powpills_cart_count ); ?></span>
					</span>
					<span class="pp-actions__label">
						<strong><?php esc_html_e( 'My Cart', 'powpills' ); ?></strong>
						<span><?php esc_html_e( 'View cart', 'powpills' ); ?></span>
					</span>
				</a>
			</div>
		</div>

		<?php /* Mobile search panel */ ?>
		<form
			role="search"
			method="get"
			id="pp-mobile-search"
			class="pp-mobilesearch"
			action="<?php echo esc_url( home_url( '/' ) ); ?>"
			data-pp-search-panel
			hidden
		>
			<label for="pp-search-field-mobile" class="sr-only"><?php esc_html_e( 'Search products', 'powpills' ); ?></label>
			<input
				type="search"
				id="pp-search-field-mobile"
				name="s"
				value="<?php echo esc_attr( get_search_query() ); ?>"
				placeholder="<?php esc_attr_e( 'Search…', 'powpills' ); ?>"
			/>
			<?php if ( powpills_has_woocommerce() ) : ?>
				<input type="hidden" name="post_type" value="product" />
			<?php endif; ?>
			<button type="submit" class="pp-btn pp-btn--primary"><?php esc_html_e( 'Search', 'powpills' ); ?></button>
		</form>
	</div>

	<?php /* --------------------------------------------- desktop category nav */ ?>
	<div class="pp-catnav">
		<div class="pp-container pp-catnav__inner">

			<?php if ( $powpills_categories ) : ?>
				<details class="pp-dropdown">
					<summary class="pp-dropdown__trigger">
						<?php powpills_the_icon( 'grid', '', 16 ); ?>
						<?php esc_html_e( 'All Categories', 'powpills' ); ?>
						<?php powpills_the_icon( 'chevron-down', '', 14 ); ?>
					</summary>
					<div class="pp-dropdown__panel">
						<a href="<?php echo esc_url( powpills_shop_url() ); ?>"><strong><?php esc_html_e( 'Shop All Products', 'powpills' ); ?></strong></a>
						<?php foreach ( $powpills_categories as $powpills_term ) : ?>
							<a href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
								<?php echo esc_html( $powpills_term->name ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</details>
			<?php endif; ?>

			<nav class="pp-catnav__menu" aria-label="<?php esc_attr_e( 'Primary', 'powpills' ); ?>">
				<?php if ( has_nav_menu( 'primary' ) ) : ?>
					<?php powpills_nav_menu( 'primary' ); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'powpills' ); ?></a>
					<?php foreach ( array_slice( $powpills_categories, 0, 4 ) as $powpills_term ) : ?>
						<a href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
							<?php echo esc_html( $powpills_term->name ); ?>
						</a>
					<?php endforeach; ?>
					<a href="<?php echo esc_url( powpills_shop_url() ); ?>"><?php esc_html_e( 'Shop', 'powpills' ); ?></a>
				<?php endif; ?>
			</nav>

			<?php if ( $powpills_phone_display ) : ?>
				<a class="pp-catnav__help" href="<?php echo esc_url( 'tel:' . $powpills_phone_href ); ?>">
					<?php
					printf(
						/* translators: %s: support phone number. */
						esc_html__( 'Need help? Call %s', 'powpills' ),
						esc_html( $powpills_phone_display )
					);
					?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>

<?php /* ------------------------------------------------------ mobile drawer */ ?>
<div class="pp-drawer" data-pp-drawer data-open="false">
	<button
		type="button"
		class="pp-drawer__backdrop"
		data-pp-drawer-close
		aria-label="<?php esc_attr_e( 'Close menu', 'powpills' ); ?>"
	></button>

	<div class="pp-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site menu', 'powpills' ); ?>">
		<div class="pp-drawer__head">
			<span class="pp-drawer__title"><?php esc_html_e( 'Browse', 'powpills' ); ?></span>
			<button
				type="button"
				class="pp-iconbtn"
				data-pp-drawer-close
				aria-label="<?php esc_attr_e( 'Close menu', 'powpills' ); ?>"
			>
				<?php powpills_the_icon( 'x', '', 20 ); ?>
			</button>
		</div>

		<nav class="pp-drawer__nav" aria-label="<?php esc_attr_e( 'Mobile', 'powpills' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><strong><?php esc_html_e( 'Home', 'powpills' ); ?></strong></a>
			<a href="<?php echo esc_url( powpills_shop_url() ); ?>"><strong><?php esc_html_e( 'Shop All Products', 'powpills' ); ?></strong></a>

			<?php if ( $powpills_categories ) : ?>
				<p class="pp-drawer__grouptitle"><?php esc_html_e( 'Categories', 'powpills' ); ?></p>
				<?php foreach ( $powpills_categories as $powpills_term ) : ?>
					<a href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
						<?php echo esc_html( $powpills_term->name ); ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'info' ) ) : ?>
				<p class="pp-drawer__grouptitle"><?php esc_html_e( 'Information', 'powpills' ); ?></p>
				<?php powpills_nav_menu( 'info' ); ?>
			<?php endif; ?>
		</nav>
	</div>
</div>

<main id="pp-content" class="pp-main">
