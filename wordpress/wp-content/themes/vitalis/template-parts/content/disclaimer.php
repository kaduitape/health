<?php
/**
 * Medical disclaimer + conflict-of-interest statement.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="v-disclaimer">
	<strong><?php esc_html_e( 'Medical disclaimer', 'vitalis' ); ?></strong>
	<p><?php echo esc_html( vitalis_option( 'medical_disclaimer', __( 'This article is for informational purposes only and is not a substitute for professional medical advice, diagnosis or treatment. Always consult a qualified healthcare provider before changing your diet, starting a supplement or altering any treatment.', 'vitalis' ) ) ); ?></p>
	<p>
		<strong><?php esc_html_e( 'Conflict of interest:', 'vitalis' ); ?></strong>
		<?php esc_html_e( 'The author and medical reviewer of this article report no financial relationship with any brand mentioned. Product recommendations are made independently of any commercial arrangement.', 'vitalis' ); ?>
		<a href="<?php echo esc_url( home_url( '/editorial-policy/' ) ); ?>"><?php esc_html_e( 'Read our editorial policy', 'vitalis' ); ?></a>.
	</p>
</div>
