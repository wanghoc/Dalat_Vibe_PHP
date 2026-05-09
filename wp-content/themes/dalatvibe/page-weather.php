<?php
/**
 * Template Name: Weather Page
 *
 * @package DalatVibe
 */

get_header();
?>

<main class="dv-weather-page">
	<div class="dv-container">
		<!-- Weather Header -->
		<div class="dv-weather-hero-grid">
			<!-- Main Weather Card -->
			<div class="dv-weather-main-card">
				<div id="dv-wp-icon" class="animate-float"></div>
				<h1 class="temp" id="dv-wp-temp">--°C</h1>
				<p class="desc" id="dv-wp-desc" data-i18n="weather.loading">Loading...</p>
				<div class="dv-weather-stats">
					<div><i data-lucide="droplets" class="dv-icon-sm"></i> <span id="dv-wp-humidity">--%</span></div>
					<div><i data-lucide="wind" class="dv-icon-sm"></i> <span id="dv-wp-wind">-- m/s</span></div>
				</div>
			</div>

			<!-- Outfit Suggestion -->
			<div class="dv-weather-outfit-card">
				<h3 class="font-tenor" style="color:#fff;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;">
					<i data-lucide="shirt" class="dv-icon-sm"></i> <span data-i18n="weather.outfitGuide">Outfit Guide</span>
				</h3>
				<div class="dv-outfit-grid" id="dv-outfit-grid">
					<!-- Filled by JS -->
					<p style="color:rgba(255,255,255,.5);font-size:.875rem;">Loading...</p>
				</div>
			</div>
		</div>

		<!-- AI Recommendations based on weather -->
		<section class="dv-weather-recs-section" style="margin-top:4rem;">
			<div class="dv-section__header">
				<div>
					<p class="dv-section__label" data-i18n="weather.smartSuggestions">Smart Suggestions</p>
					<h2 class="dv-section__title" id="dv-recs-title" style="color:#fff;">Loading...</h2>
					<p style="color:rgba(255,255,255,.6);font-size:.875rem;margin-top:.5rem;" data-i18n="weather.perfectDestinations">Perfect destinations based on current conditions</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/ai-recs/' ) ); ?>" class="dv-section__link" style="color:rgba(255,255,255,.6);">
					<span data-i18n="sections.viewAllRecs">View All</span>
					<i data-lucide="arrow-right" class="dv-icon-sm"></i>
				</a>
			</div>

			<div class="dv-scroll-row" id="dv-weather-recs-container">
				<!-- Filled by JS -->
			</div>
		</section>
	</div>
</main>

<style>
.dv-weather-page { min-height: 100vh; background: radial-gradient(circle at top right, #1e293b, #0f172a); color: #fff; padding-bottom: 6rem; }
.dv-weather-hero-grid { display: grid; grid-template-columns: 1fr; gap: 2.5rem; margin-bottom: 5rem; padding-top: calc(var(--nav-h) + 4rem); }
@media(min-width: 1024px) { .dv-weather-hero-grid { grid-template-columns: 1.4fr 1fr; align-items: stretch; } }
.dv-weather-main-card { position: relative; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(24px); border-radius: 2.5rem; padding: 5rem 3rem; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 32px 64px rgba(0,0,0,0.4); overflow: hidden; }
.dv-weather-main-card::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(96, 165, 250, 0.1) 0%, transparent 60%); pointer-events: none; }
.dv-weather-main-card .temp { font-family: var(--font-tenor); font-size: clamp(5rem, 12vw, 9rem); font-weight: 400; line-height: 1; margin: 1.5rem 0 0.5rem; background: linear-gradient(to bottom, #fff, rgba(255,255,255,0.4)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.dv-weather-main-card .desc { font-size: 1.25rem; text-transform: uppercase; letter-spacing: 0.4em; color: rgba(255, 255, 255, 0.6); margin-bottom: 2.5rem; font-weight: 500; }
.dv-weather-stats { display: flex; gap: 4rem; margin-top: auto; }
.dv-weather-stats > div { display: flex; flex-direction: column; align-items: center; gap: 0.75rem; color: rgba(255, 255, 255, 0.7); font-size: 1.125rem; }
.dv-weather-stats i { color: #60a5fa; width: 32px; height: 32px; }
.dv-weather-outfit-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 2.5rem; padding: 4rem 3rem; display: flex; flex-direction: column; justify-content: center; backdrop-filter: blur(12px); }
.dv-outfit-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; margin-top: 1.5rem; }
@media(min-width: 640px) { .dv-outfit-grid { grid-template-columns: 1fr 1fr; } }
.dv-outfit-item { display: flex; flex-direction: column; gap: 0.75rem; padding: 1.5rem; background: rgba(255,255,255,0.03); border-radius: 1.25rem; border: 1px solid rgba(255,255,255,0.05); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
.dv-outfit-item:hover { transform: translateY(-8px); background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.1); box-shadow: 0 12px 24px rgba(0,0,0,0.2); }
.dv-outfit-label { font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.15em; color: rgba(255,255,255,0.3); }
.dv-outfit-val { font-size: 1.125rem; color: #fff; display: flex; align-items: center; gap: 1rem; font-weight: 500; }
.dv-outfit-val i { color: #60a5fa; }

</style>

<script>
document.addEventListener('DOMContentLoaded', async () => {
	const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';
	const isVi = (window.DalatVibeApp?.lang === 'vi');
	
	try {
		// 1. Fetch Current Weather
		const res = await fetch(API + 'weather');
		if (!res.ok) throw new Error();
		const data = await res.json();
		
		// Update Main Card
		if (window.DalatVibeWeather) {
			document.getElementById('dv-wp-icon').innerHTML = window.DalatVibeWeather.getWeatherSvg(data.weatherId, 100);
		}
		document.getElementById('dv-wp-temp').textContent = data.temp + '°C';
		document.getElementById('dv-wp-desc').textContent = data.description;
		document.getElementById('dv-wp-humidity').textContent = data.humidity + '%';
		document.getElementById('dv-wp-wind').textContent = data.windSpeed + ' m/s';

		// Update Outfit
		const outfit = getOutfit(data.temp, isVi);
		document.getElementById('dv-outfit-grid').innerHTML = `
			<div class="dv-outfit-item">
				<span class="dv-outfit-label">${isVi ? 'Áo khoác' : 'Outerwear'}</span>
				<span class="dv-outfit-val"><i data-lucide="cloud"></i> ${outfit.outer}</span>
			</div>
			<div class="dv-outfit-item">
				<span class="dv-outfit-label">${isVi ? 'Áo trong' : 'Top'}</span>
				<span class="dv-outfit-val"><i data-lucide="shirt"></i> ${outfit.top}</span>
			</div>
			<div class="dv-outfit-item">
				<span class="dv-outfit-label">${isVi ? 'Quần/Váy' : 'Bottom'}</span>
				<span class="dv-outfit-val"><i data-lucide="wind"></i> ${outfit.bottom}</span>
			</div>
			<div class="dv-outfit-item">
				<span class="dv-outfit-label">${isVi ? 'Phụ kiện' : 'Accessories'}</span>
				<span class="dv-outfit-val"><i data-lucide="sun"></i> ${outfit.acc}</span>
			</div>
		`;

		// 2. Fetch Recs
		const recsRes = await fetch(API + 'places/weather-recs?weatherId=' + data.weatherId);
		if (recsRes.ok) {
			const recsData = await recsRes.json();
			document.getElementById('dv-recs-title').textContent = recsData.isIndoor 
				? (isVi ? 'Điểm đến Trong nhà' : 'Cozy Indoor Retreats')
				: (isVi ? 'Khám phá Ngoài trời' : 'Outdoor Adventures');
			
			const container = document.getElementById('dv-weather-recs-container');
			container.innerHTML = '';
			const homeUrl = (window.DalatVibe || {}).homeUrl || '/';
			
			recsData.places.forEach(p => {
				const title = isVi && p.titleVi ? p.titleVi : p.title;
				const loc = isVi && p.locationVi ? p.locationVi : p.location;
				container.innerHTML += `
				<a href="${homeUrl}place/${p.id}/" class="dv-place-card">
					<div class="dv-place-card__image">
						<img src="${p.imagePath}" alt="${title}" loading="lazy"/>
						<div class="dv-place-card__overlay"></div>
						<span class="dv-place-card__category">${p.category?.name||''}</span>
						<div class="dv-place-card__content">
							<h3 class="font-tenor dv-place-card__title">${title}</h3>
							<div class="dv-place-card__location"><i data-lucide="map-pin" class="dv-icon-xs"></i><span>${loc}</span></div>
						</div>
					</div>
				</a>`;
			});
		}

		if (window.lucide) lucide.createIcons();
	} catch (e) {
		console.error(e);
	}

	function getOutfit(temp, vi) {
		if (temp < 15) return {
			outer: vi?'Áo phao/Dạ':'Puffer/Wool Coat',
			top: vi?'Len dày':'Thick Sweater',
			bottom: vi?'Quần dài ấm':'Warm Pants',
			acc: vi?'Khăn len':'Scarf & Gloves'
		};
		if (temp < 20) return {
			outer: vi?'Áo khoác gió/Cardigan':'Windbreaker/Cardigan',
			top: vi?'Áo dài tay':'Long Sleeve',
			bottom: vi?'Quần Jeans':'Jeans',
			acc: vi?'Ô phòng mưa':'Umbrella'
		};
		return {
			outer: vi?'Không cần':'Not needed',
			top: vi?'Áo thun/Sơ mi':'T-Shirt/Shirt',
			bottom: vi?'Quần short/Váy':'Shorts/Skirt',
			acc: vi?'Mũ râm':'Sun Hat'
		};
	}
});
</script>

<?php get_footer(); ?>
