<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 *
 * Figma: Our Journey hero (page title/content/featured image +
 * stat cards) → Our Values (heading | 2×2 bordered grid) → Our
 * Achievements (3 cards) → Navigating the Estatein Experience
 * (6 step cards) → Meet the Team (team_member CPT) → Our Valued
 * Clients (client CPT carousel). CTA + footer are global.
 *
 * Values / achievements / steps carry design-copy defaults and are
 * filterable (`estatein_about_*`) — swap for meta when needed.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();
the_post();

$estatein_stats = apply_filters(
	'estatein_about_stats',
	array(
		array(
			'value' => '200+',
			'label' => __( 'Happy Customers', 'estatein' ),
		),
		array(
			'value' => '10k+',
			'label' => __( 'Properties For Clients', 'estatein' ),
		),
		array(
			'value' => '16+',
			'label' => __( 'Years of Experience', 'estatein' ),
		),
	)
);

$estatein_values = apply_filters(
	'estatein_about_values',
	array(
		array(
			'icon'  => 'value-trust',
			'title' => __( 'Trust', 'estatein' ),
			'text'  => __( 'Trust is the cornerstone of every successful real estate transaction.', 'estatein' ),
		),
		array(
			'icon'  => 'value-excellence',
			'title' => __( 'Excellence', 'estatein' ),
			'text'  => __( 'We set the bar high for ourselves. From the properties we list to the services we provide.', 'estatein' ),
		),
		array(
			'icon'  => 'value-client',
			'title' => __( 'Client-Centric', 'estatein' ),
			'text'  => __( 'Your dreams and needs are at the center of our universe. We listen, understand.', 'estatein' ),
		),
		array(
			'icon'  => 'value-commitment',
			'title' => __( 'Our Commitment', 'estatein' ),
			'text'  => __( 'We are dedicated to providing you with the highest level of service, professionalism, and support.', 'estatein' ),
		),
	)
);

$estatein_achievements = apply_filters(
	'estatein_about_achievements',
	array(
		array(
			'title' => __( '3+ Years of Excellence', 'estatein' ),
			'text'  => __( 'With over 3 years in the industry, we\'ve amassed a wealth of knowledge and experience, becoming a go-to resource for all things real estate.', 'estatein' ),
		),
		array(
			'title' => __( 'Happy Clients', 'estatein' ),
			'text'  => __( 'Our greatest achievement is the satisfaction of our clients. Their success stories fuel our passion for what we do.', 'estatein' ),
		),
		array(
			'title' => __( 'Industry Recognition', 'estatein' ),
			'text'  => __( 'We\'ve earned the respect of our peers and industry leaders, with accolades and awards that reflect our commitment to excellence.', 'estatein' ),
		),
	)
);

$estatein_steps = apply_filters(
	'estatein_about_steps',
	array(
		array(
			'title' => __( 'Discover a World of Possibilities', 'estatein' ),
			'text'  => __( 'Your journey begins with exploring our carefully curated property listings. Use our intuitive search tools to filter properties based on your preferences, including location, type, size, and budget.', 'estatein' ),
		),
		array(
			'title' => __( 'Narrowing Down Your Choices', 'estatein' ),
			'text'  => __( 'Once you\'ve found properties that catch your eye, save them to your account or make a shortlist. This allows you to compare and revisit your favorites as you make your decision.', 'estatein' ),
		),
		array(
			'title' => __( 'Personalized Guidance', 'estatein' ),
			'text'  => __( 'Have questions about a property or need more information? Our dedicated team of real estate experts is just a call or message away.', 'estatein' ),
		),
		array(
			'title' => __( 'See It for Yourself', 'estatein' ),
			'text'  => __( 'Arrange viewings of the properties you\'re interested in. We\'ll coordinate with the property owners and accompany you to ensure you get a firsthand look at your potential new home.', 'estatein' ),
		),
		array(
			'title' => __( 'Making Informed Decisions', 'estatein' ),
			'text'  => __( 'Before making an offer, our team will assist you with due diligence, including property inspections, legal checks, and market analysis. We want you to be fully informed and confident in your choice.', 'estatein' ),
		),
		array(
			'title' => __( 'Getting the Best Deal', 'estatein' ),
			'text'  => __( 'We\'ll help you negotiate the best terms and prepare your offer. Our goal is to ensure the property at the right price and on favorable terms.', 'estatein' ),
		),
	)
);

$estatein_team = new WP_Query(
	array(
		'post_type'      => 'team_member',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);

$estatein_clients = new WP_Query(
	array(
		'post_type'      => 'client',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);
?>

<main id="main-content">

	<section class="o-container o-section c-about-hero" aria-labelledby="about-hero-title">
		<div class="c-about-hero__content">
			<?php
			estatein_the_component(
				'section-header',
				array(
					'id'    => 'about-hero-title',
					'title' => get_the_title(),
					'level' => 'h1',
				)
			);
			?>
			<div class="u-text-muted"><?php the_content(); ?></div>
			<ul class="c-about-hero__stats">
				<?php foreach ( $estatein_stats as $estatein_stat ) : ?>
					<li class="c-stat">
						<span class="c-stat__value"><?php echo esc_html( $estatein_stat['value'] ); ?></span>
						<span class="c-stat__label"><?php echo esc_html( $estatein_stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="c-about-hero__media">
				<?php the_post_thumbnail( 'estatein-hero', array( 'loading' => 'eager' ) ); ?>
			</div>
		<?php endif; ?>
	</section>

	<section class="o-container o-section c-values" aria-labelledby="values-title">
		<?php
		estatein_the_component(
			'section-header',
			array(
				'id'    => 'values-title',
				'title' => __( 'Our Values', 'estatein' ),
				'intro' => __( 'Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.', 'estatein' ),
			)
		);
		?>
		<ul class="c-values__grid">
			<?php foreach ( $estatein_values as $estatein_value ) : ?>
				<li class="c-value-card">
					<span class="c-value-card__head">
						<span class="c-icon-circle c-value-card__icon"><?php estatein_icon( $estatein_value['icon'] ); ?></span>
						<span class="c-value-card__title"><?php echo esc_html( $estatein_value['title'] ); ?></span>
					</span>
					<span class="c-value-card__text"><?php echo esc_html( $estatein_value['text'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="o-container o-section" aria-labelledby="achievements-title">
		<?php
		estatein_the_component(
			'section-header',
			array(
				'id'    => 'achievements-title',
				'title' => __( 'Our Achievements', 'estatein' ),
				'intro' => __( 'Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.', 'estatein' ),
			)
		);
		?>
		<ul class="c-achievements">
			<?php foreach ( $estatein_achievements as $estatein_item ) : ?>
				<li class="c-card c-achievement-card">
					<h3 class="c-achievement-card__title"><?php echo esc_html( $estatein_item['title'] ); ?></h3>
					<p class="u-text-muted"><?php echo esc_html( $estatein_item['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="o-container o-section" aria-labelledby="steps-title">
		<?php
		estatein_the_component(
			'section-header',
			array(
				'id'    => 'steps-title',
				'title' => __( 'Navigating the Estatein Experience', 'estatein' ),
				'intro' => __( 'At Estatein, we\'ve designed a straightforward process to help you find and purchase your dream property with ease. Here\'s a step-by-step guide to how it all works.', 'estatein' ),
			)
		);
		?>
		<ol class="c-steps">
			<?php foreach ( $estatein_steps as $estatein_index => $estatein_step ) : ?>
				<li class="c-step-card">
					<span class="c-step-card__label">
						<?php
						echo esc_html(
							sprintf(
								/* translators: %s: zero-padded step number. */
								__( 'Step %s', 'estatein' ),
								str_pad( (string) ( $estatein_index + 1 ), 2, '0', STR_PAD_LEFT )
							)
						);
						?>
					</span>
					<span class="c-step-card__body">
						<span class="c-step-card__title"><?php echo esc_html( $estatein_step['title'] ); ?></span>
						<span class="c-step-card__text"><?php echo esc_html( $estatein_step['text'] ); ?></span>
					</span>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php if ( $estatein_team->have_posts() ) : ?>
		<section class="o-container o-section" aria-labelledby="team-title">
			<?php
			estatein_the_component(
				'section-header',
				array(
					'id'    => 'team-title',
					'title' => __( 'Meet the Estatein Team', 'estatein' ),
					'intro' => __( 'At Estatein, our success is driven by the dedication and expertise of our team. Get to know the people behind our mission to make your real estate dreams a reality.', 'estatein' ),
				)
			);
			?>
			<ul class="c-team">
				<?php
				while ( $estatein_team->have_posts() ) {
					$estatein_team->the_post();
					$estatein_member_id = (int) get_the_ID();
					$estatein_role      = estatein_meta( 'role', $estatein_member_id );
					$estatein_profile   = estatein_meta( 'profile_url', $estatein_member_id );
					$estatein_email     = estatein_meta( 'email', $estatein_member_id );
					?>
					<li class="c-card c-team-card">
						<div class="c-team-card__media">
							<?php the_post_thumbnail( 'estatein-portrait', array( 'loading' => 'lazy' ) ); ?>
							<?php if ( '' !== $estatein_profile ) : ?>
								<a class="c-team-card__badge" href="<?php echo esc_url( $estatein_profile ); ?>" rel="noopener noreferrer" target="_blank">
									<span class="u-visually-hidden"><?php echo esc_html( sprintf( /* translators: %s: team member name. */ __( '%s on social media', 'estatein' ), get_the_title() ) ); ?></span>
									<?php estatein_icon( 'twitter' ); ?>
								</a>
							<?php endif; ?>
						</div>
						<div class="c-team-card__body">
							<h3 class="c-team-card__name"><?php the_title(); ?></h3>
							<?php if ( '' !== $estatein_role ) : ?>
								<p class="c-team-card__role"><?php echo esc_html( $estatein_role ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( '' !== $estatein_email && is_email( $estatein_email ) ) : ?>
							<a class="c-team-card__hello" href="<?php echo esc_url( 'mailto:' . $estatein_email ); ?>">
								<span><?php esc_html_e( 'Say Hello 👋', 'estatein' ); ?></span>
								<?php estatein_icon( 'send' ); ?>
							</a>
						<?php endif; ?>
					</li>
					<?php
				}
				wp_reset_postdata();
				?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( $estatein_clients->have_posts() ) : ?>
		<section class="o-container o-section" aria-labelledby="clients-title">
			<?php
			estatein_the_component(
				'section-header',
				array(
					'id'    => 'clients-title',
					'title' => __( 'Our Valued Clients', 'estatein' ),
					'intro' => __( 'At Estatein, we have had the privilege of working with a diverse range of clients across various industries. Here are some of the clients we\'ve had the pleasure of serving.', 'estatein' ),
				)
			);
			?>
			<div class="c-carousel" data-carousel>
				<div class="c-carousel__track c-carousel__track--pair" data-carousel-track>
					<?php
					while ( $estatein_clients->have_posts() ) {
						$estatein_clients->the_post();
						$estatein_client_id = (int) get_the_ID();
						$estatein_since     = estatein_meta( 'since', $estatein_client_id );
						$estatein_website   = estatein_meta( 'website', $estatein_client_id );
						$estatein_domain    = estatein_meta( 'domain', $estatein_client_id );
						$estatein_category  = estatein_meta( 'category', $estatein_client_id );
						?>
						<article class="c-card c-client-card">
							<header class="c-client-card__head">
								<div>
									<?php if ( '' !== $estatein_since ) : ?>
										<p class="c-client-card__since">
											<?php
											/* translators: %s: year. */
											echo esc_html( sprintf( __( 'Since %s', 'estatein' ), $estatein_since ) );
											?>
										</p>
									<?php endif; ?>
									<h3 class="c-client-card__name"><?php the_title(); ?></h3>
								</div>
								<?php if ( '' !== $estatein_website ) : ?>
									<a class="c-btn c-btn--tertiary" href="<?php echo esc_url( $estatein_website ); ?>" rel="noopener noreferrer" target="_blank">
										<?php esc_html_e( 'Visit Website', 'estatein' ); ?>
									</a>
								<?php endif; ?>
							</header>

							<dl class="c-client-card__meta">
								<?php if ( '' !== $estatein_domain ) : ?>
									<div>
										<dt><?php esc_html_e( 'Domain', 'estatein' ); ?></dt>
										<dd><?php echo esc_html( $estatein_domain ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $estatein_category ) : ?>
									<div>
										<dt><?php esc_html_e( 'Category', 'estatein' ); ?></dt>
										<dd><?php echo esc_html( $estatein_category ); ?></dd>
									</div>
								<?php endif; ?>
							</dl>

							<blockquote class="c-client-card__quote">
								<p class="c-client-card__quote-label"><?php esc_html_e( 'What They Said 🤗', 'estatein' ); ?></p>
								<?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?>
							</blockquote>
						</article>
						<?php
					}
					wp_reset_postdata();
					?>
				</div>
				<?php
				estatein_the_component(
					'carousel-controls',
					array(
						'total' => (int) $estatein_clients->post_count,
						'label' => __( 'clients', 'estatein' ),
					)
				);
				?>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer();
