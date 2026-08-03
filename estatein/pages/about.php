<?php
/**
 * Template Name: About Page
 *
 * @package Estatein
 */

get_header();
?>

<section class="section journey" id="our-journey">
	<div class="container journey__inner">
		<div class="journey__content">
			<?php
			estatein_component(
				'section/heading',
				array(
					'title' => __( 'Our Journey', 'estatein' ),
					'lead'  => __( 'Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary. Over the years, we\'ve expanded our reach, forged valuable partnerships, and gained the trust of countless clients.', 'estatein' ),
					'tag'   => 'h1',
				)
			);
			?>
			<ul class="stats stats--boxed stats--flush">
				<?php foreach ( estatein_stats() as $stat ) : ?>
					<li class="stats__item">
						<span class="stats__value"><?php echo esc_html( $stat['value'] ); ?></span>
						<span class="stats__label"><?php echo esc_html( $stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="journey__media">
			<img src="<?php echo esc_url( estatein_img( 'about-journey' ) ); ?>" alt="">
		</div>
	</div>
</section>

<section class="section values">
	<div class="container values__inner">
		<div class="values__intro">
			<?php
			estatein_component(
				'section/heading',
				array(
					'title' => __( 'Our Values', 'estatein' ),
					'lead'  => __( 'Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.', 'estatein' ),
				)
			);
			?>
		</div>
		<div class="values__grid">
			<?php
			foreach ( estatein_values() as $value ) {
				estatein_component( 'card/value', $value );
			}
			?>
		</div>
	</div>
</section>

<section class="section achievements" id="achievements">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Our Achievements', 'estatein' ),
				'lead'  => __( 'Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.', 'estatein' ),
			)
		);
		?>
		<div class="grid grid--3">
			<?php
			foreach ( estatein_achievements() as $achievement ) {
				estatein_component( 'card/achievement', $achievement );
			}
			?>
		</div>
	</div>
</section>

<section class="section process" id="process">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Navigating the Estatein Experience', 'estatein' ),
				'lead'  => __( 'At Estatein, we\'ve designed a straightforward process to help you find and purchase your dream property with ease. Here\'s a step-by-step guide to how it all works.', 'estatein' ),
			)
		);
		?>
		<div class="grid grid--3">
			<?php
			foreach ( estatein_steps() as $step ) {
				estatein_component( 'card/step', $step );
			}
			?>
		</div>
	</div>
</section>

<section class="section team" id="team">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Meet the Estatein Team', 'estatein' ),
				'lead'  => __( 'At Estatein, our success is driven by the dedication and expertise of our team. Get to know the people behind our mission to make your real estate dreams a reality.', 'estatein' ),
			)
		);
		?>
		<div class="grid grid--4">
			<?php
			$team_query = new WP_Query(
				array(
					'post_type'      => 'team_member',
					'posts_per_page' => 8,
				)
			);

			if ( $team_query->have_posts() ) :
				while ( $team_query->have_posts() ) :
					$team_query->the_post();
					estatein_component(
						'card/team',
						array(
							'name'       => get_the_title(),
							'role'       => estatein_field( 'role', get_the_ID() ),
							'image'      => get_the_post_thumbnail_url( get_the_ID(), 'estatein_property' ),
							'social_url' => estatein_field( 'social_url', get_the_ID(), '#' ),
						)
					);
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( estatein_team() as $member ) {
					estatein_component( 'card/team', $member );
				}
			endif;
			?>
		</div>
	</div>
</section>

<section class="section clients" id="clients">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Our Valued Clients', 'estatein' ),
				'lead'  => __( 'At Estatein, we have had the privilege of working with a diverse range of clients across various industries. Here are some of the clients we\'ve had the pleasure of serving', 'estatein' ),
			)
		);
		?>
		<div class="carousel-track carousel-track--2" id="clients-track">
			<?php
			foreach ( estatein_clients() as $client ) {
				estatein_component( 'card/client', $client );
			}
			?>
		</div>
		<?php
		estatein_component(
			'nav/carousel-nav',
			array(
				'target'  => '#clients-track',
				'current' => 1,
				'total'   => 10,
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
