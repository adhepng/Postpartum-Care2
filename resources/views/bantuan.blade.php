@extends('layouts.app')

@section('title', 'Bantuan Profesional — Postpartum Care')

@push('styles')
  <link rel="stylesheet" href="/css/dashboard.css">
@endpush

@section('content')
<div id="app-header"></div>

<main class="main-content">
  <section id="tab-bantuan" class="tab-view active">
    <div class="page-header">
      <h1 class="page-title">Direktori Bantuan &amp; Konsultasi Profesional</h1>
      <p class="page-subtitle">Akses langsung ke tenaga profesional terverifikasi: psikolog klinis perinatal, dokter
        spesialis obstetri, dan bidan konselor laktasi.</p>
    </div>

    <div class="two-column-layout">
      <div class="panel-card">
        <h2 class="panel-title">Daftar Tenaga Profesional Berlisensi</h2>
        <p class="panel-sub">Silakan pilih tenaga profesional untuk melihat jadwal dan melakukan reservasi.</p>

        <div class="pro-list" id="pro-list"></div>
      </div>

      <div class="panel-card">
        <h2 class="panel-title">Formulir Permintaan Sesi Konsultasi</h2>
        <p class="panel-sub">Konfirmasi jadwal dan topik yang ingin didiskusikan.</p>

        <div class="selected-pro-banner" id="chosen-pro-banner">
          <span class="label">Tenaga Terpilih:</span>
          <strong id="chosen-pro-name">Belum ada tenaga profesional dipilih</strong>
          <span class="sub" id="chosen-pro-spec"></span>
          <span class="sub" id="chosen-pro-fee"></span>
        </div>

        <div class="form-group">
          <label class="form-label">Pilih Tanggal Sesi</label>
          <input type="date" id="booking-date" class="form-input">
        </div>

        <div class="form-group">
          <label class="form-label">Pilih Jam Konsultasi</label>
          <div class="time-slots" id="booking-times">
            <button class="time-chip" onclick="selectTime(this)">10:00 WIB</button>
            <button class="time-chip active" onclick="selectTime(this)">14:00 WIB</button>
            <button class="time-chip" onclick="selectTime(this)">16:30 WIB</button>
            <button class="time-chip" onclick="selectTime(this)">19:30 WIB</button>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Media Komunikasi</label>
          <select id="booking-media" class="form-input">
            <option value="Google Meet (Panggilan Video)">Google Meet (Panggilan Video)</option>
            <option value="WhatsApp Chat Interaktif">WhatsApp Chat Interaktif</option>
            <option value="Telepon Langsung">Panggilan Suara / Telepon</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Keluhan atau Topik yang Ingin Disampaikan</label>
          <textarea id="booking-notes" class="form-textarea"
            placeholder="Contoh: Merasa sangat cemas setiap kali menjelang malam dan kesulitan membagi waktu istirahat..."></textarea>
        </div>

        <div class="form-group payment-method-group">
          <label class="form-label">Metode Pembayaran</label>

          <div class="payment-tabs" role="tablist" aria-label="Pilih metode pembayaran">
            <button type="button" class="payment-tab active" id="payment-tab-bank" data-method="bank"
              onclick="selectPaymentMethod('bank')" role="tab" aria-selected="true"
              aria-controls="payment-panel-bank">
              <i class="fa-solid fa-building-columns" aria-hidden="true"></i> Transfer Bank
            </button>
            <button type="button" class="payment-tab" id="payment-tab-qris" data-method="qris"
              onclick="selectPaymentMethod('qris')" role="tab" aria-selected="false"
              aria-controls="payment-panel-qris">
              <i class="fa-solid fa-qrcode" aria-hidden="true"></i> QRIS
            </button>
            <button type="button" class="payment-tab" id="payment-tab-ewallet" data-method="ewallet"
              onclick="selectPaymentMethod('ewallet')" role="tab" aria-selected="false"
              aria-controls="payment-panel-ewallet">
              <i class="fa-solid fa-wallet" aria-hidden="true"></i> E-Wallet
            </button>
            <button type="button" class="payment-tab" id="payment-tab-card" data-method="card"
              onclick="selectPaymentMethod('card')" role="tab" aria-selected="false"
              aria-controls="payment-panel-card">
              <i class="fa-solid fa-credit-card" aria-hidden="true"></i> Kartu Debit/Kredit
            </button>
          </div>

          <div class="payment-panel active" id="payment-panel-bank" role="tabpanel" aria-labelledby="payment-tab-bank">
            <div class="payment-option-row" role="group" aria-label="Pilih bank">
              <button type="button" class="payment-option active" data-bank="BCA"
                onclick="selectBankOption(this)">BCA</button>
              <button type="button" class="payment-option" data-bank="Mandiri"
                onclick="selectBankOption(this)">Mandiri</button>
              <button type="button" class="payment-option" data-bank="BNI"
                onclick="selectBankOption(this)">BNI</button>
              <button type="button" class="payment-option" data-bank="BRI"
                onclick="selectBankOption(this)">BRI</button>
            </div>
            <p class="payment-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Nomor Virtual Account
              akan muncul saat kamu melanjutkan pembayaran.</p>
          </div>

          <div class="payment-panel" id="payment-panel-qris" role="tabpanel" aria-labelledby="payment-tab-qris">
            <div class="payment-qris-mini" aria-hidden="true">
              <i class="fa-solid fa-qrcode"></i>
              <span>QRIS</span>
            </div>
            <p class="payment-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Bayar dengan memindai
              kode QRIS menggunakan aplikasi bank atau e-wallet pilihanmu.</p>
          </div>

          <div class="payment-panel" id="payment-panel-ewallet" role="tabpanel" aria-labelledby="payment-tab-ewallet">
            <div class="payment-option-row" role="group" aria-label="Pilih e-wallet">
              <button type="button" class="payment-option active" data-ewallet="GoPay"
                onclick="selectEwalletOption(this)">GoPay</button>
              <button type="button" class="payment-option" data-ewallet="OVO"
                onclick="selectEwalletOption(this)">OVO</button>
              <button type="button" class="payment-option" data-ewallet="DANA"
                onclick="selectEwalletOption(this)">DANA</button>
              <button type="button" class="payment-option" data-ewallet="ShopeePay"
                onclick="selectEwalletOption(this)">ShopeePay</button>
            </div>
            <input type="tel" id="payment-ewallet-phone" class="form-input payment-extra-input"
              placeholder="Nomor HP terdaftar (08xxxxxxxxxx)" inputmode="numeric" maxlength="16" autocomplete="tel"
              aria-label="Nomor HP e-wallet">
          </div>

          <div class="payment-panel" id="payment-panel-card" role="tabpanel" aria-labelledby="payment-tab-card">
            <input type="text" id="payment-card-number" class="form-input payment-extra-input"
              placeholder="Nomor kartu (1234 5678 9012 3456)" inputmode="numeric" maxlength="19" autocomplete="off"
              aria-label="Nomor kartu simulasi">
            <input type="text" id="payment-card-name" class="form-input payment-extra-input"
              placeholder="Nama pemegang kartu" maxlength="50" autocomplete="off" aria-label="Nama pemegang kartu">
            <div class="payment-card-row">
              <input type="text" id="payment-card-expiry" class="form-input" placeholder="MM/YY" inputmode="numeric"
                maxlength="5" autocomplete="off" aria-label="Masa berlaku kartu">
              <input type="text" id="payment-card-cvv" class="form-input" placeholder="CVV" inputmode="numeric"
                maxlength="4" autocomplete="off" aria-label="CVV kartu">
            </div>
            <p class="payment-hint"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Hanya simulasi. Jangan
              masukkan data kartu asli.</p>
          </div>
        </div>

        <div class="payment-summary">
          <div class="payment-summary-top">
            <div>
              <span class="payment-summary-label">Total Pembayaran</span>
              <strong class="payment-summary-total" id="payment-total">Rp 0</strong>
            </div>
            <span class="payment-summary-method" id="payment-method-label">Transfer Bank BCA</span>
          </div>
          <p class="payment-summary-pro" id="payment-pro-label">Belum ada tenaga profesional dipilih</p>
          <button type="button" class="btn btn-primary btn-block" onclick="openPaymentModal()">
            <i class="fa-solid fa-lock" aria-hidden="true"></i> Lanjut ke Pembayaran
          </button>
          <p class="payment-note"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Simulasi pembayaran —
            tidak ada transaksi nyata.</p>
        </div>

        <div class="booking-status-section">
          <h3 class="status-sec-title">Status Permintaan Sesi Terkini</h3>
          <div class="booking-status-card" id="booking-status-card">
            <div class="booking-status-empty">
              <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
              <p>Belum ada permintaan sesi. Pilih tenaga profesional dan lanjutkan pembayaran untuk mengirim permintaan
                pertamamu.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<div class="modal-backdrop payment-modal" id="payment-modal" onclick="handlePaymentModalBackdrop(event)">
  <div class="modal-content payment-modal-content" role="dialog" aria-modal="true"
    aria-labelledby="payment-modal-title">
    <button type="button" class="modal-close" onclick="closePaymentModal()" aria-label="Tutup pembayaran">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <div id="payment-modal-body"></div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="/js/data.js"></script>
  <script src="/js/icons.js"></script>
  <script src="/js/common.js"></script>
  <script src="/js/bantuan.js"></script>
@endpush
