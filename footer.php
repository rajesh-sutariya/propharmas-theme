<?php
/**
 * Site footer — converted from src/components/site/Footer.tsx.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_categories = powpills_product_categories();

$powpills_email   = get_theme_mod( 'powpills_email', '' );
$powpills_phone   = get_theme_mod( 'powpills_phone', '' );
$powpills_address = get_theme_mod( 'powpills_address', '' );

/**
 * Payment badges. These are labels only — the real gateways are whatever you
 * enable in WooCommerce → Settings → Payments.
 */
$powpills_payments = array( 'VISA', 'Mastercard', 'AMEX', 'Discover', 'PayPal', 'Apple Pay', 'G Pay' );

$powpills_socials = array( 'facebook', 'twitter', 'instagram', 'youtube' );
?>
</main><!-- /.pp-main -->

<footer class="pp-footer-wrap">

	<?php /* -------------------------------------------------- newsletter band */ ?>
	<div class="pp-newsletter">
		<div class="pp-container pp-newsletter__inner">
			<div class="pp-newsletter__copy">
				<?php powpills_the_icon( 'mail', '', 32 ); ?>
				<div>
					<h2 class="pp-newsletter__title"><?php esc_html_e( 'Stay healthy. Stay informed.', 'powpills' ); ?></h2>
					<p class="pp-newsletter__text">
						<?php esc_html_e( 'Subscribe for offers, health tips and product updates.', 'powpills' ); ?>
					</p>
				</div>
			</div>

			<?php
			/*
			 * Newsletter capture.
			 *
			 * This posts nowhere by default. Wire it to your provider by either
			 * installing a plugin (Mailchimp for WooCommerce, Newsletter, MC4WP)
			 * and replacing this block with its shortcode, or by pointing the
			 * action attribute at your provider's hosted form endpoint.
			 */
			?>
			<form class="pp-newsletter__form" action="#" method="post">
				<label for="pp-newsletter-email" class="sr-only"><?php esc_html_e( 'Email address', 'powpills' ); ?></label>
				<input
					type="email"
					id="pp-newsletter-email"
					name="pp_email"
					required
					placeholder="<?php esc_attr_e( 'Enter your email address', 'powpills' ); ?>"
				/>
				<button type="submit"><?php esc_html_e( 'Subscribe', 'powpills' ); ?></button>
			</form>
		</div>
	</div>

	<?php /* ------------------------------------------------------ link columns */ ?>
	<div class="pp-footer">
		<div class="pp-container pp-footer__cols">

			<div>
				<?php if ( has_custom_logo() ) : ?>
					<div class="pp-footer__logobox"><?php the_custom_logo(); ?></div>
				<?php else : ?>
					<div class="pp-footer__logobox">
						<a class="pp-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<span class="pp-logo__mark"><?php powpills_the_icon( 'plus', '', 20 ); ?></span>
							<span class="pp-logo__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
						</a>
					</div>
				<?php endif; ?>

				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p class="pp-footer__about"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
				<?php endif; ?>

				<div class="pp-footer__social" aria-hidden="true">
					<?php foreach ( $powpills_socials as $powpills_social ) : ?>
						<span><?php powpills_the_icon( $powpills_social, '', 16 ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( has_nav_menu( 'customer' ) ) : ?>
				<div>
					<h3 class="pp-footer__coltitle"><?php esc_html_e( 'Customer Service', 'powpills' ); ?></h3>
					<ul class="pp-footer__list"><?php powpills_nav_menu( 'customer' ); ?></ul>
				</div>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'account' ) ) : ?>
				<div>
					<h3 class="pp-footer__coltitle"><?php esc_html_e( 'My Account', 'powpills' ); ?></h3>
					<ul class="pp-footer__list"><?php powpills_nav_menu( 'account' ); ?></ul>
				</div>
			<?php else : ?>
				<div>
					<h3 class="pp-footer__coltitle"><?php esc_html_e( 'My Account', 'powpills' ); ?></h3>
					<ul class="pp-footer__list">
						<li><a href="<?php echo esc_url( powpills_account_url() ); ?>"><?php esc_html_e( 'Log in / Register', 'powpills' ); ?></a></li>
						<li><a href="<?php echo esc_url( powpills_cart_url() ); ?>"><?php esc_html_e( 'My Cart', 'powpills' ); ?></a></li>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( $powpills_categories ) : ?>
				<div>
					<h3 class="pp-footer__coltitle"><?php esc_html_e( 'Categories', 'powpills' ); ?></h3>
					<ul class="pp-footer__list">
						<?php foreach ( $powpills_categories as $powpills_term ) : ?>
							<li>
								<a href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
									<?php echo esc_html( $powpills_term->name ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'info' ) ) : ?>
				<div>
					<h3 class="pp-footer__coltitle"><?php esc_html_e( 'Information', 'powpills' ); ?></h3>
					<ul class="pp-footer__list"><?php powpills_nav_menu( 'info' ); ?></ul>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $powpills_email || $powpills_phone || $powpills_address ) : ?>
			<div class="pp-container pp-footer__contact">
				<h3 class="pp-footer__coltitle"><?php esc_html_e( 'Contact Us', 'powpills' ); ?></h3>
				<ul class="pp-footer__contactlist">
					<?php if ( $powpills_email ) : ?>
						<li>
							<?php powpills_the_icon( 'mail', '', 16 ); ?>
							<a href="<?php echo esc_url( 'mailto:' . $powpills_email ); ?>"><?php echo esc_html( $powpills_email ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( $powpills_phone ) : ?>
						<li>
							<?php powpills_the_icon( 'phone', '', 16 ); ?>
							<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $powpills_phone ) ); ?>">
								<?php echo esc_html( $powpills_phone ); ?>
							</a>
						</li>
					<?php endif; ?>
					<li>
						<?php powpills_the_icon( 'headphones', '', 16 ); ?>
						<span><?php esc_html_e( '24/7 customer support', 'powpills' ); ?></span>
					</li>
					<?php if ( $powpills_address ) : ?>
						<li>
							<?php powpills_the_icon( 'map-pin', '', 16 ); ?>
							<span><?php echo esc_html( $powpills_address ); ?></span>
						</li>
					<?php endif; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>

	<?php /* ------------------------------------------------------- legal strip */ ?>
	<div class="pp-legal">
		<div class="pp-container pp-legal__bar">
			<div class="pp-legal__pay">
				<span style="border:0;background:none;font-size:0.75rem;padding-left:0;">
					<?php esc_html_e( 'We Accept', 'powpills' ); ?>
				</span>
				<?php foreach ( $powpills_payments as $powpills_pay ) : ?>
					<span><?php echo esc_html( $powpills_pay ); ?></span>
				<?php endforeach; ?>
			</div>
			<span class="pp-legal__secure">
				<?php powpills_the_icon( 'lock', '', 14 ); ?>
				<?php esc_html_e( '100% secure checkout', 'powpills' ); ?>
			</span>
		</div>

		<div class="pp-legal__fine">
			<p>
				<?php
				esc_html_e(
					'Information on this website is for general guidance only and does not replace advice from a qualified healthcare professional. Always consult a doctor or pharmacist before starting, stopping or combining any medication.',
					'powpills'
				);
				?>
			</p>
			<p>
				<?php
				printf(
					/* translators: 1: current year, 2: site name. */
					esc_html__( '© %1$s %2$s. All rights reserved.', 'powpills' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
