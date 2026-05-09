<?php
/**
 * Front Page Template — Home
 *
 * @package DalatVibe
 */

get_header();

// Fetch curated places for horizontal scroll.
$curated_query = new WP_Query( array(
	'post_type'      => 'dalat_place',
	'posts_per_page' => 10,
	'post_status'    => 'publish',
	'meta_key'       => '_place_rating',
	'orderby'        => 'meta_value_num',
	'order'          => 'DESC',
) );

// Fetch local eats (Street Food + Restaurant categories).
$eats_query = new WP_Query( array(
	'post_type'      => 'dalat_place',
	'posts_per_page' => 6,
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

<!-- ======== HERO SECTION ======== -->
<section class="dv-hero">
	<div class="dv-hero__bg">
		<img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero_premium.png" alt="Dalat Highlands" />
	</div>
	<div class="dv-hero__content dv-container">
		<div class="dv-hero__grid">
			<!-- Left: Text -->
			<div class="dv-hero__text animate-fade-in-up">
				<p class="dv-hero__label">🌿 Da Lat Highlands</p>
				<h1 class="dv-hero__title" data-i18n="hero.title">Discover the
Misty Highlands</h1>
				<p class="dv-hero__subtitle" data-i18n="hero.subtitle">Dalat: The Marvelous Essence of a Blessed Land.</p>
				<div class="dv-hero__actions">
					<a href="<?php echo esc_url( home_url( '/ai-recs/' ) ); ?>" class="dv-btn dv-btn-white">
						<i data-lucide="sparkles" class="dv-icon-sm"></i>
						<span data-i18n="sections.viewAllRecs">View All Recommendations</span>
					</a>
					<a href="<?php echo esc_url( home_url( '/weather/' ) ); ?>" class="dv-btn" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);">
						<i data-lucide="cloud-sun" class="dv-icon-sm"></i>
						<span data-i18n="weather.title">Weather Forecast</span>
					</a>
				</div>
			</div>

			<!-- Right: Weather Column (loaded via JS) -->
			<div class="dv-hero__weather" id="dv-hero-weather">
				<div class="dv-weather-col" id="dv-weather-column">
					<div class="dv-weather-col__icon animate-float" id="dv-wc-icon"></div>
					<p class="dv-weather-col__temp" id="dv-wc-temp">--°C</p>
					<p class="dv-weather-col__desc" id="dv-wc-desc" data-i18n="weather.loading">Loading...</p>
					<div class="dv-weather-col__stats">
						<div><i data-lucide="droplets" class="dv-icon-sm"></i> <span id="dv-wc-humidity">--%</span></div>
						<div><i data-lucide="wind" class="dv-icon-sm"></i> <span id="dv-wc-wind">-- m/s</span></div>
					</div>
					<p class="dv-weather-col__tip" id="dv-wc-tip"></p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ======== CURATED SECTION ======== -->
<?php if ( $curated_query->have_posts() ) : ?>
<section class="dv-section">
	<div class="dv-container">
		<div class="dv-section__header">
			<div>
				<p class="dv-section__label" data-i18n="sections.aiPicks">AI Picks</p>
				<h2 class="dv-section__title" data-i18n="sections.forecastCuration">Forecast-Based Curation: Today's Perfect Match</h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/ai-recs/' ) ); ?>" class="dv-section__link">
				<span data-i18n="sections.viewAllRecs">View All Recommendations</span>
				<i data-lucide="arrow-right" class="dv-icon-sm"></i>
			</a>
		</div>
		<div class="dv-scroll-row">
			<?php while ( $curated_query->have_posts() ) : $curated_query->the_post();
				$place_data = dalatvibe_get_place_data( get_the_ID() );
				include locate_template( 'template-parts/place-card.php' );
			endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ======== LOCAL EATS SECTION ======== -->
<?php if ( $eats_query->have_posts() ) : ?>
<section class="dv-section" style="background:#f8f9fa;">
	<div class="dv-container">
		<div class="dv-section__header">
			<div>
				<p class="dv-section__label" data-i18n="sections.localFavorites">Local Favorites</p>
				<h2 class="dv-section__title" data-i18n="sections.localGemsTitle">The Dalat Palate: Hidden Local Gems</h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/local-eats/' ) ); ?>" class="dv-section__link">
				<span data-i18n="sections.discoverLocalEats">Discover Local Eats</span>
				<i data-lucide="arrow-right" class="dv-icon-sm"></i>
			</a>
		</div>
		<div class="dv-eats-grid">
			<?php while ( $eats_query->have_posts() ) : $eats_query->the_post();
				$place = dalatvibe_get_place_data( get_the_ID() );
				if ( ! $place ) continue;
			?>
			<a href="<?php echo esc_url( home_url( '/place/' . $place['id'] . '/' ) ); ?>" class="dv-eat-card">
				<div class="dv-eat-card__img">
					<img src="<?php echo esc_url( $place['imagePath'] ); ?>" alt="<?php echo esc_attr( $place['title'] ); ?>" loading="lazy" />
				</div>
				<div class="dv-eat-card__info">
					<h3 class="dv-eat-card__name"><?php echo esc_html( $place['title'] ); ?></h3>
					<p class="dv-eat-card__location">
						<i data-lucide="map-pin" class="dv-icon-xs"></i>
						<?php echo esc_html( $place['location'] ); ?>
					</p>
					<?php if ( $place['rating'] > 0 ) : ?>
					<div class="dv-eat-card__rating">
						<i data-lucide="star" class="dv-icon-xs" style="color:#f59e0b;"></i>
						<?php echo esc_html( $place['rating'] ); ?> (<?php echo esc_html( $place['reviewCount'] ); ?>)
					</div>
					<?php endif; ?>
				</div>
			</a>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ======== MAP SECTION ======== -->
<section class="dv-section">
	<div class="dv-container">
		<div class="dv-map-section">
			<p class="dv-section__label" data-i18n="sections.location" style="color:rgba(255,255,255,.5);">Location</p>
			<h2 data-i18n="sections.exploreCity">Explore Dalat City</h2>
			<p data-i18n="sections.mapDescription">Interactive Map of Key Locations & Attractions</p>
			<div class="dv-map-embed">
				<iframe
					src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d62498.0!2d108.43!3d11.94!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317112fef20988b1%3A0xad5f228b672bf930!2sDa%20Lat%2C%20Lam%20Dong!5e0!3m2!1sen!2s!4v1704067200000"
					allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
				></iframe>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
