/**
 * Search Bar Module
 */
(function() {
'use strict';

const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';
let allPlaces = [];
let isOpen = false;

async function fetchPlaces() {
  try {
    const res = await fetch(API + 'places');
    if (res.ok) allPlaces = await res.json();
  } catch(e) { /* silent */ }
}

function createSearchBar() {
  const container = document.getElementById('dv-search-container');
  if (!container) return;

  container.innerHTML = `
    <div class="dv-search-bar" id="dv-search-bar">
      <button class="dv-search-toggle" id="dv-search-toggle" aria-label="Search">
        <i data-lucide="search" class="dv-icon-sm"></i>
      </button>
    </div>`;

  const bar = document.getElementById('dv-search-bar');
  const toggle = document.getElementById('dv-search-toggle');

  toggle.addEventListener('click', () => {
    if (isOpen) {
      closeSearch(bar);
    } else {
      openSearch(bar);
    }
  });

  document.addEventListener('click', (e) => {
    if (!container.contains(e.target)) closeSearch(bar);
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSearch(bar);
  });

  if (window.lucide) lucide.createIcons();
}

function openSearch(bar) {
  isOpen = true;
  bar.classList.add('expanded');
  const lang = window.DalatVibeApp?.lang || 'en';
  const ph = lang === 'vi' ? 'Tìm kiếm địa điểm...' : 'Search places...';
  bar.innerHTML = `
    <button class="dv-search-toggle" id="dv-search-toggle2"><i data-lucide="search" class="dv-icon-sm"></i></button>
    <input type="text" class="dv-search-input" id="dv-search-input" placeholder="${ph}" autofocus />
    <button id="dv-search-clear" style="display:none;padding:4px;border-radius:50%;"><i data-lucide="x" class="dv-icon-sm"></i></button>`;
  if (window.lucide) lucide.createIcons();

  const input = document.getElementById('dv-search-input');
  const clear = document.getElementById('dv-search-clear');
  input?.focus();

  input?.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    clear.style.display = q ? 'block' : 'none';
    showResults(q, bar);
  });

  clear?.addEventListener('click', () => {
    input.value = '';
    clear.style.display = 'none';
    removeResults(bar);
    input.focus();
  });

  document.getElementById('dv-search-toggle2')?.addEventListener('click', () => closeSearch(bar));
}

function closeSearch(bar) {
  isOpen = false;
  bar.classList.remove('expanded');
  bar.innerHTML = `<button class="dv-search-toggle" id="dv-search-toggle" aria-label="Search"><i data-lucide="search" class="dv-icon-sm"></i></button>`;
  removeResults(bar);
  if (window.lucide) lucide.createIcons();
  document.getElementById('dv-search-toggle')?.addEventListener('click', () => openSearch(bar));
}

function showResults(query, bar) {
  removeResults(bar);
  if (!query) return;

  const lang = window.DalatVibeApp?.lang || 'en';
  const isVi = lang === 'vi';
  const filtered = allPlaces.filter(p => {
    const fields = [p.title, p.titleVi, p.location, p.locationVi, p.category?.name].map(f => (f||'').toLowerCase());
    return fields.some(f => f.includes(query));
  }).slice(0, 8);

  const container = document.getElementById('dv-search-container');
  const div = document.createElement('div');
  div.className = 'dv-search-results';
  div.id = 'dv-search-results';

  if (filtered.length === 0) {
    div.innerHTML = `<div style="padding:1rem;text-align:center;"><p style="font-size:.875rem;opacity:.6;">${isVi ? 'Không tìm thấy kết quả' : 'No results found'}</p></div>`;
  } else {
    filtered.forEach(p => {
      const title = isVi && p.titleVi ? p.titleVi : p.title;
      const loc = isVi && p.locationVi ? p.locationVi : p.location;
      const homeUrl = (window.DalatVibe || {}).homeUrl || '/';
      div.innerHTML += `<a href="${homeUrl}place/${p.id}/" class="dv-search-item">
        <img src="${p.imagePath || ''}" alt="${title}" />
        <div class="dv-search-item-info"><h4>${title}</h4><span>${p.category?.name || ''} • ${loc || ''}</span></div>
      </a>`;
    });
  }

  container.appendChild(div);
}

function removeResults() {
  document.getElementById('dv-search-results')?.remove();
}

document.addEventListener('DOMContentLoaded', () => {
  fetchPlaces();
  createSearchBar();
});

})();
