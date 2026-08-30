<?php
/**
 * FAQ accordion — converted from Faq in HomeSections.tsx.
 *
 * Uses native <details>/<summary>, so it works with JavaScript disabled and needs
 * no accordion library. Also emits FAQPage structured data, matching the JSON-LD
 * the React build produced.
 *
 * Edit the questions below. Keep answers accurate — search engines surface this
 * markup directly, and inaccurate claims here are visible to customers.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_faqs = array(
	array(
		'q' => __( 'Is my order information kept private?', 'powpills' ),
		'a' => __( 'Yes. Every order ships in plain, discreet packaging with no product information on the outside, and your details are never shared with third parties.', 'powpills' ),
	),
	array(
		'q' => __( 'Are the products genuine?', 'powpills' ),
		'a' => __( 'All products are sourced from trusted manufacturers and stored in our licensed facility before dispatch.', 'powpills' ),
	),
	array(
		'q' => __( 'How long does delivery take?', 'powpills' ),
		'a' => __( 'Standard delivery takes 7-14 business days depending on your location. Every order comes with a tracking number.', 'powpills' ),
	),
	array(
		'q' => __( 'Can I return or exchange a product?', 'powpills' ),
		'a' => __( 'Yes, our hassle-free return policy covers unopened products. Contact support within 30 days of delivery.', 'powpills' ),
	),
	array(
		'q' => __( 'Do you ship internationally?', 'powpills' ),
		'a' => __( 'We deliver to more than 100 countries worldwide with trackable shipping.', 'powpills' ),
	),
	array(
		/*
		 * React printed a phone number here that contradicted the one in its own
		 * support banner, so this points at the contact details in the footer instead
		 * of hard-coding a third number that could also be wrong.
		 */
		'q' => __( 'How can I contact customer support?', 'powpills' ),
		'a' => __( 'Our team is available 24/7 by live chat, email and phone. The current details are listed in the footer of every page and on our contact page.', 'powpills' ),
	),
);

// Split into two balanced columns, as the React version did.
$powpills_half    = (int) ceil( count( $powpills_faqs ) / 2 );
$powpills_columns = array_chunk( $powpills_faqs, $powpills_half );

// FAQPage structured data.
$powpills_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		static fn( array $faq ): array => array(
			'@type'          => 'Question',
			'name'           => $faq['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['a'],
			),
		),
		$powpills_faqs
	),
);
?>
<section class="pp-container pp-section">

	<div class="pp-heading">
		<h2 class="pp-heading__title"><?php esc_html_e( 'Frequently Asked Questions', 'powpills' ); ?></h2>
	</div>

	<div class="pp-faqs">
		<?php foreach ( $powpills_columns as $powpills_column ) : ?>
			<div>
				<?php foreach ( $powpills_column as $powpills_faq ) : ?>
					<details class="pp-faq">
						<summary class="pp-faq__q"><?php echo esc_html( $powpills_faq['q'] ); ?></summary>
						<div class="pp-faq__a"><?php echo esc_html( $powpills_faq['a'] ); ?></div>
					</details>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<script type="application/ld+json">
	<?php echo wp_json_encode( $powpills_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
</script>
