<?php
/**
 * Template Name: Community Page
 *
 * @package DalatVibe
 */

get_header();

// Fetch latest reviews
$reviews_query = new WP_Query( array(
	'post_type'      => 'dalat_review',
	'posts_per_page' => 20,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

// Fetch places for the dropdown
$places_query = new WP_Query( array(
	'post_type'      => 'dalat_place',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'title',
	'order'          => 'ASC',
) );
?>

<main class="dv-community-page" style="padding-top:calc(var(--nav-h) + 2rem);padding-bottom:4rem;background:#f8f9fa;min-height:100vh;">
	<div class="dv-container">
		<div style="text-align:center;margin-bottom:3rem;">
			<p class="dv-section__label" data-i18n="nav.community">Community</p>
			<h1 class="font-tenor" data-i18n="nav.community">Traveler Stories</h1>
			<p style="color:var(--color-muted);margin-top:.5rem;margin-bottom:1.5rem;">Read authentic reviews and experiences from fellow travelers in Dalat.</p>
			<button id="dv-open-review-modal" class="dv-btn dv-btn-primary"><i data-lucide="edit-3" class="dv-icon-sm"></i> Write a Review</button>
		</div>

		<?php if ( $reviews_query->have_posts() ) : ?>
		<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:1.5rem;">
			<?php while ( $reviews_query->have_posts() ) : $reviews_query->the_post();
				$rating = (int) get_post_meta( get_the_ID(), '_review_rating', true );
				$place_id = (int) get_post_meta( get_the_ID(), '_review_place_id', true );
				$place = dalatvibe_get_place_data( $place_id );
				$author_id = get_post_field( 'post_author', get_the_ID() );
				$author_name = get_the_author_meta( 'display_name', $author_id );
				$avatar = get_user_meta( $author_id, 'dalatvibe_avatar', true ) ?: 'https://i.pravatar.cc/150?u=' . $author_id;
			?>
			<div class="dv-review-card" style="background:#fff;border-radius:var(--radius-lg);padding:1.5rem;box-shadow:var(--shadow-sm);display:flex;flex-direction:column;">
				<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
					<img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
					<div>
						<p style="font-weight:600;font-size:.9375rem;"><?php echo esc_html( $author_name ); ?></p>
						<div style="display:flex;align-items:center;gap:4px;color:#fbbf24;margin-top:2px;">
							<?php for ( $i = 0; $i < 5; $i++ ) : ?>
								<i data-lucide="star" style="width:14px;height:14px;<?php echo $i < $rating ? 'fill:currentColor;' : ''; ?>"></i>
							<?php endfor; ?>
						</div>
					</div>
				</div>
				
				<p style="font-size:.875rem;line-height:1.6;color:var(--color-fg);margin-bottom:1.5rem;flex:1;">
					"<?php echo esc_html( get_the_content() ); ?>"
				</p>

				<?php if ( $place ) : ?>
				<a href="<?php echo esc_url( home_url( '/place/' . $place['id'] . '/' ) ); ?>" style="display:flex;align-items:center;gap:.75rem;padding-top:1rem;border-top:1px solid var(--color-border);text-decoration:none;color:inherit;" class="dv-review-place-link">
					<img src="<?php echo esc_url( $place['imagePath'] ); ?>" style="width:40px;height:40px;border-radius:.375rem;object-fit:cover;">
					<div>
						<p style="font-size:.8125rem;font-weight:600;margin-bottom:2px;"><?php echo esc_html( $place['title'] ); ?></p>
						<p style="font-size:.75rem;color:var(--color-muted);"><i data-lucide="map-pin" style="width:10px;height:10px;"></i> <?php echo esc_html( $place['location'] ); ?></p>
					</div>
				</a>
				<?php endif; ?>
			</div>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<?php else : ?>
			<p style="text-align:center;">No reviews found.</p>
		<?php endif; ?>
	</div>
</main>

<!-- Write Review Modal -->
<div class="dv-modal-backdrop" id="dv-community-review-modal" style="display:none;">
	<div class="dv-modal-card">
		<button class="dv-modal-close" id="dv-close-community-modal"><i data-lucide="x" class="dv-icon-md"></i></button>
		<div class="dv-modal-header">
			<h2>Write a Review</h2>
			<p>Share your Dalat experience with the community.</p>
		</div>
		<div id="dv-cr-error" class="dv-modal-error" style="display:none;"></div>
		<form id="dv-cr-form" class="dv-modal-form">
			<div class="dv-form-group">
				<label>Select Place</label>
				<select id="dv-cr-place" class="dv-cr-input" required style="width:100%;padding:.875rem 1rem;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.2);border-radius:.75rem;color:#fff;appearance:none;cursor:pointer;">
					<option value="" disabled selected>Choose a destination...</option>
					<?php if ( $places_query->have_posts() ) : while ( $places_query->have_posts() ) : $places_query->the_post(); ?>
						<option value="<?php echo get_the_ID(); ?>" style="color:#000;"><?php the_title(); ?></option>
					<?php endwhile; wp_reset_postdata(); endif; ?>
				</select>
			</div>
			<div class="dv-form-group">
				<label>Rating</label>
				<div id="dv-cr-stars" style="display:flex;gap:.5rem;cursor:pointer;">
					<i data-lucide="star" data-val="1" class="dv-icon-md dv-star" style="color:rgba(255,255,255,.3);"></i>
					<i data-lucide="star" data-val="2" class="dv-icon-md dv-star" style="color:rgba(255,255,255,.3);"></i>
					<i data-lucide="star" data-val="3" class="dv-icon-md dv-star" style="color:rgba(255,255,255,.3);"></i>
					<i data-lucide="star" data-val="4" class="dv-icon-md dv-star" style="color:rgba(255,255,255,.3);"></i>
					<i data-lucide="star" data-val="5" class="dv-icon-md dv-star" style="color:rgba(255,255,255,.3);"></i>
				</div>
				<input type="hidden" id="dv-cr-rating" value="0">
			</div>
			<div class="dv-form-group">
				<label>Your Review</label>
				<textarea id="dv-cr-content" rows="4" required style="width:100%;padding:.875rem 1rem;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.2);border-radius:.75rem;color:#fff;resize:none;" placeholder="What did you like about this place?"></textarea>
			</div>
			<button type="submit" class="dv-modal-submit" id="dv-cr-submit">Submit Review</button>
		</form>
	</div>
</div>

<style>
.dv-review-place-link:hover p:first-child { color: var(--color-primary); }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
	const modal = document.getElementById('dv-community-review-modal');
	const openBtn = document.getElementById('dv-open-review-modal');
	const closeBtn = document.getElementById('dv-close-community-modal');
	const form = document.getElementById('dv-cr-form');
	const errorEl = document.getElementById('dv-cr-error');
	const submitBtn = document.getElementById('dv-cr-submit');
	const stars = document.querySelectorAll('#dv-cr-stars .dv-star');
	const ratingInput = document.getElementById('dv-cr-rating');

	if(openBtn) {
		openBtn.addEventListener('click', () => {
			if (!window.DalatVibeApp?.token) {
				document.getElementById('dv-login-trigger')?.click();
				return;
			}
			modal.style.display = 'flex';
			setTimeout(() => modal.classList.add('active'), 10);
		});
	}

	if(closeBtn) {
		closeBtn.addEventListener('click', () => {
			modal.classList.remove('active');
			setTimeout(() => modal.style.display = 'none', 300);
		});
	}

	// Star Rating Logic
	stars.forEach(star => {
		star.addEventListener('click', (e) => {
			const val = parseInt(e.currentTarget.getAttribute('data-val'));
			ratingInput.value = val;
			stars.forEach(s => {
				const sVal = parseInt(s.getAttribute('data-val'));
				s.style.color = sVal <= val ? '#fbbf24' : 'rgba(255,255,255,.3)';
				s.style.fill = sVal <= val ? '#fbbf24' : 'none';
			});
		});
	});

	if(form) {
		form.addEventListener('submit', async (e) => {
			e.preventDefault();
			const placeId = document.getElementById('dv-cr-place').value;
			const rating = parseInt(ratingInput.value);
			const content = document.getElementById('dv-cr-content').value;

			if (!placeId) {
				errorEl.textContent = 'Please select a place.';
				errorEl.style.display = 'block';
				return;
			}
			if (rating === 0) {
				errorEl.textContent = 'Please select a rating.';
				errorEl.style.display = 'block';
				return;
			}

			submitBtn.disabled = true;
			submitBtn.textContent = 'Submitting...';
			errorEl.style.display = 'none';

			try {
				const res = await fetch((window.DalatVibe || {}).restUrl + 'reviews', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'Authorization': 'Bearer ' + window.DalatVibeApp.token
					},
					body: JSON.stringify({ placeId, rating, content })
				});

				const data = await res.json();
				if (res.ok && data.success) {
					window.location.reload();
				} else {
					errorEl.textContent = data.message || 'Failed to submit review.';
					errorEl.style.display = 'block';
					submitBtn.disabled = false;
					submitBtn.textContent = 'Submit Review';
				}
			} catch (err) {
				errorEl.textContent = 'A network error occurred.';
				errorEl.style.display = 'block';
				submitBtn.disabled = false;
				submitBtn.textContent = 'Submit Review';
			}
		});
	}
});
</script>

<?php get_footer(); ?>
