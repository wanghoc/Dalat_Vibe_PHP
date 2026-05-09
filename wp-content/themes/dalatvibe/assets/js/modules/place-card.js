/**
 * Place Card Favorites Module
 */
(function() {
'use strict';

const App = window.DalatVibeApp;
const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';
let userFavorites = new Set();

async function loadFavorites() {
  if (!App.token) return;
  try {
    const res = await fetch(API + 'favorites', {
      headers: { 'Authorization': 'Bearer ' + App.token },
    });
    if (res.ok) {
      const data = await res.json();
      (data.favorites || []).forEach(f => userFavorites.add(f.placeId));
      updateFavButtons();
    }
  } catch(e) { /* silent */ }
}

function updateFavButtons() {
  document.querySelectorAll('.dv-place-card__fav').forEach(btn => {
    const id = parseInt(btn.dataset.placeId);
    btn.classList.toggle('liked', userFavorites.has(id));
  });
  if (window.lucide) lucide.createIcons();
}

window.DalatVibeCards = {
  toggleFavorite: async function(btn) {
    const placeId = parseInt(btn.dataset.placeId);
    if (!App.token) {
      document.dispatchEvent(new CustomEvent('dv:openLogin'));
      return;
    }

    const isLiked = userFavorites.has(placeId);
    btn.disabled = true;

    try {
      const res = await fetch(
        isLiked ? API + 'favorites?placeId=' + placeId : API + 'favorites',
        {
          method: isLiked ? 'DELETE' : 'POST',
          headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + App.token },
          body: isLiked ? undefined : JSON.stringify({ placeId }),
        }
      );
      if (res.ok) {
        if (isLiked) userFavorites.delete(placeId);
        else userFavorites.add(placeId);
        btn.classList.toggle('liked', !isLiked);
        if (window.lucide) lucide.createIcons();
      }
    } catch(e) { /* silent */ }
    finally { btn.disabled = false; }
  }
};

document.addEventListener('DOMContentLoaded', loadFavorites);

})();
