@extends('layouts.app')

@section('title', 'Profil Saya — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content">
  <section id="tab-profile" class="tab-view active">
    <div class="page-header">
      <h1 class="page-title" id="profile-page-title">Profil Saya</h1>
      <p class="page-subtitle" id="profile-page-subtitle">Kelola nama, fase pemulihan, dan foto profil. Semua data
        tersimpan aman di akunmu.</p>
    </div>

    <div class="panel-card profile-page-card">
      <div class="profile-admin-banner" id="profile-admin-banner" hidden>
        <span class="profile-admin-banner-icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
        <div class="profile-admin-banner-text">
          <h3>Akun Administrator</h3>
          <p>Anda memiliki akses ke Admin Panel untuk mengelola edukasi, relaksasi, dan direktori profesional.</p>
        </div>
        <a class="btn btn-sm btn-primary" href="/admin">
          <i class="fa-solid fa-gear" aria-hidden="true"></i> Buka Admin Panel
        </a>
      </div>

      <form id="profile-form" onsubmit="saveProfileChanges(event)">
        <div class="profile-edit-head">
          <div class="profile-edit-avatar" id="profile-edit-avatar">?</div>
          <div class="profile-edit-photo">
            <div class="profile-edit-photo-actions">
              <button type="button" class="btn btn-sm btn-outline"
                onclick="document.getElementById('profile-photo-input').click()">
                <i class="fa-solid fa-camera" aria-hidden="true"></i> Ganti Foto
              </button>
              <button type="button" class="btn-text-highlight" id="profile-photo-remove"
                onclick="removeProfilePhoto()">Hapus Foto</button>
            </div>
            <input type="file" id="profile-photo-input" accept="image/*" hidden
              onchange="handleProfilePhotoChange(event)">
            <p class="profile-edit-hint">JPG/PNG, maksimal 5 MB. Foto disimpan di akunmu.</p>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="profile-name-input" id="profile-name-label">Nama Lengkap</label>
          <input type="text" id="profile-name-input" class="form-input" maxlength="60" required
            oninput="updateProfileAvatarPreview()">
        </div>

        <div class="form-group">
          <label class="form-label" for="profile-email-input">Email (untuk login)</label>
          <input type="email" id="profile-email-input" class="form-input" disabled>
        </div>

        <div class="profile-edit-grid">
          <div class="form-group" id="profile-phase-group">
            <label class="form-label" for="profile-phase-input">Hari Pemulihan</label>
            <input type="number" id="profile-phase-input" class="form-input" min="0" max="365" placeholder="Contoh: 12">
          </div>
          <div class="form-group">
            <label class="form-label" for="profile-phone-input">No. Telepon</label>
            <input type="tel" id="profile-phone-input" class="form-input" maxlength="20" placeholder="08xxxxxxxxxx">
          </div>
          <div class="form-group" id="profile-role-group" hidden>
            <label class="form-label" for="profile-role-input">Peran</label>
            <input type="text" id="profile-role-input" class="form-input" disabled>
          </div>
        </div>

        <div class="form-group" id="profile-birth-group">
          <label class="form-label" for="profile-birth-input">Tanggal Lahir</label>
          <input type="date" id="profile-birth-input" class="form-input">
        </div>

        <div class="form-group">
          <label class="form-label" for="profile-bio-input" id="profile-bio-label">Bio Singkat</label>
          <textarea id="profile-bio-input" class="form-textarea" maxlength="160" rows="3"
            placeholder="Ceritakan sedikit tentang dirimu..." oninput="updateProfileBioCounter()"></textarea>
          <div class="profile-bio-counter" id="profile-bio-counter">0/160</div>
        </div>

        <div class="btn-row">
          <a class="btn btn-outline" id="profile-cancel-link" href="/beranda">Batal</a>
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </section>
</main>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/profile.js"></script>
@endpush
