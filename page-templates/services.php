<?php
/**
 * Template Name: Services
 * Template Post Type: page
 *
 * Figma (`104:10350`): page hero ("Elevate Your Real Estate Experience")
 * → reused feature strip → three service blocks, each a section header,
 * a grid of icon cards and a promo tile. The last block uses the split
 * layout (header + promo left, 2×2 cards right). CTA + footer are global.
 *
 * All copy carries the design defaults and is filterable via
 * `estatein_services_blocks` — swap for meta/CPT data when needed.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();
the_post();

$estatein_learn_more = (string) get_permalink();

/**
 * Service blocks rendered on the Services page.
 *
 * @param array<int, array{
 *     id: string,
 *     title: string,
 *     intro: string,
 *     layout: string,
 *     items: array<int, array{icon: string, title: string, text: string}>,
 *     promo: array{title: string, text: string, url: string},
 * }> $blocks Service blocks.
 */
$estatein_blocks = apply_filters(
	'estatein_services_blocks',
	array(
		array(
			'id'     => 'selling',
			'title'  => __( 'Unlock Property Value', 'estatein' ),
			'intro'  => __( 'Selling your property should be a rewarding experience, and at Estatein, we make sure it is. Our Property Selling Service is designed to maximize the value of your property, ensuring you get the best deal possible. Explore the categories below to see how we can help you at every step of your selling journey.', 'estatein' ),
			'layout' => 'wide',
			'items'  => array(
				array(
					'icon'  => 'service-valuation',
					'title' => __( 'Valuation Mastery', 'estatein' ),
					'text'  => __( 'Discover the true worth of your property with our expert valuation services.', 'estatein' ),
				),
				array(
					'icon'  => 'service-marketing',
					'title' => __( 'Strategic Marketing', 'estatein' ),
					'text'  => __( 'Selling a property requires more than just a listing; it demands a strategic marketing approach.', 'estatein' ),
				),
				array(
					'icon'  => 'service-negotiation',
					'title' => __( 'Negotiation Wizardry', 'estatein' ),
					'text'  => __( 'Negotiating the best deal is an art, and our negotiation experts are masters of it.', 'estatein' ),
				),
				array(
					'icon'  => 'service-closing',
					'title' => __( 'Closing Success', 'estatein' ),
					'text'  => __( 'A successful sale is not complete until the closing. We guide you through the intricate closing process.', 'estatein' ),
				),
			),
			'promo'  => array(
				'title' => __( 'Unlock the Value of Your Property Today', 'estatein' ),
				'text'  => __( 'Ready to unlock the true value of your property? Explore our Property Selling Service categories and let us help you achieve the best deal possible for your valuable asset.', 'estatein' ),
				'url'   => $estatein_learn_more . '#selling',
			),
		),
		array(
			'id'     => 'management',
			'title'  => __( 'Effortless Property Management', 'estatein' ),
			'intro'  => __( 'Owning a property should be a pleasure, not a hassle. Estatein\'s Property Management Service takes the stress out of property ownership, offering comprehensive solutions tailored to your needs. Explore the categories below to see how we can make property management effortless for you.', 'estatein' ),
			'layout' => 'wide',
			'items'  => array(
				array(
					'icon'  => 'service-tenant',
					'title' => __( 'Tenant Harmony', 'estatein' ),
					'text'  => __( 'Our Tenant Management services ensure that your tenants have a smooth and reducing vacancies.', 'estatein' ),
				),
				array(
					'icon'  => 'service-maintenance',
					'title' => __( 'Maintenance Ease', 'estatein' ),
					'text'  => __( 'Say goodbye to property maintenance headaches. We handle all aspects of property upkeep.', 'estatein' ),
				),
				array(
					'icon'  => 'service-financial',
					'title' => __( 'Financial Peace of Mind', 'estatein' ),
					'text'  => __( 'Managing property finances can be complex. Our financial experts take care of rent collection.', 'estatein' ),
				),
				array(
					'icon'  => 'service-legal',
					'title' => __( 'Legal Guardian', 'estatein' ),
					'text'  => __( 'Stay compliant with property laws and regulations effortlessly.', 'estatein' ),
				),
			),
			'promo'  => array(
				'title' => __( 'Experience Effortless Property Management', 'estatein' ),
				'text'  => __( 'Ready to experience hassle-free property management? Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.', 'estatein' ),
				'url'   => $estatein_learn_more . '#management',
			),
		),
		array(
			'id'     => 'investments',
			'title'  => __( 'Smart Investments, Informed Decisions', 'estatein' ),
			'intro'  => __( 'Building a real estate portfolio requires a strategic approach. Estatein\'s Investment Advisory Service empowers you to make smart investments and informed decisions.', 'estatein' ),
			'layout' => 'split',
			'items'  => array(
				array(
					'icon'  => 'service-market',
					'title' => __( 'Market Insight', 'estatein' ),
					'text'  => __( 'Stay ahead of market trends with our expert Market Analysis. We provide in-depth insights into real estate market conditions.', 'estatein' ),
				),
				array(
					'icon'  => 'service-roi',
					'title' => __( 'ROI Assessment', 'estatein' ),
					'text'  => __( 'Make investment decisions with confidence. Our ROI Assessment services evaluate the potential returns on your investments.', 'estatein' ),
				),
				array(
					'icon'  => 'service-strategy',
					'title' => __( 'Customized Strategies', 'estatein' ),
					'text'  => __( 'Every investor is unique, and so are their goals. We develop Customized Investment Strategies tailored to your specific needs.', 'estatein' ),
				),
				array(
					'icon'  => 'service-diversification',
					'title' => __( 'Diversification Mastery', 'estatein' ),
					'text'  => __( 'Diversify your real estate portfolio effectively. Our experts guide you in spreading your investments across various property types and locations.', 'estatein' ),
				),
			),
			'promo'  => array(
				'title' => __( 'Unlock Your Investment Potential', 'estatein' ),
				'text'  => __( 'Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.', 'estatein' ),
				'url'   => $estatein_learn_more . '#investments',
			),
		),
	)
);
?>

<main id="main-content">

	<?php
	estatein_the_component(
		'page-hero',
		array(
			'title' => get_the_title(),
			'intro' => has_excerpt()
				? get_the_excerpt()
				: __( 'Welcome to Estatein, where your real estate aspirations meet expert guidance. Explore our comprehensive range of services, each designed to cater to your unique needs and dreams.', 'estatein' ),
			'flush' => true,
		)
	);

	get_template_part( 'template-parts/sections/feature-cards' );

	foreach ( $estatein_blocks as $estatein_block ) {
		get_template_part( 'template-parts/sections/service-block', null, $estatein_block );
	}
	?>

	<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
		<section class="o-container o-section c-services-content">
			<?php the_content(); ?>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer();
