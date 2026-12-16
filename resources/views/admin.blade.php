@extends('layouts.app')

@section('title', 'Admin Panel — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
  <link rel="stylesheet" href="/css/admin.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content admin-main">
  <section class="tab-view active">
    <div class="page-header admin-page-header">
      <h1 class="page-title">
        <i class="fa-solid fa-gear admin-title-icon" aria-hidden="true"></i>
        Admin Panel — Postpartum Care
      </h1>
      <p class="page-subtitle">Kelola konten edukasi, sesi relaksasi, pengingat lembut, dan direktori profesional dari
        satu dasbor terpusat.</p>
    </div>

    <div class="admin-tabs" id="admin-tabs" role="tablist">
      <button class="admin-tab active" data-tab="dashboard" onclick="switchAdminTab('dashboard')" role="tab"
        aria-selected="true">
        <i class="fa-solid fa-table-columns" aria-hidden="true"></i> Dashboard
      </button>
      <button class="admin-tab" data-tab="edukasi" onclick="switchAdminTab('edukasi')" role="tab"
        aria-selected="false">
        <i class="fa-solid fa-book-open" aria-hidden="true"></i> Manajemen Edukasi
      </button>
      <button class="admin-tab" data-tab="relaksasi" onclick="switchAdminTab('relaksasi')" role="tab"
        aria-selected="false">
        <i class="fa-solid fa-headphones" aria-hidden="true"></i> Relaksasi &amp; Pengingat
      </button>
      <button class="admin-tab" data-tab="direktori" onclick="switchAdminTab('direktori')" role="tab"
        aria-selected="false">
        <i class="fa-solid fa-user-doctor" aria-hidden="true"></i> Direktori Profesional
      </button>
    </div>

    <div class="admin-tab-view active" id="admin-panel-dashboard" data-panel="dashboard">
      <div class="admin-stat-grid" id="admin-stat-grid"></div>

      <div class="admin-dashboard-grid">
        <div class="panel-card admin-mood-panel">
          <h2 class="panel-title"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i> Distribusi Mood Pengguna
            (Agregat &amp; Anonim)</h2>
          <p class="panel-sub">Statistik agregat dari seluruh pengguna. Privasi terjaga: tidak ada isi jurnal pribadi
            yang ditampilkan.</p>

          <div class="admin-mood-list" id="admin-mood-list"></div>
          <p class="admin-mood-note">Data dikumpulkan secara anonim tanpa tautan ke identitas pengguna tertentu.</p>
        </div>

        <div class="panel-card admin-privacy-panel">
          <h2 class="panel-title"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Ringkasan Kebijakan
            Privasi Sistem</h2>
          <p class="panel-sub">Prinsip utama pengelolaan data di Postpartum Care.</p>

          <div class="admin-privacy-list">
            <div class="admin-privacy-card">
              <span class="admin-privacy-icon rose"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
              <div>
                <h4>Jurnal &amp; Mood 100% Privat</h4>
                <p>Admin tidak memiliki akses ke konten jurnal atau detail mood individu. Hanya statistik agregat yang
                  tersedia.</p>
              </div>
            </div>
            <div class="admin-privacy-card">
              <span class="admin-privacy-icon sun"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i></span>
              <div>
                <h4>Data Agregat &amp; Anonim</h4>
                <p>Grafik mood menampilkan distribusi persentase tanpa informasi identifikasi pribadi.</p>
              </div>
            </div>
            <div class="admin-privacy-card">
              <span class="admin-privacy-icon mint"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
              <div>
                <h4>Kepatuhan UU PDP</h4>
                <p>Seluruh pengelolaan data sesuai dengan Undang-Undang Pelindungan Data Pribadi.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="admin-panel-edukasi" data-panel="edukasi">
      <div class="panel-card">
        <div class="admin-list-header">
          <div>
            <h2 class="panel-title"><i class="fa-solid fa-book-open" aria-hidden="true"></i> Manajemen Edukasi</h2>
            <p class="panel-sub">Kelola artikel edukasi, validasi medis, dan kategori konten.</p>
          </div>
          <div class="admin-list-actions">
            <div class="admin-search">
              <span class="search-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
              <input type="text" id="admin-article-search" class="search-input" placeholder="Cari artikel..."
                oninput="renderAdminArticles()">
            </div>
            <button class="btn btn-primary" onclick="openArticleForm()">
              <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Artikel
            </button>
          </div>
        </div>

        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Artikel</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Status</th>
                <th class="admin-th-actions">Aksi</th>
              </tr>
            </thead>
            <tbody id="admin-articles-body"></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="admin-panel-relaksasi" data-panel="relaksasi">
      <div class="admin-management-grid">
        <div class="panel-card">
          <div class="admin-list-header">
            <div>
              <h2 class="panel-title"><i class="fa-solid fa-headphones" aria-hidden="true"></i> Sesi Relaksasi</h2>
              <p class="panel-sub">Kelola sesi audio relaksasi 3 menit untuk ibu.</p>
            </div>
            <button class="btn btn-primary btn-sm" onclick="openSessionForm()">
              <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Sesi
            </button>
          </div>
          <div class="admin-manage-list" id="admin-sessions-list"></div>
        </div>

        <div class="panel-card">
          <div class="admin-list-header">
            <div>
              <h2 class="panel-title"><i class="fa-solid fa-bell" aria-hidden="true"></i> Pengingat Lembut</h2>
              <p class="panel-sub">Atur pengingat mood check-in dan jurnal harian.</p>
            </div>
            <button class="btn btn-primary btn-sm" onclick="openReminderForm()">
              <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Pengingat
            </button>
          </div>
          <div class="admin-manage-list" id="admin-reminders-list"></div>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="admin-panel-direktori" data-panel="direktori">
      <div class="panel-card">
        <div class="admin-list-header">
          <div>
            <h2 class="panel-title"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i> Direktori Profesional</h2>
            <p class="panel-sub">Kelola mitra profesional, lisensi, tarif, dan status verifikasi.</p>
          </div>
          <button class="btn btn-primary" onclick="openProfessionalForm()">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Mitra
          </button>
        </div>

        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Nama &amp; Spesialisasi</th>
                <th>Lisensi</th>
                <th>Tarif</th>
                <th>Status</th>
                <th class="admin-th-actions">Aksi</th>
              </tr>
            </thead>
            <tbody id="admin-professionals-body"></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</main>

<div class="modal-backdrop" id="admin-modal" onclick="handleAdminModalBackdrop(event)">
  <div class="modal-content admin-modal" role="dialog" aria-modal="true" aria-labelledby="admin-modal-title">
    <button class="modal-close" onclick="closeAdminModal()" aria-label="Tutup">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <div class="modal-category" id="admin-modal-category">Form</div>
    <h2 class="modal-title" id="admin-modal-title">Tambah Data</h2>
    <form id="admin-modal-form" onsubmit="submitAdminForm(event)">
      <div class="admin-form-fields" id="admin-form-fields"></div>
      <div class="admin-form-actions">
        <button type="button" class="btn btn-outline" onclick="closeAdminModal()">Batal</button>
        <button type="submit" class="btn btn-primary" id="admin-modal-submit">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/admin.js"></script>
@endpush
