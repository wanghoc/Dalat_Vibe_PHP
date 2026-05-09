<?php
/**
 * Register Modal Template Part
 *
 * @package DalatVibe
 */
?>
<div class="dv-modal-backdrop" id="dv-register-modal" style="display:none;" role="dialog" aria-label="Register">
	<div class="dv-modal-card">
		<button class="dv-modal-close" id="dv-register-close"><i data-lucide="x" class="dv-icon-sm"></i></button>
		<div class="dv-modal-header">
			<h2 class="font-tenor">Create Account</h2>
			<p>Join the Dalat community</p>
		</div>
		<div class="dv-modal-error" id="dv-register-error" style="display:none;"></div>
		<form id="dv-register-form" class="dv-modal-form">
			<div class="dv-form-group">
				<label data-i18n="auth.username">Username</label>
				<div class="dv-input-icon">
					<i data-lucide="user" class="dv-icon-sm"></i>
					<input type="text" id="dv-register-username" placeholder="your_username" required />
				</div>
			</div>
			<div class="dv-form-group">
				<label data-i18n="auth.email">Email</label>
				<div class="dv-input-icon">
					<i data-lucide="mail" class="dv-icon-sm"></i>
					<input type="email" id="dv-register-email" placeholder="your@email.com" required />
				</div>
			</div>
			<div class="dv-form-group">
				<label data-i18n="auth.password">Password</label>
				<div class="dv-input-icon">
					<i data-lucide="lock" class="dv-icon-sm"></i>
					<input type="password" id="dv-register-password" placeholder="••••••••" required minlength="6" />
				</div>
			</div>
			<div class="dv-form-group">
				<label data-i18n="auth.confirmPassword">Confirm Password</label>
				<div class="dv-input-icon">
					<i data-lucide="lock" class="dv-icon-sm"></i>
					<input type="password" id="dv-register-confirm" placeholder="••••••••" required minlength="6" />
				</div>
			</div>
			<button type="submit" class="dv-modal-submit" id="dv-register-submit">
				<i data-lucide="user-plus" class="dv-icon-sm"></i>
				<span data-i18n="auth.signUp">Sign Up</span>
			</button>
		</form>
		<p class="dv-modal-footer-text">
			<span data-i18n="auth.hasAccount">Already have an account?</span>
			<button id="dv-switch-to-login" class="dv-modal-switch">Sign In</button>
		</p>
	</div>
</div>
