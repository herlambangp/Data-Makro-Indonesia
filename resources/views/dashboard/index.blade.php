@extends('layouts.app')

@section('title', 'Dashboard Data Strategis Indonesia')
@section('description', 'Dashboard interaktif data statistik Indonesia per provinsi: penduduk, pertumbuhan ekonomi, PDB/PDRB, dan inflasi dari BPS.')

@section('content')

  <!-- ░░ BACKGROUND PARTICLES ░░ -->
  <div class="bg-particles" aria-hidden="true">
    <div class="particle p1"></div>
    <div class="particle p2"></div>
    <div class="particle p3"></div>
  </div>

  <!-- ░░ HEADER ░░ -->
  <header class="header" id="main-header">
    <div class="header-inner">
      <div class="brand">
        <span class="brand-flag">🇮🇩</span>
        <div>
          <div class="brand-name">Statistik Indonesia</div>
          <div class="brand-sub">Statistik Indonesia X BPS API</div>
        </div>
      </div>

      <div class="header-controls">
        <div class="ctrl-group">
          <div class="status-pill" id="status-pill">
            <span class="status-dot"></span>
            <span id="status-text">Memuat...</span>
          </div>
          <nav class="ind-nav">
            <a href="{{ route('industry.index') }}" class="ind-nav-link">🏭 Industri</a>
            <a href="{{ route('dashboard') }}" class="ind-nav-link active">📊 Makro</a>
          </nav>
          <button class="theme-btn" id="theme-btn" onclick="toggleTheme()" title="Ganti tema">
            <span id="theme-icon">☀️</span>
          </button>
          <button class="refresh-btn" id="refresh-btn" onclick="refreshAllData()" title="Refresh data">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <polyline points="23 4 23 10 17 10"></polyline>
              <polyline points="1 20 1 14 7 14"></polyline>
              <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
            </svg>
          </button>

          {{-- User Info --}}
          @auth
          <div class="user-pill">
            @if(Auth::user()->avatar)
              <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="user-avatar" referrerpolicy="no-referrer" />
            @else
              <div class="user-avatar-placeholder">{{ substr(Auth::user()->name, 0, 1) }}</div>
            @endif
            <span class="user-name">{{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
              @csrf
              <button type="submit" class="logout-btn" title="Logout">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                  <polyline points="16 17 21 12 16 7"/>
                  <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
              </button>
            </form>
          </div>
          @endauth

        </div>
      </div>
    </div>
  </header>

  <!-- ░░ HERO ░░ -->
  <section class="hero">
    <div class="container">
      <h1 class="hero-title">
        <span class="hero-grad">Statistik</span> Indonesia
        <span class="live-chip"><span class="live-dot"></span>Live</span>
      </h1>
      <p class="hero-sub">Data resmi wilayah dari <strong>Badan Pusat Statistik (BPS)</strong> Indonesia</p>
    </div>
  </section>

  <!-- ░░ CONTROLS BAR ░░ -->
  <section class="controls-bar">
    <div class="container">
      <div class="controls-inner">

        <!-- Wilayah -->
        <div class="control-item">
          <div class="control-item-label">
            <span class="control-item-icon">🌏</span>
            <span>Pilih Wilayah (Provinsi)</span>
          </div>
          <div class="select-wrap full">
            <select id="province-select" onchange="onProvinceChange(this.value)">
              <option value="0000">🌏 Nasional</option>
            </select>
            <span class="select-arrow">▾</span>
          </div>
        </div>

        <div class="ctrl-divider"></div>

        <!-- Indikator -->
        <div class="control-item">
          <div class="control-item-label">
            <span class="control-item-icon">📊</span>
            <span>Pilih Indikator Data</span>
          </div>
          <div class="select-wrap full">
            <select id="indicator-select" onchange="setIndicator(this.value)">
              <option value="penduduk">👥 Jumlah Penduduk</option>
              <option value="inflasi">💹 Inflasi Y-on-Y</option>
              <option value="pdrb">💰 PDB / PDRB</option>
              <option value="growth">📈 Pertumbuhan Ekonomi</option>
            </select>
            <span class="select-arrow">▾</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ░░ KPI CARDS ░░ -->
  <section class="kpi-sec">
    <div class="container">
      <div class="kpi-grid">
        <div class="kpi-card kpi-blue" id="kpi-penduduk">
          <div class="kpi-icon">👥</div>
          <div>
            <div class="kpi-label">Jumlah Penduduk</div>
            <div class="kpi-val" id="kval-penduduk">—</div>
            <div class="kpi-meta" id="kmeta-penduduk">2023</div>
          </div>
          <div class="kpi-indicator" id="kind-penduduk"></div>
        </div>
        <div class="kpi-card kpi-red" id="kpi-inflasi">
          <div class="kpi-icon">💹</div>
          <div>
            <div class="kpi-label">Inflasi Y-on-Y</div>
            <div class="kpi-val" id="kval-inflasi">—</div>
            <div class="kpi-meta" id="kmeta-inflasi">Mar 2026</div>
          </div>
          <div class="kpi-indicator" id="kind-inflasi"></div>
        </div>
        <div class="kpi-card kpi-green" id="kpi-pdrb">
          <div class="kpi-icon">💰</div>
          <div>
            <div class="kpi-label">PDB / PDRB</div>
            <div class="kpi-val" id="kval-pdrb">—</div>
            <div class="kpi-meta" id="kmeta-pdrb">2023</div>
          </div>
          <div class="kpi-indicator" id="kind-pdrb"></div>
        </div>
        <div class="kpi-card kpi-purple" id="kpi-growth">
          <div class="kpi-icon">📈</div>
          <div>
            <div class="kpi-label">Pertumbuhan Ekonomi</div>
            <div class="kpi-val" id="kval-growth">—</div>
            <div class="kpi-meta" id="kmeta-growth">2024</div>
          </div>
          <div class="kpi-indicator" id="kind-growth"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ░░ MAIN DASHBOARD ░░ -->
  <main class="main">
    <div class="container">

      <!-- VIEW TOGGLE -->
      <div class="view-toggle">
        <button class="view-btn active" id="btn-map" onclick="setView('map')">🗺️ Peta</button>
        <button class="view-btn" id="btn-table" onclick="setView('table')">📋 Tabel</button>
        <button class="view-btn" id="btn-chart" onclick="setView('chart')">📊 Grafik</button>
      </div>

      <!-- VIEW CONTAINER -->
      <div class="view-container">

        <!-- MAP VIEW -->
        <div class="view active" id="view-map">
          <div class="map-wrap">
            <div id="leaflet-map"></div>
            <div class="map-legend" id="map-legend">
              <div class="legend-title" id="legend-title">Inflasi Y-on-Y (%)</div>
              <div class="legend-scale" id="legend-scale"></div>
            </div>
            <div class="map-tooltip" id="map-tooltip"></div>
          </div>
          <div class="map-news-panel">
            <div class="news-panel-header">
              <h2>📰 Berita Statistik Terbaru</h2>
              <span class="news-domain-label" id="news-domain-label">Nasional</span>
            </div>
            <div class="news-feed" id="news-feed">
              <div class="skeleton-news"></div>
              <div class="skeleton-news"></div>
              <div class="skeleton-news"></div>
            </div>
          </div>
        </div>

        <!-- TABLE VIEW -->
        <div class="view" id="view-table">
          <div class="table-controls">
            <div class="table-search">
              <input type="text" id="table-search" placeholder="🔍 Cari provinsi..."
                oninput="filterTable(this.value)" />
            </div>
            <div class="table-sort-info" id="table-sort-info">Klik kolom untuk mengurutkan</div>
          </div>
          <div class="table-wrap">
            <table class="data-table" id="province-table">
              <thead>
                <tr>
                  <th class="col-rank">#</th>
                  <th class="col-prov sortable" onclick="sortTable('name')">Provinsi <span class="sort-icon">⇅</span></th>
                  <th class="col-num sortable" onclick="sortTable('inflasi')">Inflasi (%)<span class="sort-icon">⇅</span></th>
                  <th class="col-num sortable" onclick="sortTable('penduduk')">Penduduk (Juta) <span class="sort-icon">⇅</span></th>
                  <th class="col-num sortable" onclick="sortTable('pdrb')">PDRB (T Rp) <span class="sort-icon">⇅</span></th>
                  <th class="col-num sortable" onclick="sortTable('growth')">Pertumbuhan (%) <span class="sort-icon">⇅</span></th>
                  <th class="col-act">Pilih</th>
                </tr>
              </thead>
              <tbody id="province-tbody"></tbody>
            </table>
          </div>
          <div class="table-footer" id="table-footer">Menampilkan 34 provinsi</div>
        </div>

        <!-- CHART VIEW -->
        <div class="view" id="view-chart">
          <div class="charts-grid">
            <!-- Bar Chart — Ranking -->
            <div class="chart-card full-width">
              <div class="chart-card-header">
                <h2 id="bar-chart-title">🏆 Ranking Inflasi per Provinsi</h2>
                <div class="chart-subtitle">Urutkan berdasarkan indikator yang dipilih</div>
              </div>
              <div class="chart-body tall">
                <canvas id="barChart"></canvas>
              </div>
            </div>

            <!-- Trend Chart -->
            <div class="chart-card">
              <div class="chart-card-header">
                <h2>📈 Tren Inflasi Nasional</h2>
                <div class="chart-subtitle">Data dari siaran pers BPS terbaru</div>
              </div>
              <div class="chart-body">
                <canvas id="trendChart"></canvas>
              </div>
            </div>

            <!-- Scatter / Bubble — Penduduk vs PDRB -->
            <div class="chart-card">
              <div class="chart-card-header">
                <h2>💡 Penduduk vs PDRB</h2>
                <div class="chart-subtitle">Perbandingan skala ekonomi antar provinsi</div>
              </div>
              <div class="chart-body">
                <canvas id="scatterChart"></canvas>
              </div>
            </div>
          </div>
        </div>

      </div><!-- end view-container -->
    </div><!-- end container -->
  </main>

  <!-- ░░ FOOTER ░░ -->
  <footer class="footer">
    <div class="container">
      <div class="footer-inner">
        <div class="footer-brand">
          <span>🇮🇩</span>
          <div>
            <div class="footer-title">Statistik Indonesia</div>
            <div class="footer-sub">Sumber: <a href="https://bps.go.id" target="_blank">Badan Pusat Statistik</a> | <a href="https://webapi.bps.go.id" target="_blank">BPS Web API v1</a></div>
          </div>
        </div>
        <div class="footer-right">
          <div class="api-pill">BPS Web API v1</div>
          <div id="last-updated" class="footer-update">Auto-refresh tiap 5 menit</div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Toast -->
  <div class="toast" id="toast"></div>

@endsection
