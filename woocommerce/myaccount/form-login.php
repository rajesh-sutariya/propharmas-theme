<?php
/**
 * My Account login / register — a port of src/routes/account.tsx.
 *
 * React showed a single narrow card: heading, one line of copy, email, password,
 * "Log In", and a padlock note. That card is reproduced here around WooCommerce's
 * real login form, so the button actually logs people in — in React it was a
 * `preventDefault()` stub with the note "Accounts activate when your store backend
 * is connected."
 *
 * The registration card only renders when registration is enabled in
 * WooCommerce → Settings → Accounts & Privacy.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_customer_login_form' );

$powpills_can_register = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
?>

<div class="pp-account<?php echo $powpills_can_register ? ' pp-account--wide' : ''; ?>">

	<h1 class="pp-account__title"><?php esc_html_e( 'My Account', 'powpills' ); ?></h1>
	<p class="pp-account__sub">
		<?php esc_html_e( 'Log in to track orders, save addresses and reorder in one click.', 'powpills' ); ?>
	</p>

	<div class="pp-account__grid">

		<form class="woocommerce-form woocommerce-form-login login pp-card pp-account__form" method="post">

			<?php do_action( 'woocommerce_login_form_start' ); ?>

			<label class="pp-field">
				<span class="pp-field__label"><?php esc_html_e( 'Email address', 'powpills' ); ?></span>
				<input
					type="text"
					class="woocommerce-Input woocommerce-Input--text input-text pp-field__input"
					name="username"
					id="username"
					autocomplete="username"
					value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>"
					required
				/>
			</label>

			<label class="pp-field">
				<span class="pp-field__label"><?php esc_html_e( 'Password', 'powpills' ); ?></span>
				<input
					class="woocommerce-Input woocommerce-Input--text input-text pp-field__input"
					type="password"
					name="password"
					id="password"
					autocomplete="current-password"
					required
				/>
			</label>

			<?php do_action( 'woocommerce_login_form' ); ?>

			<label class="pp-account__remember">
				<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
				<span><?php esc_html_e( 'Remember me', 'powpills' ); ?></span>
			</label>

			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>

			<button type="submit" class="pp-btn pp-btn--brand pp-btn--block woocommerce-button woocommerce-form-login__submit" name="login" value="<?php esc_attr_e( 'Log in', 'powpills' ); ?>">
				<?php esc_html_e( 'Log In', 'powpills' ); ?>
			</button>

			<p class="pp-account__lost">
				<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'powpills' ); ?></a>
			</p>

			<p class="pp-account__secure">
				<?php powpills_the_icon( 'lock', '', 12 ); ?>
				<?php esc_html_e( 'Your details are encrypted and never shared.', 'powpills' ); ?>
			</p>

			<?php do_action( 'woocommerce_login_form_end' ); ?>
		</form>

		<?php if ( $powpills_can_register ) : ?>
			<form method="post" class="woocommerce-form woocommerce-form-register register pp-card pp-account__form" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

				<h2 class="pp-account__formtitle"><?php esc_html_e( 'Create an account', 'powpills' ); ?></h2>

				<?php do_action( 'woocommerce_register_form_start' ); ?>

				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
					<label class="pp-field">
						<span class="pp-field__label"><?php esc_html_e( 'Username', 'powpills' ); ?></span>
						<input
							type="text"
							class="woocommerce-Input woocommerce-Input--text input-text pp-field__input"
							name="username"
							id="reg_username"
							autocomplete="username"
							value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>"
							required
						/>
					</label>
				<?php endif; ?>

				<label class="pp-field">
					<span class="pp-field__label"><?php esc_html_e( 'Email address', 'powpills' ); ?></span>
					<input
						type="email"
						class="woocommerce-Input woocommerce-Input--text input-text pp-field__input"
						name="email"
						id="reg_email"
						autocomplete="email"
						value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>"
						required
					/>
				</label>

				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
					<label class="pp-field">
						<span class="pp-field__label"><?php esc_html_e( 'Password', 'powpills' ); ?></span>
						<input
							type="password"
							class="woocommerce-Input woocommerce-Input--text input-text pp-field__input"
							name="password"
							id="reg_password"
							autocomplete="new-password"
							required
						/>
					</label>
				<?php else : ?>
					<p class="pp-account__hint"><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'powpills' ); ?></p>
				<?php endif; ?>

				<?php do_action( 'woocommerce_register_form' ); ?>

				<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>

				<button type="submit" class="pp-btn pp-btn--outline pp-btn--block woocommerce-Button woocommerce-button" name="register" value="<?php esc_attr_e( 'Register', 'powpills' ); ?>">
					<?php esc_html_e( 'Create Account', 'powpills' ); ?>
				</button>

				<?php do_action( 'woocommerce_register_form_end' ); ?>
			</form>
		<?php endif; ?>
	</div>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
