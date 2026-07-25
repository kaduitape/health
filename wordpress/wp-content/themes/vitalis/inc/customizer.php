<?php
/**
 * Customizer options.
 *
 * Only settings an editor genuinely needs: brand identity, transparency
 * disclosures and the organisation data that feeds schema. Design decisions
 * stay in the design tokens, not in a settings panel.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @return void
 */
function vitalis_customize_register( $wp_customize ) {
	$fields = array(
		// Panel key => array( title, description, settings ).
		'vitalis_brand'    => array(
			'title'       => __( 'Vitalis — brand', 'vitalis' ),
			'description' => __( 'Identity used across the header, footer and Organization schema.', 'vitalis' ),
			'settings'    => array(
				'slogan'         => array( __( 'Slogan', 'vitalis' ), 'text', __( 'Evidence-based nutrition and healthy living', 'vitalis' ) ),
				'logo_url'       => array( __( 'Logo URL (512×512 PNG)', 'vitalis' ), 'url', '' ),
				'default_share_image' => array( __( 'Default social sharing image', 'vitalis' ), 'url', '' ),
				'founding_date'  => array( __( 'Founding date (YYYY-MM-DD)', 'vitalis' ), 'text', '2019-01-01' ),
				'currency'       => array( __( 'Price currency', 'vitalis' ), 'text', 'USD' ),
			),
		),
		'vitalis_company'  => array(
			'title'       => __( 'Vitalis — company details', 'vitalis' ),
			'description' => __( 'Real, verifiable business information is a direct trust signal for YMYL sites.', 'vitalis' ),
			'settings'    => array(
				'company_legal'   => array( __( 'Legal entity name', 'vitalis' ), 'text', '' ),
				'company_address' => array( __( 'Street address', 'vitalis' ), 'text', '' ),
				'company_city'    => array( __( 'City', 'vitalis' ), 'text', '' ),
				'company_region'  => array( __( 'State / region', 'vitalis' ), 'text', '' ),
				'company_postal'  => array( __( 'Postal code', 'vitalis' ), 'text', '' ),
				'company_country' => array( __( 'Country code', 'vitalis' ), 'text', 'US' ),
				'contact_email'   => array( __( 'Editorial contact email', 'vitalis' ), 'text', '' ),
				'contact_phone'   => array( __( 'Contact phone', 'vitalis' ), 'text', '' ),
			),
		),
		'vitalis_social'   => array(
			'title'       => __( 'Vitalis — social profiles', 'vitalis' ),
			'description' => __( 'Emitted as sameAs signals in Organization schema.', 'vitalis' ),
			'settings'    => array(
				'twitter_handle'   => array( __( 'X / Twitter handle', 'vitalis' ), 'text', '@vitalishealth' ),
				'social_twitter'   => array( __( 'X / Twitter URL', 'vitalis' ), 'url', '' ),
				'social_facebook'  => array( __( 'Facebook URL', 'vitalis' ), 'url', '' ),
				'social_instagram' => array( __( 'Instagram URL', 'vitalis' ), 'url', '' ),
				'social_linkedin'  => array( __( 'LinkedIn URL', 'vitalis' ), 'url', '' ),
				'social_youtube'   => array( __( 'YouTube URL', 'vitalis' ), 'url', '' ),
			),
		),
		'vitalis_trust'    => array(
			'title'       => __( 'Vitalis — disclosures', 'vitalis' ),
			'description' => __( 'Shown site-wide. Keep the wording plain and specific — vague disclosures fail FTC guidance.', 'vitalis' ),
			'settings'    => array(
				'affiliate_disclosure' => array(
					__( 'Affiliate disclosure (short form)', 'vitalis' ),
					'textarea',
					__( 'We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission. This never affects our assessment or scoring.', 'vitalis' ),
				),
				'medical_disclaimer'   => array(
					__( 'Medical disclaimer', 'vitalis' ),
					'textarea',
					__( 'This article is for informational purposes only and is not a substitute for professional medical advice, diagnosis or treatment. Always consult a qualified healthcare provider before changing your diet, starting a supplement or altering any treatment.', 'vitalis' ),
				),
				'affiliate_hosts'      => array(
					__( 'Affiliate domains (comma separated)', 'vitalis' ),
					'text',
					'amazon.com,amzn.to,iherb.com,thorne.com',
				),
				'newsletter_action'    => array( __( 'Newsletter form action URL', 'vitalis' ), 'url', '' ),
			),
		),
	);

	foreach ( $fields as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'       => $section['title'],
				'description' => $section['description'],
				'priority'    => 30,
			)
		);

		foreach ( $section['settings'] as $key => $config ) {
			list( $label, $type, $default ) = $config;

			$sanitize = 'url' === $type ? 'esc_url_raw' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' );

			$wp_customize->add_setting(
				'vitalis_' . $key,
				array(
					'default'           => $default,
					'sanitize_callback' => $sanitize,
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				'vitalis_' . $key,
				array(
					'label'   => $label,
					'section' => $section_id,
					'type'    => 'textarea' === $type ? 'textarea' : ( 'url' === $type ? 'url' : 'text' ),
				)
			);
		}
	}
}
add_action( 'customize_register', 'vitalis_customize_register' );
