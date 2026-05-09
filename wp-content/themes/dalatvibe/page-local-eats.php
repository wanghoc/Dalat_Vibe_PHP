<?php
/**
 * Template Name: Local Eats Page
 *
 * @package DalatVibe
 */

get_header();

$eats_query = new WP_Query( array(
	'post_type'      => 'dalat_place',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'tax_query'      => array( array(
		'taxonomy' => 'place_category',
		'field'    => 'slug',
		'terms'    => array( 'street-food', 'restaurant', 'cafe' ),
	) ),
	'meta_key'       => '_place_rating',
	'orderby'        => 'meta_value_num',
	'order'          => 'DESC',
) );
?>

<main class="dv-local-eats-page" style="padding-top:calc(var(--nav-h) + 2rem);padding-bottom:4rem;">
	<div class="dv-container">
		<div style="text-align:center;margin-bottom:3rem;">
			<h1 class="font-tenor" data-i18n="nav.dining">Local Eats</h1>
			<p style="color:var(--color-muted);margin-top:.5rem;" data-i18n="sections.localGemsTitle">The Dalat Palate: Hidden Local Gems</p>
		</div>

		<?php if ( $eats_query->have_posts() ) : ?>
		<div class="dv-eats-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.5rem;">
			<?php while ( $eats_query->have_posts() ) : $eats_query->the_post();
				$place = dalatvibe_get_place_data( get_the_ID() );
				if ( ! $place ) continue;
			?>
			<a href="<?php echo esc_url( home_url( '/place/' . $place['id'] . '/' ) ); ?>" class="dv-eat-card">
				<div class="dv-eat-card__img" style="width:100px;height:100px;">
					<img src="<?php echo esc_url( $place['imagePath'] ); ?>" alt="<?php echo esc_attr( $place['title'] ); ?>" loading="lazy" />
				</div>
				<div class="dv-eat-card__info">
					<h3 class="dv-eat-card__name" style="font-size:1.125rem;"><?php echo esc_html( $place['title'] ); ?></h3>
					<span class="dv-tag" style="display:inline-block;margin-bottom:.5rem;background:rgba(0,0,0,.05);color:var(--color-dark);"><?php echo esc_html( $place['category']['name'] ); ?></span>
					<p class="dv-eat-card__location">
						<i data-lucide="map-pin" class="dv-icon-xs"></i>
						<?php echo esc_html( $place['location'] ); ?>
					</p>
					<?php if ( $place['rating'] > 0 ) : ?>
					<div class="dv-eat-card__rating">
						<i data-lucide="star" class="dv-icon-xs" style="color:#f59e0b;fill:#f59e0b;"></i>
						<?php echo esc_html( $place['rating'] ); ?> (<?php echo esc_html( $place['reviewCount'] ); ?>)
					</div>
					<?php endif; ?>
				</div>
			</a>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<?php else : ?>
			<p style="text-align:center;">No places found.</p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
