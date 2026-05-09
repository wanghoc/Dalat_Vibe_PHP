/**
 * Weather Module — loads weather data into hero column and weather page
 */
(function() {
'use strict';

const API = (window.DalatVibe || {}).restUrl || '/wp-json/dalatvibe/v1/';

function getWeatherSvg(id, size) {
  const s = size || 64;
  const cl = `width="${s}" height="${s}" style="color:white;filter:drop-shadow(0 2px 4px rgba(0,0,0,.2))"`;
  if (id >= 200 && id < 300) return `<svg ${cl} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M19 16.9A5 5 0 0 0 18 7h-1.26a8 8 0 1 0-11.62 9"/><path d="m13 11-4 6h6l-4 6"/></svg>`;
  if (id >= 300 && id < 600) return `<svg ${cl} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20 16.2A5 5 0 0 0 18 7h-1.26a8 8 0 1 0-11.62 9"/><path d="M16 14v6M8 14v6M12 16v6"/></svg>`;
  if (id >= 600 && id < 700) return `<svg ${cl} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20 17.58A5 5 0 0 0 18 8h-1.26A8 8 0 1 0 4 16.25"/><path d="M8 16h.01M8 20h.01M12 18h.01M12 22h.01M16 16h.01M16 20h.01"/></svg>`;
  if (id >= 700 && id < 800) return `<svg ${cl} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20 16.2A5 5 0 0 0 18 7h-1.26a8 8 0 1 0-11.62 9"/></svg>`;
  if (id === 800) return `<svg ${cl} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>`;
  if (id > 800 && id <= 802) return `<svg ${cl} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M12 2v2M4.93 4.93l1.41 1.41M20 12h2M17.66 17.66l1.41 1.41M2 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/><path d="M17.5 21H9a5 5 0 1 1 .1-10A7 7 0 0 1 21 11.5a4.5 4.5 0 0 1-3.5 9.5Z"/></svg>`;
  return `<svg ${cl} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M17.5 21H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg>`;
}

function getWeatherTip(id, lang) {
  const vi = lang === 'vi';
  if (id >= 200 && id < 300) return vi ? 'Có giông bão. Nên ở trong nhà.' : 'Thunderstorms expected. Stay indoors.';
  if (id >= 300 && id < 400) return vi ? 'Mưa phùn nhẹ. Áo khoác nhẹ là đủ.' : 'Light drizzle. A light jacket should suffice.';
  if (id >= 500 && id < 600) return vi ? 'Đừng quên mang ô!' : "Don't forget your umbrella!";
  if (id >= 700 && id < 800) return vi ? 'Sương mù. Lái xe cẩn thận.' : 'Misty conditions. Drive carefully.';
  if (id === 800) return vi ? 'Ngày đẹp để đi dạo!' : 'Great day for outdoor exploration!';
  return vi ? 'Trời nhiều mây. Hoàn hảo để tham quan.' : 'Partly cloudy. Perfect for sightseeing.';
}

async function loadWeatherColumn() {
  const tempEl = document.getElementById('dv-wc-temp');
  if (!tempEl) return;

  try {
    const res = await fetch(API + 'weather');
    if (!res.ok) throw new Error();
    const data = await res.json();

    const lang = window.DalatVibeApp?.lang || 'en';
    document.getElementById('dv-wc-icon').innerHTML = getWeatherSvg(data.weatherId, 80);
    tempEl.textContent = data.temp + '°C';
    document.getElementById('dv-wc-desc').textContent = data.description.replace(/\b\w/g, c => c.toUpperCase());
    const humLabel = lang === 'vi' ? 'Độ ẩm' : 'Humidity';
    const windLabel = lang === 'vi' ? 'Gió' : 'Wind';
    document.getElementById('dv-wc-humidity').textContent = data.humidity + '% ' + humLabel;
    document.getElementById('dv-wc-wind').textContent = data.windSpeed + ' m/s ' + windLabel;
    document.getElementById('dv-wc-tip').textContent = getWeatherTip(data.weatherId, lang);
  } catch (e) {
    tempEl.textContent = '--°C';
    document.getElementById('dv-wc-desc').textContent = 'Weather Unavailable';
  }
}

// Expose for weather page.
window.DalatVibeWeather = { getWeatherSvg, getWeatherTip, loadWeatherColumn };

document.addEventListener('DOMContentLoaded', loadWeatherColumn);

})();
