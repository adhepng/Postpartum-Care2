@extends('layouts.app')

@section('title', 'Micro-Relaxation — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content">
  <section id="tab-relaxation" class="tab-view active">
    <div class="page-header center">
      <h1 class="page-title">Micro-Relaxation: Jeda 3 Menit Ibu</h1>
      <p class="page-subtitle">Dirancang khusus untuk ibu pascapersalinan: singkat, mudah dilakukan di mana saja saat
        bayi tidur atau sedang menyusui.</p>
    </div>

    <div class="relaxation-box">
      <div class="relax-header">
        <span class="badge-pill">Sesi Terpilih</span>
        <h2 class="relax-title" id="relax-track-title">Pernapasan Tenang &amp; Pelepasan Beban Pundak</h2>
        <p class="relax-meta" id="relax-track-desc">Audio panduan suara lembut dengan instrumen alam pengantar relaksasi</p>
      </div>

      <div class="breathing-container">
        <div class="breathing-circle-outer" id="breath-circle">
          <div class="breathing-circle-inner">
            <span class="breath-action" id="breath-text">Tarik Napas</span>
            <span class="breath-timer" id="breath-count">4 Detik</span>
          </div>
        </div>
      </div>

      <div class="player-controls-container">
        <div class="time-readout">
          <span id="player-current-time">00:00</span>
          <span class="time-divider">/</span>
          <span id="player-total-time">03:00</span>
        </div>

        <div class="progress-bar-bg" onclick="seekAudio(event)">
          <div class="progress-bar-fill" id="player-progress"></div>
        </div>

        <div class="media-buttons">
          <button class="btn-ctrl" onclick="rewindAudio(10)" title="Mundur 10 detik">
            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> 10s
          </button>
          <button class="btn-ctrl-play" id="btn-play-pause" onclick="togglePlayAudio()" title="Putar">
            <span id="play-icon"><i class="fa-solid fa-play" aria-hidden="true"></i></span>
          </button>
          <button class="btn-ctrl" onclick="stopAudio()" title="Hentikan audio">
            <i class="fa-solid fa-stop" aria-hidden="true"></i> Stop
          </button>
        </div>
      </div>
    </div>

    <h2 class="section-title" style="margin-top: 40px;">Pilihan Sesi Relaksasi 3 Menit Lainnya</h2>
    <div class="sessions-grid" id="relax-sessions-grid"></div>
  </section>
</main>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/relaxation.js"></script>
@endpush
