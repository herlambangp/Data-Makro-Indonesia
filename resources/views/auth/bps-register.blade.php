@extends('layouts.app')

@section('title', 'Daftar Pegawai BPS')

@section('content')

<div class="bg-particles" aria-hidden="true">
  <div class="particle p1"></div>
  <div class="particle p2"></div>
  <div class="particle p3"></div>
</div>

<div class="login-page">
  <div class="login-card">

    <div class="login-header">
      <div class="login-logo">📋</div>
      <h1 class="login-title">Daftar <span class="login-title-accent">Pegawai BPS</span></h1>
      <p class="login-subtitle">Lengkapi data untuk membuat akun baru</p>
    </div>

    @if(session('error'))
      <div class="login-alert login-alert-error">
        <span>⚠️</span> <span>{{ session('error') }}</span>
      </div>
    @endif

    <form method="POST" action="{{ route('auth.bps-register.submit') }}" class="bps-form">
      @csrf

      <div class="form-group">
        <label for="nip" class="form-label">
          <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          NIP Pegawai
        </label>
        <input type="text" id="nip" name="nip" placeholder="NIP 18 digit"
          value="{{ $nip ?? old('nip') }}" required class="form-input" />
        @error('nip')
          <span class="form-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="name" class="form-label">
          <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Nama Lengkap
        </label>
        <input type="text" id="name" name="name" placeholder="Nama sesuai SK Pegawai"
          value="{{ old('name') }}" required class="form-input" />
        @error('name')
          <span class="form-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="password" class="form-label">
          <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Password Baru
        </label>
        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
          required class="form-input" />
        @error('password')
          <span class="form-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="password_confirmation" class="form-label">
          <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Konfirmasi Password
        </label>
        <input type="password" id="password_confirmation" name="password_confirmation"
          placeholder="Ketik ulang password" required class="form-input" />
      </div>

      <button type="submit" class="bps-submit-btn">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="8.5" cy="7" r="4"/>
          <line x1="20" y1="8" x2="20" y2="14"/>
          <line x1="23" y1="11" x2="17" y2="11"/>
        </svg>
        Daftar & Masuk
      </button>
    </form>

    <div class="login-footer">
      <a href="{{ route('auth.bps-sso') }}" class="back-link">← Kembali ke login BPS</a>
    </div>

  </div>
</div>

@endsection

@push('head')
<style>
.bps-form { display:flex; flex-direction:column; gap:18px; margin-bottom:24px; }
.form-group { display:flex; flex-direction:column; gap:6px; }
.form-label { display:flex; align-items:center; gap:7px; font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:0.6px; color:var(--txt2); }
.form-input { width:100%; padding:13px 16px; background:var(--glass); border:1px solid var(--border2); border-radius:var(--r-md); color:var(--txt1); font-size:14px; font-family:'Inter',sans-serif; outline:none; transition:all 0.2s; }
.form-input:focus { border-color:var(--red); background:var(--hover); box-shadow:0 0 0 3px rgba(230,57,70,0.1); }
.form-input::placeholder { color:var(--txt3); }
.form-error { font-size:12px; color:var(--red-lt); }
.bps-submit-btn { display:flex; align-items:center; justify-content:center; gap:10px; width:100%; padding:14px; margin-top:4px; background:linear-gradient(135deg,var(--red),#C1121F); border:none; border-radius:var(--r-lg); color:#fff; font-size:15px; font-weight:700; font-family:'Inter',sans-serif; cursor:pointer; transition:all 0.25s; }
.bps-submit-btn:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(230,57,70,0.35); }
.bps-submit-btn:active { transform:translateY(0); }
.back-link { color:var(--txt3); text-decoration:none; font-size:13px; transition:color 0.2s; }
.back-link:hover { color:var(--red-lt); }
.login-alert { display:flex; align-items:center; gap:10px; padding:12px 16px; border-radius:var(--r-md); font-size:13px; margin-bottom:20px; }
.login-alert-error { background:rgba(230,57,70,0.12); border:1px solid rgba(230,57,70,0.3); color:var(--red-lt); }
html[data-theme="light"] .form-input { color:var(--txt1); }
</style>
@endpush
