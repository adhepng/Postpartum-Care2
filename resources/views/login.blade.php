@extends('layouts.app')

@section('title', 'Masuk - Postpartum Care')
@section('body-class', 'auth-page')

@push('styles')
  <link rel="stylesheet" href="/css/auth.css">
@endpush

@section('content')
<div class="auth-shell">
  <div class="auth-visual">
    <div class="visual-blob vb-1"></div>
    <div class="visual-blob vb-2"></div>
    <div class="visual-blob vb-3"></div>

    <a href="/" class="brand">
      <div class="brand-logo">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M12 21s-7-4.5-9-9.5C1.5 7.5 4.5 4 8 4c2 0 3.2 1.2 4 2.5C12.8 5.2 14 4 16 4c3.5 0 6.5 3.5 5 7.5-2 5-9 9.5-9 9.5z" fill="#fff"/>
          <path d="M12 8.5c0 2.2 1.4 3.5 3.5 3.5" stroke="#C43670" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </div>
      <span class="brand-text">Postpartum <b>Care</b></span>
    </a>

    <div class="visual-content">
      <span class="visual-badge"><i class="fa-solid fa-shield-heart"></i> Ruang Aman untuk Ibu Baru</span>
      <h1>Selamat datang kembali, <em>kamu hebat.</em></h1>
      <p>Lanjutkan perjalanan pemulihanmu hari ini. Kami di sini menemanimu, satu langkah kecil setiap hari.</p>
      <div class="visual-quote">
        <i class="fa-solid fa-quote-left"></i>
        <p>"Menjadi ibu bukan berarti harus sempurna. Cukup hadir dan merawat dirimu sendiri."</p>
        <span>&mdash; Konselor Perinatal</span>
      </div>
    </div>

    <div class="visual-foot">
      <i class="fa-solid fa-heart"></i> &copy; 2026 Postpartum Care
    </div>
  </div>

  <div class="auth-panel">
    <div class="panel-inner">
      <div class="panel-head">
        <h2>Masuk ke Akun</h2>
        <p>Pilih peran akunmu lalu masukkan email dan kata sandi.</p>
      </div>

      <div class="role-tabs" id="login-role-tabs">
        <button type="button" class="role-tab active" data-role="ibu">
          <i class="fa-solid fa-baby"></i> Ibu
        </button>
        <button type="button" class="role-tab" data-role="pro">
          <i class="fa-solid fa-user-doctor"></i> Tenaga Medis
        </button>
        <button type="button" class="role-tab" data-role="admin">
          <i class="fa-solid fa-shield-halved"></i> Admin
        </button>
      </div>

      <form id="login-form" novalidate>
        <div class="form-group">
          <label for="login-email">Alamat Email</label>
          <div class="input-wrap">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" id="login-email" name="email" placeholder="nama@email.com" autocomplete="email" required>
          </div>
        </div>

        <div class="form-group">
          <label for="login-password">Kata Sandi</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" id="login-password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
            <button type="button" class="toggle-password" data-target="login-password" aria-label="Tampilkan kata sandi">
              <i class="fa-regular fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-row">
          <label class="checkbox">
            <input type="checkbox" id="remember-me" name="remember">
            <span>Ingat saya</span>
          </label>
          <a href="/login" class="link-muted">Kembali ke pilihan peran</a>
        </div>

        <div class="alert-error" id="login-error" hidden></div>

        <button type="submit" class="btn-primary" id="login-submit">
          Masuk <i class="fa-solid fa-arrow-right"></i>
        </button>
      </form>

      <div class="panel-foot">
        <p>Belum punya akun? <a href="/register">Daftar sekarang</a></p>
        <div class="role-hint" id="login-role-hint">
          <i class="fa-solid fa-circle-info"></i>
          <span id="login-role-hint-text">Masuk sebagai ibu untuk melanjutkan pemulihanmu.</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/auth.js"></script>
  <script>initLogin();</script>
@endpush

