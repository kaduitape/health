<?php
/**
 * Product review template.
 *
 * Conversion sequence, top to bottom: what it is → how we tested it → what the
 * evidence says → who it suits → what it costs → the recommendation. The buy
 * button never appears before the evidence.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$score       = (float) get_post_meta( get_the_ID(), '_vitalis_score', true );
	$brand       = get_post_meta( get_the_ID(), '_vitalis_brand', true );
	$price       = get_post_meta( get_the_ID(), '_vitalis_price', true );
	$buy_url     = get_post_meta( get_the_ID(), '_vitalis_affiliate_url', true );
	$criteria    = vitalis_get_criteria();
	$pros        = vitalis_get_list( 'pros' );
	$cons        = vitalis_get_list( 'cons' );
	$buy_if      = vitalis_get_list( 'buy_if' );
	$avoid_if    = vitalis_get_list( 'avoid_if' );
	$methodology = get_post_meta( get_the_ID(), '_vitalis_methodology', true );
	$tested_days = (int) get_post_meta( get_the_ID(), '_vitalis_tested_days', true );
	$testers     = (int) get_post_meta( get_the_ID(), '_vitalis_testers', true );
	$lab         = get_post_meta( get_the_ID(), '_vitalis_lab_tested', true );
	?>

	<div class="v-container">
		<?php vitalis_the_breadcrumbs(); ?>
	</div>

	<article <?php post_class( 'v-article v-review' ); ?>>

		<header class="v-article-header v-container--narrow">
			<span class="v-badge"><?php esc_html_e( 'Independent review', 'vitalis' ); ?></span>
			<h1 class="v-article-header__title"><?php the_title(); ?></h1>

			<?php if ( has_excerpt() ) : ?>
				<p class="v-article-header__standfirst"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>

			<?php get_template_part( 'template-parts/content/authorship' ); ?>
		</header>

		<div class="v-container">
			<div class="v-article-grid">

				<aside class="v-article-rail">
					<?php get_template_part( 'template-parts/content/toc' ); ?>
				</aside>

				<div class="v-article-body" data-article-body>

					<?php get_template_part( 'template-parts/content/evidence-bar' ); ?>

					<?php // ---------- Overall score ---------- ?>
					<?php if ( $score ) : ?>
						<section class="v-score" aria-labelledby="score-title" data-score="<?php echo esc_attr( $score ); ?>">
							<div class="v-score__dial">
								<svg viewBox="0 0 160 160" aria-hidden="true" focusable="false">
									<defs>
										<linearGradient id="vScoreGradient" x1="0" y1="0" x2="1" y2="1">
											<stop offset="0" stop-color="#33a17f"/>
											<stop offset="1" stop-color="#0b6650"/>
										</linearGradient>
									</defs>
									<circle class="v-score__track" cx="80" cy="80" r="70"/>
									<circle class="v-score__value" cx="80" cy="80" r="70"/>
								</svg>
								<div>
									<div class="v-score__num"><?php echo esc_html( number_format_i18n( $score, 1 ) ); ?><small>/10</small></div>
									<div class="v-score__label"><?php esc_html_e( 'Overall', 'vitalis' ); ?></div>
								</div>
							</div>

							<div>
								<h2 id="score-title" style="margin-bottom:var(--v-space-4)"><?php esc_html_e( 'How it scored', 'vitalis' ); ?></h2>

								<div class="v-score__breakdown">
									<?php foreach ( $criteria as $criterion ) : ?>
										<div class="v-criterion" data-criterion="<?php echo esc_attr( $criterion['score'] ); ?>">
											<span class="v-criterion__name"><?php echo esc_html( $criterion['label'] ); ?></span>
											<span class="v-criterion__track"><span class="v-criterion__fill"></span></span>
											<span class="v-criterion__num"><?php echo esc_html( number_format_i18n( $criterion['score'], 1 ) ); ?></span>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</section>
					<?php endif; ?>

					<?php // ---------- First-hand testing ---------- ?>
					<?php if ( $methodology || $tested_days || $lab ) : ?>
						<section class="v-testing" aria-labelledby="testing-title">
							<div class="v-testing__head">
								<?php echo vitalis_icon( 'flask' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<h2 id="testing-title"><?php esc_html_e( 'How we tested this product', 'vitalis' ); ?></h2>
							</div>

							<?php if ( $methodology ) : ?>
								<p><?php echo esc_html( $methodology ); ?></p>
							<?php endif; ?>

							<dl class="v-testing__grid">
								<?php if ( $tested_days ) : ?>
									<div class="v-testing__stat">
										<dt><?php esc_html_e( 'Days tested', 'vitalis' ); ?></dt>
										<dd><?php echo esc_html( $tested_days ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( $testers ) : ?>
									<div class="v-testing__stat">
										<dt><?php esc_html_e( 'Testers', 'vitalis' ); ?></dt>
										<dd><?php echo esc_html( $testers ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( $lab ) : ?>
									<div class="v-testing__stat">
										<dt><?php esc_html_e( 'Third-party lab', 'vitalis' ); ?></dt>
										<dd style="font-size:var(--v-fs-lg)"><?php echo esc_html( $lab ); ?></dd>
									</div>
								<?php endif; ?>
								<div class="v-testing__stat">
									<dt><?php esc_html_e( 'Purchased', 'vitalis' ); ?></dt>
									<dd style="font-size:var(--v-fs-lg)"><?php esc_html_e( 'At retail price', 'vitalis' ); ?></dd>
								</div>
							</dl>
						</section>
					<?php endif; ?>

					<?php // ---------- Pros and cons ---------- ?>
					<?php if ( $pros || $cons ) : ?>
						<section class="v-proscons" aria-label="<?php esc_attr_e( 'Pros and cons', 'vitalis' ); ?>">
							<?php if ( $pros ) : ?>
								<div class="v-proscons__col v-proscons__col--pros">
									<h3><?php echo vitalis_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'What we liked', 'vitalis' ); ?></h3>
									<ul>
										<?php foreach ( $pros as $item ) : ?>
											<li><?php echo esc_html( $item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<?php if ( $cons ) : ?>
								<div class="v-proscons__col v-proscons__col--cons">
									<h3><?php echo vitalis_icon( 'alert' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'What we did not', 'vitalis' ); ?></h3>
									<ul>
										<?php foreach ( $cons as $item ) : ?>
											<li><?php echo esc_html( $item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
						</section>
					<?php endif; ?>

					<?php // ---------- Full review body: ingredients, evidence, safety, dosage ---------- ?>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<?php // ---------- Suitability ---------- ?>
					<?php if ( $buy_if || $avoid_if ) : ?>
						<section class="v-fitfor" aria-label="<?php esc_attr_e( 'Who this product suits', 'vitalis' ); ?>">
							<?php if ( $buy_if ) : ?>
								<div class="v-fitfor__card" style="background:var(--v-accent-soft)">
									<h3><?php esc_html_e( 'Buy it if…', 'vitalis' ); ?></h3>
									<ul>
										<?php foreach ( $buy_if as $item ) : ?>
											<li><?php echo esc_html( $item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<?php if ( $avoid_if ) : ?>
								<div class="v-fitfor__card" style="background:var(--v-danger-soft)">
									<h3><?php esc_html_e( 'Skip it if…', 'vitalis' ); ?></h3>
									<ul>
										<?php foreach ( $avoid_if as $item ) : ?>
											<li><?php echo esc_html( $item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
						</section>
					<?php endif; ?>

					<?php get_template_part( 'template-parts/review/comparison' ); ?>

					<?php // ---------- Verdict ---------- ?>
					<section class="v-verdict" aria-labelledby="verdict-title">
						<h2 id="verdict-title"><?php esc_html_e( 'The verdict', 'vitalis' ); ?></h2>

						<?php if ( $score ) : ?>
							<div class="v-verdict__rating">
								<strong><?php echo esc_html( number_format_i18n( $score, 1 ) ); ?></strong>
								<span><?php esc_html_e( 'out of 10 · tested over 8 weeks', 'vitalis' ); ?></span>
							</div>
						<?php endif; ?>

						<p><?php echo esc_html( vitalis_trim( get_the_excerpt(), 60 ) ); ?></p>

						<?php if ( $buy_url ) : ?>
							<a class="v-btn v-btn--lg v-btn--light" href="<?php echo esc_url( $buy_url ); ?>" rel="sponsored nofollow noopener" target="_blank" data-affiliate="1">
								<?php
								printf(
									/* translators: %s: price. */
									esc_html__( 'Check current price %s', 'vitalis' ),
									esc_html( $price ? '· ' . $price : '' )
								);
								?>
							</a>
						<?php endif; ?>

						<p style="margin-top:var(--v-space-4);font-size:var(--v-fs-xs)">
							<?php echo esc_html( vitalis_option( 'affiliate_disclosure', __( 'We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission — this never affects our scoring.', 'vitalis' ) ) ); ?>
						</p>
					</section>

					<?php get_template_part( 'template-parts/content/faq' ); ?>
					<?php get_template_part( 'template-parts/content/references' ); ?>
					<?php get_template_part( 'template-parts/content/disclaimer' ); ?>
					<?php get_template_part( 'template-parts/content/author-bio' ); ?>

				</div>
			</div>
		</div>
	</article>

	<section class="v-section v-section--sunken">
		<div class="v-container">
			<?php get_template_part( 'template-parts/content/related' ); ?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
