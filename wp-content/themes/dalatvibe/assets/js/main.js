/**
 * DalatVibe — Main JavaScript
 * Core: i18n, auth state, navbar, scroll handling
 */

(function() {
'use strict';

// =============================================================================
// Globals
// =============================================================================

const DV = window.DalatVibe || {};
const API = DV.restUrl || '/wp-json/dalatvibe/v1/';

window.DalatVibeApp = {
  lang: localStorage.getItem('dv_lang') || 'en',
  token: localStorage.getItem('dv_token') || null,
  user: null,
  translations: DV.allTranslations || {},
};

const App = window.DalatVibeApp;

// =============================================================================
// i18n
// =============================================================================

function t(key) {
  const keys = key.split('.');
  let val = App.translations[App.lang];
  for (const k of keys) {
    if (!val) return key;
    val = val[k];
  }
  return val || key;
}

function updateAllI18n() {
  document.querySelectorAll('[data-i18n]').forEach(el => {
    el.textContent = t(el.dataset.i18n);
  });
  document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
    el.placeholder = t(el.dataset.i18nPlaceholder);
  });
  const langLabel = document.getElementById('dv-lang-label');
  if (langLabel) langLabel.textContent = App.lang.toUpperCase();

  // Update language option active states.
  document.querySelectorAll('.dv-lang-option, .dv-mobile-lang-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.lang === App.lang);
  });
}

function setLanguage(lang) {
  App.lang = lang;
  localStorage.setItem('dv_lang', lang);
  updateAllI18n();
  // Emit event for modules.
  document.dispatchEvent(new CustomEvent('dv:langChange', { detail: { lang } }));
}

window.DalatVibeApp.t = t;
window.DalatVibeApp.setLanguage = setLanguage;

// =============================================================================
// Auth State
// =============================================================================

function updateAuthUI() {
  const authArea = document.getElementById('dv-auth-area');
  const mobileAuth = document.getElementById('dv-mobile-auth');
  if (!authArea) return;

    if (App.token && App.user) {
      const avatar = App.user.avatar || 'https://i.pravatar.cc/150?u=default';
      const isAdmin = App.user.role === 'ADMIN' || App.user.role === 'admin';
      
      authArea.innerHTML = `
        <div class="dv-avatar-wrapper">
          <button class="dv-avatar-btn" id="dv-avatar-toggle"><img src="${avatar}" alt="${App.user.name}"></button>
          <div class="dv-avatar-dropdown" id="dv-avatar-dropdown" style="display:none;">
            <div style="padding:.75rem 1rem;border-bottom:1px solid #f3f4f6;">
              <p style="font-weight:600;font-size:.875rem;">${App.user.name}</p>
              <p style="font-size:.75rem;color:#6b7280;">${App.user.email}</p>
            </div>
            ${isAdmin ? `<a href="${DV.homeUrl}wp-admin/" target="_blank"><i data-lucide="shield" class="dv-icon-sm"></i> <span>Admin Dashboard</span></a>` : ''}
            <a href="${DV.homeUrl}profile/"><i data-lucide="user" class="dv-icon-sm"></i> <span data-i18n="auth.profile">My Profile</span></a>
            <button id="dv-logout-btn"><i data-lucide="log-out" class="dv-icon-sm"></i> <span data-i18n="auth.logout">Logout</span></button>
          </div>
        </div>`;
    lucide.createIcons();

    // Avatar dropdown toggle.
    const toggle = document.getElementById('dv-avatar-toggle');
    const dropdown = document.getElementById('dv-avatar-dropdown');
    if (toggle && dropdown) {
      toggle.addEventListener('click', () => {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
      });
    }

    // Logout.
    const logoutBtn = document.getElementById('dv-logout-btn');
    if (logoutBtn) {
      logoutBtn.addEventListener('click', () => {
        App.token = null;
        App.user = null;
        localStorage.removeItem('dv_token');
        localStorage.removeItem('dv_user');
        updateAuthUI();
        location.reload();
      });
    }

    // Mobile auth.
    if (mobileAuth) {
      mobileAuth.innerHTML = `<button class="dv-mobile-login-btn" id="dv-mobile-logout">${t('auth.logout')}</button>`;
      document.getElementById('dv-mobile-logout')?.addEventListener('click', () => {
        App.token = null; App.user = null;
        localStorage.removeItem('dv_token'); localStorage.removeItem('dv_user');
        location.reload();
      });
    }
  } else {
    authArea.innerHTML = `<button class="dv-login-btn" id="dv-login-trigger" data-i18n="auth.login">${t('auth.login')}</button>`;
    document.getElementById('dv-login-trigger')?.addEventListener('click', () => {
      document.dispatchEvent(new CustomEvent('dv:openLogin'));
    });
    if (mobileAuth) {
      mobileAuth.innerHTML = `<button class="dv-mobile-login-btn" id="dv-mobile-login-trigger">${t('auth.login')}</button>`;
      document.getElementById('dv-mobile-login-trigger')?.addEventListener('click', () => {
        document.getElementById('dv-mobile-menu')?.classList.remove('open');
        document.dispatchEvent(new CustomEvent('dv:openLogin'));
      });
    }
  }
}

// Restore session.
async function restoreSession() {
  const savedUser = localStorage.getItem('dv_user');
  if (App.token && savedUser) {
    try {
      App.user = JSON.parse(savedUser);
      updateAuthUI();
    } catch(e) {
      App.token = null;
      localStorage.removeItem('dv_token');
      localStorage.removeItem('dv_user');
    }
  }
  updateAuthUI();
}

window.DalatVibeApp.updateAuthUI = updateAuthUI;

// =============================================================================
// Navbar Scroll
// =============================================================================

function initNavbarScroll() {
  const navbar = document.getElementById('dv-navbar');
  if (!navbar) return;
  const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 50);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// =============================================================================
// Mobile Menu
// =============================================================================

function initMobileMenu() {
  const menu = document.getElementById('dv-mobile-menu');
  const openBtn = document.getElementById('dv-menu-toggle');
  const closeBtn = document.getElementById('dv-mobile-close');
  if (!menu || !openBtn) return;

  openBtn.addEventListener('click', () => menu.classList.add('open'));
  closeBtn?.addEventListener('click', () => menu.classList.remove('open'));

  // Close on link click.
  menu.querySelectorAll('.dv-mobile-link').forEach(link => {
    link.addEventListener('click', () => menu.classList.remove('open'));
  });
}

// =============================================================================
// Language Dropdown
// =============================================================================

function initLanguage() {
  const toggle = document.getElementById('dv-lang-toggle');
  const dropdown = document.getElementById('dv-lang-dropdown');
  if (!toggle || !dropdown) return;

  toggle.addEventListener('click', (e) => {
    e.stopPropagation();
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
  });

  document.addEventListener('click', () => { dropdown.style.display = 'none'; });

  // Desktop options.
  document.querySelectorAll('.dv-lang-option').forEach(btn => {
    btn.addEventListener('click', () => {
      setLanguage(btn.dataset.lang);
      dropdown.style.display = 'none';
    });
  });

  // Mobile options.
  document.querySelectorAll('.dv-mobile-lang-btn').forEach(btn => {
    btn.addEventListener('click', () => setLanguage(btn.dataset.lang));
  });
}

// =============================================================================
// API Helper
// =============================================================================

window.DalatVibeApp.api = async function(endpoint, options = {}) {
  const url = API + endpoint;
  const headers = { 'Content-Type': 'application/json', ...(options.headers || {}) };
  if (App.token) headers['Authorization'] = 'Bearer ' + App.token;
  const res = await fetch(url, { ...options, headers });
  return res;
};

// =============================================================================
// Init
// =============================================================================

document.addEventListener('DOMContentLoaded', () => {
  initNavbarScroll();
  initMobileMenu();
  initLanguage();
  restoreSession();
  updateAllI18n();

  // Init Lucide icons.
  if (window.lucide) lucide.createIcons();
});

})();
