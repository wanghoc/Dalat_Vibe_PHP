<?php
/**
 * Template Name: AI Recommendations Page
 *
 * @package DalatVibe
 */

get_header();

// Fetch top rated places
$curated_query = new WP_Query( array(
	'post_type'      => 'dalat_place',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'meta_key'       => '_place_rating',
	'orderby'        => 'meta_value_num',
	'order'          => 'DESC',
) );
?>

<main class="dv-ai-recs-page" style="padding-top:calc(var(--nav-h) + 2rem);padding-bottom:4rem;">
	<div class="dv-container">
		<div style="text-align:center;margin-bottom:3rem;">
			<p class="dv-section__label" data-i18n="sections.aiPicks">AI Picks</p>
			<h1 class="font-tenor" data-i18n="nav.curation">Forecast-Based Curation</h1>
			<p style="color:var(--color-muted);margin-top:.5rem;">Explore our top curated destinations across Dalat.</p>
		</div>

		<?php if ( $curated_query->have_posts() ) : ?>
		<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:2rem;">
			<?php while ( $curated_query->have_posts() ) : $curated_query->the_post();
				$place_data = dalatvibe_get_place_data( get_the_ID() );
				include locate_template( 'template-parts/place-card.php' );
			endwhile; wp_reset_postdata(); ?>
		</div>
		<?php else : ?>
			<p style="text-align:center;">No places found.</p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
