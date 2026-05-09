/**
 * Chat Widget Module
 */
(function() {
'use strict';

const App = window.DalatVibeApp;
const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';
let messages = [];
let isLoading = false;

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str;
  return div.innerHTML;
}

function simpleMarkdown(text) {
  return text
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
    .replace(/\*(.*?)\*/g, '<em>$1</em>')
    .replace(/^[-•]\s+(.+)/gm, '<li>$1</li>')
    .replace(/(<li>.*<\/li>)/gs, '<ul>$1</ul>')
    .replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>')
    .replace(/\n/g, '<br>');
}

function renderMessages() {
  const container = document.getElementById('dv-chat-messages');
  if (!container) return;

  let html = '';
  if (!App.token) {
    html += `<div class="dv-chat-login-notice">${App.t('chat.loginRequired')}</div>`;
  }
  messages.forEach(msg => {
    if (msg.type === 'user') {
      html += `<div class="dv-chat-msg user">${escapeHtml(msg.text)}</div>`;
    } else {
      html += `<div class="dv-chat-msg ai">${simpleMarkdown(msg.text)}</div>`;
    }
  });
  if (isLoading) {
    html += `<div class="dv-chat-thinking"><i data-lucide="loader-2" class="dv-icon-sm"></i> ${App.t('chat.thinking')}</div>`;
  }
  container.innerHTML = html;
  if (window.lucide) lucide.createIcons();
  container.scrollTop = container.scrollHeight;
}

async function sendMessage() {
  const input = document.getElementById('dv-chat-input');
  if (!input || !input.value.trim() || isLoading) return;

  if (!App.token) {
    messages.push({ type: 'ai', text: App.t('chat.loginRequired') });
    renderMessages();
    return;
  }

  const text = input.value.trim();
  messages.push({ type: 'user', text });
  input.value = '';
  isLoading = true;
  updateSendBtn();
  renderMessages();

  try {
    const res = await fetch(API + 'chat', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + App.token },
      body: JSON.stringify({ message: text, history: messages.slice(-10), language: App.lang }),
    });
    const data = await res.json();
    if (res.ok && data.response) {
      messages.push({ type: 'ai', text: data.response });
    } else {
      messages.push({ type: 'ai', text: App.t('chat.errorProcess') });
    }
  } catch (err) {
    messages.push({ type: 'ai', text: App.t('chat.errorConnection') });
  } finally {
    isLoading = false;
    updateSendBtn();
    renderMessages();
  }
}

function updateSendBtn() {
  const btn = document.getElementById('dv-chat-send');
  const input = document.getElementById('dv-chat-input');
  if (!btn || !input) return;
  const hasText = input.value.trim().length > 0 && !isLoading;
  btn.classList.toggle('active', hasText);
  btn.disabled = !hasText;
}

document.addEventListener('DOMContentLoaded', () => {
  const fab = document.getElementById('dv-chat-fab');
  const win = document.getElementById('dv-chat-window');
  const closeBtn = document.getElementById('dv-chat-close');
  const input = document.getElementById('dv-chat-input');
  const sendBtn = document.getElementById('dv-chat-send');

  if (!fab || !win) return;

  // Init greeting.
  messages = [{ type: 'ai', text: App.t('chat.greeting') }];

  fab.addEventListener('click', () => {
    const isOpen = win.classList.toggle('open');
    win.style.display = isOpen ? 'flex' : 'none';
    if (isOpen) renderMessages();
  });

  closeBtn?.addEventListener('click', () => {
    win.classList.remove('open');
    win.style.display = 'none';
  });

  sendBtn?.addEventListener('click', sendMessage);
  input?.addEventListener('input', updateSendBtn);
  input?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
  });

  // Re-init greeting on language change.
  document.addEventListener('dv:langChange', () => {
    messages = [{ type: 'ai', text: App.t('chat.greeting') }];
    renderMessages();
  });
});

})();
