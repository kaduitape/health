<?php
/**
 * Brand mark — an abstract leaf/pulse hybrid drawn inline as SVG.
 *
 * Inline so it inherits currentColor, costs no request and is crisp on every
 * display. Sites with a custom logo set in the Customizer use that instead.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

if ( has_custom_logo() ) {
	the_custom_logo();
	return;
}

// The mark renders in the header, the drawer and the footer of the same
// document, so its gradient needs a unique id each time.
$vitalis_mark_id = wp_unique_id( 'vitalis-mark-' );
?>
<svg viewBox="0 0 40 40" role="img" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" focusable="false">
	<defs>
		<linearGradient id="<?php echo esc_attr( $vitalis_mark_id ); ?>" x1="0" y1="0" x2="1" y2="1">
			<stop offset="0" stop-color="#33a17f"/>
			<stop offset="1" stop-color="#0b6650"/>
		</linearGradient>
	</defs>
	<rect width="40" height="40" rx="11" fill="url(#<?php echo esc_attr( $vitalis_mark_id ); ?>)"/>
	<path d="M9 22.5h5.2l2.6-6.4 3.6 12 3-8.2 1.8 2.6H31"
		fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
