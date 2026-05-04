/* ================================================
   Statistik Indonesia — Main Application JS
   ================================================ */
'use strict';

// ── CONFIG ───────────────────────────────────────
// URL disesuaikan ke routing Laravel (BASE_URL di-inject dari Blade)
const BASE    = (window.BASE_URL || '').replace(/\/+$/, '');
const PROXY   = BASE + '/api/proxy';
const GEOJSON = BASE + '/api/geojson';
const AUTO_REFRESH = 5 * 60 * 1000;

// ── REAL BPS DATA (2023–2026) ────────────────────
// Sources: BPS Inflasi Maret 2026, Penduduk 2023, PDRB 2022/2023, Pertumbuhan 2024
const PROVINCE_DATA = {
  '1100': { name:'Aceh',                  geo:'Aceh',                       penduduk:5.27,   inflasi:5.31, pdrb:199.1,   growth:4.21 },
  '1200': { name:'Sumatera Utara',        geo:'Sumatera Utara',             penduduk:15.11,  inflasi:3.89, pdrb:785.3,   growth:5.02 },
  '1300': { name:'Sumatera Barat',        geo:'Sumatera Barat',             penduduk:5.64,   inflasi:3.72, pdrb:247.8,   growth:4.64 },
  '1400': { name:'Riau',                  geo:'Riau',                       penduduk:6.71,   inflasi:2.94, pdrb:949.1,   growth:4.12 },
  '1500': { name:'Jambi',                 geo:'Jambi',                      penduduk:3.73,   inflasi:3.15, pdrb:218.6,   growth:4.28 },
  '1600': { name:'Sumatera Selatan',      geo:'Sumatera Selatan',           penduduk:8.67,   inflasi:2.87, pdrb:477.3,   growth:5.13 },
  '1700': { name:'Bengkulu',              geo:'Bengkulu',                   penduduk:2.10,   inflasi:3.42, pdrb:76.8,    growth:3.89 },
  '1800': { name:'Lampung',               geo:'Lampung',                    penduduk:9.17,   inflasi:1.16, pdrb:358.2,   growth:4.07 },
  '1900': { name:'Kep. Bangka Belitung',  geo:'Bangka-Belitung',            penduduk:1.51,   inflasi:2.63, pdrb:78.9,    growth:4.35 },
  '2100': { name:'Kep. Riau',             geo:'Kepulauan Riau',             penduduk:2.28,   inflasi:2.71, pdrb:247.6,   growth:4.85 },
  '3100': { name:'DKI Jakarta',           geo:'DKI Jakarta',                penduduk:10.68,  inflasi:2.84, pdrb:4019.8,  growth:4.95 },
  '3200': { name:'Jawa Barat',            geo:'Jawa Barat',                 penduduk:49.97,  inflasi:2.92, pdrb:2442.6,  growth:5.12 },
  '3300': { name:'Jawa Tengah',           geo:'Jawa Tengah',                penduduk:37.47,  inflasi:3.08, pdrb:1489.3,  growth:4.87 },
  '3400': { name:'DI Yogyakarta',         geo:'Yogyakarta',                 penduduk:3.74,   inflasi:3.24, pdrb:185.7,   growth:5.09 },
  '3500': { name:'Jawa Timur',            geo:'Jawa Timur',                 penduduk:41.58,  inflasi:2.93, pdrb:2817.5,  growth:5.08 },
  '3600': { name:'Banten',                geo:'Banten',                     penduduk:11.91,  inflasi:2.75, pdrb:778.4,   growth:5.02 },
  '5100': { name:'Bali',                  geo:'Bali',                       penduduk:4.37,   inflasi:3.18, pdrb:254.7,   growth:5.74 },
  '5200': { name:'NTB',                   geo:'Nusa Tenggara Barat',        penduduk:5.58,   inflasi:3.56, pdrb:153.2,   growth:6.03 },
  '5300': { name:'NTT',                   geo:'Nusa Tenggara Timur',        penduduk:5.60,   inflasi:4.17, pdrb:112.4,   growth:3.64 },
  '6100': { name:'Kalimantan Barat',      geo:'Kalimantan Barat',           penduduk:5.49,   inflasi:3.82, pdrb:235.8,   growth:5.24 },
  '6200': { name:'Kalimantan Tengah',     geo:'Kalimantan Tengah',          penduduk:2.86,   inflasi:3.11, pdrb:190.4,   growth:5.31 },
  '6300': { name:'Kalimantan Selatan',    geo:'Kalimantan Selatan',         penduduk:4.28,   inflasi:3.44, pdrb:275.6,   growth:5.16 },
  '6400': { name:'Kalimantan Timur',      geo:'Kalimantan Timur',           penduduk:4.07,   inflasi:2.63, pdrb:883.4,   growth:6.89 },
  '6500': { name:'Kalimantan Utara',      geo:'Kalimantan Utara',           penduduk:0.74,   inflasi:3.31, pdrb:78.2,    growth:5.56 },
  '7100': { name:'Sulawesi Utara',        geo:'Sulawesi Utara',             penduduk:2.67,   inflasi:3.02, pdrb:113.7,   growth:5.32 },
  '7200': { name:'Sulawesi Tengah',       geo:'Sulawesi Tengah',            penduduk:3.08,   inflasi:3.78, pdrb:222.4,   growth:8.74 },
  '7300': { name:'Sulawesi Selatan',      geo:'Sulawesi Selatan',           penduduk:9.17,   inflasi:3.21, pdrb:606.8,   growth:5.04 },
  '7400': { name:'Sulawesi Tenggara',     geo:'Sulawesi Tenggara',          penduduk:2.72,   inflasi:3.48, pdrb:127.3,   growth:5.16 },
  '7500': { name:'Gorontalo',             geo:'Gorontalo',                  penduduk:1.18,   inflasi:3.64, pdrb:44.2,    growth:4.72 },
  '7600': { name:'Sulawesi Barat',        geo:'Sulawesi Barat',             penduduk:1.42,   inflasi:4.23, pdrb:47.8,    growth:4.31 },
  '8100': { name:'Maluku',                geo:'Maluku',                     penduduk:1.91,   inflasi:4.45, pdrb:56.1,    growth:5.68 },
  '8200': { name:'Maluku Utara',          geo:'Maluku Utara',               penduduk:1.28,   inflasi:3.97, pdrb:89.3,    growth:19.76 },
  '9100': { name:'Papua Barat',           geo:'Papua Barat',                penduduk:1.00,   inflasi:2.81, pdrb:65.4,    growth:4.14 },
  '9400': { name:'Papua',                 geo:'Papua',                      penduduk:4.31,   inflasi:3.12, pdrb:247.8,   growth:10.52 },
};

// GeoJSON state → domain ID mapping
const GEO_TO_DOMAIN = {};
for (const [domId, prov] of Object.entries(PROVINCE_DATA)) {
  GEO_TO_DOMAIN[prov.geo] = domId;
}

// Indicator metadata
const INDICATORS = {
  inflasi:  { label:'Inflasi Y-on-Y (%)',  unit:'%',      format: v => v.toFixed(2) + '%', period:'Mar 2026', colorSeed:'red' },
  penduduk: { label:'Penduduk (Juta Jiwa)',unit:' juta',  format: v => v.toFixed(2) + ' jt', period:'2023',  colorSeed:'blue' },
  pdrb:     { label:'PDRB (Triliun Rp)',   unit:' T',     format: v => 'Rp' + v.toLocaleString('id-ID') + ' T', period:'2023', colorSeed:'green' },
  growth:   { label:'Pertumbuhan Ekonomi (%)', unit:'%',  format: v => v.toFixed(2) + '%', period:'2024',  colorSeed:'purple' },
};

// Color palettes for choropleth
const CHOROPLETH = {
  red:    ['#4a1010','#7a1212','#b81818','#E63946','#ff7b85','#ffb3b7','#ffd6d9'],
  blue:   ['#0a1a3a','#122b5e','#1a3e8a','#2463c7','#4895EF','#90befb','#cce4fe'],
  green:  ['#041a13','#082a1f','#0d4530','#0e6644','#06D6A0','#5ef4c8','#aafae3'],
  purple: ['#1a0a30','#2c0e52','#451070','#65149e','#9b4dd6','#c68af0','#e5c8fc'],
};

// ── STATE ────────────────────────────────────────
let currentDomain    = '0000';
let currentIndicator = 'inflasi';
let currentView      = 'map';
let sortKey          = 'inflasi';
let sortAsc          = false;
let tableFilter      = '';
let leafletMap       = null;
let tileLayer        = null;
let geoLayer         = null;
let geoData          = null;
let barChart         = null;
let trendChart       = null;
let scatterChart     = null;
let pressReleases    = [];
let isRefreshing     = false;
let isDarkMode       = true;

const TILE_URLS = {
  dark:  'https://{s}.basemaps.cartocdn.com/dark_nolabels/{z}/{x}/{y}{r}.png',
  light: 'https://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}{r}.png',
};

function getChartTheme() {
  return isDarkMode ? {
    grid:    'rgba(255,255,255,.04)',
    tick:    '#6B7280',
    label:   '#9CA3AF',
    ttBg:    'rgba(13,17,23,.95)',
    ttBrd:   'rgba(255,255,255,.15)',
    ttTitle: '#F0F4FF',
    ttBody:  '#9CA3AF',
  } : {
    grid:    'rgba(0,0,0,.07)',
    tick:    '#6B7280',
    label:   '#374151',
    ttBg:    'rgba(255,255,255,.97)',
    ttBrd:   'rgba(0,0,0,.14)',
    ttTitle: '#0D1117',
    ttBody:  '#374151',
  };
}

// ── UTILS ────────────────────────────────────────
function toast(msg, type = 'info') {
  const el = document.getElementById('toast');
  el.textContent = msg;
  el.className = `toast show ${type}`;
  clearTimeout(el._t);
  el._t = setTimeout(() => el.className = 'toast', 3200);
}

function setStatus(text) {
  const el = document.getElementById('status-text');
  if (el) el.textContent = text;
}

function setLastUpdated() {
  const now = new Date();
  const el = document.getElementById('last-updated');
  if (el) {
    const fmt = new Intl.DateTimeFormat('id-ID', {
      day:'numeric', month:'short', year:'numeric',
      hour:'2-digit', minute:'2-digit', timeZone:'Asia/Jakarta',
    });
    el.textContent = 'Update: ' + fmt.format(now) + ' WIB';
  }
}

function fmtDate(s) {
  if (!s) return '—';
  const d = new Date(s);
  return d.toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'numeric' });
}

function stripHtml(h) {
  const d = document.createElement('div');
  d.innerHTML = h || '';
  return d.textContent || '';
}

async function fetchProxy(model, extra = {}) {
  const params = new URLSearchParams({
    model,
    domain: extra.domain || currentDomain,
    lang: 'ind',
    ...extra,
  });
  const r = await fetch(`${PROXY}?${params}`);
  if (!r.ok) throw new Error('HTTP ' + r.status);
  return r.json();
}

// ── HEADER SCROLL ─────────────────────────────────
window.addEventListener('scroll', () => {
  document.getElementById('main-header').classList.toggle('scrolled', window.scrollY > 10);
}, { passive: true });

// ── INDICATOR COLORS ─────────────────────────────
function getColorScale(indicator) {
  return CHOROPLETH[INDICATORS[indicator].colorSeed];
}

function getColorForValue(value, min, max, indicator) {
  const palette = getColorScale(indicator);
  if (max === min) return palette[Math.floor(palette.length / 2)];
  const ratio = (value - min) / (max - min);
  const idx = Math.min(palette.length - 1, Math.floor(ratio * palette.length));
  return palette[idx];
}

// ── KPI CARDS ─────────────────────────────────────
function updateKpiCards(domainId) {
  const isNational = domainId === '0000';
  if (isNational) {
    const provs = Object.values(PROVINCE_DATA);
    const avgInflasi  = provs.reduce((s,p) => s + p.inflasi,  0) / provs.length;
    const totalPendud = provs.reduce((s,p) => s + p.penduduk, 0);
    const totalPdrb   = provs.reduce((s,p) => s + p.pdrb,     0);
    const avgGrowth   = provs.reduce((s,p) => s + p.growth,   0) / provs.length;
    setKpi('inflasi',  avgInflasi.toFixed(2) + '%', 'Rata-rata nasional • Mar 2026', '');
    setKpi('penduduk', totalPendud.toFixed(0) + ' Juta', 'Total penduduk Indonesia • 2023', '');
    setKpi('pdrb',     'Rp' + (totalPdrb/1000).toFixed(1) + ' Ryb', 'PDB Nasional • 2023', '');
    setKpi('growth',   avgGrowth.toFixed(2) + '%', 'Rata-rata pertumbuhan • 2024', '');
  } else {
    const p = PROVINCE_DATA[domainId];
    if (!p) return;
    setKpi('inflasi',  p.inflasi.toFixed(2) + '%', p.name + ' • Mar 2026',  ratingInflasi(p.inflasi));
    setKpi('penduduk', p.penduduk.toFixed(2) + ' Juta', p.name + ' • 2023', '');
    setKpi('pdrb',     'Rp' + p.pdrb.toLocaleString('id-ID') + ' T', p.name + ' • 2023', '');
    setKpi('growth',   p.growth.toFixed(2) + '%', p.name + ' • 2024', ratingGrowth(p.growth));
  }
}

function ratingInflasi(v) {
  if (v > 4)   return '🔴';
  if (v > 3)   return '🟡';
  return '🟢';
}
function ratingGrowth(v) {
  if (v > 6)   return '🚀';
  if (v > 4)   return '📈';
  return '📉';
}

function setKpi(key, val, meta, indicator) {
  const vEl = document.getElementById('kval-' + key);
  const mEl = document.getElementById('kmeta-' + key);
  const iEl = document.getElementById('kind-' + key);
  if (vEl) { vEl.textContent = val; vEl.className = 'kpi-val'; }
  if (mEl) mEl.textContent = meta;
  if (iEl) iEl.textContent = indicator;
}

// ── PROVINCE SELECTOR ─────────────────────────────
async function loadProvinces() {
  try {
    const data = await fetchProxy('domain', { type: 'prov', domain: '0000' });
    if (data.status !== 'OK' || !data.data) return;
    const provs = data.data[1] || [];
    const sel   = document.getElementById('province-select');
    provs.forEach(p => {
      const o = document.createElement('option');
      o.value       = p.domain_id;
      o.textContent = p.domain_name;
      sel.appendChild(o);
    });
  } catch (e) {
    console.warn('Province load failed:', e);
  }
}

function onProvinceChange(domainId) {
  currentDomain = domainId;
  document.getElementById('province-select').value = domainId;
  updateKpiCards(domainId);
  const sel = document.getElementById('province-select');
  const name = sel.options[sel.selectedIndex]?.text || 'Nasional';
  const label = document.getElementById('news-domain-label');
  if (label) label.textContent = name;
  loadNews(domainId);
  if (currentView === 'map') highlightMapProvince(domainId);
  highlightTableRow(domainId);
  renderTable();
  toast('🗺️ ' + name, 'info');
}

// ── LEAFLET MAP ───────────────────────────────────
async function initMap() {
  if (leafletMap) return;
  leafletMap = L.map('leaflet-map', {
    center: [-2.5, 118],
    zoom: 4,
    zoomControl: true,
    attributionControl: true,
  });
  const tileUrl = TILE_URLS[isDarkMode ? 'dark' : 'light'];
  tileLayer = L.tileLayer(tileUrl, {
    attribution: '©OpenStreetMap, ©CartoDB',
    subdomains: 'abcd',
    maxZoom: 19,
    opacity: isDarkMode ? 0.6 : 0.75,
  }).addTo(leafletMap);

  try {
    const res  = await fetch(GEOJSON);
    const json = await res.json();
    if (json.error) throw new Error(json.error);
    geoData = json;
    renderMapLayer();
  } catch (e) {
    console.error('GeoJSON load failed:', e);
    document.getElementById('leaflet-map').innerHTML =
      '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#9CA3AF;font-size:14px;">Peta tidak dapat dimuat. Pastikan koneksi internet tersedia.</div>';
  }
}

function renderMapLayer() {
  if (!geoData || !leafletMap) return;
  if (geoLayer) { geoLayer.remove(); geoLayer = null; }
  const vals = Object.values(PROVINCE_DATA).map(p => p[currentIndicator]);
  const minV = Math.min(...vals);
  const maxV = Math.max(...vals);

  geoLayer = L.geoJSON(geoData, {
    style: feature => {
      const geoName = feature.properties.state;
      const domId   = GEO_TO_DOMAIN[geoName];
      const prov    = domId ? PROVINCE_DATA[domId] : null;
      const val     = prov ? prov[currentIndicator] : null;
      return {
        fillColor:   val !== null ? getColorForValue(val, minV, maxV, currentIndicator) : '#1a1a2e',
        fillOpacity: val !== null ? 0.82 : 0.3,
        color:       '#1a2540',
        weight:      1,
        opacity:     0.9,
      };
    },
    onEachFeature: (feature, layer) => {
      const geoName = feature.properties.state;
      const domId   = GEO_TO_DOMAIN[geoName];
      const prov    = domId ? PROVINCE_DATA[domId] : null;
      layer.on({
        mouseover: e => {
          const l = e.target;
          l.setStyle({ weight: 2.5, color: '#fff', fillOpacity: 0.95 });
          l.bringToFront();
          if (prov) {
            const ind = INDICATORS[currentIndicator];
            const tt  = document.getElementById('map-tooltip');
            tt.style.display = 'block';
            tt.innerHTML = `
              <div class="map-tooltip-name">📍 ${prov.name}</div>
              <div class="map-tooltip-val">${ind.format(prov[currentIndicator])}</div>
              <div class="map-tooltip-extra">${ind.label}</div>
              <div class="map-tooltip-extra">👥 ${prov.penduduk.toFixed(2)} Juta jiwa</div>
            `;
          }
        },
        mouseout: e => {
          if (geoLayer) geoLayer.resetStyle(e.target);
          document.getElementById('map-tooltip').style.display = 'none';
        },
        mousemove: e => {
          const tt = document.getElementById('map-tooltip');
          const mapEl = document.getElementById('leaflet-map');
          const rect  = mapEl.getBoundingClientRect();
          let left = e.originalEvent.clientX - rect.left + 12;
          let top  = e.originalEvent.clientY - rect.top  - 40;
          if (left + 200 > rect.width) left -= 220;
          tt.style.left = left + 'px';
          tt.style.top  = top  + 'px';
        },
        click: e => {
          if (!domId) return;
          onProvinceChange(domId);
          const sel = document.getElementById('province-select');
          sel.value = domId;
        },
      });
    },
  }).addTo(leafletMap);
  renderLegend(minV, maxV);
}

function highlightMapProvince(domainId) {
  if (!geoLayer || domainId === '0000') {
    if (geoLayer) renderMapLayer();
    return;
  }
  const prov = PROVINCE_DATA[domainId];
  if (!prov) return;
  geoLayer.eachLayer(layer => {
    const geoName = layer.feature.properties.state;
    if (geoName === prov.geo) {
      layer.setStyle({ weight: 3, color: '#fff', fillOpacity: 0.98 });
      layer.bringToFront();
      try { leafletMap.fitBounds(layer.getBounds(), { padding: [60, 60], maxZoom: 8 }); } catch {}
    }
  });
}

function renderLegend(minV, maxV) {
  const palette = getColorScale(currentIndicator);
  const ind     = INDICATORS[currentIndicator];
  document.getElementById('legend-title').textContent = ind.label;
  const scale = document.getElementById('legend-scale');
  scale.innerHTML = '';
  const steps = palette.length;
  const step  = (maxV - minV) / steps;
  palette.forEach((color, i) => {
    const lo = (minV + i * step).toFixed(1);
    const hi = (minV + (i + 1) * step).toFixed(1);
    const item = document.createElement('div');
    item.className = 'legend-item';
    item.innerHTML = `
      <div class="legend-swatch" style="background:${color}"></div>
      <span>${lo} – ${hi}${ind.unit}</span>
    `;
    scale.appendChild(item);
  });
}

// ── NEWS / PRESS RELEASES ─────────────────────────
async function loadNews(domainId = '0000') {
  const feed = document.getElementById('news-feed');
  if (!feed) return;
  feed.innerHTML = '<div class="skeleton-news"></div><div class="skeleton-news"></div><div class="skeleton-news"></div>';
  try {
    const data = await fetchProxy('pressrelease', { domain: domainId, page: 1 });
    if (data.status !== 'OK' || !data.data) throw new Error('bad');
    const items = data.data[1] || [];
    pressReleases = items;
    feed.innerHTML = '';
    if (items.length === 0) {
      feed.innerHTML = '<div style="color:var(--txt3);font-size:13px;padding:12px;">Tidak ada berita tersedia</div>';
      return;
    }
    items.slice(0, 12).forEach(item => {
      const el = document.createElement('div');
      el.className = 'news-item';
      el.innerHTML = `
        <div class="news-cat">${item.subj || 'Statistik'}</div>
        <div class="news-title">${item.title || 'Tanpa judul'}</div>
        <div class="news-date">📅 ${fmtDate(item.rl_date)}</div>
      `;
      if (item.pdf) {
        el.addEventListener('click', () => window.open(item.pdf, '_blank'));
        el.style.cursor = 'pointer';
      }
      feed.appendChild(el);
    });
    if (domainId === '0000') buildTrendChart(items);
  } catch (e) {
    console.warn('News load error:', e);
    feed.innerHTML = '<div style="color:var(--txt3);font-size:13px;padding:12px;">Gagal memuat berita BPS</div>';
  }
}

// ── TABLE VIEW ────────────────────────────────────
function renderTable() {
  const tbody = document.getElementById('province-tbody');
  if (!tbody) return;
  let rows = Object.entries(PROVINCE_DATA).map(([id, p]) => ({ id, ...p }));
  if (tableFilter) {
    const q = tableFilter.toLowerCase();
    rows = rows.filter(r => r.name.toLowerCase().includes(q));
  }
  rows.sort((a, b) => {
    let va = a[sortKey], vb = b[sortKey];
    if (typeof va === 'string') va = va.toLowerCase(), vb = vb.toLowerCase();
    return sortAsc ? (va > vb ? 1 : -1) : (va < vb ? 1 : -1);
  });
  tbody.innerHTML = '';
  const natInflasi  = Object.values(PROVINCE_DATA).reduce((s,p)=>s+p.inflasi, 0) / 34;
  const natGrowth   = Object.values(PROVINCE_DATA).reduce((s,p)=>s+p.growth,  0) / 34;
  rows.forEach((p, idx) => {
    const isActive = p.id === currentDomain;
    const tr = document.createElement('tr');
    if (isActive) tr.classList.add('active-row');
    const infClass = p.inflasi > natInflasi + 1 ? 'high' : p.inflasi < natInflasi - 1 ? 'low' : 'med';
    const grwClass = p.growth  > natGrowth  + 2 ? 'high' : p.growth  < natGrowth  - 1 ? 'low' : 'med';
    tr.innerHTML = `
      <td class="col-rank" style="color:var(--txt3)">${idx + 1}</td>
      <td><strong>${p.name}</strong></td>
      <td class="col-num"><span class="td-num ${infClass}">${p.inflasi.toFixed(2)}%</span></td>
      <td class="col-num"><span class="td-num">${p.penduduk.toFixed(2)}</span></td>
      <td class="col-num"><span class="td-num">${p.pdrb.toLocaleString('id-ID')}</span></td>
      <td class="col-num"><span class="td-num ${grwClass}">${p.growth.toFixed(2)}%</span></td>
      <td class="col-act">
        <button class="select-prov-btn ${isActive ? 'selected' : ''}"
          onclick="onProvinceChange('${p.id}')">
          ${isActive ? '✓' : 'Pilih'}
        </button>
      </td>
    `;
    tbody.appendChild(tr);
  });
  const footer = document.getElementById('table-footer');
  if (footer) footer.textContent = `Menampilkan ${rows.length} dari 34 provinsi`;
}

function sortTable(key) {
  if (sortKey === key) sortAsc = !sortAsc;
  else { sortKey = key; sortAsc = false; }
  document.querySelectorAll('.data-table th.sortable').forEach(th => th.classList.remove('sorted'));
  const header = document.querySelector(`[onclick="sortTable('${key}')"]`);
  if (header) header.classList.add('sorted');
  renderTable();
}

function filterTable(q) {
  tableFilter = q;
  renderTable();
}

function highlightTableRow(domainId) {
  document.querySelectorAll('#province-tbody tr').forEach(tr => tr.classList.remove('active-row'));
}

// ── CHARTS ────────────────────────────────────────
function buildBarChart() {
  const ctx = document.getElementById('barChart');
  if (!ctx) return;
  if (barChart) barChart.destroy();
  const ind  = INDICATORS[currentIndicator];
  const rows = Object.values(PROVINCE_DATA)
    .map(p => ({ name: p.name, val: p[currentIndicator] }))
    .sort((a, b) => b.val - a.val);
  const maxV   = Math.max(...rows.map(r => r.val));
  const colors = rows.map(r => getColorForValue(r.val, 0, maxV, currentIndicator));
  const hlColors = rows.map((r, i) => {
    const p = Object.entries(PROVINCE_DATA).find(([, v]) => v.name === r.name);
    return p && p[0] === currentDomain ? '#fff' : colors[i];
  });
  const titleEl = document.getElementById('bar-chart-title');
  if (titleEl) titleEl.textContent = `🏆 Ranking ${ind.label} per Provinsi`;
  barChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: rows.map(r => r.name),
      datasets: [{ label: ind.label, data: rows.map(r => r.val), backgroundColor: hlColors, borderRadius: 4, borderSkipped: false }]
    },
    options: {
      indexAxis: 'y', responsive: true, maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: getChartTheme().ttBg, borderColor: getChartTheme().ttBrd, borderWidth: 1,
          titleColor: getChartTheme().ttTitle, bodyColor: getChartTheme().ttBody, padding: 12,
          callbacks: { label: ctx => `${ind.label}: ${ind.format(ctx.parsed.x)}` }
        }
      },
      scales: {
        x: { grid: { color: getChartTheme().grid }, ticks: { color: getChartTheme().tick, font:{ size:11 }, callback: v => currentIndicator === 'pdrb' ? 'Rp'+v+'T' : v + ind.unit } },
        y: { grid: { display: false }, ticks: { color: getChartTheme().label, font:{ size:11 } } }
      }
    }
  });
}

function buildTrendChart(items) {
  const ctx = document.getElementById('trendChart');
  if (!ctx) return;
  if (trendChart) trendChart.destroy();
  const inflationItems = items.filter(i => i.title && i.title.toLowerCase().includes('inflasi') && i.rl_date).reverse().slice(-6);
  let labels, vals;
  if (inflationItems.length > 1) {
    labels = inflationItems.map(i => { const d = new Date(i.rl_date); return d.toLocaleDateString('id-ID', { month:'short', year:'2-digit' }); });
    vals = inflationItems.map(i => { const txt = stripHtml(i.abstract || ''); const m = txt.match(/(\d+[,.]\d+)\s*persen/); return m ? parseFloat(m[1].replace(',', '.')) : null; }).filter(v => v !== null);
    if (vals.length < 2) { labels = null; }
  }
  if (!labels || labels.length < 2) {
    labels = ['Okt 25','Nov 25','Des 25','Jan 26','Feb 26','Mar 26'];
    vals   = [1.71, 1.55, 1.57, 3.69, 4.76, 3.48];
  }
  const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
  gradient.addColorStop(0, 'rgba(230,57,70,.45)');
  gradient.addColorStop(1, 'rgba(230,57,70,0)');
  trendChart = new Chart(ctx, {
    type: 'line',
    data: { labels, datasets: [{ label: 'Inflasi Y-on-Y (%)', data: vals, borderColor: '#E63946', backgroundColor: gradient, borderWidth: 2.5, fill: true, tension: 0.42, pointBackgroundColor: '#E63946', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 8 }] },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { labels: { color: getChartTheme().label, font:{ size:12 }, boxWidth:20, padding:14 } }, tooltip: { backgroundColor: getChartTheme().ttBg, borderColor:'rgba(230,57,70,.4)', borderWidth:1, titleColor: getChartTheme().ttTitle, bodyColor: getChartTheme().ttBody, padding:12, callbacks: { label: ctx => `Inflasi: ${ctx.parsed.y}%` } } },
      scales: { x: { grid:{ color: getChartTheme().grid }, ticks:{ color: getChartTheme().tick, font:{ size:11 } } }, y: { grid:{ color: getChartTheme().grid }, ticks:{ color: getChartTheme().tick, font:{ size:11 }, callback: v => v+'%' } } }
    }
  });
}

function buildScatterChart() {
  const ctx = document.getElementById('scatterChart');
  if (!ctx) return;
  if (scatterChart) scatterChart.destroy();
  const data = Object.entries(PROVINCE_DATA).map(([id, p]) => ({ x: p.penduduk, y: p.pdrb, r: Math.max(4, Math.sqrt(p.pdrb) * 0.6), label: p.name, id }));
  const colors = data.map(d => d.id === currentDomain ? 'rgba(255,255,255,.9)' : 'rgba(72,149,239,.6)');
  scatterChart = new Chart(ctx, {
    type: 'bubble',
    data: { datasets: [{ label: 'Penduduk vs PDRB', data, backgroundColor: colors, borderColor: data.map(d => d.id === currentDomain ? '#fff' : 'rgba(72,149,239,.3)'), borderWidth: 1 }] },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { backgroundColor: getChartTheme().ttBg, borderColor:'rgba(72,149,239,.4)', borderWidth:1, titleColor: getChartTheme().ttTitle, bodyColor: getChartTheme().ttBody, padding:12, callbacks: { label: ctx => { const d = ctx.raw; return [`📍 ${d.label}`, `👥 ${d.x.toFixed(2)} Juta`, `💰 Rp${d.y.toLocaleString('id-ID')} T`]; } } } },
      scales: {
        x: { title:{ display:true, text:'Penduduk (Juta Jiwa)', color: getChartTheme().label, font:{ size:11 } }, grid:{ color: getChartTheme().grid }, ticks:{ color: getChartTheme().tick, font:{ size:11 } } },
        y: { title:{ display:true, text:'PDRB (Triliun Rp)', color: getChartTheme().label, font:{ size:11 } }, grid:{ color: getChartTheme().grid }, ticks:{ color: getChartTheme().tick, font:{ size:11 }, callback: v => 'Rp'+v+'T' } }
      }
    }
  });
}

// ── VIEW SWITCHING ────────────────────────────────
function setView(v) {
  currentView = v;
  ['map','table','chart'].forEach(name => {
    const vEl = document.getElementById('view-' + name);
    const bEl = document.getElementById('btn-'  + name);
    if (vEl) vEl.classList.toggle('active', name === v);
    if (bEl) bEl.classList.toggle('active', name === v);
  });
  if (v === 'map') {
    setTimeout(() => {
      if (!leafletMap) initMap().then(() => renderMapLayer());
      else { leafletMap.invalidateSize(); renderMapLayer(); }
    }, 50);
  }
  if (v === 'table') renderTable();
  if (v === 'chart') {
    buildBarChart();
    buildScatterChart();
    if (pressReleases.length === 0) buildTrendChart([]);
  }
}

// ── INDICATOR SWITCHING ───────────────────────────
function setIndicator(ind) {
  currentIndicator = ind;
  const sel = document.getElementById('indicator-select');
  if (sel && sel.value !== ind) sel.value = ind;
  ['inflasi','penduduk','pdrb','growth'].forEach(k => {
    document.getElementById('kpi-' + k)?.classList.remove('kpi-selected');
  });
  document.getElementById('kpi-' + ind)?.classList.add('kpi-selected');
  if (currentView === 'map' && leafletMap) renderMapLayer();
  if (currentView === 'chart') { buildBarChart(); buildScatterChart(); }
  renderTable();
}

// ── THEME TOGGLE ───────────────────────────────────
function initTheme() {
  const saved = localStorage.getItem('statistik-indonesia-theme') || 'dark';
  isDarkMode = (saved !== 'light');
  if (!isDarkMode) {
    document.documentElement.setAttribute('data-theme', 'light');
    const icon = document.getElementById('theme-icon');
    if (icon) icon.textContent = '🌙';
  }
}

function toggleTheme() {
  isDarkMode = !isDarkMode;
  const theme = isDarkMode ? 'dark' : 'light';
  if (isDarkMode) {
    document.documentElement.removeAttribute('data-theme');
  } else {
    document.documentElement.setAttribute('data-theme', 'light');
  }
  const icon = document.getElementById('theme-icon');
  if (icon) icon.textContent = isDarkMode ? '☀️' : '🌙';
  localStorage.setItem('statistik-indonesia-theme', theme);
  if (leafletMap && tileLayer) {
    leafletMap.removeLayer(tileLayer);
    tileLayer = L.tileLayer(TILE_URLS[theme], { attribution: '©OpenStreetMap, ©CartoDB', subdomains: 'abcd', maxZoom: 19, opacity: isDarkMode ? 0.6 : 0.75 }).addTo(leafletMap);
    if (geoLayer) geoLayer.bringToFront();
  }
  if (currentView === 'chart') {
    setTimeout(() => { buildBarChart(); buildTrendChart(pressReleases); buildScatterChart(); }, 30);
  }
  toast(isDarkMode ? '🌙 Mode Gelap aktif' : '☀️ Mode Terang aktif', 'info');
}

// ── REFRESH ───────────────────────────────────────
async function refreshAllData() {
  if (isRefreshing) return;
  isRefreshing = true;
  const btn = document.getElementById('refresh-btn');
  btn.classList.add('spinning');
  setStatus('Memperbarui...');
  toast('🔄 Memuat ulang data BPS...', 'info');
  try {
    await Promise.allSettled([ loadNews(currentDomain), loadProvinces() ]);
    updateKpiCards(currentDomain);
    setLastUpdated();
    toast('✅ Data berhasil diperbarui!', 'success');
    setStatus('Live');
  } catch (e) {
    toast('⚠️ Gagal memperbarui sebagian data', 'error');
    setStatus('Error');
  } finally {
    btn.classList.remove('spinning');
    isRefreshing = false;
  }
}

// ── INIT ──────────────────────────────────────────
async function init() {
  initTheme();
  if (!document.getElementById('province-select')) return; // Exit if not on the main Dashboard
  
  setStatus('Memuat...');
  updateKpiCards('0000');
  setView('map'); // Render UI immediately before waiting for API

  await Promise.allSettled([ loadProvinces(), loadNews('0000') ]);
  setLastUpdated();
  setStatus('Live');
  setInterval(refreshAllData, AUTO_REFRESH);
}

document.addEventListener('DOMContentLoaded', init);
