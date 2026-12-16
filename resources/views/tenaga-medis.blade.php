@extends('layouts.app')

@section('title', 'Panel Tenaga Medis — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
  <link rel="stylesheet" href="/css/admin.css">
  <link rel="stylesheet" href="/css/tenaga-medis.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content admin-main">
  <section class="tab-view active">
    <div class="page-header admin-page-header">
      <h1 class="page-title">
        <i class="fa-solid fa-user-doctor admin-title-icon" aria-hidden="true"></i>
        Panel Tenaga Medis — Postpartum Care
      </h1>
      <p class="page-subtitle">Kelola permintaan konsultasi, jadwal praktik, dan profil profesional Anda dari satu panel
        terpusat.</p>

      <div class="pro-identity">
        <span class="admin-status ok" id="pro-verified-badge">
          <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Terverifikasi
        </span>
        <span class="pro-identity-spec" id="pro-identity-spec">Tenaga Profesional Perinatal</span>
      </div>
    </div>

    <div class="admin-tabs" id="pro-tabs" role="tablist">
      <button class="admin-tab active" data-tab="dashboard" onclick="switchProTab('dashboard')" role="tab"
        aria-selected="true">
        <i class="fa-solid fa-table-columns" aria-hidden="true"></i> Dashboard
      </button>
      <button class="admin-tab" data-tab="permintaan" onclick="switchProTab('permintaan')" role="tab"
        aria-selected="false">
        <i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Permintaan Konsultasi
      </button>
      <button class="admin-tab" data-tab="jadwal" onclick="switchProTab('jadwal')" role="tab" aria-selected="false">
        <i class="fa-solid fa-clock" aria-hidden="true"></i> Jadwal &amp; Ketersediaan
      </button>
      <button class="admin-tab" data-tab="profil" onclick="switchProTab('profil')" role="tab" aria-selected="false">
        <i class="fa-solid fa-id-card" aria-hidden="true"></i> Profil
      </button>
    </div>

    <div class="admin-tab-view active" id="pro-panel-dashboard" data-panel="dashboard">
      <div class="admin-stat-grid" id="pro-stat-grid"></div>

      <div class="pro-dashboard-grid">
        <div class="panel-card">
          <div class="admin-list-header">
            <div>
              <h2 class="panel-title"><i class="fa-solid fa-inbox" aria-hidden="true"></i> Permintaan Terbaru</h2>
              <p class="panel-sub">Permintaan konsultasi terbaru untuk Anda.</p>
            </div>
            <button class="btn btn-sm btn-outline" onclick="switchProTab('permintaan')">Lihat Semua</button>
          </div>
          <div class="admin-manage-list" id="pro-recent-list"></div>
        </div>

        <div class="panel-card">
          <div class="admin-list-header">
            <div>
              <h2 class="panel-title"><i class="fa-regular fa-calendar" aria-hidden="true"></i> Jadwal Mendatang</h2>
              <p class="panel-sub">Sesi yang sudah dikonfirmasi.</p>
            </div>
            <button class="btn btn-sm btn-outline" onclick="switchProTab('jadwal')">Atur Jadwal</button>
          </div>
          <div class="admin-manage-list" id="pro-upcoming-list"></div>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="pro-panel-permintaan" data-panel="permintaan">
      <div class="panel-card">
        <div class="admin-list-header">
          <div>
            <h2 class="panel-title"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Permintaan Konsultasi
            </h2>
            <p class="panel-sub">Kelola permintaan sesi dari ibu pascapersalinan.</p>
          </div>
          <select id="pro-request-filter" class="form-input pro-filter-select" onchange="renderProRequests()">
            <option value="Semua">Semua Status</option>
            <option value="Menunggu">Menunggu</option>
            <option value="Dikonfirmasi">Dikonfirmasi</option>
            <option value="Selesai">Selesai</option>
            <option value="Dibatalkan">Dibatalkan</option>
          </select>
        </div>

        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Ibu</th>
                <th>Jadwal</th>
                <th>Media</th>
                <th>Status</th>
                <th class="admin-th-actions">Aksi</th>
              </tr>
            </thead>
            <tbody id="pro-requests-body"></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="pro-panel-jadwal" data-panel="jadwal">
      <div class="pro-dashboard-grid">
        <div class="panel-card">
          <div class="admin-list-header">
            <div>
              <h2 class="panel-title"><i class="fa-regular fa-clock" aria-hidden="true"></i> Ketersediaan Mingguan</h2>
              <p class="panel-sub">Aktifkan hari dan pilih jam praktik. Perubahan tersimpan otomatis.</p>
            </div>
          </div>
          <div class="pro-availability-grid" id="pro-availability-grid"></div>
        </div>

        <div class="panel-card">
          <h2 class="panel-title"><i class="fa-solid fa-calendar-day" aria-hidden="true"></i> Sesi Terkonfirmasi</h2>
          <p class="panel-sub">Daftar sesi yang sudah Anda konfirmasi.</p>
          <div class="admin-manage-list" id="pro-confirmed-list"></div>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="pro-panel-profil" data-panel="profil">
      <div class="panel-card profile-page-card pro-profile-card">
        <div class="admin-list-header">
          <div>
            <h2 class="panel-title"><i class="fa-solid fa-id-card" aria-hidden="true"></i> Profil Tenaga Medis</h2>
            <p class="panel-sub">Informasi ini tampil pada direktori bantuan profesional.</p>
          </div>
          <span class="admin-status ok" id="pro-profile-verified">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Terverifikasi
          </span>
        </div>

        <form id="pro-profile-form" onsubmit="saveProProfile(event)">
          <div class="profile-edit-head">
            <div class="profile-edit-avatar" id="pro-profile-avatar">?</div>
            <div class="profile-edit-photo">
              <div class="profile-edit-photo-actions">
                <button type="button" class="btn btn-sm btn-outline"
                  onclick="document.getElementById('pro-profile-photo-input').click()">
                  <i class="fa-solid fa-camera" aria-hidden="true"></i> Ganti Foto
                </button>
                <button type="button" class="btn-text-highlight" id="pro-photo-remove"
                  onclick="removeProPhoto()">Hapus Foto</button>
              </div>
              <input type="file" id="pro-profile-photo-input" accept="image/*" hidden
                onchange="handleProPhotoChange(event)">
              <p class="profile-edit-hint">JPG/PNG, maksimal 5 MB. Foto disimpan di akunmu.</p>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="pro-name-input">Nama Lengkap &amp; Gelar</label>
            <input type="text" id="pro-name-input" class="form-input" maxlength="80" required
              oninput="updateProAvatarPreview()">
          </div>

          <div class="form-group">
            <label class="form-label" for="pro-email-input">Email (untuk login)</label>
            <input type="email" id="pro-email-input" class="form-input" disabled>
          </div>

          <div class="profile-edit-grid">
            <div class="form-group">
              <label class="form-label" for="pro-specialization-input">Spesialisasi &amp; Gelar Profesi</label>
              <input type="text" id="pro-specialization-input" class="form-input" maxlength="100"
                placeholder="Contoh: Psikolog Klinis Perinatal">
            </div>
            <div class="form-group">
              <label class="form-label" for="pro-license-input">Nomor Lisensi / SIP</label>
              <input type="text" id="pro-license-input" class="form-input" maxlength="60"
                placeholder="Contoh: SIP: 1029/PSI/2020">
            </div>
          </div>

          <div class="profile-edit-grid">
            <div class="form-group">
              <label class="form-label" for="pro-fee-input">Tarif per Sesi</label>
              <input type="text" id="pro-fee-input" class="form-input" maxlength="40"
                placeholder="Contoh: Rp 200.000 / sesi">
            </div>
            <div class="form-group">
              <label class="form-label" for="pro-phone-input">No. Telepon</label>
              <input type="tel" id="pro-phone-input" class="form-input" maxlength="20" placeholder="08xxxxxxxxxx">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="pro-bio-input">Bio / Pendekatan Praktik</label>
            <textarea id="pro-bio-input" class="form-textarea" maxlength="200" rows="3"
              placeholder="Ceritakan pendekatan atau fokus praktik Anda..." oninput="updateProBioCounter()"></textarea>
            <div class="profile-bio-counter" id="pro-bio-counter">0/200</div>
          </div>

          <div class="btn-row">
            <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan Profil
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<div class="modal-backdrop" id="pro-request-modal" onclick="handleProRequestModalBackdrop(event)">
  <div class="modal-content admin-modal pro-request-modal" role="dialog" aria-modal="true"
    aria-labelledby="pro-request-title">
    <button class="modal-close" onclick="closeProRequestDetail()" aria-label="Tutup">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <div class="modal-category" id="pro-request-category">Permintaan Konsultasi</div>
    <h2 class="modal-title" id="pro-request-title">Detail Permintaan</h2>
    <div id="pro-request-body"></div>
    <div class="modal-footer pro-request-actions" id="pro-request-actions"></div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/tenaga-medis.js"></script>
@endpush
