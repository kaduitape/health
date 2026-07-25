<?php
/**
 * E-E-A-T layer: credentials, medical review, fact-checking, citations.
 *
 * Google's quality raters look for four things on a YMYL health page — who
 * wrote it, what qualifies them, who checked it, and what it is based on. This
 * module makes each of those a first-class, structured field rather than free
 * text buried in the body copy, so it can be rendered consistently AND emitted
 * as schema.
 *
 * Storage
 *   User meta  : credentials, degrees, licence, specialties, reviewer flag.
 *   Post meta  : reviewer, fact checker, review date, takeaways, citations, FAQ.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * 1. Author profiles
 * ---------------------------------------------------------------------- */

/**
 * The professional profile fields attached to every contributor.
 *
 * @return array<string,array{label:string,type:string,description:string}>
 */
function vitalis_author_fields() {
	return array(
		'vitalis_credentials'   => array(
			'label'       => __( 'Post-nominal credentials', 'vitalis' ),
			'type'        => 'text',
			'description' => __( 'e.g. MS, RD, CDN — shown after the name in every byline.', 'vitalis' ),
		),
		'vitalis_job_title'     => array(
			'label'       => __( 'Job title', 'vitalis' ),
			'type'        => 'text',
			'description' => __( 'e.g. Registered Dietitian, Senior Nutrition Editor.', 'vitalis' ),
		),
		'vitalis_degrees'       => array(
			'label'       => __( 'Degrees & institutions', 'vitalis' ),
			'type'        => 'textarea',
			'description' => __( 'One per line: "MS Nutrition Science, Tufts University".', 'vitalis' ),
		),
		'vitalis_certifications'=> array(
			'label'       => __( 'Certifications', 'vitalis' ),
			'type'        => 'textarea',
			'description' => __( 'One per line: "Certified Nutrition Specialist (CNS)".', 'vitalis' ),
		),
		'vitalis_license'       => array(
			'label'       => __( 'Licence / registration number', 'vitalis' ),
			'type'        => 'text',
			'description' => __( 'Public registration number, where applicable.', 'vitalis' ),
		),
		'vitalis_specialties'   => array(
			'label'       => __( 'Areas of expertise', 'vitalis' ),
			'type'        => 'text',
			'description' => __( 'Comma separated: "Gut health, Sports nutrition".', 'vitalis' ),
		),
		'vitalis_experience'    => array(
			'label'       => __( 'Years of practice', 'vitalis' ),
			'type'        => 'number',
			'description' => __( 'Used in the author card and Person schema.', 'vitalis' ),
		),
		'vitalis_is_reviewer'   => array(
			'label'       => __( 'Available as medical reviewer', 'vitalis' ),
			'type'        => 'checkbox',
			'description' => __( 'Adds this person to the medical reviewer picker on posts.', 'vitalis' ),
		),
		'vitalis_linkedin'      => array(
			'label'       => __( 'LinkedIn URL', 'vitalis' ),
			'type'        => 'url',
			'description' => __( 'Used as a sameAs signal in Person schema.', 'vitalis' ),
		),
		'vitalis_orcid'         => array(
			'label'       => __( 'ORCID / PubMed author URL', 'vitalis' ),
			'type'        => 'url',
			'description' => __( 'Strong authoritativeness signal for clinical staff.', 'vitalis' ),
		),
	);
}

/**
 * Render the profile fields on the user edit screen.
 *
 * @param WP_User $user User being edited.
 * @return void
 */
function vitalis_render_author_fields( $user ) {
	?>
	<h2><?php esc_html_e( 'Vitalis editorial profile', 'vitalis' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'These fields power bylines, author pages, Person schema and the medical review banner. Complete profiles are a direct ranking and trust signal for health content.', 'vitalis' ); ?>
	</p>
	<table class="form-table" role="presentation">
		<?php foreach ( vitalis_author_fields() as $key => $field ) : ?>
			<?php $value = get_user_meta( $user->ID, $key, true ); ?>
			<tr>
				<th><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
				<td>
					<?php if ( 'textarea' === $field['type'] ) : ?>
						<textarea id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="4" class="regular-text"><?php echo esc_textarea( $value ); ?></textarea>
					<?php elseif ( 'checkbox' === $field['type'] ) : ?>
						<input type="checkbox" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="1" <?php checked( $value, '1' ); ?> />
					<?php else : ?>
						<input type="<?php echo esc_attr( $field['type'] ); ?>" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
					<?php endif; ?>
					<p class="description"><?php echo esc_html( $field['description'] ); ?></p>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
	wp_nonce_field( 'vitalis_save_author_fields', 'vitalis_author_nonce' );
}
add_action( 'show_user_profile', 'vitalis_render_author_fields' );
add_action( 'edit_user_profile', 'vitalis_render_author_fields' );

/**
 * Persist the profile fields.
 *
 * @param int $user_id User ID.
 * @return void
 */
function vitalis_save_author_fields( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	if ( ! isset( $_POST['vitalis_author_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['vitalis_author_nonce'] ) ), 'vitalis_save_author_fields' ) ) {
		return;
	}

	foreach ( vitalis_author_fields() as $key => $field ) {
		if ( 'checkbox' === $field['type'] ) {
			update_user_meta( $user_id, $key, isset( $_POST[ $key ] ) ? '1' : '' );
			continue;
		}

		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}

		$raw = wp_unslash( $_POST[ $key ] );

		switch ( $field['type'] ) {
			case 'url':
				$value = esc_url_raw( $raw );
				break;
			case 'number':
				$value = absint( $raw );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			default:
				$value = sanitize_text_field( $raw );
		}

		update_user_meta( $user_id, $key, $value );
	}
}
add_action( 'personal_options_update', 'vitalis_save_author_fields' );
add_action( 'edit_user_profile_update', 'vitalis_save_author_fields' );

/**
 * Read a contributor's profile as a normalised array.
 *
 * @param int $user_id User ID.
 * @return array
 */
function vitalis_get_person( $user_id ) {
	$user = get_userdata( $user_id );

	if ( ! $user ) {
		return array();
	}

	$credentials = get_user_meta( $user_id, 'vitalis_credentials', true );

	return array(
		'id'             => $user_id,
		'name'           => $user->display_name,
		'name_full'      => $credentials ? $user->display_name . ', ' . $credentials : $user->display_name,
		'credentials'    => $credentials,
		'job_title'      => get_user_meta( $user_id, 'vitalis_job_title', true ),
		'bio'            => get_the_author_meta( 'description', $user_id ),
		'url'            => get_author_posts_url( $user_id ),
		'avatar'         => get_avatar_url( $user_id, array( 'size' => 192 ) ),
		'degrees'        => vitalis_lines( get_user_meta( $user_id, 'vitalis_degrees', true ) ),
		'certifications' => vitalis_lines( get_user_meta( $user_id, 'vitalis_certifications', true ) ),
		'license'        => get_user_meta( $user_id, 'vitalis_license', true ),
		'specialties'    => array_filter( array_map( 'trim', explode( ',', (string) get_user_meta( $user_id, 'vitalis_specialties', true ) ) ) ),
		'experience'     => (int) get_user_meta( $user_id, 'vitalis_experience', true ),
		'linkedin'       => get_user_meta( $user_id, 'vitalis_linkedin', true ),
		'orcid'          => get_user_meta( $user_id, 'vitalis_orcid', true ),
		'is_reviewer'    => '1' === get_user_meta( $user_id, 'vitalis_is_reviewer', true ),
	);
}

/**
 * Split a textarea value into trimmed, non-empty lines.
 *
 * @param string $value Raw textarea content.
 * @return string[]
 */
function vitalis_lines( $value ) {
	if ( ! $value ) {
		return array();
	}

	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $value ) ) ) );
}

/* -------------------------------------------------------------------------
 * 2. Editorial accountability meta box
 * ---------------------------------------------------------------------- */

/**
 * Register the editorial meta boxes.
 *
 * @return void
 */
function vitalis_add_meta_boxes() {
	add_meta_box(
		'vitalis-editorial',
		__( 'Editorial accountability (E-E-A-T)', 'vitalis' ),
		'vitalis_render_editorial_box',
		array( 'post', 'review', 'study', 'page' ),
		'side',
		'high'
	);

	add_meta_box(
		'vitalis-evidence',
		__( 'Evidence & citations', 'vitalis' ),
		'vitalis_render_evidence_box',
		array( 'post', 'review', 'study' ),
		'normal',
		'high'
	);

	add_meta_box(
		'vitalis-review-data',
		__( 'Product assessment', 'vitalis' ),
		'vitalis_render_review_box',
		array( 'review' ),
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'vitalis_add_meta_boxes' );

/**
 * Editorial accountability: who reviewed and fact-checked this, and when.
 *
 * @param WP_Post $post Post being edited.
 * @return void
 */
function vitalis_render_editorial_box( $post ) {
	wp_nonce_field( 'vitalis_save_meta', 'vitalis_meta_nonce' );

	$reviewer  = (int) get_post_meta( $post->ID, '_vitalis_reviewer', true );
	$checker   = (int) get_post_meta( $post->ID, '_vitalis_fact_checker', true );
	$reviewed  = get_post_meta( $post->ID, '_vitalis_reviewed_date', true );
	$reviewers = get_users(
		array(
			'meta_key'   => 'vitalis_is_reviewer', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => '1',                   // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'orderby'    => 'display_name',
		)
	);
	$editors   = get_users( array( 'capability' => 'edit_others_posts' ) );
	?>
	<p>
		<label for="vitalis_reviewer"><strong><?php esc_html_e( 'Medically reviewed by', 'vitalis' ); ?></strong></label><br>
		<select name="vitalis_reviewer" id="vitalis_reviewer" style="width:100%">
			<option value="0"><?php esc_html_e( '— Not yet reviewed —', 'vitalis' ); ?></option>
			<?php foreach ( $reviewers as $person ) : ?>
				<option value="<?php echo esc_attr( $person->ID ); ?>" <?php selected( $reviewer, $person->ID ); ?>>
					<?php echo esc_html( $person->display_name ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="vitalis_fact_checker"><strong><?php esc_html_e( 'Fact-checked by', 'vitalis' ); ?></strong></label><br>
		<select name="vitalis_fact_checker" id="vitalis_fact_checker" style="width:100%">
			<option value="0"><?php esc_html_e( '— Not yet checked —', 'vitalis' ); ?></option>
			<?php foreach ( $editors as $person ) : ?>
				<option value="<?php echo esc_attr( $person->ID ); ?>" <?php selected( $checker, $person->ID ); ?>>
					<?php echo esc_html( $person->display_name ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="vitalis_reviewed_date"><strong><?php esc_html_e( 'Last medical review', 'vitalis' ); ?></strong></label><br>
		<input type="date" id="vitalis_reviewed_date" name="vitalis_reviewed_date" value="<?php echo esc_attr( $reviewed ); ?>" style="width:100%">
		<span class="description"><?php esc_html_e( 'Health content should be re-reviewed at least every 24 months.', 'vitalis' ); ?></span>
	</p>
	<?php
}

/**
 * Evidence box: summary, takeaways, citations, FAQ.
 *
 * Citations are entered one per line as:
 *   Source | Title | URL | Year
 * which keeps the editor fast while still producing structured output.
 *
 * @param WP_Post $post Post being edited.
 * @return void
 */
function vitalis_render_evidence_box( $post ) {
	$summary   = get_post_meta( $post->ID, '_vitalis_summary', true );
	$takeaways = get_post_meta( $post->ID, '_vitalis_takeaways', true );
	$citations = get_post_meta( $post->ID, '_vitalis_citations', true );
	$faq       = get_post_meta( $post->ID, '_vitalis_faq', true );
	?>
	<p>
		<label for="vitalis_summary"><strong><?php esc_html_e( 'Summary box (shown above the article)', 'vitalis' ); ?></strong></label>
		<textarea id="vitalis_summary" name="vitalis_summary" rows="3" class="widefat"><?php echo esc_textarea( $summary ); ?></textarea>
	</p>
	<p>
		<label for="vitalis_takeaways"><strong><?php esc_html_e( 'Key takeaways — one per line', 'vitalis' ); ?></strong></label>
		<textarea id="vitalis_takeaways" name="vitalis_takeaways" rows="5" class="widefat"><?php echo esc_textarea( $takeaways ); ?></textarea>
	</p>
	<p>
		<label for="vitalis_citations"><strong><?php esc_html_e( 'Scientific citations', 'vitalis' ); ?></strong></label>
		<textarea id="vitalis_citations" name="vitalis_citations" rows="8" class="widefat" placeholder="NIH | Vitamin D fact sheet for health professionals | https://ods.od.nih.gov/... | 2024"><?php echo esc_textarea( $citations ); ?></textarea>
		<span class="description"><?php esc_html_e( 'One per line: Source | Title | URL | Year. Prefer NIH, PubMed, Cochrane, WHO, FDA, Harvard and Mayo Clinic.', 'vitalis' ); ?></span>
	</p>
	<p>
		<label for="vitalis_faq"><strong><?php esc_html_e( 'FAQ (question then answer, one per line, blank line between pairs)', 'vitalis' ); ?></strong></label>
		<textarea id="vitalis_faq" name="vitalis_faq" rows="8" class="widefat" placeholder="Is creatine safe long term?&#10;Yes — trials up to five years show no adverse effects in healthy adults."><?php echo esc_textarea( $faq ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Rendered as an accordion and emitted as FAQPage schema.', 'vitalis' ); ?></span>
	</p>
	<?php
}

/**
 * Product assessment box for the review post type.
 *
 * @param WP_Post $post Post being edited.
 * @return void
 */
function vitalis_render_review_box( $post ) {
	$fields = array(
		'brand'          => array( __( 'Brand', 'vitalis' ), 'text' ),
		'product_name'   => array( __( 'Product name', 'vitalis' ), 'text' ),
		'price'          => array( __( 'Price (USD)', 'vitalis' ), 'text' ),
		'affiliate_url'  => array( __( 'Affiliate URL', 'vitalis' ), 'url' ),
		'score'          => array( __( 'Overall score (0–10)', 'vitalis' ), 'text' ),
		'tested_days'    => array( __( 'Days tested', 'vitalis' ), 'number' ),
		'testers'        => array( __( 'Number of testers', 'vitalis' ), 'number' ),
		'lab_tested'     => array( __( 'Third-party lab', 'vitalis' ), 'text' ),
	);
	?>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
		<?php foreach ( $fields as $key => $field ) : ?>
			<p>
				<label for="vitalis_<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $field[0] ); ?></strong></label>
				<input type="<?php echo esc_attr( $field[1] ); ?>" id="vitalis_<?php echo esc_attr( $key ); ?>" name="vitalis_<?php echo esc_attr( $key ); ?>"
					value="<?php echo esc_attr( get_post_meta( $post->ID, '_vitalis_' . $key, true ) ); ?>" class="widefat">
			</p>
		<?php endforeach; ?>
	</div>
	<p>
		<label for="vitalis_criteria"><strong><?php esc_html_e( 'Score breakdown — one per line: Criterion | Score', 'vitalis' ); ?></strong></label>
		<textarea id="vitalis_criteria" name="vitalis_criteria" rows="5" class="widefat" placeholder="Ingredient quality | 9.4"><?php echo esc_textarea( get_post_meta( $post->ID, '_vitalis_criteria', true ) ); ?></textarea>
	</p>
	<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
		<p>
			<label for="vitalis_pros"><strong><?php esc_html_e( 'Pros — one per line', 'vitalis' ); ?></strong></label>
			<textarea id="vitalis_pros" name="vitalis_pros" rows="6" class="widefat"><?php echo esc_textarea( get_post_meta( $post->ID, '_vitalis_pros', true ) ); ?></textarea>
		</p>
		<p>
			<label for="vitalis_cons"><strong><?php esc_html_e( 'Cons — one per line', 'vitalis' ); ?></strong></label>
			<textarea id="vitalis_cons" name="vitalis_cons" rows="6" class="widefat"><?php echo esc_textarea( get_post_meta( $post->ID, '_vitalis_cons', true ) ); ?></textarea>
		</p>
	</div>
	<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
		<p>
			<label for="vitalis_buy_if"><strong><?php esc_html_e( 'Who should buy — one per line', 'vitalis' ); ?></strong></label>
			<textarea id="vitalis_buy_if" name="vitalis_buy_if" rows="5" class="widefat"><?php echo esc_textarea( get_post_meta( $post->ID, '_vitalis_buy_if', true ) ); ?></textarea>
		</p>
		<p>
			<label for="vitalis_avoid_if"><strong><?php esc_html_e( 'Who should avoid — one per line', 'vitalis' ); ?></strong></label>
			<textarea id="vitalis_avoid_if" name="vitalis_avoid_if" rows="5" class="widefat"><?php echo esc_textarea( get_post_meta( $post->ID, '_vitalis_avoid_if', true ) ); ?></textarea>
		</p>
	</div>
	<p>
		<label for="vitalis_methodology"><strong><?php esc_html_e( 'Testing methodology (first-hand experience)', 'vitalis' ); ?></strong></label>
		<textarea id="vitalis_methodology" name="vitalis_methodology" rows="4" class="widefat"><?php echo esc_textarea( get_post_meta( $post->ID, '_vitalis_methodology', true ) ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Describe how the team actually used the product. This is the "Experience" half of E-E-A-T.', 'vitalis' ); ?></span>
	</p>
	<?php
}

/**
 * Save every editorial meta field.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function vitalis_save_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $_POST['vitalis_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['vitalis_meta_nonce'] ) ), 'vitalis_save_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array( 'brand', 'product_name', 'price', 'score', 'lab_tested', 'reviewed_date' );
	$int_fields  = array( 'reviewer', 'fact_checker', 'tested_days', 'testers' );
	$area_fields = array( 'summary', 'takeaways', 'citations', 'faq', 'criteria', 'pros', 'cons', 'buy_if', 'avoid_if', 'methodology' );

	foreach ( $text_fields as $field ) {
		if ( isset( $_POST[ 'vitalis_' . $field ] ) ) {
			update_post_meta( $post_id, '_vitalis_' . $field, sanitize_text_field( wp_unslash( $_POST[ 'vitalis_' . $field ] ) ) );
		}
	}

	foreach ( $int_fields as $field ) {
		if ( isset( $_POST[ 'vitalis_' . $field ] ) ) {
			update_post_meta( $post_id, '_vitalis_' . $field, absint( $_POST[ 'vitalis_' . $field ] ) );
		}
	}

	foreach ( $area_fields as $field ) {
		if ( isset( $_POST[ 'vitalis_' . $field ] ) ) {
			update_post_meta( $post_id, '_vitalis_' . $field, sanitize_textarea_field( wp_unslash( $_POST[ 'vitalis_' . $field ] ) ) );
		}
	}

	if ( isset( $_POST['vitalis_affiliate_url'] ) ) {
		update_post_meta( $post_id, '_vitalis_affiliate_url', esc_url_raw( wp_unslash( $_POST['vitalis_affiliate_url'] ) ) );
	}
}
add_action( 'save_post', 'vitalis_save_meta' );

/* -------------------------------------------------------------------------
 * 3. Readers for templates
 * ---------------------------------------------------------------------- */

/**
 * Parsed citation list for a post.
 *
 * @param int|null $post_id Post ID.
 * @return array<int,array{source:string,title:string,url:string,year:string}>
 */
function vitalis_get_citations( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$out     = array();

	foreach ( vitalis_lines( get_post_meta( $post_id, '_vitalis_citations', true ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );

		$out[] = array(
			'source' => isset( $parts[0] ) ? $parts[0] : '',
			'title'  => isset( $parts[1] ) ? $parts[1] : '',
			'url'    => isset( $parts[2] ) ? $parts[2] : '',
			'year'   => isset( $parts[3] ) ? $parts[3] : '',
		);
	}

	return $out;
}

/**
 * Parsed FAQ pairs for a post.
 *
 * @param int|null $post_id Post ID.
 * @return array<int,array{q:string,a:string}>
 */
function vitalis_get_faq( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$lines   = vitalis_lines( get_post_meta( $post_id, '_vitalis_faq', true ) );
	$out     = array();

	for ( $i = 0; $i < count( $lines ); $i += 2 ) {
		if ( ! isset( $lines[ $i + 1 ] ) ) {
			break;
		}

		$out[] = array(
			'q' => $lines[ $i ],
			'a' => $lines[ $i + 1 ],
		);
	}

	return $out;
}

/**
 * Parsed score breakdown for a review.
 *
 * @param int|null $post_id Post ID.
 * @return array<int,array{label:string,score:float}>
 */
function vitalis_get_criteria( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$out     = array();

	foreach ( vitalis_lines( get_post_meta( $post_id, '_vitalis_criteria', true ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );

		if ( count( $parts ) < 2 ) {
			continue;
		}

		$out[] = array(
			'label' => $parts[0],
			'score' => (float) $parts[1],
		);
	}

	return $out;
}

/**
 * Convenience reader for a line-delimited meta field.
 *
 * @param string   $key     Meta key without the `_vitalis_` prefix.
 * @param int|null $post_id Post ID.
 * @return string[]
 */
function vitalis_get_list( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	return vitalis_lines( get_post_meta( $post_id, '_vitalis_' . $key, true ) );
}

/**
 * The medical reviewer profile for a post, if one is assigned.
 *
 * @param int|null $post_id Post ID.
 * @return array Empty array when unreviewed.
 */
function vitalis_get_reviewer( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$id      = (int) get_post_meta( $post_id, '_vitalis_reviewer', true );

	return $id ? vitalis_get_person( $id ) : array();
}

/**
 * The fact checker profile for a post, if one is assigned.
 *
 * @param int|null $post_id Post ID.
 * @return array
 */
function vitalis_get_fact_checker( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$id      = (int) get_post_meta( $post_id, '_vitalis_fact_checker', true );

	return $id ? vitalis_get_person( $id ) : array();
}

/**
 * Warn editors in the admin list when a health article has no reviewer.
 *
 * @param string[] $columns Column map.
 * @return string[]
 */
function vitalis_admin_columns( $columns ) {
	$columns['vitalis_review'] = __( 'Medical review', 'vitalis' );

	return $columns;
}
add_filter( 'manage_post_posts_columns', 'vitalis_admin_columns' );
add_filter( 'manage_review_posts_columns', 'vitalis_admin_columns' );

/**
 * Render the medical review status column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function vitalis_admin_column_content( $column, $post_id ) {
	if ( 'vitalis_review' !== $column ) {
		return;
	}

	$reviewer = vitalis_get_reviewer( $post_id );

	if ( ! $reviewer ) {
		echo '<span style="color:#b3261e;font-weight:600">' . esc_html__( 'Not reviewed', 'vitalis' ) . '</span>';
		return;
	}

	$date = get_post_meta( $post_id, '_vitalis_reviewed_date', true );

	echo '<span style="color:#0e7a5f;font-weight:600">' . esc_html( $reviewer['name_full'] ) . '</span>';

	if ( $date ) {
		echo '<br><small>' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ) . '</small>';
	}
}
add_action( 'manage_post_posts_custom_column', 'vitalis_admin_column_content', 10, 2 );
add_action( 'manage_review_posts_custom_column', 'vitalis_admin_column_content', 10, 2 );
