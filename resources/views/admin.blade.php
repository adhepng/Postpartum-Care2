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
      <p class="page-subtitle">Verifikasi konten edukasi dan pembayaran, kelola sesi relaksasi, pengingat lembut,
        direktori profesional, dan data ibu dari satu dasbor terpusat.</p>
    </div>

    <div class="admin-tabs" id="admin-tabs" role="tablist">
      <button class="admin-tab active" data-tab="dashboard" onclick="switchAdminTab('dashboard')" role="tab"
        aria-selected="true">
        <i class="fa-solid fa-table-columns" aria-hidden="true"></i> Dashboard
      </button>
      <button class="admin-tab" data-tab="edukasi" onclick="switchAdminTab('edukasi')" role="tab"
        aria-selected="false">
        <i class="fa-solid fa-book-open" aria-hidden="true"></i> Verifikasi Edukasi
      </button>
      <button class="admin-tab" data-tab="ibu" onclick="switchAdminTab('ibu')" role="tab"
        aria-selected="false">
        <i class="fa-solid fa-person-breastfeeding" aria-hidden="true"></i> Data Ibu
      </button>
      <button class="admin-tab" data-tab="pembayaran" onclick="switchAdminTab('pembayaran')" role="tab"
        aria-selected="false">
        <i class="fa-solid fa-money-check-dollar" aria-hidden="true"></i> Verifikasi Pembayaran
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
            <h2 class="panel-title"><i class="fa-solid fa-book-open" aria-hidden="true"></i> Verifikasi Konten
              Edukasi</h2>
            <p class="panel-sub">Tinjau artikel yang dikirim tenaga medis, lalu tandai tervalidasi agar tampil untuk
              ibu.</p>
          </div>
          <div class="admin-list-actions">
            <div class="admin-search">
              <span class="search-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
              <input type="text" id="admin-article-search" class="search-input" placeholder="Cari artikel..."
                oninput="renderAdminArticles()">
            </div>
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
                <th class="admin-th-actions">Verifikasi</th>
              </tr>
            </thead>
            <tbody id="admin-articles-body"></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="admin-panel-ibu" data-panel="ibu">
      <div class="panel-card">
        <div class="admin-list-header">
          <div>
            <h2 class="panel-title"><i class="fa-solid fa-person-breastfeeding" aria-hidden="true"></i> Data Ibu</h2>
            <p class="panel-sub">Perbarui identitas, kontak, tanggal persalinan, dan fase nifas akun ibu.</p>
          </div>
          <div class="admin-list-actions">
            <div class="admin-search">
              <span class="search-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
              <input type="text" id="admin-mother-search" class="search-input" placeholder="Cari ibu..."
                oninput="renderAdminMothers()">
            </div>
          </div>
        </div>

        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Ibu</th>
                <th>Kontak</th>
                <th>Tanggal Lahir</th>
                <th>Tanggal Persalinan</th>
                <th>Hari Nifas</th>
                <th class="admin-th-actions">Aksi</th>
              </tr>
            </thead>
            <tbody id="admin-mothers-body"></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="admin-tab-view" id="admin-panel-pembayaran" data-panel="pembayaran">
      <div class="panel-card">
        <div class="admin-list-header">
          <div>
            <h2 class="panel-title"><i class="fa-solid fa-money-check-dollar" aria-hidden="true"></i> Verifikasi
              Pembayaran</h2>
            <p class="panel-sub">Tinjau pembayaran sesi konsultasi dari ibu, lalu tandai terverifikasi.</p>
          </div>
          <div class="admin-list-actions">
            <div class="admin-search">
              <span class="search-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
              <input type="text" id="admin-payment-search" class="search-input" placeholder="Cari pembayaran..."
                oninput="renderAdminPayments()">
            </div>
          </div>
        </div>

        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Order &amp; Ibu</th>
                <th>Profesional</th>
                <th>Metode Pembayaran</th>
                <th>Nominal</th>
                <th>Status</th>
                <th class="admin-th-actions">Aksi</th>
              </tr>
            </thead>
            <tbody id="admin-payments-body"></tbody>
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

<div class="modal-backdrop" id="admin-article-preview-modal" onclick="handleAdminArticlePreviewBackdrop(event)">
  <div class="modal-content admin-modal" role="dialog" aria-modal="true" aria-labelledby="admin-article-preview-title">
    <button class="modal-close" onclick="closeAdminArticlePreview()" aria-label="Tutup">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <div class="modal-category" id="admin-article-preview-category">Konten Edukasi</div>
    <h2 class="modal-title" id="admin-article-preview-title">Detail Artikel</h2>
    <p class="modal-author" id="admin-article-preview-meta"></p>
    <p class="panel-sub" id="admin-article-preview-snippet"></p>
    <div class="modal-body" id="admin-article-preview-content"></div>
    <div class="admin-form-actions">
      <button type="button" class="btn btn-outline" onclick="closeAdminArticlePreview()">Tutup</button>
      <button type="button" class="btn btn-primary" id="admin-article-preview-validate"
        onclick="toggleArticleValidationFromPreview()">
        <i class="fa-solid fa-check" aria-hidden="true"></i> Validasi Artikel
      </button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/admin.js"></script>
@endpush
