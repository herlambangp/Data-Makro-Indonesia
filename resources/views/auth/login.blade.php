@extends('layouts.app')

@section('title', 'Login')
@section('description', 'Masuk ke Dashboard Data Makaro Indonesia')

@section('content')

<div class="bg-particles" aria-hidden="true">
  <div class="particle p1"></div>
  <div class="particle p2"></div>
  <div class="particle p3"></div>
</div>

<div class="login-page">
  <div class="login-card">

    {{-- Header --}}
    <div class="login-header">
      <div class="login-logo">🇮🇩</div>
      <h1 class="login-title">Data<span class="login-title-accent">Makaro</span></h1>
      <p class="login-subtitle">Dashboard Statistik Indonesia</p>
    </div>

    {{-- Divider --}}
    <div class="login-divider">
      <span>Masuk dengan</span>
    </div>

    {{-- Alert Messages --}}
    @if(session('error'))
      <div class="login-alert login-alert-error">
        <span>⚠️</span>
        <span>{{ session('error') }}</span>
      </div>
    @endif
    @if(session('success'))
      <div class="login-alert login-alert-success">
        <span>✅</span>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    {{-- SSO Buttons --}}
    <div class="login-buttons">

      {{-- Google SSO --}}
      <a href="{{ route('auth.google') }}" class="sso-btn sso-google" id="btn-google-sso">
        <div class="sso-icon">
          <svg viewBox="0 0 24 24" width="22" height="22">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18A10.96 10.96 0 0 0 1 12c0 1.77.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
        </div>
        <div class="sso-text">
          <span class="sso-label">Login dengan Google</span>
          <span class="sso-desc">Gunakan akun Gmail Anda</span>
        </div>
        <span class="sso-arrow">→</span>
      </a>

      {{-- BPS Internal SSO --}}
      <a href="{{ route('auth.bps-sso') }}" class="sso-btn sso-bps" id="btn-bps-sso">
        <div class="sso-icon">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M12 2L2 7l10 5 10-5-10-5z"/>
            <path d="M2 17l10 5 10-5"/>
            <path d="M2 12l10 5 10-5"/>
          </svg>
        </div>
        <div class="sso-text">
          <span class="sso-label">SSO Internal BPS</span>
          <span class="sso-desc">Khusus Pegawai BPS (simpeg.bps.go.id)</span>
        </div>
        <span class="sso-arrow">→</span>
      </a>

    </div>

    {{-- Footer --}}
    <div class="login-footer">
      <p>Sumber data: <a href="https://bps.go.id" target="_blank">Badan Pusat Statistik</a></p>
      <p class="login-version">Data Makaro Indonesia v1.0</p>
    </div>

  </div>
</div>

@endsection

@push('head')
<style>
/* ══════════════════════════════════════════
   LOGIN PAGE — Premium Glassmorphism
   ══════════════════════════════════════════ */

.login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  position: relative;
  z-index: 1;
}

.login-card {
  width: 100%;
  max-width: 440px;
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  backdrop-filter: blur(32px);
  -webkit-backdrop-filter: blur(32px);
  padding: 44px 40px 36px;
  box-shadow: var(--shadow), 0 0 80px rgba(230,57,70,0.06);
  animation: cardIn 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

@keyframes cardIn {
  from { opacity: 0; transform: translateY(24px) scale(0.97); }
  to   { opacity: 1; transform: none; }
}

/* ── Header ── */
.login-header {
  text-align: center;
  margin-bottom: 28px;
}

.login-logo {
  font-size: 52px;
  margin-bottom: 12px;
  animation: wave 3s ease-in-out infinite;
  display: inline-block;
}

.login-title {
  font-family: 'Outfit', sans-serif;
  font-size: 32px;
  font-weight: 800;
  letter-spacing: -1px;
  color: var(--txt1);
}

.login-title-accent {
  background: linear-gradient(135deg, var(--red), var(--red-lt));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.login-subtitle {
  font-size: 14px;
  color: var(--txt3);
  margin-top: 6px;
}

/* ── Divider ── */
.login-divider {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 24px;
}
.login-divider::before,
.login-divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
}
.login-divider span {
  font-size: 12px;
  color: var(--txt3);
  text-transform: uppercase;
  letter-spacing: 1px;
  font-weight: 600;
  white-space: nowrap;
}

/* ── Alerts ── */
.login-alert {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 16px;
  border-radius: var(--r-md);
  font-size: 13px;
  margin-bottom: 20px;
  animation: fadeIn 0.3s ease;
}
.login-alert-error {
  background: rgba(230, 57, 70, 0.12);
  border: 1px solid rgba(230, 57, 70, 0.3);
  color: var(--red-lt);
}
.login-alert-success {
  background: rgba(6, 214, 160, 0.12);
  border: 1px solid rgba(6, 214, 160, 0.3);
  color: var(--green);
}

/* ── SSO Buttons ── */
.login-buttons {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.sso-btn {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 16px 20px;
  border-radius: var(--r-lg);
  border: 1px solid var(--border);
  background: var(--glass);
  text-decoration: none;
  color: var(--txt1);
  cursor: pointer;
  transition: all 0.25s cubic-bezier(0.23, 1, 0.32, 1);
  position: relative;
  overflow: hidden;
}

.sso-btn::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, transparent, rgba(255,255,255,0.03));
  opacity: 0;
  transition: opacity 0.25s;
}

.sso-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 32px rgba(0,0,0,0.3);
}
.sso-btn:hover::before {
  opacity: 1;
}
.sso-btn:active {
  transform: translateY(0);
}

/* Google style */
.sso-google {
  border-color: rgba(66, 133, 244, 0.3);
  background: linear-gradient(135deg, rgba(66, 133, 244, 0.08), rgba(66, 133, 244, 0.02));
}
.sso-google:hover {
  border-color: rgba(66, 133, 244, 0.6);
  box-shadow: 0 8px 32px rgba(66, 133, 244, 0.15);
}

/* BPS style */
.sso-bps {
  border-color: rgba(230, 57, 70, 0.3);
  background: linear-gradient(135deg, rgba(230, 57, 70, 0.08), rgba(230, 57, 70, 0.02));
}
.sso-bps:hover {
  border-color: rgba(230, 57, 70, 0.6);
  box-shadow: 0 8px 32px rgba(230, 57, 70, 0.15);
}
.sso-bps .sso-icon {
  color: var(--red-lt);
}

.sso-icon {
  width: 44px;
  height: 44px;
  border-radius: var(--r-md);
  background: var(--glass);
  border: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all 0.25s;
}

.sso-btn:hover .sso-icon {
  background: var(--hover);
}

.sso-text {
  flex: 1;
  min-width: 0;
}

.sso-label {
  display: block;
  font-size: 15px;
  font-weight: 600;
  font-family: 'Inter', sans-serif;
}

.sso-desc {
  display: block;
  font-size: 11px;
  color: var(--txt3);
  margin-top: 2px;
}

.sso-arrow {
  font-size: 18px;
  color: var(--txt3);
  transition: all 0.25s;
  flex-shrink: 0;
}

.sso-btn:hover .sso-arrow {
  color: var(--txt1);
  transform: translateX(4px);
}

/* ── Footer ── */
.login-footer {
  margin-top: 28px;
  padding-top: 20px;
  border-top: 1px solid var(--border);
  text-align: center;
}

.login-footer p {
  font-size: 12px;
  color: var(--txt3);
}

.login-footer a {
  color: var(--red-lt);
  text-decoration: none;
}
.login-footer a:hover {
  text-decoration: underline;
}

.login-version {
  margin-top: 6px;
  font-size: 11px !important;
  opacity: 0.5;
}

/* ── Light theme overrides ── */
html[data-theme="light"] .login-card {
  box-shadow: 0 8px 40px rgba(0,0,0,0.12);
}
html[data-theme="light"] .sso-google {
  background: linear-gradient(135deg, rgba(66, 133, 244, 0.06), rgba(66, 133, 244, 0.01));
}
html[data-theme="light"] .sso-bps {
  background: linear-gradient(135deg, rgba(230, 57, 70, 0.06), rgba(230, 57, 70, 0.01));
}
html[data-theme="light"] .sso-btn:hover {
  box-shadow: 0 8px 32px rgba(0,0,0,0.1);
}

/* ── Responsive ── */
@media (max-width: 480px) {
  .login-card {
    padding: 32px 24px 28px;
  }
  .login-logo { font-size: 42px; }
  .login-title { font-size: 26px; }
  .sso-btn { padding: 14px 16px; }
}
</style>
@endpush
