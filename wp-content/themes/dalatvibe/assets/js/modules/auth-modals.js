/**
 * Auth Modals Module
 */
(function() {
'use strict';

const App = window.DalatVibeApp;
const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';

function showModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.style.display = 'flex';
  requestAnimationFrame(() => modal.classList.add('active'));
}

function hideModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.classList.remove('active');
  setTimeout(() => { modal.style.display = 'none'; }, 300);
}

function showError(id, msg) {
  const el = document.getElementById(id);
  if (el) { el.textContent = msg; el.style.display = 'block'; }
}

function hideError(id) {
  const el = document.getElementById(id);
  if (el) el.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
  // Open login.
  document.addEventListener('dv:openLogin', () => {
    hideModal('dv-register-modal');
    showModal('dv-login-modal');
  });

  // Close buttons.
  document.getElementById('dv-login-close')?.addEventListener('click', () => hideModal('dv-login-modal'));
  document.getElementById('dv-register-close')?.addEventListener('click', () => hideModal('dv-register-modal'));

  // Switch between modals.
  document.getElementById('dv-switch-to-register')?.addEventListener('click', () => {
    hideModal('dv-login-modal');
    showModal('dv-register-modal');
  });
  document.getElementById('dv-switch-to-login')?.addEventListener('click', () => {
    hideModal('dv-register-modal');
    showModal('dv-login-modal');
  });

  // Backdrop click close.
  ['dv-login-modal', 'dv-register-modal'].forEach(id => {
    document.getElementById(id)?.addEventListener('click', (e) => {
      if (e.target.classList.contains('dv-modal-backdrop')) hideModal(id);
    });
  });

  // Login form.
  document.getElementById('dv-login-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideError('dv-login-error');
    const email = document.getElementById('dv-login-email').value;
    const password = document.getElementById('dv-login-password').value;
    const btn = document.getElementById('dv-login-submit');
    btn.disabled = true;

    try {
      const res = await fetch(API + 'auth/login', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password }),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || data.error || 'Login failed');

      App.token = data.token;
      App.user = data.user;
      localStorage.setItem('dv_token', data.token);
      localStorage.setItem('dv_user', JSON.stringify(data.user));
      hideModal('dv-login-modal');
      App.updateAuthUI();
      location.reload();
    } catch (err) {
      showError('dv-login-error', err.message);
    } finally {
      btn.disabled = false;
    }
  });

  // Register form.
  document.getElementById('dv-register-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideError('dv-register-error');
    const username = document.getElementById('dv-register-username').value;
    const email = document.getElementById('dv-register-email').value;
    const password = document.getElementById('dv-register-password').value;
    const confirm = document.getElementById('dv-register-confirm').value;
    const btn = document.getElementById('dv-register-submit');

    if (password !== confirm) { showError('dv-register-error', 'Passwords do not match'); return; }
    btn.disabled = true;

    try {
      const res = await fetch(API + 'auth/register', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, email, password }),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || data.error || 'Registration failed');

      App.token = data.token;
      App.user = data.user;
      localStorage.setItem('dv_token', data.token);
      localStorage.setItem('dv_user', JSON.stringify(data.user));
      hideModal('dv-register-modal');
      App.updateAuthUI();
      location.reload();
    } catch (err) {
      showError('dv-register-error', err.message);
    } finally {
      btn.disabled = false;
    }
  });
});

})();
