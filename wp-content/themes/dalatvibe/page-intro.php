<?php
/**
 * Template Name: Intro Page
 *
 * @package DalatVibe
 */

get_header();
?>

<main class="dv-intro-page" style="padding-top:calc(var(--nav-h) + 2rem);padding-bottom:4rem;">
	<!-- Hero -->
	<div class="dv-intro-hero" style="position:relative;height:60vh;border-radius:var(--radius-lg);overflow:hidden;margin-bottom:4rem;">
		<img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero.jpg" alt="Dalat" style="width:100%;height:100%;object-fit:cover;opacity:0.9;">
		<div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(15,23,42,0.9), transparent);"></div>
		<div style="position:absolute;bottom:0;left:0;padding:3rem;color:#fff;">
			<p style="text-transform:uppercase;letter-spacing:.2em;font-size:.875rem;margin-bottom:.5rem;">About The City</p>
			<h1 class="font-tenor" style="font-size:clamp(2.5rem,5vw,4rem);margin-bottom:1rem;">Dalat, City of Eternal Spring</h1>
			<p style="max-width:600px;line-height:1.8;opacity:0.9;">Nestled in the Central Highlands of Vietnam, Dalat is a charming resort town known for its cool climate, pine forests, and French colonial architecture.</p>
		</div>
	</div>

	<!-- Content -->
	<div class="dv-container" style="max-width:800px;margin:0 auto;">
		<section style="margin-bottom:4rem;">
			<h2 class="font-tenor" style="font-size:2rem;margin-bottom:1.5rem;color:var(--color-dark);">History & Heritage</h2>
			<p style="font-size:1.125rem;line-height:1.8;color:var(--color-muted);margin-bottom:1rem;">
				Discovered by Dr. Alexandre Yersin in the late 19th century, Dalat was quickly developed by the French as a summer retreat to escape the heat of the lower plains. The city's landscape is dotted with hundreds of well-preserved colonial villas, a testament to its heritage.
			</p>
			<p style="font-size:1.125rem;line-height:1.8;color:var(--color-muted);">
				Unlike the tropical climate of most of Vietnam, Dalat enjoys a temperate climate. This unique weather allows for the cultivation of flowers, strawberries, and coffee, making it the agricultural jewel of the highlands.
			</p>
		</section>

		<section style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin-bottom:4rem;">
			<div style="background:#f8f9fa;padding:2rem;border-radius:var(--radius);">
				<i data-lucide="cloud-rain" style="color:var(--color-primary);margin-bottom:1rem;width:32px;height:32px;"></i>
				<h3 class="font-tenor" style="font-size:1.5rem;margin-bottom:1rem;">The Climate</h3>
				<p style="color:var(--color-muted);line-height:1.6;">Temperatures hover between 15°C and 24°C year-round. It’s perfect for outdoor exploration, though evenings can be wonderfully crisp.</p>
			</div>
			<div style="background:#f8f9fa;padding:2rem;border-radius:var(--radius);">
				<i data-lucide="coffee" style="color:var(--color-primary);margin-bottom:1rem;width:32px;height:32px;"></i>
				<h3 class="font-tenor" style="font-size:1.5rem;margin-bottom:1rem;">The Culture</h3>
				<p style="color:var(--color-muted);line-height:1.6;">Dalat boasts a thriving café culture. Locals enjoy slow mornings with hot drip coffee, overlooking misty valleys and tranquil lakes.</p>
			</div>
		</section>

		<section style="text-align:center;">
			<h2 class="font-tenor" style="font-size:2rem;margin-bottom:1.5rem;">Ready to explore?</h2>
			<a href="<?php echo esc_url( home_url( '/ai-recs/' ) ); ?>" class="dv-btn dv-btn-primary" style="display:inline-flex;">Discover Places</a>
		</section>
	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
	if (window.lucide) lucide.createIcons();
});
</script>

<?php get_footer(); ?>
