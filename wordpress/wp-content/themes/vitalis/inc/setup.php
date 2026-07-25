<?php
/**
 * Theme setup: supports, menus, image sizes, widget areas.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme support.
 *
 * @return void
 */
function vitalis_setup() {
	load_theme_textdomain( 'vitalis', VITALIS_DIR . 'languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	// Output valid HTML5 for every core component we render.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	// Editor palette mirrors the design tokens so authored blocks stay on-brand.
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => __( 'Brand Green', 'vitalis' ),
				'slug'  => 'brand',
				'color' => '#0e7a5f',
			),
			array(
				'name'  => __( 'Science Blue', 'vitalis' ),
				'slug'  => 'science',
				'color' => '#1f5fd0',
			),
			array(
				'name'  => __( 'Ink', 'vitalis' ),
				'slug'  => 'ink',
				'color' => '#131a18',
			),
			array(
				'name'  => __( 'Mist', 'vitalis' ),
				'slug'  => 'mist',
				'color' => '#f6f8f7',
			),
			array(
				'name'  => __( 'White', 'vitalis' ),
				'slug'  => 'white',
				'color' => '#ffffff',
			),
		)
	);

	add_theme_support(
		'editor-font-sizes',
		array(
			array(
				'name' => __( 'Small', 'vitalis' ),
				'slug' => 'small',
				'size' => 14,
			),
			array(
				'name' => __( 'Regular', 'vitalis' ),
				'slug' => 'regular',
				'size' => 19,
			),
			array(
				'name' => __( 'Large', 'vitalis' ),
				'slug' => 'large',
				'size' => 24,
			),
			array(
				'name' => __( 'Display', 'vitalis' ),
				'slug' => 'display',
				'size' => 40,
			),
		)
	);

	register_nav_menus(
		array(
			'primary'   => __( 'Primary (mega menu)', 'vitalis' ),
			'topbar'    => __( 'Utility bar', 'vitalis' ),
			'footer_1'  => __( 'Footer — Topics', 'vitalis' ),
			'footer_2'  => __( 'Footer — Editorial', 'vitalis' ),
			'footer_3'  => __( 'Footer — Company', 'vitalis' ),
			'footer_4'  => __( 'Footer — Legal', 'vitalis' ),
			'legal'     => __( 'Legal strip', 'vitalis' ),
		)
	);

	/*
	 * Image sizes.
	 *
	 * Named for the slot they fill, so template code never guesses. All are
	 * cropped to fixed ratios, which is what keeps CLS at zero: the markup can
	 * always declare width/height.
	 */
	set_post_thumbnail_size( 1200, 750, true );
	add_image_size( 'vitalis-card', 640, 400, true );        // 16:10 card
	add_image_size( 'vitalis-card-2x', 1280, 800, true );
	add_image_size( 'vitalis-lead', 960, 640, true );        // 3:2 lead story
	add_image_size( 'vitalis-portrait', 720, 960, true );    // 3:4 overlay card
	add_image_size( 'vitalis-hero', 1800, 1012, true );      // 16:9 article hero
	add_image_size( 'vitalis-thumb', 240, 180, true );       // horizontal list
	add_image_size( 'vitalis-square', 400, 400, true );      // product / avatar

	// Content width used by oEmbeds and wide blocks.
	$GLOBALS['content_width'] = 780;
}
add_action( 'after_setup_theme', 'vitalis_setup' );

/**
 * Expose custom image sizes to the block editor's size picker.
 *
 * @param array $sizes Existing size choices.
 * @return array
 */
function vitalis_custom_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'vitalis-card'     => __( 'Card (16:10)', 'vitalis' ),
			'vitalis-lead'     => __( 'Lead story (3:2)', 'vitalis' ),
			'vitalis-portrait' => __( 'Portrait (3:4)', 'vitalis' ),
			'vitalis-hero'     => __( 'Article hero (16:9)', 'vitalis' ),
			'vitalis-square'   => __( 'Square', 'vitalis' ),
		)
	);
}
add_filter( 'image_size_names_choose', 'vitalis_custom_image_size_names' );

/**
 * Register widget areas.
 *
 * @return void
 */
function vitalis_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Article sidebar', 'vitalis' ),
			'id'            => 'sidebar-article',
			'description'   => __( 'Sticky rail shown beside articles on very wide screens.', 'vitalis' ),
			'before_widget' => '<section id="%1$s" class="v-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="v-widget__title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer promo', 'vitalis' ),
			'id'            => 'footer-promo',
			'description'   => __( 'Optional promo slot above the footer columns.', 'vitalis' ),
			'before_widget' => '<section id="%1$s" class="v-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="v-widget__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'vitalis_widgets_init' );

/**
 * Add a `.js` flag and the resolved colour scheme to <html> as early as
 * possible. Printed inline in header.php; declared here so both the theme and
 * the static prototypes share one implementation.
 *
 * @return string Inline script (no <script> wrapper).
 */
function vitalis_head_boot_script() {
	return <<<'JS'
(function(){var d=document.documentElement;d.classList.add('js');try{var t=localStorage.getItem('vitalis-theme');if(t){d.setAttribute('data-theme',t);}}catch(e){}})();
JS;
}

/**
 * Body classes that templates and CSS hook into.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function vitalis_body_classes( $classes ) {
	if ( is_singular( array( 'post', 'review' ) ) ) {
		$classes[] = 'v-singular';
	}

	if ( is_front_page() ) {
		$classes[] = 'v-home';
	}

	if ( ! is_active_sidebar( 'sidebar-article' ) ) {
		$classes[] = 'v-no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'vitalis_body_classes' );

/**
 * Excerpt tuning — editorial length, no ellipsis clutter.
 *
 * @return int
 */
function vitalis_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'vitalis_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function vitalis_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'vitalis_excerpt_more' );
