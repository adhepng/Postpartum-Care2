@extends('layouts.app')

@section('title', 'Mood Check-In — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content">
  <section id="tab-mood" class="tab-view active">
    <div class="page-header">
      <h1 class="page-title">Mood Check-In Harian</h1>
      <p class="page-subtitle">Pencatatan sederhana dan cepat untuk memahami ritme emosi serta memetakan faktor
        pemicunya.</p>
    </div>

    <div class="two-column-layout">
      <div class="panel-card">
        <h2 class="panel-title">1. Pilih Suasana Hati Saat Ini</h2>
        <p class="panel-sub">Bagaimana kondisi tubuh dan pikiran <span id="mood-user-name">Ibu</span> saat ini?</p>

        <div class="mood-picker" id="mood-picker">
          <div class="mood-option" data-mood-key="senang" onclick="selectMood(this)">
            <span class="mood-emo" data-mood-face="senang"></span>
            <div class="mood-info">
              <strong>Senang / Tenang</strong>
              <span>Pikiran jernih, merasa damai</span>
            </div>
          </div>
          <div class="mood-option" data-mood-key="netral" onclick="selectMood(this)">
            <span class="mood-emo" data-mood-face="netral"></span>
            <div class="mood-info">
              <strong>Cukup Netral</strong>
              <span>Biasa saja, menjalani rutinitas</span>
            </div>
          </div>
          <div class="mood-option selected" data-mood-key="lelah" onclick="selectMood(this)">
            <span class="mood-emo" data-mood-face="lelah"></span>
            <div class="mood-info">
              <strong>Lelah / Kewalahan</strong>
              <span>Kurang tidur, energi terkuras</span>
            </div>
            <span class="sel-mark"><i class="fa-solid fa-check" aria-hidden="true"></i> Dipilih</span>
          </div>
          <div class="mood-option" data-mood-key="cemas" onclick="selectMood(this)">
            <span class="mood-emo" data-mood-face="cemas"></span>
            <div class="mood-info">
              <strong>Cemas / Khawatir</strong>
              <span>Banyak pikiran, overthinking</span>
            </div>
          </div>
          <div class="mood-option" data-mood-key="sedih" onclick="selectMood(this)">
            <span class="mood-emo" data-mood-face="sedih"></span>
            <div class="mood-info">
              <strong>Sedih / Rapuh</strong>
              <span>Mudah menangis, butuh pelukan</span>
            </div>
          </div>
        </div>

        <h2 class="panel-title" style="margin-top: 24px;">2. Faktor Pemicu (Bisa Pilih Lebih dari Satu)</h2>
        <div class="tag-selector" id="factor-tags">
          <button class="tag-chip active" onclick="toggleChip(this)">Kurang Tidur</button>
          <button class="tag-chip active" onclick="toggleChip(this)">Menyusui Sakit</button>
          <button class="tag-chip" onclick="toggleChip(this)">Dukungan Pasangan</button>
          <button class="tag-chip" onclick="toggleChip(this)">Nyeri Jahitan</button>
          <button class="tag-chip active" onclick="toggleChip(this)">Bayi Kolik/Rewel</button>
          <button class="tag-chip" onclick="toggleChip(this)">Pekerjaan Rumah</button>
          <button class="tag-chip" onclick="toggleChip(this)">Tamu Berkunjung</button>
        </div>

        <h2 class="panel-title" style="margin-top: 24px;">3. Catatan Refleksi Singkat (Opsional)</h2>
        <textarea id="mood-note" class="form-textarea"
          placeholder="Tuliskan jika ada momen spesifik atau keluhan fisik yang ingin Ibu ingat hari ini..."></textarea>

        <button class="btn btn-primary btn-block" style="margin-top: 20px;" onclick="saveMoodCheckin()">
          Simpan Catatan Mood Hari Ini
        </button>
      </div>

      <div class="panel-card">
        <div class="panel-header-row">
          <h2 class="panel-title">Riwayat Mood Terbaru</h2>
          <span class="badge-pill">Bulan Ini</span>
        </div>

        <div class="mood-chart-card">
          <div class="mood-chart-head">
            <div class="mood-chart-heading">
              <span class="mood-chart-title">Tren Suasana Hati</span>
              <span class="mood-chart-summary" id="mood-chart-summary"></span>
            </div>
            <label class="mood-chart-date-field">
              <span>Pilih tanggal</span>
              <input type="date" id="mood-chart-date" class="mood-chart-date"
                onchange="changeMoodChartDate(this.value)">
            </label>
          </div>
          <div class="mood-chart-scroll">
            <div class="mood-chart" id="mood-chart"></div>
          </div>
          <div class="mood-chart-detail" id="mood-chart-detail"></div>
          <div class="mood-chart-legend" id="mood-chart-legend"></div>
        </div>

        <div class="history-list" id="mood-history-list"></div>
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/mood.js"></script>
@endpush
