<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Dashboard Data Strategis Indonesia') — Statistik Indonesia</title>
  <meta name="description" content="@yield('description', 'Dashboard interaktif data statistik Indonesia per provinsi: penduduk, pertumbuhan ekonomi, PDB/PDRB, dan inflasi dari BPS.')" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet" />

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  <!-- App CSS -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}" />

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  @stack('head')
</head>

<body>
  @yield('content')

  <!-- Base URL for JS -->
  <script>
    window.BASE_URL = "{{ url('/') }}";
  </script>

  <!-- App JS -->
  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>

</html>
