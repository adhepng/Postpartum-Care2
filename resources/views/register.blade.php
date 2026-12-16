@extends('layouts.app')

@section('title', 'Daftar - Postpartum Care')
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
      <span class="visual-badge"><i class="fa-solid fa-seedling"></i> Mulai Perjalananmu</span>
      <h1>Langkah pertama untuk <em>merawat dirimu.</em></h1>
      <p>Buat akun untuk mulai memantau suasana hati, menulis jurnal refleksi, belajar, dan terhubung dengan tenaga profesional.</p>
      <div class="visual-points">
        <div class="visual-point"><i class="fa-solid fa-circle-check"></i><span>Mood tracker & jurnal refleksi pribadi</span></div>
        <div class="visual-point"><i class="fa-solid fa-circle-check"></i><span>Edukasi tervalidasi tenaga profesional</span></div>
        <div class="visual-point"><i class="fa-solid fa-circle-check"></i><span>Konsultasi dengan bidan, psikolog & konselor laktasi</span></div>
      </div>
    </div>

    <div class="visual-foot">
      <i class="fa-solid fa-heart"></i> &copy; 2026 Postpartum Care
    </div>
  </div>

  <div class="auth-panel">
    <div class="panel-inner">
      <div class="panel-head">
        <h2>Buat Akun Baru</h2>
        <p>Pilih peran dan lengkapi datamu untuk memulai.</p>
      </div>

      <div class="role-tabs" id="reg-role-tabs">
        <button type="button" class="role-tab active" data-role="ibu">
          <i class="fa-solid fa-baby"></i> Ibu
        </button>
        <button type="button" class="role-tab" data-role="pro">
          <i class="fa-solid fa-user-doctor"></i> Tenaga Medis
        </button>
      </div>

      <form id="register-form" novalidate>
        <div class="form-group">
          <label for="reg-name">Nama Lengkap</label>
          <div class="input-wrap">
            <i class="fa-solid fa-user"></i>
            <input type="text" id="reg-name" name="name" placeholder="Nama lengkap" autocomplete="name" required>
          </div>
        </div>

        <div class="form-group">
          <label for="reg-email">Alamat Email</label>
          <div class="input-wrap">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" id="reg-email" name="email" placeholder="nama@email.com" autocomplete="email" required>
          </div>
        </div>

        <div class="form-group" id="reg-delivery-group">
          <label for="reg-delivery">Tanggal Persalinan</label>
          <div class="input-wrap">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="date" id="reg-delivery" name="delivery_date">
          </div>
          <small class="field-hint">Tanggal ini membantu kami menghitung fase pemulihanmu.</small>
        </div>

        <div class="form-group" id="reg-spec-group" hidden>
          <label for="reg-spec">Spesialisasi / Profesi</label>
          <div class="input-wrap">
            <i class="fa-solid fa-stethoscope"></i>
            <input type="text" id="reg-spec" name="specialization" placeholder="Contoh: Bidan, Psikolog, Konselor Laktasi">
          </div>
        </div>

        <div class="form-group">
          <label for="reg-password">Kata Sandi</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" id="reg-password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
            <button type="button" class="toggle-password" data-target="reg-password" aria-label="Tampilkan kata sandi">
              <i class="fa-regular fa-eye"></i>
            </button>
          </div>
          <small class="field-hint">Gunakan minimal 8 karakter agar akunmu aman.</small>
        </div>

        <div class="form-group">
          <label for="reg-confirm">Konfirmasi Kata Sandi</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock"></i>
            <input type="password" id="reg-confirm" name="password_confirmation" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
          </div>
        </div>

        <div class="form-group">
          <label class="checkbox agree">
            <input type="checkbox" id="reg-agree" name="agree" required>
            <span>Saya menyetujui untuk menerima pendampingan dan memahami bahwa layanan ini bukan pengganti diagnosis medis darurat.</span>
          </label>
        </div>

        <div class="alert-error" id="register-error" hidden></div>

        <button type="submit" class="btn-primary" id="register-submit">
          Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
        </button>
      </form>

      <div class="panel-foot">
        <p>Sudah punya akun? <a href="/login">Masuk di sini</a></p>
        <div class="role-hint" id="reg-role-hint">
          <i class="fa-solid fa-circle-info"></i>
          <span id="reg-role-hint-text">Daftar sebagai ibu untuk mulai memantau pemulihanmu.</span>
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
  <script>initRegister();</script>
@endpush

