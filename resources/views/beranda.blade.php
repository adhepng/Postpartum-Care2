@extends('layouts.app')

@section('title', 'Beranda — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content">
  <section class="tab-view active">
    <div class="hero-banner">
      <div class="hero-left">
        <div class="hero-badge"><i class="fa-solid fa-spa" aria-hidden="true"></i> Ruang Aman &amp; Hangat Ibu Baru</div>
        <h1 class="hero-title" id="hero-greeting">Halo!</h1>
        <p class="hero-phase" id="hero-phase" hidden></p>
        <p class="hero-text">
          Setiap hari membawa perubahan dan tantangan baru. Luangkan beberapa menit untuk memeluk diri sendiri,
          menarik napas panjang, dan mendengarkan kebutuhan tubuh serta hatimu.
        </p>
        <div class="disclaimer-badge">
          <span>Platform ini dirancang sebagai pendamping emosional &amp; kesejahteraan diri, <strong>bukan pengganti
              konsultasi atau diagnosis medis profesional</strong>.</span>
        </div>
      </div>
      <div class="hero-right">
        <div class="daily-quote-card">
          <span class="quote-mark">“</span>
          <p class="quote-text">Merawat diri sendiri bukanlah tindakan egois; ibu yang sejahtera adalah hadiah terbaik
            untuk si kecil.</p>
          <span class="quote-author">— Catatan Kebaikan Diri</span>
        </div>
      </div>
    </div>

    <h2 class="section-title">Aktivitas Hari Ini</h2>
    <div class="quick-grid">
      <div class="feature-card mood-card">
        <div class="card-header">
          <span class="card-icon-badge pink-badge"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i></span>
          <span class="card-status-badge alert-badge" id="dash-mood-status">Belum Diisi Hari Ini</span>
        </div>
        <h3 class="card-title">Mood Check-In</h3>
        <p class="card-desc">Pantau ritme perasaanmu secara berkala untuk mengenali perubahan emosi dan kebutuhan
          jeda.</p>
        <div class="card-preview" id="dash-mood-preview">
          <div class="mood-chips-mini" id="dash-mood-faces"></div>
        </div>
        <a class="btn btn-primary btn-block" href="/mood">
          Catat Suasana Hati Sekarang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
      </div>

      <div class="feature-card relax-card">
        <div class="card-header">
          <span class="card-icon-badge warm-badge"><i class="fa-solid fa-headphones" aria-hidden="true"></i></span>
          <span class="card-status-badge ok-badge">Audio 3 Menit</span>
        </div>
        <h3 class="card-title">Micro-Relaxation</h3>
        <p class="card-desc">Latihan pernapasan terpandu untuk meredakan kaku otot bahu dan menenangkan overthinking.
        </p>
        <div class="card-preview">
          <div class="mini-player">
            <span class="pulse-dot"></span>
            <span class="mini-player-text">Pernapasan Tenang Ibu (03:00)</span>
          </div>
        </div>
        <a class="btn btn-secondary btn-block" href="/relaxation">
          <i class="fa-solid fa-play" aria-hidden="true"></i> Putar Relaksasi Singkat
        </a>
      </div>

      <div class="feature-card journal-card">
        <div class="card-header">
          <span class="card-icon-badge sunset-badge"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
          <span class="card-status-badge ok-badge">Privat &amp; Aman</span>
        </div>
        <h3 class="card-title">Daily Journal</h3>
        <p class="card-desc">Tuliskan segala hal yang sedang membebani pikiran atau momen bahagia yang ingin Ibu
          syukuri.</p>
        <div class="card-preview">
          <p class="preview-snippet">"Hari ini terasa panjang, tapi melihat si kecil tersenyum membuat..."</p>
        </div>
        <a class="btn btn-outline btn-block" href="/journal">Tulis Jurnal Harian</a>
      </div>
    </div>

    <div class="section-row">
      <div class="section-heading">
        <h2 class="section-title">Panduan Edukasi Terpercaya Sesuai Fase</h2>
        <p class="section-sub">Informasi terverifikasi mengenai pemulihan fisik dan kesehatan mental di minggu ke-2
          pascasalin.</p>
      </div>
      <a class="btn-text" href="/edukasi">Lihat Semua Artikel <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>

    <div class="article-grid-3" id="dash-articles"></div>

    <div class="pro-banner">
      <div class="pro-banner-content">
        <div class="pro-banner-badge">Layanan Dukungan Terpercaya</div>
        <h3 class="pro-banner-title">Butuh Teman Berbagi Cerita atau Bantuan Medis?</h3>
        <p class="pro-banner-desc">Jangan ragu menjangkau psikolog klinis, bidan, dan konselor laktasi kami yang
          berpengalaman mendampingi ibu pascapersalinan.</p>
      </div>
      <a class="btn btn-primary" href="/bantuan">
        Lihat Direktori &amp; Jadwalkan Sesi <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
      </a>
    </div>
  </section>
</main>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/beranda.js"></script>
@endpush
