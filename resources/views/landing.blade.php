@extends('layouts.app')

@section('title', 'Postpartum Care - Ruang Aman untuk Ibu Baru')
@section('body-class', 'landing-active')

@push('meta')
  <meta name="description" content="Pendamping digital untuk ibu pascasalin: pantau suasana hati, jurnal refleksi, edukasi terpercaya, relaksasi, dan konsultasi tenaga profesional.">
@endpush

@push('styles')
  <link rel="stylesheet" href="/css/landing.css">
@endpush

@section('content')
<div class="landing-page">
  <header class="landing-nav">
    <div class="landing-nav-inner">
      <a href="/" class="landing-brand">
        <span class="landing-logo"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i></span>
        <span class="landing-brand-text">
          <strong>Postpartum Care</strong>
          <small>Ruang aman untuk ibu baru</small>
        </span>
      </a>

      <nav class="landing-links" id="landing-links" aria-label="Navigasi utama">
        <a href="#fitur">Fitur</a>
        <a href="#cara-kerja">Cara Kerja</a>
        <a href="#mitra">Tenaga Profesional</a>
        <a href="#cerita-ibu">Cerita Ibu</a>
      </nav>

      <div class="landing-actions">
        @auth
          <a href="{{ auth()->user()->dashboardPath() }}" class="landing-btn landing-btn-primary">Buka Dashboard</a>
        @else
          <a href="/login" class="landing-btn landing-btn-ghost">Masuk</a>
          <a href="/register" class="landing-btn landing-btn-primary">Mulai Gratis</a>
        @endauth
        <button type="button" class="landing-menu-toggle" id="landing-menu-toggle"
          aria-controls="landing-links" aria-expanded="false" aria-label="Buka menu navigasi">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <main class="landing-main">
    <section class="landing-hero">
      <div class="landing-hero-copy">
        <span class="landing-eyebrow">Tenang, kamu tidak sendirian</span>
        <h1 class="landing-title">Rawat <em>jiwa &amp; raga</em> di masa awal menjadi ibu.</h1>
        <p class="landing-desc">
          Pendamping harian untuk ibu pascasalin - pantau suasana hati, tulis jurnal, pelajari edukasi
          terpercaya, dan bicara dengan tenaga profesional dalam satu ruang aman.
        </p>

        <div class="landing-hero-actions">
          @auth
            <a href="{{ auth()->user()->dashboardPath() }}" class="landing-btn landing-btn-primary landing-btn-lg">Buka Dashboard Saya</a>
          @else
            <a href="/register" class="landing-btn landing-btn-primary landing-btn-lg">Mulai Perjalanan</a>
            <a href="/login" class="landing-btn landing-btn-secondary landing-btn-lg">Masuk ke Akun</a>
          @endauth
        </div>

        <div class="landing-trust">
          <div class="landing-avatars" aria-hidden="true">
            <span class="avatar-a">RA</span>
            <span class="avatar-b">DS</span>
            <span class="avatar-c">NP</span>
            <span class="avatar-d">+</span>
          </div>
          <p><strong>Dipercaya ibu baru</strong> untuk menemani 40 hari pertama dan seterusnya.</p>
        </div>
        <p class="landing-safe-note">Gratis, privat, dan dirancang bersama tenaga profesional perinatal.</p>
      </div>

      <div class="landing-hero-visual">
        <span class="landing-orb landing-orb-one" aria-hidden="true"></span>
        <span class="landing-orb landing-orb-two" aria-hidden="true"></span>

        <div class="landing-mock-card landing-mock-main">
          <div class="mock-top">
            <div>
              <span class="mock-eyebrow">CHECK-IN HARI INI</span>
              <h2>Bagaimana perasaanmu hari ini?</h2>
            </div>
            <span class="mock-dot" aria-hidden="true"></span>
          </div>
          <div class="mock-moods">
            <span class="mock-mood active">Tenang</span>
            <span class="mock-mood">Lelah</span>
            <span class="mock-mood">Cemas</span>
            <span class="mock-mood">Bahagia</span>
          </div>
          <div class="mock-chart" aria-hidden="true">
            <span style="height: 38%"></span>
            <span style="height: 58%"></span>
            <span style="height: 46%"></span>
            <span class="active" style="height: 80%"></span>
            <span style="height: 65%"></span>
            <span style="height: 74%"></span>
            <span class="active" style="height: 94%"></span>
          </div>
          <div class="mock-footer">
            <span>Ringkasan mingguan</span>
            <strong>Lebih tenang minggu ini</strong>
          </div>
        </div>

        <div class="landing-mock-card landing-mock-float landing-mock-journal">
          <span class="mock-float-label">JURNAL HARI INI</span>
          <p>"Hari ini terasa panjang, tapi aku bersyukur masih bisa menarik napas dan merawat diriku."</p>
          <div class="mock-tags">
            <span>#lelah</span>
            <span>#bersyukur</span>
            <span>#pelan-pelan</span>
          </div>
        </div>

        <div class="landing-mock-card landing-mock-float landing-mock-relax">
          <span class="mock-relax-icon"><i class="fa-solid fa-spa" aria-hidden="true"></i></span>
          <div class="mock-relax-copy">
            <strong>Pernapasan Tenang Ibu</strong>
            <small>3 menit menenangkan</small>
          </div>
          <span class="mock-play">Mulai</span>
        </div>
      </div>
    </section>

    <div class="landing-proof-wrap">
      <div class="landing-proof">
        <span><strong>Tenaga medis</strong> terhubung &amp; terverifikasi</span>
        <i aria-hidden="true"></i>
        <span><strong>Edukasi</strong> tervalidasi tenaga profesional</span>
        <i aria-hidden="true"></i>
        <span><strong>Privat</strong> akun &amp; data pribadimu</span>
      </div>
    </div>

    <section class="landing-section landing-features" id="fitur">
      <div class="landing-section-head">
        <span class="landing-kicker">Fitur Lengkap</span>
        <h2>Semua yang ibu butuhkan, dalam satu tempat.</h2>
        <p>Dirancang bersama bidan dan konselor untuk menemani 40 hari pertama pascasalin.</p>
      </div>

      <div class="landing-feature-grid">
        <a href="/mood" class="landing-feature-card">
          <span class="landing-feature-number"><i class="fa-solid fa-face-smile" aria-hidden="true"></i></span>
          <h3>Mood Tracker</h3>
          <p>Catat suasana hati harian dan lihat perkembangannya dalam grafik mingguan yang lembut.</p>
          <span class="landing-text-link">Buka Mood Tracker <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></span>
        </a>

        <a href="/journal" class="landing-feature-card">
          <span class="landing-feature-number"><i class="fa-solid fa-book" aria-hidden="true"></i></span>
          <h3>Jurnal Refleksi</h3>
          <p>Ruang tulis privat untuk menuangkan rasa syukur, lelah, dan cerita hari ini.</p>
          <span class="landing-text-link">Tulis Jurnal <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></span>
        </a>

        <a href="/relaxation" class="landing-feature-card">
          <span class="landing-feature-number"><i class="fa-solid fa-spa" aria-hidden="true"></i></span>
          <h3>Relaksasi Terpandu</h3>
          <p>Timer pernapasan dan meditasi singkat untuk menenangkan tubuh serta pikiran.</p>
          <span class="landing-text-link">Coba Relaksasi <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></span>
        </a>

        <a href="/edukasi" class="landing-feature-card">
          <span class="landing-feature-number"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
          <h3>Edukasi Terpercaya</h3>
          <p>Artikel dan panduan seputar nutrisi, laktasi, kesehatan mental, dan pemulihan fisik.</p>
          <span class="landing-text-link">Baca Edukasi <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></span>
        </a>

        <a href="/bantuan" class="landing-feature-card">
          <span class="landing-feature-number"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i></span>
          <h3>Tenaga Profesional</h3>
          <p>Jadwalkan konsultasi bersama bidan, psikolog, dan konselor laktasi tepercaya.</p>
          <span class="landing-text-link">Lihat Tenaga Medis <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></span>
        </a>

        <a href="/profile" class="landing-feature-card">
          <span class="landing-feature-number"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
          <h3>Profil &amp; Pemulihan</h3>
          <p>Atur data persalinan dan pantau hari pemulihanmu agar selalu terukur.</p>
          <span class="landing-text-link">Atur Profil <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></span>
        </a>
      </div>
    </section>

    <section class="landing-section landing-how" id="cara-kerja">
      <div class="landing-section-head">
        <span class="landing-kicker">Sederhana</span>
        <h2>Tiga langkah kecil setiap hari.</h2>
      </div>
      <div class="landing-steps">
        <div class="landing-step">
          <span class="step-number">1</span>
          <div class="landing-step-card">
            <h3>Check-in Perasaan</h3>
            <p>Pilih suasana hati dan tulis singkat apa yang kamu rasakan hari ini.</p>
          </div>
        </div>
        <div class="landing-step">
          <span class="step-number">2</span>
          <div class="landing-step-card">
            <h3>Rawat Diri</h3>
            <p>Ikuti sesi relaksasi singkat atau baca edukasi yang tervalidasi tenaga profesional.</p>
          </div>
        </div>
        <div class="landing-step">
          <span class="step-number">3</span>
          <div class="landing-step-card">
            <h3>Minta Dukungan</h3>
            <p>Bicara dengan bidan, psikolog, atau konselor ketika kamu butuh teman untuk berdiskusi.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="landing-section landing-professional-section" id="mitra">
      <div class="landing-professional">
        <div class="landing-professional-copy">
          <span class="landing-badge">Untuk Tenaga Profesional</span>
          <h2>Tenaga profesional perinatal? Mari berkolaborasi.</h2>
          <p>
            Bergabunglah bersama bidan, psikolog, dan konselor laktasi untuk mendampingi
            ibu pascasalin. Kelola jadwal dan permintaan konsultasi langsung dari panel tenaga medis.
          </p>
          <div class="landing-hero-actions">
            <a href="/bantuan" class="landing-btn landing-btn-primary">Lihat Tenaga Medis</a>
            <a href="/register" class="landing-btn landing-btn-secondary">Daftar Sebagai Tenaga Medis</a>
          </div>
        </div>

        <div class="landing-professional-card">
          <div class="pro-preview-head">
            <span class="pro-preview-avatar">AN</span>
            <div>
              <strong>Anindya Paramita</strong>
              <small>Bidan &amp; Konselor Laktasi</small>
            </div>
          </div>
          <span class="pro-preview-meta">Terverifikasi &bull; 120+ sesi pendampingan selesai</span>
          <div class="pro-preview-tags">
            <span>Konsultasi Laktasi</span>
            <span>Pemulihan Pascasalin</span>
            <span>Dukungan Emosional</span>
          </div>
          <div class="pro-preview-footer">
            <span>Jadwal tersedia minggu ini</span>
            <a href="/bantuan" class="landing-btn landing-btn-primary">Lihat Profil</a>
          </div>
        </div>
      </div>
    </section>

    <section class="landing-section landing-testimonials" id="cerita-ibu">
      <div class="landing-section-head">
        <span class="landing-kicker">Cerita Ibu</span>
        <h2>Setiap langkah kecil berarti.</h2>
        <p>Cerita nyata dari ibu yang menemukan ruang aman untuk merawat dirinya sendiri.</p>
      </div>
      <div class="landing-testimonial-grid">
        <article class="landing-testimonial">
          <div class="testi-stars" aria-label="Lima bintang">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p>"Awalnya saya merasa harus kuat sendirian. Di sini saya belajar bahwa meminta bantuan dan istirahat sejenak juga bagian dari merawat bayi."</p>
          <div class="testi-author">
            <span class="testi-avatar">RA</span>
            <div>
              <strong>Rina A.</strong>
              <small>Ibu 6 minggu pascasalin</small>
            </div>
          </div>
        </article>
        <article class="landing-testimonial">
          <div class="testi-stars" aria-label="Lima bintang">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p>"Mood tracker membantu saya melihat pola lelah dan cemas. Jurnal singkat setiap malam membuat perasaan saya lebih terkelola."</p>
          <div class="testi-author">
            <span class="testi-avatar">DS</span>
            <div>
              <strong>Dewi S.</strong>
              <small>Ibu 2 bulan pascasalin</small>
            </div>
          </div>
        </article>
        <article class="landing-testimonial">
          <div class="testi-stars" aria-label="Lima bintang">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p>"Konsultasi dengan bidan lewat aplikasi terasa mudah dan tidak menghakimi. Saya merasa didengar saat masa pemulihan terasa berat."</p>
          <div class="testi-author">
            <span class="testi-avatar">NP</span>
            <div>
              <strong>Nadia P.</strong>
              <small>Ibu 3 bulan pascasalin</small>
            </div>
          </div>
        </article>
      </div>
    </section>

    <div class="landing-cta-wrap">
      <div class="landing-cta">
        <span class="landing-cta-orb landing-cta-orb-one" aria-hidden="true"></span>
        <span class="landing-cta-orb landing-cta-orb-two" aria-hidden="true"></span>
        <div class="landing-cta-copy">
          <h2>Mulai langkah kecil untuk dirimu hari ini.</h2>
          <p>Gratis, aman, dan bisa diakses kapan pun kamu butuh.</p>
        </div>
        <div class="landing-cta-actions">
          @auth
            <a href="{{ auth()->user()->dashboardPath() }}" class="landing-btn landing-btn-white landing-btn-lg">Buka Dashboard</a>
          @else
            <a href="/register" class="landing-btn landing-btn-white landing-btn-lg">Buat Akun Gratis</a>
            <a href="/login" class="landing-btn landing-btn-outline-light landing-btn-lg">Masuk</a>
          @endauth
        </div>
      </div>
    </div>
  </main>

  <footer class="landing-footer">
    <div class="landing-footer-inner">
      <div class="landing-footer-top">
        <div class="landing-footer-brand">
          <a href="/" class="landing-brand">
            <span class="landing-logo"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i></span>
            <span class="landing-brand-text">
              <strong>Postpartum Care</strong>
              <small>Ruang aman untuk ibu baru</small>
            </span>
          </a>
          <p>Pendamping digital untuk ibu pascasalin: suasana hati, jurnal, edukasi, relaksasi, dan dukungan profesional dalam satu ruang aman.</p>
        </div>

        <div class="landing-footer-columns">
          <div class="landing-footer-col">
            <h4>Jelajahi</h4>
            <a href="#fitur">Fitur</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#mitra">Tenaga Profesional</a>
            <a href="#cerita-ibu">Cerita Ibu</a>
          </div>
          <div class="landing-footer-col">
            <h4>Layanan</h4>
            <a href="/mood">Mood Tracker</a>
            <a href="/journal">Jurnal Refleksi</a>
            <a href="/relaxation">Relaksasi Terpandu</a>
            <a href="/edukasi">Edukasi Terpercaya</a>
          </div>
          <div class="landing-footer-col">
            <h4>Akun</h4>
            <a href="/login">Masuk</a>
            <a href="/register">Daftar</a>
            <a href="/bantuan">Direktori Bantuan</a>
            <a href="/profile">Profil Saya</a>
          </div>
        </div>
      </div>

      <div class="landing-footer-note">
        <span>&copy; 2026 Postpartum Care. Pendamping digital ibu pascasalin.</span>
        <span>Dibuat dengan hangat untuk ibu baru.</span>
      </div>
    </div>
  </footer>
</div>
@endsection

@push('scripts')
  <script src="/js/landing.js"></script>
@endpush
