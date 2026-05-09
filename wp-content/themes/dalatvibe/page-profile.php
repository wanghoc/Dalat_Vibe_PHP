<?php
/**
 * Template Name: Profile Page
 *
 * @package DalatVibe
 */

get_header();
?>

<main class="dv-profile-page" style="padding-top:calc(var(--nav-h) + 2rem);padding-bottom:4rem;background:#f8f9fa;min-height:100vh;">
	<div class="dv-container">
		<div class="dv-profile-layout" style="display:grid;grid-template-columns:1fr;gap:2rem;@media(min-width:768px){grid-template-columns:300px 1fr;}">
			
			<!-- Sidebar -->
			<div class="dv-profile-sidebar" style="background:#fff;border-radius:var(--radius-lg);padding:2rem;text-align:center;box-shadow:var(--shadow-sm);height:fit-content;">
				<div class="dv-profile-avatar" style="width:120px;height:120px;border-radius:50%;margin:0 auto 1rem;overflow:hidden;background:#f3f4f6;">
					<img id="dv-pf-avatar" src="https://i.pravatar.cc/150" alt="Avatar" style="width:100%;height:100%;object-fit:cover;">
				</div>
				<h2 id="dv-pf-name" class="font-tenor" style="margin-bottom:.25rem;">...</h2>
				<p id="dv-pf-email" style="color:var(--color-muted);font-size:.875rem;margin-bottom:2rem;">...</p>
				
				<div style="display:flex;flex-direction:column;gap:.5rem;">
					<button class="dv-btn dv-btn-outline" style="width:100%;justify-content:center;" onclick="document.getElementById('dv-logout-btn')?.click()"><i data-lucide="log-out" class="dv-icon-sm"></i> <span data-i18n="auth.logout">Logout</span></button>
				</div>
			</div>

			<!-- Main Content -->
			<div class="dv-profile-main">
				<!-- Saved Places -->
				<div class="dv-profile-section" style="background:#fff;border-radius:var(--radius-lg);padding:2rem;box-shadow:var(--shadow-sm);margin-bottom:2rem;">
					<h3 class="font-tenor" style="margin-bottom:1.5rem;display:flex;align-items:center;gap:.5rem;"><i data-lucide="heart" class="dv-icon-sm" style="color:#ef4444;fill:#ef4444;"></i> Saved Places</h3>
					<div id="dv-pf-favorites" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.5rem;">
						<p style="color:var(--color-muted);font-size:.875rem;">Loading...</p>
					</div>
				</div>
			</div>

		</div>
	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', async () => {
	const App = window.DalatVibeApp;
	if (!App.token) {
		window.location.href = (window.DalatVibe || {}).homeUrl || '/';
		return;
	}

	// Set user info
	document.getElementById('dv-pf-name').textContent = App.user.name;
	document.getElementById('dv-pf-email').textContent = App.user.email;
	if (App.user.avatar) document.getElementById('dv-pf-avatar').src = App.user.avatar;

	// Load favorites
	const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';
	try {
		const res = await fetch(API + 'favorites', { headers: { 'Authorization': 'Bearer ' + App.token } });
		if (res.ok) {
			const data = await res.json();
			const container = document.getElementById('dv-pf-favorites');
			if (!data.favorites || data.favorites.length === 0) {
				container.innerHTML = '<p style="color:var(--color-muted);font-size:.875rem;grid-column:1/-1;">You haven\'t saved any places yet.</p>';
			} else {
				const homeUrl = (window.DalatVibe || {}).homeUrl || '/';
				const isVi = App.lang === 'vi';
				container.innerHTML = data.favorites.map(f => {
					const p = f.place;
					const title = isVi && p.titleVi ? p.titleVi : p.title;
					return `<a href="${homeUrl}place/${p.id}/" style="display:flex;gap:1rem;padding:1rem;border:1px solid var(--color-border);border-radius:var(--radius);transition:var(--transition);text-decoration:none;color:inherit;" onmouseover="this.style.boxShadow='var(--shadow)'" onmouseout="this.style.boxShadow='none'">
						<img src="${p.imagePath}" style="width:64px;height:64px;border-radius:.5rem;object-fit:cover;">
						<div>
							<h4 style="font-weight:600;margin-bottom:.25rem;font-size:.875rem;">${title}</h4>
							<p style="font-size:.75rem;color:var(--color-muted);"><i data-lucide="map-pin" style="width:12px;height:12px;"></i> ${p.location}</p>
						</div>
					</a>`;
				}).join('');
				if (window.lucide) lucide.createIcons();
			}
		}
	} catch (e) {
		console.error(e);
	}
});
</script>

<?php get_footer(); ?>
