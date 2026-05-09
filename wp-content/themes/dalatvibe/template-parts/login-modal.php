<?php
/**
 * Login Modal Template Part
 *
 * @package DalatVibe
 */
?>
<div class="dv-modal-backdrop" id="dv-login-modal" style="display:none;" role="dialog" aria-label="Login">
	<div class="dv-modal-card">
		<button class="dv-modal-close" id="dv-login-close"><i data-lucide="x" class="dv-icon-sm"></i></button>
		<div class="dv-modal-header">
			<h2 class="font-tenor">Welcome Back</h2>
			<p>Sign in to continue your journey</p>
		</div>
		<div class="dv-modal-error" id="dv-login-error" style="display:none;"></div>
		<form id="dv-login-form" class="dv-modal-form">
			<div class="dv-form-group">
				<label data-i18n="auth.email">Email</label>
				<div class="dv-input-icon">
					<i data-lucide="mail" class="dv-icon-sm"></i>
					<input type="email" id="dv-login-email" placeholder="your@email.com" required />
				</div>
			</div>
			<div class="dv-form-group">
				<label data-i18n="auth.password">Password</label>
				<div class="dv-input-icon">
					<i data-lucide="lock" class="dv-icon-sm"></i>
					<input type="password" id="dv-login-password" placeholder="••••••••" required minlength="6" />
				</div>
			</div>
			<button type="submit" class="dv-modal-submit" id="dv-login-submit">
				<i data-lucide="log-in" class="dv-icon-sm"></i>
				<span data-i18n="auth.signIn">Sign In</span>
			</button>
		</form>
		<p class="dv-modal-footer-text">
			<span data-i18n="auth.noAccount">Don't have an account?</span>
			<button id="dv-switch-to-register" class="dv-modal-switch">Create one</button>
		</p>
	</div>
</div>
