<?php
/**
 * Single Place Template
 *
 * @package DalatVibe
 */

get_header();

$place = dalatvibe_get_place_data( get_the_ID() );
if ( ! $place ) {
	echo '<div class="dv-container" style="padding-top:120px;">Place not found.</div>';
	get_footer();
	exit;
}

// Ensure CSS is enqueued. (Handled in functions.php based on is_singular('dalat_place'))
?>

<main class="dv-detail-page">
	<!-- Hero Image -->
	<div class="dv-detail-hero">
		<img src="<?php echo esc_url( $place['imagePath'] ); ?>" alt="<?php echo esc_attr( $place['title'] ); ?>" class="dv-detail-hero__img" />
		<div class="dv-detail-hero__overlay"></div>
		<button class="dv-detail-back" onclick="history.back()"><i data-lucide="arrow-left" class="dv-icon-md"></i></button>
		
		<div class="dv-detail-hero__content dv-container">
			<div class="dv-detail-hero__tags">
				<?php if ( ! empty( $place['category']['name'] ) ) : ?>
					<span class="dv-tag"><?php echo esc_html( $place['category']['name'] ); ?></span>
				<?php endif; ?>
				<?php if ( $place['indoorSuitable'] ) : ?>
					<span class="dv-tag dv-tag-indoor"><i data-lucide="home" class="dv-icon-xs"></i> Indoor Friendly</span>
				<?php endif; ?>
			</div>
			
			<h1 class="font-tenor dv-detail-title" data-title-en="<?php echo esc_attr( $place['title'] ); ?>" data-title-vi="<?php echo esc_attr( $place['titleVi'] ); ?>"><?php echo esc_html( $place['title'] ); ?></h1>
			
			<div class="dv-detail-meta">
				<div class="dv-detail-meta-item">
					<i data-lucide="map-pin" class="dv-icon-sm"></i>
					<span data-location-en="<?php echo esc_attr( $place['location'] ); ?>" data-location-vi="<?php echo esc_attr( $place['locationVi'] ); ?>"><?php echo esc_html( $place['location'] ); ?></span>
				</div>
				<?php if ( $place['rating'] > 0 ) : ?>
				<div class="dv-detail-meta-item">
					<i data-lucide="star" class="dv-icon-sm" style="color:#fbbf24;fill:#fbbf24;"></i>
					<span><?php echo esc_html( $place['rating'] ); ?> (<?php echo esc_html( $place['reviewCount'] ); ?> Reviews)</span>
				</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Floating Action Button: Favorite -->
		<button class="dv-detail-fav-btn dv-place-card__fav" data-place-id="<?php echo esc_attr( $place['id'] ); ?>" onclick="DalatVibeCards.toggleFavorite(this)">
			<i data-lucide="heart" class="dv-icon-md"></i>
		</button>
	</div>

	<div class="dv-container dv-detail-grid">
		<!-- Left Column: Content -->
		<div class="dv-detail-main">
			<!-- AI Tip Box -->
			<?php if ( ! empty( $place['designerTip'] ) ) : ?>
			<div class="dv-ai-tip">
				<div class="dv-ai-tip__header">
					<i data-lucide="sparkles" class="dv-icon-sm"></i>
					<h3 class="font-tenor" data-i18n="detail.aiTip">AI's Tip</h3>
				</div>
				<p><?php echo esc_html( $place['designerTip'] ); ?></p>
			</div>
			<?php endif; ?>

			<!-- Description -->
			<section class="dv-detail-section">
				<h2 class="font-tenor dv-detail-heading" data-i18n="detail.about">About</h2>
				<div class="dv-detail-desc" data-desc-en="<?php echo esc_attr( $place['description'] ); ?>" data-desc-vi="<?php echo esc_attr( $place['descriptionVi'] ); ?>">
					<?php echo wpautop( esc_html( $place['description'] ) ); ?>
				</div>
			</section>

			<!-- Map -->
			<?php if ( ! empty( $place['googleMapsLink'] ) ) : ?>
			<section class="dv-detail-section">
				<h2 class="font-tenor dv-detail-heading" data-i18n="detail.location">Location</h2>
				<div class="dv-detail-map">
					<!-- Fake map embed since we only have the maps link -->
					<iframe width="100%" height="300" style="border:0;border-radius:var(--radius);" loading="lazy" allowfullscreen 
						src="https://www.google.com/maps?q=<?php echo esc_attr( $place['latitude'] ); ?>,<?php echo esc_attr( $place['longitude'] ); ?>&z=15&output=embed">
					</iframe>
				</div>
			</section>
			<?php endif; ?>

			<!-- Reviews Section -->
			<section class="dv-detail-section">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
					<h2 class="font-tenor dv-detail-heading" style="margin:0;" data-i18n="detail.reviews">Reviews</h2>
					<button class="dv-btn dv-btn-outline" id="dv-write-review-btn"><i data-lucide="edit-2" class="dv-icon-sm"></i> <span data-i18n="detail.writeReview">Write a Review</span></button>
				</div>
				
				<div id="dv-reviews-list" class="dv-reviews-list">
					<!-- Reviews will be loaded via JS -->
					<p style="color:var(--color-muted);"><i data-lucide="loader-2" class="dv-icon-sm" style="animation:spin 1s linear infinite;"></i> Loading reviews...</p>
				</div>
			</section>
		</div>

		<!-- Right Column: Sidebar -->
		<aside class="dv-detail-sidebar">
			<div class="dv-sidebar-card">
				<h3 class="font-tenor dv-sidebar-title">Information</h3>
				
				<?php if ( ! empty( $place['openingHours'] ) ) : ?>
				<div class="dv-info-row">
					<i data-lucide="clock" class="dv-icon-sm"></i>
					<div>
						<p class="dv-info-label" data-i18n="detail.hours">Hours</p>
						<p class="dv-info-val"><?php echo esc_html( $place['openingHours'] ); ?></p>
					</div>
				</div>
				<?php endif; ?>

				<?php if ( ! empty( $place['phone'] ) ) : ?>
				<div class="dv-info-row">
					<i data-lucide="phone" class="dv-icon-sm"></i>
					<div>
						<p class="dv-info-label" data-i18n="detail.call">Call</p>
						<p class="dv-info-val"><?php echo esc_html( $place['phone'] ); ?></p>
					</div>
				</div>
				<?php endif; ?>

				<div class="dv-info-row">
					<i data-lucide="map" class="dv-icon-sm"></i>
					<div>
						<p class="dv-info-label" data-i18n="detail.location">Address</p>
						<p class="dv-info-val"><?php echo esc_html( $place['location'] ); ?></p>
					</div>
				</div>

				<div class="dv-sidebar-actions">
					<?php if ( ! empty( $place['googleMapsLink'] ) ) : ?>
					<a href="<?php echo esc_url( $place['googleMapsLink'] ); ?>" target="_blank" class="dv-btn dv-btn-primary" style="width:100%;justify-content:center;">
						<i data-lucide="navigation" class="dv-icon-sm"></i> <span data-i18n="detail.getDirections">Get Directions</span>
					</a>
					<?php endif; ?>
					<button class="dv-btn dv-btn-outline" style="width:100%;justify-content:center;" onclick="navigator.clipboard.writeText(window.location.href);alert('Link copied!')">
						<i data-lucide="share-2" class="dv-icon-sm"></i> <span data-i18n="detail.share">Share</span>
					</button>
				</div>
			</div>
		</aside>
	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', async () => {
	const placeId = <?php echo esc_js( $place['id'] ); ?>;
	const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';
	
	try {
		const res = await fetch(API + 'reviews?placeId=' + placeId + '&limit=5');
		const data = await res.json();
		const list = document.getElementById('dv-reviews-list');
		
		if (!data.reviews || data.reviews.length === 0) {
			list.innerHTML = '<p style="color:var(--color-muted);font-style:italic;">No reviews yet. Be the first!</p>';
			return;
		}

		list.innerHTML = data.reviews.map(r => `
			<div class="dv-review-item" style="padding:1.5rem 0;border-bottom:1px solid var(--color-border);">
				<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
					<img src="${r.user.avatar}" alt="${r.user.username}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
					<div>
						<p style="font-weight:600;font-size:.875rem;">${r.user.username}</p>
						<div style="display:flex;align-items:center;gap:4px;color:#fbbf24;">
							${Array(5).fill(0).map((_,i) => `<i data-lucide="star" style="width:14px;height:14px;${i<r.rating?'fill:currentColor;':''}"></i>`).join('')}
						</div>
					</div>
					<span style="margin-left:auto;font-size:.75rem;color:var(--color-muted);">${new Date(r.createdAt).toLocaleDateString()}</span>
				</div>
				<p style="font-size:.875rem;line-height:1.6;">${r.content}</p>
			</div>
		`).join('');
		if (window.lucide) lucide.createIcons();
	} catch (e) {
		console.error(e);
	}
});
</script>

<?php get_footer(); ?>
