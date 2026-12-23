// ============================================================
// POSTPARTUM CARE — PROFESSIONAL DIRECTORY & BOOKING
// Direktori profesional, form sesi, dan simulasi pembayaran.
// ============================================================

let selectedProId = null;
let selectedProName = '';
let selectedProSpec = '';
let selectedProFee = '';
let selectedProFeeAmount = 0;

let selectedPaymentMethod = 'bank';
let selectedBank = 'BCA';
let selectedEwallet = 'GoPay';
let pendingPayment = null;
let paymentProcessing = false;

const PAYMENT_METHOD_META = {
  bank: { label: 'Transfer Bank', icon: 'fa-building-columns' },
  qris: { label: 'QRIS', icon: 'fa-qrcode' },
  ewallet: { label: 'E-Wallet', icon: 'fa-wallet' },
  card: { label: 'Kartu Debit/Kredit', icon: 'fa-credit-card' }
};

const BANK_VA_PREFIX = {
  BCA: '8808',
  Mandiri: '8950',
  BNI: '8810',
  BRI: '8888'
};

const MONTHS_SHORT_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

function escapeBantuanHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, ch => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  }[ch]));
}

function formatRupiahAmount(value) {
  return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
}

function formatBookingDate(value) {
  if (!value) return '-';
  const date = new Date(`${value}T00:00:00`);
  if (Number.isNaN(date.getTime())) return value;
  return `${date.getDate()} ${MONTHS_SHORT_ID[date.getMonth()]} ${date.getFullYear()}`;
}

function getLocalTodayIso() {
  const now = new Date();
  const local = new Date(now.getTime() - now.getTimezoneOffset() * 60000);
  return local.toISOString().slice(0, 10);
}

function getSelectedFeeAmount() {
  return selectedProFeeAmount || 0;
}

// --- Direktori & form sesi ---
function renderProList() {
  const container = document.getElementById('pro-list');
  if (!container) return;

  if (!state.professionals.length) {
    container.innerHTML = '<div class="empty-state">Belum ada tenaga profesional terverifikasi.</div>';
    return;
  }

  container.innerHTML = state.professionals.map(pro => {
    const initial = (pro.name || '?').trim().charAt(0).toUpperCase();
    const avatar = pro.avatar
      ? `<img src="${escapeBantuanHtml(pro.avatar)}" alt="Foto ${escapeBantuanHtml(pro.name)}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
      : `<i class="fa-solid fa-user-doctor" aria-hidden="true"></i>`;
    return `
      <div class="pro-item" data-pro-id="${pro.id}" onclick="selectPro(this, ${pro.id})">
        <div class="pro-avatar">${avatar}</div>
        <div class="pro-info">
          <div class="pro-top">
            <h3 class="pro-name">${escapeBantuanHtml(pro.name)}</h3>
            <span class="fee-badge">${escapeBantuanHtml(pro.fee || 'Menyesuaikan')}</span>
          </div>
          <span class="pro-spec">${escapeBantuanHtml(pro.spec || 'Tenaga Profesional Perinatal')}</span>
          <span class="pro-lic">${escapeBantuanHtml(pro.license || 'Belum terdaftar')}</span>
          <div class="pro-media-chips">
            <span><i class="fa-solid fa-video" aria-hidden="true"></i> Video Call</span>
            <span><i class="fa-solid fa-comment-dots" aria-hidden="true"></i> Chat Interaktif</span>
          </div>
        </div>
        <button class="btn btn-sm btn-outline">Pilih</button>
      </div>`;
  }).join('');
}

function selectPro(el, id, silent = false) {
  const pro = state.professionals.find(p => Number(p.id) === Number(id));
  if (!pro) return;

  document.querySelectorAll('.pro-item').forEach(item => {
    item.classList.remove('selected');
    const btn = item.querySelector('.btn');
    if (btn) {
      btn.className = 'btn btn-sm btn-outline';
      btn.innerText = 'Pilih';
    }
  });

  el.classList.add('selected');
  const btn = el.querySelector('.btn');
  if (btn) {
    btn.className = 'btn btn-sm btn-primary';
    btn.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i> Dipilih';
  }

  selectedProId = pro.id;
  selectedProName = pro.name;
  selectedProSpec = pro.spec || pro.specialization || 'Tenaga Profesional Perinatal';
  selectedProFee = pro.fee || 'Menyesuaikan';
  selectedProFeeAmount = Number(pro.feeAmount) || 0;

  document.getElementById('chosen-pro-name').innerText = selectedProName;
  document.getElementById('chosen-pro-spec').innerText = selectedProSpec;

  const feeEl = document.getElementById('chosen-pro-fee');
  if (feeEl) feeEl.innerText = selectedProFee;

  updatePaymentSummary();
  if (!silent) showToast(`Memilih ${selectedProName}`);
}

function selectTime(btn) {
  document.querySelectorAll('.time-slots .time-chip').forEach(c => c.classList.remove('active'));
  btn.classList.add('active');
  updatePaymentSummary();
}

// --- Metode pembayaran ---
function selectPaymentMethod(method) {
  if (!PAYMENT_METHOD_META[method]) return;
  selectedPaymentMethod = method;

  document.querySelectorAll('.payment-tab').forEach(tab => {
    const active = tab.dataset.method === method;
    tab.classList.toggle('active', active);
    tab.setAttribute('aria-selected', String(active));
  });

  document.querySelectorAll('.payment-panel').forEach(panel => {
    panel.classList.toggle('active', panel.id === `payment-panel-${method}`);
  });

  updatePaymentSummary();
}

function selectBankOption(button) {
  selectedBank = button.dataset.bank || 'BCA';
  document.querySelectorAll('[data-bank]').forEach(btn => {
    btn.classList.toggle('active', btn === button);
  });
  updatePaymentSummary();
}

function selectEwalletOption(button) {
  selectedEwallet = button.dataset.ewallet || 'GoPay';
  document.querySelectorAll('[data-ewallet]').forEach(btn => {
    btn.classList.toggle('active', btn === button);
  });
  updatePaymentSummary();
}

function getPaymentMethodLabel() {
  if (selectedPaymentMethod === 'bank') return `Transfer Bank ${selectedBank}`;
  if (selectedPaymentMethod === 'ewallet') return selectedEwallet;
  if (selectedPaymentMethod === 'card') return 'Kartu Debit/Kredit';
  return 'QRIS';
}

function updatePaymentSummary() {
  const total = document.getElementById('payment-total');
  if (total) total.innerText = formatRupiahAmount(getSelectedFeeAmount());

  const method = document.getElementById('payment-method-label');
  if (method) method.innerText = getPaymentMethodLabel();

  const pro = document.getElementById('payment-pro-label');
  if (pro) pro.innerText = selectedProName || 'Belum ada tenaga profesional dipilih';
}

// --- Format input pembayaran ---
function formatCardNumber(value) {
  return value.replace(/\D/g, '').slice(0, 16).replace(/(\d{4})(?=\d)/g, '$1 ');
}

function formatExpiry(value) {
  const digits = value.replace(/\D/g, '').slice(0, 4);
  return digits.length > 2 ? `${digits.slice(0, 2)}/${digits.slice(2)}` : digits;
}

function getCardNumberDigits() {
  return document.getElementById('payment-card-number')?.value.replace(/\D/g, '') || '';
}

function getEwalletPhone() {
  return document.getElementById('payment-ewallet-phone')?.value.replace(/\D/g, '') || '';
}

function maskPhone(value) {
  const digits = String(value || '').replace(/\D/g, '');
  if (digits.length <= 4) return digits;
  return `${digits.slice(0, 4)}••••${digits.slice(-2)}`;
}

function isValidExpiry(value) {
  const match = /^(\d{2})\/(\d{2})$/.exec(value);
  if (!match) return false;

  const month = Number(match[1]);
  const year = 2000 + Number(match[2]);
  if (month < 1 || month > 12) return false;

  const now = new Date();
  const expiry = new Date(year, month, 1);
  return expiry > now;
}

function bindPaymentInputs() {
  const cardNumber = document.getElementById('payment-card-number');
  if (cardNumber) {
    cardNumber.addEventListener('input', () => {
      cardNumber.value = formatCardNumber(cardNumber.value);
    });
  }

  const expiry = document.getElementById('payment-card-expiry');
  if (expiry) {
    expiry.addEventListener('input', () => {
      expiry.value = formatExpiry(expiry.value);
    });
  }

  const cvv = document.getElementById('payment-card-cvv');
  if (cvv) {
    cvv.addEventListener('input', () => {
      cvv.value = cvv.value.replace(/\D/g, '').slice(0, 4);
    });
  }

  const phone = document.getElementById('payment-ewallet-phone');
  if (phone) {
    phone.addEventListener('input', () => {
      phone.value = phone.value.replace(/\D/g, '').slice(0, 15);
    });
  }
}

// --- Validasi pembayaran ---
function validatePaymentDetails() {
  if (selectedPaymentMethod === 'bank') {
    if (!selectedBank) {
      showToast('Pilih bank untuk transfer.');
      return false;
    }
    return true;
  }

  if (selectedPaymentMethod === 'qris') return true;

  if (selectedPaymentMethod === 'ewallet') {
    const phone = getEwalletPhone();
    if (phone.length < 10 || phone.length > 15) {
      showToast('Masukkan nomor HP e-wallet yang valid.');
      return false;
    }
    return true;
  }

  if (selectedPaymentMethod === 'card') {
    const number = getCardNumberDigits();
    const name = document.getElementById('payment-card-name')?.value.trim() || '';
    const expiry = document.getElementById('payment-card-expiry')?.value || '';
    const cvv = document.getElementById('payment-card-cvv')?.value || '';

    if (!/^\d{16}$/.test(number)) {
      showToast('Nomor kartu harus terdiri dari 16 digit.');
      return false;
    }

    if (name.length < 2) {
      showToast('Masukkan nama pemegang kartu.');
      return false;
    }

    if (!isValidExpiry(expiry)) {
      showToast('Masa berlaku kartu tidak valid (format MM/YY).');
      return false;
    }

    if (!/^\d{3,4}$/.test(cvv)) {
      showToast('CVV harus terdiri dari 3 atau 4 digit.');
      return false;
    }

    return true;
  }

  return true;
}

// --- Checkout simulasi ---
function createOrderId() {
  const now = new Date();
  const date = [
    now.getFullYear(),
    String(now.getMonth() + 1).padStart(2, '0'),
    String(now.getDate()).padStart(2, '0')
  ].join('');
  return `PC-${date}-${String(Math.floor(1000 + Math.random() * 9000))}`;
}

function generateVaNumber(bank, orderId) {
  const prefix = BANK_VA_PREFIX[bank] || '8808';
  const digits = String(orderId).replace(/\D/g, '');
  const suffix = digits.slice(-12).padStart(12, '0');
  return `${prefix}${suffix}`.replace(/(\d{4})(?=\d)/g, '$1 ');
}

function buildPaymentSnapshot(orderId) {
  if (selectedPaymentMethod === 'bank') {
    const va = generateVaNumber(selectedBank, orderId);
    return {
      methodLabel: `Transfer Bank ${selectedBank}`,
      detail: va,
      detailRaw: va.replace(/\s/g, '')
    };
  }

  if (selectedPaymentMethod === 'qris') {
    return {
      methodLabel: 'QRIS',
      detail: 'QRIS',
      detailRaw: orderId
    };
  }

  if (selectedPaymentMethod === 'ewallet') {
    const phone = getEwalletPhone();
    return {
      methodLabel: selectedEwallet,
      detail: `${selectedEwallet} • ${maskPhone(phone)}`,
      detailRaw: phone
    };
  }

  const last4 = getCardNumberDigits().slice(-4);
  return {
    methodLabel: 'Kartu Debit/Kredit',
    detail: `Kartu •••• ${last4}`,
    detailRaw: `•••• ${last4}`
  };
}

function openPaymentModal() {
  if (!selectedProId) {
    showToast('Pilih tenaga profesional terlebih dahulu.');
    return;
  }

  const dateVal = document.getElementById('booking-date')?.value || '';
  if (!dateVal) {
    showToast('Harap tentukan tanggal konsultasi.');
    return;
  }

  if (dateVal < getLocalTodayIso()) {
    showToast('Tanggal konsultasi tidak boleh di masa lalu.');
    return;
  }

  if (!validatePaymentDetails()) return;

  const activeTime = document.querySelector('.time-slots .time-chip.active')?.innerText || '14:00 WIB';
  const mediaVal = document.getElementById('booking-media')?.value || 'Google Meet (Panggilan Video)';
  const notes = document.getElementById('booking-notes')?.value.trim() || '';
  const orderId = createOrderId();
  const payment = buildPaymentSnapshot(orderId);

  pendingPayment = {
    orderId,
    method: selectedPaymentMethod,
    methodLabel: payment.methodLabel,
    detail: payment.detail,
    detailRaw: payment.detailRaw,
    amount: getSelectedFeeAmount(),
    date: dateVal,
    dateLabel: formatBookingDate(dateVal),
    time: activeTime,
    media: mediaVal,
    notes,
    proId: selectedProId,
    proName: selectedProName,
    proFee: selectedProFee,
    bank: selectedBank,
    ewallet: selectedEwallet,
    cardLast4: selectedPaymentMethod === 'card' ? getCardNumberDigits().slice(-4) : '',
    cardName: document.getElementById('payment-card-name')?.value.trim() || ''
  };

  renderPaymentModal();
  const modal = document.getElementById('payment-modal');
  if (modal) modal.classList.add('open');
}

function renderPaymentModal() {
  if (!pendingPayment) return;

  const body = document.getElementById('payment-modal-body');
  if (!body) return;

  const p = pendingPayment;
  const meta = PAYMENT_METHOD_META[p.method] || PAYMENT_METHOD_META.bank;
  let instruction = '';

  if (p.method === 'bank') {
    instruction = `
      <div class="payment-instruction">
        <p class="payment-instruction-title">Nomor Virtual Account ${escapeBantuanHtml(p.bank)}</p>
        <div class="va-box">
          <div>
            <span>${escapeBantuanHtml(p.bank)} Virtual Account</span>
            <strong>${escapeBantuanHtml(p.detail)}</strong>
          </div>
          <button type="button" class="va-copy-btn" onclick="copyPaymentDetail()">
            <i class="fa-regular fa-copy" aria-hidden="true"></i> Salin
          </button>
        </div>
        <p class="payment-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Transfer sesuai
          nominal tepat sampai digit terakhir. Pembayaran akan diverifikasi otomatis pada simulasi ini.</p>
      </div>`;
  } else if (p.method === 'qris') {
    instruction = `
      <div class="payment-instruction">
        <p class="payment-instruction-title">Pindai kode QRIS</p>
        <div class="qris-box">${createMockQrSvg(p.orderId)}</div>
        <p class="qris-note">QR ini hanya simulasi dan tidak dapat dipindai.</p>
      </div>`;
  } else if (p.method === 'ewallet') {
    instruction = `
      <div class="payment-instruction">
        <p class="payment-instruction-title">Konfirmasi e-wallet</p>
        <div class="ewallet-box">
          <span class="ewallet-logo"><i class="fa-solid fa-wallet" aria-hidden="true"></i></span>
          <div>
            <strong>${escapeBantuanHtml(p.ewallet)}</strong>
            <span>${escapeBantuanHtml(maskPhone(p.detailRaw))}</span>
          </div>
        </div>
        <p class="payment-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Konfirmasi pembayaran
          akan dikirim ke aplikasi ${escapeBantuanHtml(p.ewallet)} kamu.</p>
      </div>`;
  } else {
    instruction = `
      <div class="payment-instruction">
        <p class="payment-instruction-title">Kartu yang digunakan</p>
        <div class="card-preview">
          <span>KARTU DEBIT/KREDIT</span>
          <strong>•••• •••• •••• ${escapeBantuanHtml(p.cardLast4)}</strong>
          <small>${escapeBantuanHtml(p.cardName)}</small>
        </div>
        <p class="payment-hint"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Hanya simulasi.
          Data kartu lengkap dan CVV tidak disimpan.</p>
      </div>`;
  }

  body.innerHTML = `
    <div class="payment-modal-head">
      <span class="payment-modal-icon"><i class="fa-solid ${meta.icon}" aria-hidden="true"></i></span>
      <div>
        <span class="payment-modal-kicker">KONFIRMASI PEMBAYARAN</span>
        <h2 class="modal-title" id="payment-modal-title">Selesaikan Pembayaran</h2>
      </div>
    </div>

    <div class="payment-order-card">
      <div class="payment-order-row">
        <span>Tenaga profesional</span>
        <strong>${escapeBantuanHtml(p.proName)}</strong>
      </div>
      <div class="payment-order-row">
        <span>Jadwal</span>
        <strong>${escapeBantuanHtml(p.dateLabel)} • ${escapeBantuanHtml(p.time)}</strong>
      </div>
      <div class="payment-order-row">
        <span>Metode</span>
        <strong>${escapeBantuanHtml(p.methodLabel)}</strong>
      </div>
      <div class="payment-order-row">
        <span>ID Pesanan</span>
        <strong>${escapeBantuanHtml(p.orderId)}</strong>
      </div>
      <div class="payment-order-row total">
        <span>Total Pembayaran</span>
        <strong>${formatRupiahAmount(p.amount)}</strong>
      </div>
    </div>

    ${instruction}

    <p class="payment-simulation-note">Ini adalah simulasi pembayaran. Tidak ada transaksi atau data kartu nyata
      yang diproses.</p>

    <div class="payment-modal-actions">
      <button type="button" class="btn btn-outline" onclick="closePaymentModal()">Batal</button>
      <button type="button" class="btn btn-primary" id="payment-confirm-btn" onclick="confirmPayment()">
        <i class="fa-solid fa-lock" aria-hidden="true"></i> Bayar Sekarang
      </button>
    </div>`;
}

async function confirmPayment() {
  if (!pendingPayment || paymentProcessing) return;

  paymentProcessing = true;
  const button = document.getElementById('payment-confirm-btn');
  if (button) {
    button.disabled = true;
    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Memproses...';
  }

  const pending = pendingPayment;

  try {
    const booking = await apiFetch('/api/consultations', {
      method: 'POST',
      body: {
        professional_id: pending.proId,
        date: pending.date,
        time: pending.time,
        media: pending.media,
        notes: pending.notes,
        payment_method: pending.methodLabel,
        payment_detail: pending.detail,
        order_id: pending.orderId
      }
    });

    paymentProcessing = false;
    renderBookingStatusCard(booking);
    renderPaymentSuccess(booking);
    clearPaymentFields();
    showToast('Pembayaran terkirim dan menunggu verifikasi admin.');
  } catch (err) {
    paymentProcessing = false;
    if (button) {
      button.disabled = false;
      button.innerHTML = '<i class="fa-solid fa-lock" aria-hidden="true"></i> Bayar Sekarang';
    }
    showToast(err.message || 'Gagal mengirim permintaan sesi.');
  }
}

function renderPaymentSuccess(booking) {
  const body = document.getElementById('payment-modal-body');
  if (!body) return;

  body.innerHTML = `
    <div class="payment-success">
      <span class="payment-success-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
      <h2 class="modal-title" id="payment-modal-title">Pembayaran Terkirim</h2>
      <p>Permintaan sesi konsultasimu sudah terkirim dan pembayaran sedang menunggu verifikasi admin. Tenaga
        profesional akan mengonfirmasi jadwal setelah pembayaran terverifikasi.</p>
      <div class="payment-success-summary">
        <div><span>ID Pesanan</span><strong>${escapeBantuanHtml(booking.orderId)}</strong></div>
        <div><span>Metode</span><strong>${escapeBantuanHtml(booking.paymentMethod)}</strong></div>
        <div><span>Total</span><strong>${formatRupiahAmount(booking.paymentAmount)}</strong></div>
      </div>
      <button type="button" class="btn btn-primary btn-block" onclick="closePaymentModal()">
        <i class="fa-solid fa-check" aria-hidden="true"></i> Selesai
      </button>
    </div>`;
}

function handlePaymentModalBackdrop(event) {
  if (event.target.id === 'payment-modal') closePaymentModal();
}

function closePaymentModal() {
  if (paymentProcessing) return;

  const modal = document.getElementById('payment-modal');
  if (modal) modal.classList.remove('open');

  const body = document.getElementById('payment-modal-body');
  if (body) body.innerHTML = '';

  pendingPayment = null;
}

function copyPaymentDetail() {
  const raw = pendingPayment?.detailRaw;
  if (!raw) return;

  const showCopied = () => showToast('Nomor pembayaran berhasil disalin.');

  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(raw).then(showCopied).catch(() => fallbackCopyText(raw, showCopied));
    return;
  }

  fallbackCopyText(raw, showCopied);
}

function fallbackCopyText(text, onSuccess) {
  try {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand('copy');
    document.body.removeChild(textarea);
    onSuccess();
  } catch {
    showToast('Gagal menyalin. Salin nomor secara manual.');
  }
}

function clearPaymentFields() {
  const cardFields = [
    'payment-card-number',
    'payment-card-name',
    'payment-card-expiry',
    'payment-card-cvv',
    'booking-notes'
  ];

  cardFields.forEach(id => {
    const el = document.getElementById(id);
    if (el) el.value = '';
  });
}

// --- Status permintaan ---
function statusMeta(status) {
  const map = {
    Menunggu: { className: 'waiting', label: 'Menunggu Konfirmasi', icon: 'fa-hourglass-half' },
    Dikonfirmasi: { className: 'confirmed', label: 'Terkonfirmasi', icon: 'fa-circle-check' },
    Selesai: { className: 'completed', label: 'Selesai', icon: 'fa-circle-check-double' },
    Dibatalkan: { className: 'cancelled', label: 'Dibatalkan', icon: 'fa-circle-xmark' }
  };
  return map[status] || { className: 'waiting', label: status || 'Menunggu Konfirmasi', icon: 'fa-hourglass-half' };
}

function renderBookingStatusCard(booking) {
  const card = document.getElementById('booking-status-card');
  if (!card || !booking) return;

  const meta = statusMeta(booking.status);
  const paid = booking.paymentStatus === 'Dibayar';
  const pendingVerification = booking.paymentStatus === 'Menunggu Verifikasi';
  const paymentLabel = paid ? 'Lunas' : pendingVerification ? 'Menunggu Verifikasi' : 'Belum Dibayar';
  const paymentRow = booking.paymentMethod
    ? `<div class="status-payment-row">
        <span class="status-badge ${paid ? 'paid' : 'unpaid'}">
          <i class="fa-solid ${paid ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i>
          ${paymentLabel}
        </span>
        <span class="status-payment-meta">${escapeBantuanHtml(booking.paymentMethod)} • ${formatRupiahAmount(booking.paymentAmount)}</span>
      </div>`
    : '';

  card.innerHTML = `
    <div class="status-top">
      <span class="status-badge ${meta.className}">
        <i class="fa-solid ${meta.icon}" aria-hidden="true"></i> ${meta.label}
      </span>
      <span class="status-date">${escapeBantuanHtml(formatBookingDate(booking.date))} • ${escapeBantuanHtml(booking.time)}</span>
    </div>
    <h4 class="status-pro">${escapeBantuanHtml(booking.proName)}</h4>
    <p class="status-desc">Media: ${escapeBantuanHtml(booking.media)}. Tenaga profesional akan mengonfirmasi sesi
      dalam waktu maksimal 2 jam.</p>
    ${paymentRow}
    ${booking.orderId ? `<p class="status-order-id">ID Pesanan: ${escapeBantuanHtml(booking.orderId)}</p>` : ''}`;
}

function renderEmptyBookingStatus() {
  const card = document.getElementById('booking-status-card');
  if (!card) return;
  card.innerHTML = `
    <div class="booking-status-empty">
      <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
      <p>Belum ada permintaan sesi. Pilih tenaga profesional dan lanjutkan pembayaran untuk mengirim permintaan
        pertamamu.</p>
    </div>`;
}

async function renderLatestBooking() {
  try {
    const latest = await apiFetch('/api/consultations/latest');
    if (latest && latest.id) {
      renderBookingStatusCard(latest);
    } else {
      renderEmptyBookingStatus();
    }
  } catch (err) {
    console.error('Gagal memuat status permintaan:', err);
    renderEmptyBookingStatus();
  }
}

// --- QR mock (bukan QR asli) ---
function createMockQrSvg(seed) {
  const modules = 21;
  const cell = 8;
  const quiet = 2;
  const size = (modules + quiet * 2) * cell;

  let hash = 2166136261;
  const text = String(seed);
  for (let i = 0; i < text.length; i += 1) {
    hash ^= text.charCodeAt(i);
    hash = Math.imul(hash, 16777619);
  }

  const random = () => {
    hash ^= hash << 13;
    hash ^= hash >>> 17;
    hash ^= hash << 5;
    return (hash >>> 0) / 4294967296;
  };

  const isFinder = (x, y, originX, originY) => {
    const dx = x - originX;
    const dy = y - originY;
    if (dx < 0 || dx > 6 || dy < 0 || dy > 6) return false;
    const border = dx === 0 || dx === 6 || dy === 0 || dy === 6;
    const center = dx >= 2 && dx <= 4 && dy >= 2 && dy <= 4;
    return border || center;
  };

  const isFinderArea = (x, y) => (
    (x <= 7 && y <= 7) ||
    (x >= modules - 8 && y <= 7) ||
    (x <= 7 && y >= modules - 8)
  );

  let rects = '';
  for (let y = 0; y < modules; y += 1) {
    for (let x = 0; x < modules; x += 1) {
      let dark = false;

      if (isFinderArea(x, y)) {
        dark = isFinder(x, y, 0, 0) ||
          isFinder(x, y, modules - 7, 0) ||
          isFinder(x, y, 0, modules - 7);
      } else {
        dark = random() > 0.55;
      }

      if (dark) {
        rects += `<rect x="${(x + quiet) * cell}" y="${(y + quiet) * cell}" width="${cell}" height="${cell}" rx="1"/>`;
      }
    }
  }

  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${size} ${size}" role="img" aria-label="QRIS simulasi">
    <rect width="${size}" height="${size}" fill="#ffffff"/>
    <g fill="#2E2228">${rects}</g>
  </svg>`;
}

// --- Init ---
async function initBantuan() {
  const dateInput = document.getElementById('booking-date');
  if (dateInput) {
    const today = getLocalTodayIso();
    dateInput.min = today;
    if (!dateInput.value) dateInput.value = today;
  }

  bindPaymentInputs();
  updatePaymentSummary();

  try {
    const professionals = await apiFetch('/api/professionals');
    state.professionals = Array.isArray(professionals) ? professionals : [];
  } catch (err) {
    console.error('Gagal memuat tenaga profesional:', err);
    state.professionals = [];
  }

  renderProList();

  if (state.professionals.length) {
    const first = state.professionals[0];
    const firstEl = document.querySelector(`.pro-item[data-pro-id="${first.id}"]`);
    if (firstEl) selectPro(firstEl, first.id, true);
  }

  renderLatestBooking();

  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const modal = document.getElementById('payment-modal');
    if (modal && modal.classList.contains('open')) closePaymentModal();
  });
}

initBantuan();
