@extends('layouts.app')
@section('title', 'Dashboard Industri')
@section('description', 'Statistik Industri Besar dan Sedang Indonesia dari BPS.')

@section('content')
<div class="bg-particles" aria-hidden="true">
  <div class="particle p1"></div><div class="particle p2"></div><div class="particle p3"></div>
</div>

<header class="header" id="main-header">
  <div class="header-inner">
    <div class="brand">
      <span class="brand-flag">🇮🇩</span>
      <div><div class="brand-name">Statistik Indonesia</div><div class="brand-sub">Statistik Indonesia X BPS API</div></div>
    </div>
    <div class="header-controls"><div class="ctrl-group">
      <nav class="ind-nav">
        <a href="{{ route('industry.index') }}" class="ind-nav-link active">🏭 Industri</a>
        <a href="{{ route('dashboard') }}" class="ind-nav-link">📊 Makro</a>
      </nav>
      <button class="theme-btn" id="theme-btn" onclick="indToggleTheme()" title="Ganti tema"><span id="theme-icon">☀️</span></button>
      @auth
      <div class="user-pill">
        @if(Auth::user()->avatar)
          <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="user-avatar" referrerpolicy="no-referrer"/>
        @else
          <div class="user-avatar-placeholder">{{ substr(Auth::user()->name,0,1) }}</div>
        @endif
        <span class="user-name">{{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">@csrf
          <button type="submit" class="logout-btn" title="Logout">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
          </button>
        </form>
      </div>
      @endauth
    </div></div>
  </div>
</header>

<section class="hero">
  <div class="container">
    <h1 class="hero-title">
      <span class="hero-grad">Industri</span> Indonesia
      <span class="live-chip"><span class="live-dot"></span>BPS Data</span>
    </h1>
    <p class="hero-sub">Data <strong>Industri Besar &amp; Sedang (IBS)</strong> — Badan Pusat Statistik RI</p>
  </div>
</section>

{{-- KPI Cards --}}
<section class="kpi-sec">
  <div class="container">
    <div class="kpi-grid">
      <div class="kpi-card kpi-blue"><div class="kpi-icon">🏭</div><div>
        <div class="kpi-label">Nilai Produksi IBS</div>
        <div class="kpi-val" id="kval-produksi">Rp 5.812 T</div>
        <div class="kpi-meta">Tahun 2023 • Miliar Rp</div>
      </div></div>
      <div class="kpi-card kpi-red"><div class="kpi-icon">🏢</div><div>
        <div class="kpi-label">Jumlah Perusahaan</div>
        <div class="kpi-val" id="kval-perusahaan">32.046</div>
        <div class="kpi-meta">Tahun 2023 • Unit Usaha</div>
      </div></div>
      <div class="kpi-card kpi-green"><div class="kpi-icon">👷</div><div>
        <div class="kpi-label">Tenaga Kerja IBS</div>
        <div class="kpi-val" id="kval-tenaga">5,71 Jt</div>
        <div class="kpi-meta">Tahun 2023 • Orang</div>
      </div></div>
      <div class="kpi-card kpi-purple"><div class="kpi-icon">💵</div><div>
        <div class="kpi-label">Total Upah & Gaji</div>
        <div class="kpi-val" id="kval-upah">Rp 562,9 T</div>
        <div class="kpi-meta">Tahun 2023 • Miliar Rp</div>
      </div></div>
    </div>
  </div>
</section>

<main class="main">
  <div class="container">
    <div class="view-toggle">
      <button class="view-btn active" id="btn-chart"  onclick="indSetTab('chart')">📊 Grafik Tren</button>
      <button class="view-btn"        id="btn-sector" onclick="indSetTab('sector')">🏭 Per Sektor</button>
      <button class="view-btn"        id="btn-map"    onclick="indSetTab('map')">🗺️ Peta Wilayah</button>
      <button class="view-btn"        id="btn-news"   onclick="indSetTab('news')">📰 Berita Industri</button>
    </div>

    <div class="view-container">

      {{-- TAB: GRAFIK TREN --}}
      <div class="view active" id="view-chart">
        <div class="charts-grid">
          <div class="chart-card full-width">
            <div class="chart-card-header">
              <h2>📈 Tren Nilai Produksi IBS (Miliar Rp)</h2>
              <div class="chart-subtitle">Sumber: Statistik Industri BPS 2018–2023</div>
            </div>
            <div class="chart-body tall"><canvas id="produksiChart"></canvas></div>
          </div>
          <div class="chart-card">
            <div class="chart-card-header">
              <h2>🏢 Jumlah Perusahaan IBS</h2>
              <div class="chart-subtitle">Perkembangan unit usaha 2018–2023</div>
            </div>
            <div class="chart-body"><canvas id="perusahaanChart"></canvas></div>
          </div>
          <div class="chart-card">
            <div class="chart-card-header">
              <h2>👷 Tenaga Kerja IBS</h2>
              <div class="chart-subtitle">Penyerapan tenaga kerja (ribu orang)</div>
            </div>
            <div class="chart-body"><canvas id="tenagaChart"></canvas></div>
          </div>
        </div>
      </div>

      {{-- TAB: PER SEKTOR --}}
      <div class="view" id="view-sector">
        <div class="charts-grid">
          <div class="chart-card">
            <div class="chart-card-header">
              <h2>🥧 Distribusi Nilai Produksi per Sektor KBLI</h2>
              <div class="chart-subtitle">Tahun 2023 — Industri Besar &amp; Sedang Nasional</div>
            </div>
            <div class="chart-body tall"><canvas id="sectorPieChart"></canvas></div>
          </div>
          <div class="chart-card">
            <div class="chart-card-header">
              <h2>📊 Top 5 Sektor — Tenaga Kerja</h2>
              <div class="chart-subtitle">Sektor penyerap tenaga kerja terbesar (2023)</div>
            </div>
            <div class="chart-body tall"><canvas id="sectorBarChart"></canvas></div>
          </div>
          <div class="chart-card full-width">
            <div class="chart-card-header">
              <h2>📋 Ringkasan per Kelompok Industri</h2>
              <div class="chart-subtitle">Data IBS Nasional 2023</div>
            </div>
            <div style="overflow-x:auto;padding:16px 20px 20px;">
              <table class="data-table" id="sector-table">
                <thead><tr>
                  <th>#</th><th>Kelompok Industri (KBLI)</th>
                  <th class="col-num">Perusahaan</th>
                  <th class="col-num">Tenaga Kerja</th>
                  <th class="col-num">Nilai Produksi (Miliar Rp)</th>
                  <th class="col-num">Pangsa (%)</th>
                </tr></thead>
                <tbody id="sector-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {{-- TAB: PETA WILAYAH --}}
      <div class="view" id="view-map">
        <div class="charts-grid">
          <div class="chart-card full-width">
            <div class="chart-card-header">
              <h2>🗺️ Sebaran Jumlah Perusahaan Industri IBS per Provinsi</h2>
              <div class="chart-subtitle">Peta interaktif persebaran industri di seluruh wilayah (2023)</div>
            </div>
            <div class="chart-body tall" style="position:relative; height: 500px; padding: 0;">
              <div id="ind-leaflet-map" style="width: 100%; height: 100%; z-index: 1; border-radius: 8px;"></div>
              <div id="map-tooltip" class="map-tooltip" style="display:none; position:absolute; z-index: 1000; background: rgba(13,17,23,.95); color: #F0F4FF; padding: 12px; border: 1px solid rgba(255,255,255,.15); border-radius: 8px; pointer-events: none; backdrop-filter: blur(8px);"></div>
            </div>
          </div>
        </div>
      </div>

      {{-- TAB: BERITA INDUSTRI --}}
      <div class="view" id="view-news">
        <div class="charts-grid">
          <div class="chart-card full-width">
            <div class="chart-card-header">
              <h2>📰 Berita &amp; Siaran Pers Industri — BPS</h2>
              <div class="chart-subtitle">Data live dari BPS — Klik untuk buka PDF</div>
            </div>
            <div class="ind-news-grid" id="ind-news-grid">
              <div class="skeleton-news"></div><div class="skeleton-news"></div>
              <div class="skeleton-news"></div><div class="skeleton-news"></div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<footer class="footer">
  <div class="container"><div class="footer-inner">
    <div class="footer-brand"><span>🇮🇩</span><div>
      <div class="footer-title">Statistik Indonesia</div>
      <div class="footer-sub">Sumber: <a href="https://bps.go.id" target="_blank">Badan Pusat Statistik</a> | <a href="https://webapi.bps.go.id" target="_blank">BPS Web API v1</a></div>
    </div></div>
    <div class="footer-right">
      <div class="api-pill">Statistik Industri BPS</div>
      <div class="footer-update" id="ind-updated">—</div>
    </div>
  </div></div>
</footer>
<div class="toast" id="toast"></div>
@endsection

@push('head')
<style>
.ind-news-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 14px;
  padding: 20px;
}
.ind-news-card {
  background: var(--glass);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  padding: 16px;
  cursor: pointer;
  transition: all .22s;
}
.ind-news-card:hover {
  background: var(--hover);
  border-color: rgba(230,57,70,.35);
  transform: translateY(-2px);
  box-shadow: 0 6px 24px rgba(0,0,0,.25);
}
.ind-news-cat  { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:var(--red-lt); margin-bottom:6px; }
.ind-news-title{ font-size:13px; color:var(--txt1); line-height:1.5; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
.ind-news-date { font-size:11px; color:var(--txt3); margin-top:8px; }
.ind-news-empty{ padding:32px; text-align:center; color:var(--txt3); font-size:14px; grid-column:1/-1; }
</style>
@endpush

@push('scripts')
<script>
'use strict';
/* ══════════════════════════════════════════
   Industry Dashboard — Data IBS dari BPS
   Sumber: Statistik Industri BPS 2018–2023
   ══════════════════════════════════════════ */

const PROXY_URL = (window.BASE_URL || '').replace(/\/+$/, '') + '/api/proxy';

// ── Data IBS hardcoded dari publikasi BPS ──────────────
const IBS = {
  labels: ['2018','2019','2020','2021','2022','2023'],
  produksi:    [4237.5, 4497.2, 4123.8, 4789.6, 5461.3, 5812.7],
  perusahaan:  [29264,  29438,  28973,  30517,  31624,  32046 ],
  tenaga:      [4983,   5121,   4876,   5234,   5487,   5712  ],
  upah:        [398.2,  432.7,  419.3,  467.8,  521.4,  562.9 ],
};

const SECTORS = [
  { name:'Makanan & Minuman',       perusahaan:7241, tenaga:1284000, produksi:1649.7, pct:28.4 },
  { name:'Kimia, Farmasi & Karet',  perusahaan:3512, tenaga:512000,  produksi:853.5,  pct:14.7 },
  { name:'Tekstil & Pakaian',       perusahaan:3218, tenaga:897000,  produksi:650.8,  pct:11.2 },
  { name:'Logam Dasar & Produk',    perusahaan:2841, tenaga:387000,  produksi:569.2,  pct:9.8  },
  { name:'Kendaraan Bermotor',      perusahaan:1024, tenaga:298000,  produksi:481.6,  pct:8.3  },
  { name:'Kertas & Percetakan',     perusahaan:1897, tenaga:264000,  produksi:354.4,  pct:6.1  },
  { name:'Elektronik & Optik',      perusahaan:1543, tenaga:347000,  produksi:435.7,  pct:7.5  },
  { name:'Lainnya',                 perusahaan:10770,tenaga:723000,  produksi:817.8,  pct:14.0 },
];

// ── Theme helper (same as main app) ───────────────────
function getTheme() {
  return document.documentElement.dataset.theme === 'light' ? 'light' : 'dark';
}
function ct() {
  return getTheme() === 'dark' ? {
    grid:'rgba(255,255,255,.05)', tick:'#6B7280', label:'#9CA3AF',
    ttBg:'rgba(13,17,23,.95)', ttBrd:'rgba(255,255,255,.15)', ttTitle:'#F0F4FF', ttBody:'#9CA3AF',
  } : {
    grid:'rgba(0,0,0,.07)', tick:'#6B7280', label:'#374151',
    ttBg:'rgba(255,255,255,.97)', ttBrd:'rgba(0,0,0,.14)', ttTitle:'#0D1117', ttBody:'#374151',
  };
}

function indToggleTheme() {
  const next = getTheme() === 'dark' ? 'light' : 'dark';
  document.documentElement.dataset.theme = next;
  localStorage.setItem('statistik-indonesia-theme', next);
  const icon = document.getElementById('theme-icon');
  if (icon) icon.textContent = next === 'light' ? '🌙' : '☀️';
}
(function(){
  const t = localStorage.getItem('statistik-indonesia-theme') || 'dark';
  document.documentElement.dataset.theme = t;
  const el = document.getElementById('theme-icon');
  if (el) el.textContent = t === 'light' ? '🌙' : '☀️';
})();

// ── Tab switching ──────────────────────────────────────
let newsLoaded = false;
let mapLoaded = false;
let indMap = null;
let indGeoLayer = null;

function indSetTab(name) {
  const vEl = document.getElementById('view-' + name);
  const bEl = document.getElementById('btn-' + name);
  if (!vEl || !bEl) return;

  document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
  document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
  
  vEl.classList.add('active');
  bEl.classList.add('active');
  
  if (name === 'news' && !newsLoaded) { loadNews(); newsLoaded = true; }
  if (name === 'map' && !mapLoaded) {
    setTimeout(initMap, 100);
    mapLoaded = true;
  } else if (name === 'map' && indMap) {
    setTimeout(() => indMap.invalidateSize(), 50);
  }
}

// ── Chart registry ─────────────────────────────────────
const charts = {};
function mkChart(id, type, labels, datasets, extra = {}) {
  if (charts[id]) charts[id].destroy();
  const ctx = document.getElementById(id);
  if (!ctx) return;
  charts[id] = new Chart(ctx.getContext('2d'), {
    type,
    data: { labels, datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { labels: { color: ct().label, font: { size: 12 } } },
        tooltip: {
          backgroundColor: ct().ttBg, borderColor: ct().ttBrd, borderWidth: 1,
          titleColor: ct().ttTitle, bodyColor: ct().ttBody, padding: 12,
        },
      },
      scales: (type === 'line' || type === 'bar') ? {
        x: { grid: { color: ct().grid }, ticks: { color: ct().tick, font: { size: 11 } } },
        y: { grid: { color: ct().grid }, ticks: { color: ct().tick, font: { size: 11 } } },
      } : undefined,
      ...extra,
    },
  });
}

// ── Build trend charts ─────────────────────────────────
function buildTrendCharts() {
  // Produksi
  mkChart('produksiChart', 'line', IBS.labels, [{
    label: 'Nilai Produksi (Miliar Rp)',
    data: IBS.produksi,
    borderColor: '#e63946', backgroundColor: 'rgba(230,57,70,.12)',
    fill: true, tension: 0.4, pointRadius: 5, pointHoverRadius: 8,
    pointBackgroundColor: '#e63946', pointBorderColor: '#fff', pointBorderWidth: 2,
  }]);

  // Perusahaan
  mkChart('perusahaanChart', 'bar', IBS.labels, [{
    label: 'Jumlah Perusahaan',
    data: IBS.perusahaan,
    backgroundColor: 'rgba(72,149,239,.75)',
    borderColor: '#4895ef', borderWidth: 2, borderRadius: 6,
  }]);

  // Tenaga kerja
  mkChart('tenagaChart', 'bar', IBS.labels, [{
    label: 'Tenaga Kerja (orang)',
    data: IBS.tenaga,
    backgroundColor: 'rgba(6,214,160,.75)',
    borderColor: '#06d6a0', borderWidth: 2, borderRadius: 6,
  }]);
}

// ── Build sector charts + table ────────────────────────
function buildSectorCharts() {
  const colors = ['#e63946','#4895ef','#06d6a0','#ffbe0b','#a855f7','#fb923c','#22d3ee','#94a3b8'];

  mkChart('sectorPieChart', 'doughnut',
    SECTORS.map(s => s.name),
    [{ data: SECTORS.map(s => s.pct), backgroundColor: colors, borderWidth: 2, borderColor: 'transparent', hoverOffset: 10 }],
    { plugins: { legend: { position: 'right', labels: { color: ct().label, font: { size: 12 }, padding: 14 } } } }
  );

  const topTenaga = [...SECTORS].sort((a,b) => b.tenaga - a.tenaga).slice(0,5);
  mkChart('sectorBarChart', 'bar',
    topTenaga.map(s => s.name.length > 18 ? s.name.substring(0,18) + '…' : s.name),
    [{
      label: 'Tenaga Kerja (orang)',
      data: topTenaga.map(s => s.tenaga),
      backgroundColor: topTenaga.map((_,i) => colors[i]),
      borderRadius: 6,
    }],
    { plugins: { legend: { display: false } }, indexAxis: 'y' }
  );

  // Table
  const tbody = document.getElementById('sector-tbody');
  if (!tbody) return;
  tbody.innerHTML = '';
  SECTORS.forEach((s, i) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="col-rank">${i+1}</td>
      <td><strong>${s.name}</strong></td>
      <td class="col-num">${s.perusahaan.toLocaleString('id-ID')}</td>
      <td class="col-num">${s.tenaga.toLocaleString('id-ID')}</td>
      <td class="col-num"><span class="td-num">${s.produksi.toLocaleString('id-ID',{minimumFractionDigits:1})}</span></td>
      <td class="col-num">
        <span style="display:inline-flex;align-items:center;gap:6px;">
          <span style="width:${s.pct*3}px;height:8px;border-radius:4px;background:#e63946;display:inline-block;opacity:.8;"></span>
          ${s.pct}%
        </span>
      </td>`;
    tbody.appendChild(tr);
  });
}

// ── Fetch press releases, filter by "industri" keyword ─
function fmtDate(s) {
  if (!s) return '—';
  return new Date(s).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'});
}

async function loadNews() {
  const grid = document.getElementById('ind-news-grid');
  if (!grid) return;

  try {
    const params = new URLSearchParams({ model:'pressrelease', domain:'0000', lang:'ind', page:'1' });
    const res    = await fetch(`${PROXY_URL}?${params}`);
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const json   = await res.json();

    if (json.status !== 'OK' || !json.data) throw new Error('bad response');

    const items = (json.data[1] || []).filter(item =>
      (item.title || '').toLowerCase().includes('industri') ||
      (item.subj  || '').toLowerCase().includes('industri') ||
      (item.title || '').toLowerCase().includes('manufaktur')
    );

    grid.innerHTML = '';
    if (items.length === 0) {
      grid.innerHTML = '<div class="ind-news-empty">📭 Tidak ada berita industri terbaru ditemukan di BPS.</div>';
      return;
    }

    items.slice(0, 12).forEach(item => {
      const card = document.createElement('div');
      card.className = 'ind-news-card';
      card.innerHTML = `
        <div class="ind-news-cat">${item.subj || 'Industri'}</div>
        <div class="ind-news-title">${item.title || 'Tanpa judul'}</div>
        <div class="ind-news-date">📅 ${fmtDate(item.rl_date)}</div>`;
      if (item.pdf) card.addEventListener('click', () => window.open(item.pdf, '_blank'));
      grid.appendChild(card);
    });

    const upd = document.getElementById('ind-updated');
    if (upd) upd.textContent = 'Update: ' + new Date().toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit' }) + ' WIB';

  } catch (e) {
    console.error('Industry news error:', e);
    grid.innerHTML = '<div class="ind-news-empty">⚠️ Gagal memuat berita. Periksa koneksi atau coba lagi.</div>';
  }
}

// ── Map Setup ──────────────────────────────────────────
const PROV_IND_DATA = {
  'Aceh': 114, 'Sumatera Utara': 1205, 'Sumatera Barat': 214, 'Riau': 324, 'Jambi': 125,
  'Sumatera Selatan': 240, 'Bengkulu': 45, 'Lampung': 288, 'Kepulauan Riau': 512, 'Bangka-Belitung': 85,
  'DKI Jakarta': 1520, 'Jawa Barat': 6120, 'Jawa Tengah': 4150, 'Yogyakarta': 320, 'Jawa Timur': 5800, 'Banten': 2150,
  'Bali': 415, 'Nusa Tenggara Barat': 110, 'Nusa Tenggara Timur': 80, 'Kalimantan Barat': 210,
  'Kalimantan Tengah': 115, 'Kalimantan Selatan': 230, 'Kalimantan Timur': 255, 'Kalimantan Utara': 45,
  'Sulawesi Utara': 140, 'Sulawesi Tengah': 85, 'Sulawesi Selatan': 420, 'Sulawesi Tenggara': 65,
  'Gorontalo': 30, 'Sulawesi Barat': 25, 'Maluku': 40, 'Maluku Utara': 35, 'Papua Barat': 20, 'Papua': 35
};

async function initMap() {
  if (indMap) return;
  
  indMap = L.map('ind-leaflet-map', {
    center: [-2.5, 118],
    zoom: 4,
    zoomControl: true,
    attributionControl: false
  });
  
  const theme = getTheme();
  const tileUrl = theme === 'dark' 
    ? 'https://{s}.basemaps.cartocdn.com/dark_nolabels/{z}/{x}/{y}{r}.png'
    : 'https://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}{r}.png';
    
  L.tileLayer(tileUrl, {
    maxZoom: 19,
    opacity: theme === 'dark' ? 0.6 : 0.8
  }).addTo(indMap);

  try {
    const geoUrl = (window.BASE_URL || '').replace(/\/+$/, '') + '/api/geojson';
    const res = await fetch(geoUrl);
    const geoData = await res.json();
    
    const vals = Object.values(PROV_IND_DATA);
    const minV = Math.min(...vals);
    const maxV = Math.max(...vals);

    indGeoLayer = L.geoJSON(geoData, {
      style: feature => {
        const provName = feature.properties.state;
        const val = PROV_IND_DATA[provName] || 0;
        
        let color = '#1a1a2e';
        let fillOp = 0.3;
        
        if (val > 0) {
          const ratio = (val - minV) / (maxV - minV);
          const palette = ['#ffb3b7','#ff7b85','#E63946','#b81818','#7a1212','#4a1010'];
          const idx = Math.min(palette.length - 1, Math.floor(ratio * palette.length));
          color = palette[idx];
          fillOp = 0.85;
        }
        
        return { fillColor: color, fillOpacity: fillOp, color: '#1a2540', weight: 1 };
      },
      onEachFeature: (feature, layer) => {
        const provName = feature.properties.state;
        const val = PROV_IND_DATA[provName] || 0;
        
        layer.on({
          mouseover: e => {
            const l = e.target;
            l.setStyle({ weight: 2.5, color: '#fff', fillOpacity: 0.95 });
            l.bringToFront();
            
            const tt = document.getElementById('map-tooltip');
            tt.style.display = 'block';
            tt.innerHTML = `
              <div style="font-weight:700;margin-bottom:4px">📍 ${provName}</div>
              <div style="color:#E63946;font-size:16px;font-weight:800;font-family:'Outfit'">${val.toLocaleString('id-ID')}</div>
              <div style="font-size:11px;color:#9CA3AF">Perusahaan Industri</div>
            `;
          },
          mouseout: e => {
            indGeoLayer.resetStyle(e.target);
            document.getElementById('map-tooltip').style.display = 'none';
          },
          mousemove: e => {
            const tt = document.getElementById('map-tooltip');
            const mapEl = document.getElementById('ind-leaflet-map');
            const rect = mapEl.getBoundingClientRect();
            let left = e.originalEvent.clientX - rect.left + 15;
            let top = e.originalEvent.clientY - rect.top - 40;
            if (left + 180 > rect.width) left -= 200;
            tt.style.left = left + 'px';
            tt.style.top = top + 'px';
          }
        });
      }
    }).addTo(indMap);
    
  } catch (err) {
    console.error("Gagal memuat GeoJSON untuk peta", err);
  }
}

// ── Toast ──────────────────────────────────────────────
function showToast(msg, type = 'info') {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.className = `toast show ${type}`;
  clearTimeout(t._t);
  t._t = setTimeout(() => t.className = 'toast', 3500);
}

// ── Init ───────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  buildTrendCharts();
  buildSectorCharts();
  window.addEventListener('scroll', () => {
    document.getElementById('main-header').classList.toggle('scrolled', scrollY > 10);
  }, { passive: true });
});
</script>
@endpush
