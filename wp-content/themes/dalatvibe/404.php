<?php
/**
 * 404 page template.
 *
 * @package DalatVibe
 */

get_header();
?>
<main role="main" class="dv-main dv-page-404">
	<div class="dv-container" style="min-height:60vh;display:flex;align-items:center;justify-content:center;text-align:center;padding-top:120px;">
		<div>
			<h1 class="font-tenor" style="font-size:6rem;color:var(--color-primary);margin-bottom:1rem;">404</h1>
			<p class="font-manrope" style="font-size:1.25rem;color:var(--color-foreground);opacity:0.6;margin-bottom:2rem;">Page not found</p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dv-btn dv-btn-primary">← Back to Home</a>
		</div>
	</div>
</main>
<?php
get_footer();
