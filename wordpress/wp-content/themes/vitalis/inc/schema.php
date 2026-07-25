<?php
/**
 * Structured data — one connected JSON-LD graph per page.
 *
 * Rather than printing five disconnected blocks, every entity is emitted in a
 * single @graph with stable @id values so Google can resolve the relationships
 * (article → author → publisher → reviewer → citations). That is what makes
 * author and reviewer credentials count as an E-A-T signal instead of decorative
 * markup.
 *
 * Types covered: Organization, WebSite (+SearchAction), WebPage,
 * MedicalWebPage, Article/NewsArticle, Review, Product, Person, FAQPage,
 * BreadcrumbList, ImageObject, VideoObject, Speakable, ScholarlyArticle.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stable @id helper.
 *
 * @param string $suffix Fragment appended to the site URL.
 * @return string
 */
function vitalis_schema_id( $suffix ) {
	return home_url( '/' ) . '#' . ltrim( $suffix, '#' );
}

/**
 * The publisher entity, referenced by every other node.
 *
 * @return array
 */
function vitalis_schema_organization() {
	$logo = vitalis_option( 'logo_url', VITALIS_URI . 'assets/img/logo.png' );

	$org = array(
		'@type'       => array( 'Organization', 'NewsMediaOrganization' ),
		'@id'         => vitalis_schema_id( 'organization' ),
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'description' => get_bloginfo( 'description' ),
		'logo'        => array(
			'@type'  => 'ImageObject',
			'@id'    => vitalis_schema_id( 'logo' ),
			'url'    => $logo,
			'width'  => 512,
			'height' => 512,
			'caption'=> get_bloginfo( 'name' ),
		),
		'image'       => array( '@id' => vitalis_schema_id( 'logo' ) ),
		'foundingDate'=> vitalis_option( 'founding_date', '2019-01-01' ),
		'slogan'      => vitalis_option( 'slogan', __( 'Evidence-based nutrition and healthy living', 'vitalis' ) ),
		'publishingPrinciples' => home_url( '/editorial-policy/' ),
		'ethicsPolicy'         => home_url( '/editorial-policy/' ),
		'correctionsPolicy'    => home_url( '/corrections-policy/' ),
		'diversityPolicy'      => home_url( '/editorial-policy/' ),
		'actionableFeedbackPolicy' => home_url( '/contact/' ),
		'ownershipFundingInfo' => home_url( '/advertising-policy/' ),
		'masthead'             => home_url( '/experts/' ),
		'knowsAbout'  => array(
			'Nutrition science',
			'Dietary supplements',
			'Weight management',
			'Gut health',
			'Sleep health',
			'Longevity',
			'Mental health',
			'Fitness',
		),
	);

	$address = vitalis_option( 'company_address', '' );

	if ( $address ) {
		$org['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $address,
			'addressLocality' => vitalis_option( 'company_city', '' ),
			'addressRegion'   => vitalis_option( 'company_region', '' ),
			'postalCode'      => vitalis_option( 'company_postal', '' ),
			'addressCountry'  => vitalis_option( 'company_country', 'US' ),
		);
	}

	$email = vitalis_option( 'contact_email', '' );

	if ( $email ) {
		$org['contactPoint'] = array(
			array(
				'@type'             => 'ContactPoint',
				'contactType'       => 'editorial',
				'email'             => $email,
				'availableLanguage' => array( 'English' ),
				'areaServed'        => array( 'US', 'CA', 'GB', 'AU' ),
			),
		);
	}

	$profiles = array_filter(
		array(
			vitalis_option( 'social_twitter', '' ),
			vitalis_option( 'social_facebook', '' ),
			vitalis_option( 'social_instagram', '' ),
			vitalis_option( 'social_linkedin', '' ),
			vitalis_option( 'social_youtube', '' ),
		)
	);

	if ( $profiles ) {
		$org['sameAs'] = array_values( $profiles );
	}

	return $org;
}

/**
 * The WebSite node, including the sitelinks search box action.
 *
 * @return array
 */
function vitalis_schema_website() {
	return array(
		'@type'           => 'WebSite',
		'@id'             => vitalis_schema_id( 'website' ),
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'publisher'       => array( '@id' => vitalis_schema_id( 'organization' ) ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => array(
			array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		),
	);
}

/**
 * A Person node built from a contributor profile.
 *
 * @param array  $person Profile from vitalis_get_person().
 * @param string $role   'author' or 'reviewer' — used only for the @id.
 * @return array
 */
function vitalis_schema_person( $person, $role = 'author' ) {
	if ( empty( $person['id'] ) ) {
		return array();
	}

	$node = array(
		'@type'       => 'Person',
		'@id'         => vitalis_schema_id( $role . '-' . $person['id'] ),
		'name'        => $person['name'],
		'url'         => $person['url'],
		'image'       => array(
			'@type' => 'ImageObject',
			'url'   => $person['avatar'],
		),
		'worksFor'    => array( '@id' => vitalis_schema_id( 'organization' ) ),
	);

	if ( ! empty( $person['job_title'] ) ) {
		$node['jobTitle'] = $person['job_title'];
	}

	if ( ! empty( $person['bio'] ) ) {
		$node['description'] = wp_strip_all_tags( $person['bio'] );
	}

	if ( ! empty( $person['credentials'] ) ) {
		$node['honorificSuffix'] = $person['credentials'];
	}

	if ( ! empty( $person['specialties'] ) ) {
		$node['knowsAbout'] = array_values( $person['specialties'] );
	}

	// Degrees and certifications map to EducationalOccupationalCredential.
	$credentials = array();

	foreach ( $person['degrees'] as $degree ) {
		$credentials[] = array(
			'@type'                  => 'EducationalOccupationalCredential',
			'credentialCategory'     => 'degree',
			'name'                   => $degree,
		);
	}

	foreach ( $person['certifications'] as $certification ) {
		$credentials[] = array(
			'@type'              => 'EducationalOccupationalCredential',
			'credentialCategory' => 'certification',
			'name'               => $certification,
		);
	}

	if ( $credentials ) {
		$node['hasCredential'] = $credentials;
	}

	$same_as = array_filter( array( $person['linkedin'], $person['orcid'] ) );

	if ( $same_as ) {
		$node['sameAs'] = array_values( $same_as );
	}

	return $node;
}

/**
 * BreadcrumbList built from the shared trail.
 *
 * @return array
 */
function vitalis_schema_breadcrumbs() {
	$trail = vitalis_get_breadcrumbs();

	if ( count( $trail ) < 2 ) {
		return array();
	}

	$items = array();

	foreach ( $trail as $i => $crumb ) {
		$item = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $crumb['name'],
		);

		if ( ! empty( $crumb['url'] ) ) {
			$item['item'] = $crumb['url'];
		}

		$items[] = $item;
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => vitalis_canonical_url() . '#breadcrumb',
		'itemListElement' => $items,
	);
}

/**
 * FAQPage node from the post's FAQ pairs.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function vitalis_schema_faq( $post_id ) {
	$faq = vitalis_get_faq( $post_id );

	if ( ! $faq ) {
		return array();
	}

	$questions = array();

	foreach ( $faq as $pair ) {
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $pair['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $pair['a'],
			),
		);
	}

	return array(
		'@type'      => 'FAQPage',
		'@id'        => get_permalink( $post_id ) . '#faq',
		'mainEntity' => $questions,
	);
}

/**
 * Citations as ScholarlyArticle / WebPage references.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function vitalis_schema_citations( $post_id ) {
	$citations = vitalis_get_citations( $post_id );
	$nodes     = array();

	foreach ( $citations as $citation ) {
		if ( ! $citation['title'] ) {
			continue;
		}

		$node = array(
			'@type' => 'ScholarlyArticle',
			'name'  => $citation['title'],
		);

		if ( $citation['url'] ) {
			$node['url'] = $citation['url'];
		}

		if ( $citation['year'] ) {
			$node['datePublished'] = $citation['year'];
		}

		if ( $citation['source'] ) {
			$node['publisher'] = array(
				'@type' => 'Organization',
				'name'  => $citation['source'],
			);
		}

		$nodes[] = $node;
	}

	return $nodes;
}

/**
 * The main entity for a singular view.
 *
 * Health explainers are typed as MedicalWebPage, which is the correct type for
 * consumer health information and unlocks the medical-content treatment in
 * Google's systems. Reviews add a Review + Product pair.
 *
 * @return array<int,array> Nodes to merge into the graph.
 */
function vitalis_schema_singular() {
	$post_id   = get_the_ID();
	$permalink = get_permalink();
	$author_id = (int) get_post_field( 'post_author', $post_id );
	$author    = vitalis_get_person( $author_id );
	$reviewer  = vitalis_get_reviewer( $post_id );
	$checker   = vitalis_get_fact_checker( $post_id );
	$image     = vitalis_share_image();
	$nodes     = array();

	$image_node = array(
		'@type'      => 'ImageObject',
		'@id'        => $permalink . '#primaryimage',
		'url'        => $image['url'],
		'contentUrl' => $image['url'],
		'width'      => $image['width'],
		'height'     => $image['height'],
		'caption'    => $image['alt'],
	);

	$nodes[] = $image_node;

	// ---- The page node -----------------------------------------------------
	$is_medical = is_singular( array( 'post', 'review' ) );

	$page = array(
		'@type'            => $is_medical ? 'MedicalWebPage' : 'WebPage',
		'@id'              => $permalink . '#webpage',
		'url'              => $permalink,
		'name'             => get_the_title(),
		'description'      => vitalis_meta_description(),
		'isPartOf'         => array( '@id' => vitalis_schema_id( 'website' ) ),
		'primaryImageOfPage' => array( '@id' => $permalink . '#primaryimage' ),
		'datePublished'    => get_the_date( DATE_W3C ),
		'dateModified'     => get_the_modified_date( DATE_W3C ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'breadcrumb'       => array( '@id' => $permalink . '#breadcrumb' ),
		// Voice assistants read the summary and the key takeaways.
		'speakable'        => array(
			'@type'       => 'SpeakableSpecification',
			'cssSelector' => array( '.v-summary-box', '.v-key-takeaways', '.v-article-header__standfirst' ),
		),
		'potentialAction'  => array(
			array(
				'@type'  => 'ReadAction',
				'target' => array( $permalink ),
			),
		),
	);

	if ( $is_medical ) {
		$page['lastReviewed'] = get_post_meta( $post_id, '_vitalis_reviewed_date', true ) ?: get_the_modified_date( 'Y-m-d' );
		$page['audience']     = array(
			'@type'             => 'MedicalAudience',
			'audienceType'      => 'Patient',
			'geographicArea'    => array(
				'@type' => 'AdministrativeArea',
				'name'  => 'United States, Canada, United Kingdom, Australia',
			),
		);

		if ( $reviewer ) {
			$page['reviewedBy'] = array( '@id' => vitalis_schema_id( 'reviewer-' . $reviewer['id'] ) );
		}

		$topic = vitalis_primary_term( $post_id );

		if ( $topic ) {
			$page['about'] = array(
				'@type' => 'MedicalEntity',
				'name'  => $topic->name,
			);
		}
	}

	$nodes[] = $page;

	// ---- Article -----------------------------------------------------------
	$article = array(
		'@type'            => 'study' === get_post_type() ? 'ScholarlyArticle' : 'Article',
		'@id'              => $permalink . '#article',
		'headline'         => wp_trim_words( get_the_title(), 20, '' ),
		'description'      => vitalis_meta_description(),
		'articleSection'   => vitalis_term_names( $post_id ),
		'mainEntityOfPage' => array( '@id' => $permalink . '#webpage' ),
		'isPartOf'         => array( '@id' => $permalink . '#webpage' ),
		'datePublished'    => get_the_date( DATE_W3C ),
		'dateModified'     => get_the_modified_date( DATE_W3C ),
		'image'            => array( '@id' => $permalink . '#primaryimage' ),
		'publisher'        => array( '@id' => vitalis_schema_id( 'organization' ) ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'wordCount'        => str_word_count( wp_strip_all_tags( get_the_content() ) ),
		'timeRequired'     => 'PT' . vitalis_reading_time( $post_id ) . 'M',
		'copyrightYear'    => get_the_date( 'Y' ),
		'copyrightHolder'  => array( '@id' => vitalis_schema_id( 'organization' ) ),
	);

	if ( $author ) {
		$article['author'] = array( '@id' => vitalis_schema_id( 'author-' . $author['id'] ) );
		$nodes[]           = vitalis_schema_person( $author, 'author' );
	}

	if ( $reviewer ) {
		$article['reviewedBy'] = array( '@id' => vitalis_schema_id( 'reviewer-' . $reviewer['id'] ) );
		$nodes[]               = vitalis_schema_person( $reviewer, 'reviewer' );
	}

	if ( $checker ) {
		$article['contributor'] = array( '@id' => vitalis_schema_id( 'author-' . $checker['id'] ) );
		$nodes[]                = vitalis_schema_person( $checker, 'author' );
	}

	$citations = vitalis_schema_citations( $post_id );

	if ( $citations ) {
		$article['citation'] = $citations;
	}

	$tags = get_the_terms( $post_id, 'post_tag' );

	if ( $tags && ! is_wp_error( $tags ) ) {
		$article['keywords'] = implode( ', ', wp_list_pluck( $tags, 'name' ) );
	}

	$nodes[] = $article;

	// ---- Review + Product --------------------------------------------------
	if ( is_singular( 'review' ) ) {
		$score   = (float) get_post_meta( $post_id, '_vitalis_score', true );
		$brand   = get_post_meta( $post_id, '_vitalis_brand', true );
		$name    = get_post_meta( $post_id, '_vitalis_product_name', true ) ?: get_the_title();
		$price   = get_post_meta( $post_id, '_vitalis_price', true );
		$buy_url = get_post_meta( $post_id, '_vitalis_affiliate_url', true );

		$product = array(
			'@type'       => array( 'Product', 'DietarySupplement' ),
			'@id'         => $permalink . '#product',
			'name'        => $name,
			'description' => vitalis_meta_description(),
			'image'       => array( '@id' => $permalink . '#primaryimage' ),
		);

		if ( $brand ) {
			$product['brand'] = array(
				'@type' => 'Brand',
				'name'  => $brand,
			);
		}

		if ( $price ) {
			$product['offers'] = array(
				'@type'         => 'Offer',
				'price'         => preg_replace( '/[^0-9.]/', '', $price ),
				'priceCurrency' => vitalis_option( 'currency', 'USD' ),
				'availability'  => 'https://schema.org/InStock',
				'url'           => $buy_url ?: $permalink,
			);
		}

		if ( $score ) {
			$review_node = array(
				'@type'        => 'Review',
				'@id'          => $permalink . '#review',
				'itemReviewed' => array( '@id' => $permalink . '#product' ),
				'reviewRating' => array(
					'@type'       => 'Rating',
					'ratingValue' => $score,
					'bestRating'  => 10,
					'worstRating' => 0,
				),
				'name'         => get_the_title(),
				'reviewBody'   => wp_trim_words( wp_strip_all_tags( get_the_content() ), 60, '' ),
				'datePublished'=> get_the_date( DATE_W3C ),
				'publisher'    => array( '@id' => vitalis_schema_id( 'organization' ) ),
			);

			if ( $author ) {
				$review_node['author'] = array( '@id' => vitalis_schema_id( 'author-' . $author['id'] ) );
			}

			// Criterion scores become positive/negative notes for rich results.
			$pros = vitalis_get_list( 'pros', $post_id );
			$cons = vitalis_get_list( 'cons', $post_id );

			if ( $pros ) {
				$review_node['positiveNotes'] = array(
					'@type'           => 'ItemList',
					'itemListElement' => array_map(
						function ( $item, $i ) {
							return array(
								'@type'    => 'ListItem',
								'position' => $i + 1,
								'name'     => $item,
							);
						},
						$pros,
						array_keys( $pros )
					),
				);
			}

			if ( $cons ) {
				$review_node['negativeNotes'] = array(
					'@type'           => 'ItemList',
					'itemListElement' => array_map(
						function ( $item, $i ) {
							return array(
								'@type'    => 'ListItem',
								'position' => $i + 1,
								'name'     => $item,
							);
						},
						$cons,
						array_keys( $cons )
					),
				);
			}

			$product['review'] = array( '@id' => $permalink . '#review' );
			$nodes[]           = $review_node;
		}

		$nodes[] = $product;
	}

	// ---- FAQ ---------------------------------------------------------------
	$faq = vitalis_schema_faq( $post_id );

	if ( $faq ) {
		$nodes[] = $faq;
	}

	return $nodes;
}

/**
 * Build and print the JSON-LD graph.
 *
 * @return void
 */
function vitalis_print_schema() {
	if ( ! vitalis_seo_enabled() ) {
		return;
	}

	$graph = array(
		vitalis_schema_organization(),
		vitalis_schema_website(),
	);

	$breadcrumbs = vitalis_schema_breadcrumbs();

	if ( $breadcrumbs ) {
		$graph[] = $breadcrumbs;
	}

	if ( is_singular() ) {
		$graph = array_merge( $graph, vitalis_schema_singular() );
	} elseif ( is_author() ) {
		$person = vitalis_get_person( get_queried_object_id() );

		if ( $person ) {
			$node                   = vitalis_schema_person( $person, 'author' );
			$node['mainEntityOfPage'] = array(
				'@type' => 'ProfilePage',
				'@id'   => $person['url'],
			);
			$graph[]                = $node;
		}
	} elseif ( is_archive() || is_home() ) {
		$items = array();
		$i     = 0;

		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				$i++;
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i,
					'url'      => get_permalink(),
					'name'     => get_the_title(),
				);
			}
			rewind_posts();
		}

		if ( $items ) {
			$graph[] = array(
				'@type'           => 'CollectionPage',
				'@id'             => vitalis_canonical_url() . '#collection',
				'url'             => vitalis_canonical_url(),
				'name'            => wp_get_document_title(),
				'isPartOf'        => array( '@id' => vitalis_schema_id( 'website' ) ),
				'mainEntity'      => array(
					'@type'           => 'ItemList',
					'itemListElement' => $items,
				),
			);
		}
	}

	// Drop empty nodes produced by missing profiles.
	$graph = array_values( array_filter( $graph ) );

	/**
	 * Filter the complete JSON-LD graph before output.
	 *
	 * @param array $graph Schema nodes.
	 */
	$graph = apply_filters( 'vitalis_schema_graph', $graph );

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}
add_action( 'wp_head', 'vitalis_print_schema', 20 );
