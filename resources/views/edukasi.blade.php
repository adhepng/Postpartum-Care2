@extends('layouts.app')

@section('title', 'Edukasi — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content">
  <section id="tab-edukasi" class="tab-view active">
    <div class="page-header">
      <h1 class="page-title">Pusat Informasi &amp; Edukasi Pascapersalinan</h1>
      <p class="page-subtitle">Kumpulan artikel berbasis bukti medis dan literatur kesehatan perinatal yang disajikan
        dengan bahasa empatik dan mudah dipahami.</p>
    </div>

    <div class="filter-bar">
      <div class="search-input-wrapper">
        <span class="search-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
        <input type="text" id="article-search-input" class="search-input"
          placeholder="Cari topik artikel (contoh: baby blues, luka jahitan, asi, overthinking)..."
          onkeyup="filterArticles()">
      </div>
      <div class="category-pills" id="article-category-pills">
        <button class="cat-pill active" data-cat="all" onclick="filterCategory(this, 'all')">Semua Kategori</button>
        <button class="cat-pill" data-cat="Mental" onclick="filterCategory(this, 'Mental')">Kesehatan Mental</button>
        <button class="cat-pill" data-cat="Fisik" onclick="filterCategory(this, 'Fisik')">Pemulihan Fisik</button>
        <button class="cat-pill" data-cat="Laktasi" onclick="filterCategory(this, 'Laktasi')">Menyusui &amp; Bayi</button>
        <button class="cat-pill" data-cat="Nutrisi" onclick="filterCategory(this, 'Nutrisi')">Perawatan Diri &amp;
          Nutrisi</button>
      </div>
    </div>

    <div class="articles-grid-all" id="articles-container"></div>
  </section>
</main>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/edukasi.js"></script>
@endpush
