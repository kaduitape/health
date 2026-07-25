<?php
/**
 * Template Name: Contact
 *
 * Real, reachable contact details are a trust requirement for YMYL sites —
 * a form alone is not enough.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="v-page-hero">
		<div class="v-page-hero__inner">
			<?php vitalis_the_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'Corrections, editorial questions, partnership enquiries and press requests all reach a named person on our team.', 'vitalis' ) ); ?></p>
		</div>
	</div>

	<div class="v-container">
		<div class="v-contact">
			<div class="entry-content">
				<?php the_content(); ?>

				<form class="v-stack" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="vitalis_contact">
					<?php wp_nonce_field( 'vitalis_contact' ); ?>

					<div class="v-field">
						<label for="contact-name"><?php esc_html_e( 'Your name', 'vitalis' ); ?></label>
						<input type="text" id="contact-name" name="name" required autocomplete="name">
					</div>

					<div class="v-field">
						<label for="contact-email"><?php esc_html_e( 'Email address', 'vitalis' ); ?></label>
						<input type="email" id="contact-email" name="email" required autocomplete="email">
					</div>

					<div class="v-field">
						<label for="contact-subject"><?php esc_html_e( 'What is this about?', 'vitalis' ); ?></label>
						<select id="contact-subject" name="subject">
							<option><?php esc_html_e( 'Report a factual error', 'vitalis' ); ?></option>
							<option><?php esc_html_e( 'Editorial question', 'vitalis' ); ?></option>
							<option><?php esc_html_e( 'Medical review board enquiry', 'vitalis' ); ?></option>
							<option><?php esc_html_e( 'Press or partnership', 'vitalis' ); ?></option>
							<option><?php esc_html_e( 'Something else', 'vitalis' ); ?></option>
						</select>
					</div>

					<div class="v-field">
						<label for="contact-message"><?php esc_html_e( 'Message', 'vitalis' ); ?></label>
						<textarea id="contact-message" name="message" required></textarea>
						<span class="v-hint"><?php esc_html_e( 'If you are reporting an error, please include the article URL and the specific claim.', 'vitalis' ); ?></span>
					</div>

					<label class="v-checkbox">
						<input type="checkbox" name="consent" required>
						<span><?php esc_html_e( 'I agree that my message may be stored and used to respond to my enquiry, in line with the privacy policy.', 'vitalis' ); ?></span>
					</label>

					<button class="v-btn" type="submit" style="align-self:flex-start"><?php esc_html_e( 'Send message', 'vitalis' ); ?></button>
				</form>
			</div>

			<aside class="v-contact__panel">
				<dl>
					<dt><?php esc_html_e( 'Editorial', 'vitalis' ); ?></dt>
					<dd><a href="mailto:<?php echo esc_attr( vitalis_option( 'contact_email', 'editorial@vitalishealth.com' ) ); ?>"><?php echo esc_html( vitalis_option( 'contact_email', 'editorial@vitalishealth.com' ) ); ?></a></dd>

					<dt><?php esc_html_e( 'Corrections', 'vitalis' ); ?></dt>
					<dd>
						<a href="mailto:corrections@vitalishealth.com">corrections@vitalishealth.com</a><br>
						<span class="v-meta"><?php esc_html_e( 'Reviewed within two business days.', 'vitalis' ); ?></span>
					</dd>

					<dt><?php esc_html_e( 'Registered office', 'vitalis' ); ?></dt>
					<dd>
						<?php echo esc_html( vitalis_option( 'company_legal', 'Vitalis Health Media, Inc.' ) ); ?><br>
						<?php echo esc_html( vitalis_option( 'company_address', '1 Harbor Street, Suite 400' ) ); ?><br>
						<?php echo esc_html( vitalis_option( 'company_city', 'Boston' ) ); ?>,
						<?php echo esc_html( vitalis_option( 'company_region', 'MA' ) ); ?>
						<?php echo esc_html( vitalis_option( 'company_postal', '02210' ) ); ?>
					</dd>

					<dt><?php esc_html_e( 'Response time', 'vitalis' ); ?></dt>
					<dd><?php esc_html_e( 'Monday to Friday, within two business days.', 'vitalis' ); ?></dd>
				</dl>
			</aside>
		</div>
	</div>
	<?php
endwhile;

get_footer();
