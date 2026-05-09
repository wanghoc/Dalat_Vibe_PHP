<?php
/**
 * Navbar Template Part
 *
 * @package DalatVibe
 */
$home_url = home_url( '/' );
?>
<header id="dv-navbar" class="dv-navbar">
	<div class="dv-navbar__inner dv-container">
		<!-- Logo -->
		<a href="<?php echo esc_url( $home_url ); ?>" class="dv-navbar__logo font-tenor">Dalat Vibe</a>

		<!-- Desktop Nav -->
		<nav class="dv-navbar__nav" id="dv-desktop-nav">
			<a href="<?php echo esc_url( $home_url ); ?>" class="dv-nav-link" data-nav="home" data-i18n="nav.home">Home</a>
			<a href="<?php echo esc_url( home_url( '/weather/' ) ); ?>" class="dv-nav-link" data-nav="weather" data-i18n="nav.weather">Weather</a>
			<a href="<?php echo esc_url( home_url( '/intro/' ) ); ?>" class="dv-nav-link" data-nav="intro" data-i18n="nav.intro">Dalat</a>
			<a href="<?php echo esc_url( home_url( '/ai-recs/' ) ); ?>" class="dv-nav-link" data-nav="ai-recs" data-i18n="nav.recs">Curation</a>
			<a href="<?php echo esc_url( home_url( '/local-eats/' ) ); ?>" class="dv-nav-link" data-nav="local-eats" data-i18n="nav.local">Dining</a>
			<a href="<?php echo esc_url( home_url( '/community/' ) ); ?>" class="dv-nav-link" data-nav="community" data-i18n="nav.community">Community</a>
		</nav>

		<!-- Right Controls -->
		<div class="dv-navbar__controls">
			<!-- Search -->
			<div id="dv-search-container" class="dv-search-container"></div>

			<!-- Language Selector -->
			<div class="dv-lang-wrapper" id="dv-lang-wrapper">
				<button class="dv-lang-btn" id="dv-lang-toggle">
					<i data-lucide="globe" class="dv-icon-sm"></i>
					<span id="dv-lang-label">EN</span>
				</button>
				<div class="dv-lang-dropdown" id="dv-lang-dropdown" style="display:none;">
					<button class="dv-lang-option" data-lang="ko">🇰🇷 한국어</button>
					<button class="dv-lang-option" data-lang="en">🇺🇸 English</button>
					<button class="dv-lang-option" data-lang="vi">🇻🇳 Tiếng Việt</button>
					<button class="dv-lang-option" data-lang="fr">🇫🇷 Français</button>
					<button class="dv-lang-option" data-lang="zh">🇨🇳 中文</button>
				</div>
			</div>

			<!-- Auth -->
			<div class="dv-auth-area" id="dv-auth-area">
				<button class="dv-login-btn" id="dv-login-trigger" data-i18n="auth.login">Login</button>
			</div>

			<!-- Mobile Menu Toggle -->
			<button class="dv-menu-toggle" id="dv-menu-toggle" aria-label="Toggle menu">
				<i data-lucide="menu" id="dv-menu-icon"></i>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Menu Overlay -->
<div class="dv-mobile-menu" id="dv-mobile-menu">
	<button class="dv-mobile-close" id="dv-mobile-close" aria-label="Close menu">
		<i data-lucide="x"></i>
	</button>
	<a href="<?php echo esc_url( $home_url ); ?>" class="dv-mobile-logo font-tenor">Dalat Vibe</a>

	<nav class="dv-mobile-nav">
		<a href="<?php echo esc_url( $home_url ); ?>" class="dv-mobile-link" data-i18n="nav.home">Home</a>
		<a href="<?php echo esc_url( home_url( '/weather/' ) ); ?>" class="dv-mobile-link" data-i18n="nav.weather">Weather</a>
		<a href="<?php echo esc_url( home_url( '/intro/' ) ); ?>" class="dv-mobile-link" data-i18n="nav.intro">Dalat</a>
		<a href="<?php echo esc_url( home_url( '/ai-recs/' ) ); ?>" class="dv-mobile-link" data-i18n="nav.recs">Curation</a>
		<a href="<?php echo esc_url( home_url( '/local-eats/' ) ); ?>" class="dv-mobile-link" data-i18n="nav.local">Dining</a>
		<a href="<?php echo esc_url( home_url( '/community/' ) ); ?>" class="dv-mobile-link" data-i18n="nav.community">Community</a>
	</nav>

	<div class="dv-mobile-divider"></div>

	<!-- Mobile Language -->
	<div class="dv-mobile-lang">
		<p class="dv-mobile-lang-label">Language</p>
		<div class="dv-mobile-lang-grid">
			<button class="dv-mobile-lang-btn" data-lang="ko">🇰🇷 KO</button>
			<button class="dv-mobile-lang-btn" data-lang="en">🇺🇸 EN</button>
			<button class="dv-mobile-lang-btn" data-lang="vi">🇻🇳 VI</button>
			<button class="dv-mobile-lang-btn" data-lang="fr">🇫🇷 FR</button>
			<button class="dv-mobile-lang-btn" data-lang="zh">🇨🇳 ZH</button>
		</div>
	</div>

	<!-- Mobile Auth -->
	<div class="dv-mobile-auth" id="dv-mobile-auth">
		<button class="dv-mobile-login-btn" id="dv-mobile-login-trigger">Login</button>
	</div>
</div>
