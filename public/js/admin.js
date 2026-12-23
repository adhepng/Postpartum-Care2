// ============================================================
// POSTPARTUM CARE — ADMIN PANEL (API-backed)
// Dashboard, education management, relaxation & reminders,
// and professional directory.
// ============================================================

let adminData = {
  overview: {
    mothers: 0,
    validatedArticles: 0,
    sessions: 0,
    professionals: 0,
    moodDistribution: []
  },
  articles: [],
  mothers: [],
  payments: [],
  sessions: [],
  reminders: [],
  professionals: []
};

let adminFormContext = null;
let adminSubmitting = false;
let activeAdminArticleId = null;

// --- Helpers ---
function escapeAdminHtml(value) {
  return escapeHtml(value);
}

function readAdminField(name) {
  const el = document.getElementById(`admin-field-${name}`);
  return el ? el.value.trim() : '';
}

function readAdminCheckbox(name) {
  const el = document.getElementById(`admin-field-${name}`);
  return el ? el.checked : false;
}

// --- Data Loading ---
async function loadAdminData() {
  const [overview, articles, mothers, payments, sessions, reminders, professionals] = await Promise.all([
    apiFetch('/api/admin/overview'),
    apiFetch('/api/admin/articles'),
    apiFetch('/api/admin/mothers'),
    apiFetch('/api/admin/payments'),
    apiFetch('/api/admin/sessions'),
    apiFetch('/api/admin/reminders'),
    apiFetch('/api/admin/professionals')
  ]);

  adminData.overview = {
    mothers: Number(overview?.mothers) || 0,
    validatedArticles: Number(overview?.validatedArticles) || 0,
    sessions: Number(overview?.sessions) || 0,
    professionals: Number(overview?.professionals) || 0,
    moodDistribution: Array.isArray(overview?.moodDistribution) ? overview.moodDistribution : []
  };
  adminData.articles = Array.isArray(articles) ? articles : [];
  adminData.mothers = Array.isArray(mothers) ? mothers : [];
  adminData.payments = Array.isArray(payments) ? payments : [];
  adminData.sessions = Array.isArray(sessions) ? sessions : [];
  adminData.reminders = Array.isArray(reminders) ? reminders : [];
  adminData.professionals = Array.isArray(professionals) ? professionals : [];
}

async function refreshAdminOverview() {
  try {
    const overview = await apiFetch('/api/admin/overview');
    adminData.overview = {
      mothers: Number(overview?.mothers) || 0,
      validatedArticles: Number(overview?.validatedArticles) || 0,
      sessions: Number(overview?.sessions) || 0,
      professionals: Number(overview?.professionals) || 0,
      moodDistribution: Array.isArray(overview?.moodDistribution) ? overview.moodDistribution : []
    };
    renderAdminStats();
    renderAdminMood();
  } catch (err) {
    console.error('Gagal memuat ringkasan admin:', err);
  }
}

// --- Rendering: Dashboard ---
function renderAdminStats() {
  const container = document.getElementById('admin-stat-grid');
  if (!container) return;

  const overview = adminData.overview;
  const stats = [
    { icon: 'fa-person-breastfeeding', tone: 'rose', value: overview.mothers, label: 'Total Ibu Terdaftar' },
    { icon: 'fa-file-lines', tone: 'sun', value: overview.validatedArticles, label: 'Artikel Tervalidasi' },
    { icon: 'fa-headphones', tone: 'blush', value: overview.sessions, label: 'Sesi Relaksasi' },
    { icon: 'fa-handshake', tone: 'mint', value: overview.professionals, label: 'Mitra Profesional' }
  ];

  container.innerHTML = stats.map(stat => `
    <div class="admin-stat-card">
      <span class="admin-stat-icon ${stat.tone}"><i class="fa-solid ${stat.icon}" aria-hidden="true"></i></span>
      <div>
        <strong class="admin-stat-value">${stat.value}</strong>
        <span class="admin-stat-label">${stat.label}</span>
      </div>
    </div>`).join('');
}

function renderAdminMood() {
  const container = document.getElementById('admin-mood-list');
  if (!container) return;

  const distribution = adminData.overview.moodDistribution || [];
  if (!distribution.length) {
    container.innerHTML = `<div class="admin-empty">Belum ada data mood pengguna.</div>`;
    return;
  }

  container.innerHTML = distribution.map(item => {
    const percent = Math.max(0, Math.min(100, Number(item.percent) || 0));
    return `
      <div class="admin-mood-row">
        <span class="admin-mood-label">${moodFace(item.key, 'mood-face--xs')}${escapeAdminHtml(item.label)}</span>
        <div class="admin-mood-track">
          <div class="admin-mood-fill tone-${escapeAdminHtml(item.key)}" style="width: ${percent}%">${percent}%</div>
        </div>
      </div>`;
  }).join('');
}

// --- Rendering: Manajemen Edukasi ---
function renderAdminArticles() {
  const body = document.getElementById('admin-articles-body');
  if (!body) return;

  const query = (document.getElementById('admin-article-search')?.value || '').toLowerCase().trim();
  const filtered = adminData.articles.filter(article => {
    if (!query) return true;
    return `${article.title} ${article.author} ${article.catLabel} ${article.snippet}`
      .toLowerCase()
      .includes(query);
  });

  if (filtered.length === 0) {
    body.innerHTML = `<tr><td colspan="5" class="admin-empty">Belum ada artikel yang cocok.</td></tr>`;
    return;
  }

  body.innerHTML = filtered.map(article => {
    const validated = article.status === 'Tervalidasi';
    return `
      <tr>
        <td>
          <span class="admin-cell-title">${escapeAdminHtml(article.title)}</span>
          <span class="admin-cell-sub">${escapeAdminHtml(article.snippet)}</span>
        </td>
        <td><span class="admin-tag">${escapeAdminHtml(article.catLabel || article.category)}</span></td>
        <td>${escapeAdminHtml(article.author)}</td>
        <td>
          <span class="admin-status ${validated ? 'ok' : 'draft'}">
            <i class="fa-solid ${validated ? 'fa-circle-check' : 'fa-pen'}" aria-hidden="true"></i>
            ${validated ? 'Tervalidasi' : 'Draf'}
          </span>
        </td>
        <td>
          <div class="admin-actions">
            <button type="button" class="admin-icon-btn" title="Lihat artikel" onclick="openAdminArticlePreview(${article.id})">
              <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
            <button type="button" class="admin-icon-btn ${validated ? 'is-active' : ''}" title="${validated ? 'Batalkan validasi' : 'Validasi artikel'}" onclick="toggleArticleValidation(${article.id})">
              <i class="fa-solid fa-check" aria-hidden="true"></i>
            </button>
          </div>
        </td>
      </tr>`;
  }).join('');
}

function formatAdminDate(value) {
  if (!value) return '-';
  const date = new Date(`${String(value).slice(0, 10)}T00:00:00`);
  if (Number.isNaN(date.getTime())) return value;
  return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}

function formatAdminRupiah(value) {
  if (value === null || value === undefined || value === '') return '-';
  const amount = Number(value);
  if (Number.isNaN(amount)) return '-';
  return 'Rp ' + amount.toLocaleString('id-ID');
}

// --- Rendering: Verifikasi Pembayaran ---
function renderAdminPayments() {
  const body = document.getElementById('admin-payments-body');
  if (!body) return;

  const query = (document.getElementById('admin-payment-search')?.value || '').toLowerCase().trim();
  const filtered = adminData.payments.filter(payment => {
    if (!query) return true;
    return `${payment.orderId} ${payment.ibuName} ${payment.ibuEmail} ${payment.proName} ${payment.proSpec} ${payment.paymentMethod} ${payment.paymentDetail} ${payment.paymentStatus}`
      .toLowerCase()
      .includes(query);
  });

  if (filtered.length === 0) {
    body.innerHTML = `<tr><td colspan="6" class="admin-empty">Belum ada data pembayaran yang cocok.</td></tr>`;
    return;
  }

  body.innerHTML = filtered.map(payment => {
    const verified = payment.paymentStatus === 'Dibayar';
    const paidAt = payment.paidAt ? formatAdminDate(payment.paidAt) : '';
    return `
      <tr>
        <td>
          <span class="admin-cell-title">${escapeAdminHtml(payment.orderId || '-')}</span>
          <span class="admin-cell-sub">${escapeAdminHtml(payment.ibuName)}${payment.ibuEmail ? ` - ${escapeAdminHtml(payment.ibuEmail)}` : ''}</span>
        </td>
        <td>
          <span class="admin-cell-title">${escapeAdminHtml(payment.proName || '-')}</span>
          <span class="admin-cell-sub">${escapeAdminHtml(payment.proSpec || 'Tenaga Profesional Perinatal')}</span>
        </td>
        <td>
          ${escapeAdminHtml(payment.paymentMethod || 'Belum tercatat')}
          <span class="admin-cell-sub">${escapeAdminHtml(payment.paymentDetail || 'Tanpa detail')}</span>
        </td>
        <td>${escapeAdminHtml(formatAdminRupiah(payment.paymentAmount))}</td>
        <td>
          <span class="admin-status ${verified ? 'ok' : 'draft'}">
            <i class="fa-solid ${verified ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i>
            ${verified ? 'Terverifikasi' : 'Menunggu Verifikasi'}
          </span>
          <span class="admin-cell-sub">${verified ? `Diverifikasi${paidAt ? ` ${paidAt}` : ''}` : 'Perlu ditinjau admin'}</span>
        </td>
        <td>
          <div class="admin-actions">
            <button type="button" class="admin-icon-btn ${verified ? 'is-active' : ''}" title="${verified ? 'Batalkan verifikasi' : 'Verifikasi pembayaran'}" onclick="togglePaymentVerification(${payment.id})">
              <i class="fa-solid fa-check" aria-hidden="true"></i>
            </button>
          </div>
        </td>
      </tr>`;
  }).join('');
}

// --- Rendering: Data Ibu ---
function renderAdminMothers() {
  const body = document.getElementById('admin-mothers-body');
  if (!body) return;

  const query = (document.getElementById('admin-mother-search')?.value || '').toLowerCase().trim();
  const filtered = adminData.mothers.filter(mother => {
    if (!query) return true;
    return `${mother.name} ${mother.email} ${mother.phone}`
      .toLowerCase()
      .includes(query);
  });

  if (filtered.length === 0) {
    body.innerHTML = `<tr><td colspan="6" class="admin-empty">Belum ada data ibu yang cocok.</td></tr>`;
    return;
  }

  body.innerHTML = filtered.map(mother => {
    const hasPhase = mother.phaseDay !== null && mother.phaseDay !== undefined && mother.phaseDay !== '';
    return `
      <tr>
        <td>
          <span class="admin-cell-title">${escapeAdminHtml(mother.name)}</span>
          <span class="admin-cell-sub">${escapeAdminHtml(mother.email)}</span>
        </td>
        <td>
          ${escapeAdminHtml(mother.phone || '-')}
          <span class="admin-cell-sub">${escapeAdminHtml(mother.bio || 'Akun Ibu')}</span>
        </td>
        <td>${escapeAdminHtml(formatAdminDate(mother.birthDate))}</td>
        <td>${escapeAdminHtml(formatAdminDate(mother.deliveryDate))}</td>
        <td>${hasPhase ? `${Number(mother.phaseDay)} hari` : '-'}</td>
        <td>
          <div class="admin-actions">
            <button type="button" class="admin-icon-btn" title="Edit data ibu" onclick="openMotherForm(${mother.id})">
              <i class="fa-solid fa-pen" aria-hidden="true"></i>
            </button>
          </div>
        </td>
      </tr>`;
  }).join('');
}

// --- Rendering: Relaksasi & Pengingat ---
function renderAdminSessions() {
  const container = document.getElementById('admin-sessions-list');
  if (!container) return;

  if (adminData.sessions.length === 0) {
    container.innerHTML = `<div class="admin-empty">Belum ada sesi relaksasi.</div>`;
    return;
  }

  container.innerHTML = adminData.sessions.map(session => `
    <div class="admin-manage-item">
      <div class="admin-manage-main">
        <h4>${escapeAdminHtml(session.title)}</h4>
        <p>${escapeAdminHtml(session.desc)}</p>
      </div>
      <div class="admin-manage-side">
        <span class="admin-manage-meta"><i class="fa-solid fa-stopwatch" aria-hidden="true"></i> ${Number(session.duration) || 3} menit</span>
        <button type="button" class="admin-icon-btn" title="Edit sesi" onclick="openSessionForm(${session.id})">
          <i class="fa-solid fa-pen" aria-hidden="true"></i>
        </button>
        <button type="button" class="admin-icon-btn danger" title="Hapus sesi" onclick="deleteAdminRecord('session', ${session.id})">
          <i class="fa-solid fa-trash" aria-hidden="true"></i>
        </button>
      </div>
    </div>`).join('');
}

function renderAdminReminders() {
  const container = document.getElementById('admin-reminders-list');
  if (!container) return;

  if (adminData.reminders.length === 0) {
    container.innerHTML = `<div class="admin-empty">Belum ada pengingat.</div>`;
    return;
  }

  container.innerHTML = adminData.reminders.map(reminder => `
    <div class="admin-manage-item">
      <div class="admin-manage-main">
        <h4>${escapeAdminHtml(reminder.title)}</h4>
        <p>${reminder.active ? 'Aktif — pengingat ditampilkan ke pengguna.' : 'Nonaktif — pengingat tidak ditampilkan.'}</p>
      </div>
      <div class="admin-manage-side">
        <span class="admin-manage-meta"><i class="fa-regular fa-clock" aria-hidden="true"></i> ${escapeAdminHtml(reminder.time)} WIB</span>
        <label class="admin-switch" title="${reminder.active ? 'Nonaktifkan pengingat' : 'Aktifkan pengingat'}">
          <input type="checkbox" ${reminder.active ? 'checked' : ''} onchange="toggleReminder(${reminder.id}, this.checked)">
          <span class="admin-switch-slider"></span>
        </label>
        <button type="button" class="admin-icon-btn" title="Edit pengingat" onclick="openReminderForm(${reminder.id})">
          <i class="fa-solid fa-pen" aria-hidden="true"></i>
        </button>
        <button type="button" class="admin-icon-btn danger" title="Hapus pengingat" onclick="deleteAdminRecord('reminder', ${reminder.id})">
          <i class="fa-solid fa-trash" aria-hidden="true"></i>
        </button>
      </div>
    </div>`).join('');
}

// --- Rendering: Direktori Profesional ---
function renderAdminProfessionals() {
  const body = document.getElementById('admin-professionals-body');
  if (!body) return;

  if (adminData.professionals.length === 0) {
    body.innerHTML = `<tr><td colspan="5" class="admin-empty">Belum ada mitra profesional.</td></tr>`;
    return;
  }

  body.innerHTML = adminData.professionals.map(professional => `
    <tr>
      <td>
        <span class="admin-cell-title">${escapeAdminHtml(professional.name)}</span>
        <span class="admin-cell-sub">${escapeAdminHtml(professional.spec)}</span>
      </td>
      <td>${escapeAdminHtml(professional.license || 'Belum terdaftar')}</td>
      <td>${escapeAdminHtml(professional.fee || 'Menyesuaikan')}</td>
      <td>
        <span class="admin-status ${professional.verified ? 'ok' : 'draft'}">
          <i class="fa-solid ${professional.verified ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i>
          ${professional.verified ? 'Terverifikasi' : 'Menunggu'}
        </span>
      </td>
      <td>
        <div class="admin-actions">
          <button type="button" class="admin-icon-btn ${professional.verified ? 'is-active' : ''}" title="${professional.verified ? 'Batalkan verifikasi' : 'Verifikasi mitra'}" onclick="toggleProfessionalVerification(${professional.id})">
            <i class="fa-solid fa-check" aria-hidden="true"></i>
          </button>
          <button type="button" class="admin-icon-btn" title="Edit mitra" onclick="openProfessionalForm(${professional.id})">
            <i class="fa-solid fa-pen" aria-hidden="true"></i>
          </button>
          <button type="button" class="admin-icon-btn danger" title="Hapus mitra" onclick="deleteAdminRecord('professional', ${professional.id})">
            <i class="fa-solid fa-trash" aria-hidden="true"></i>
          </button>
        </div>
      </td>
    </tr>`).join('');
}

function renderAdminAll() {
  renderAdminStats();
  renderAdminMood();
  renderAdminArticles();
  renderAdminMothers();
  renderAdminPayments();
  renderAdminSessions();
  renderAdminReminders();
  renderAdminProfessionals();
}

// --- Tab Navigation ---
function switchAdminTab(tab) {
  document.querySelectorAll('.admin-tab').forEach(button => {
    const isActive = button.dataset.tab === tab;
    button.classList.toggle('active', isActive);
    button.setAttribute('aria-selected', isActive ? 'true' : 'false');
  });

  document.querySelectorAll('.admin-tab-view').forEach(view => {
    view.classList.toggle('active', view.dataset.panel === tab);
  });
}

// --- Modal Form ---
function adminFieldMarkup(field) {
  const id = `admin-field-${field.name}`;
  const required = field.required ? ' required' : '';

  if (field.type === 'select') {
    const options = (field.options || []).map(option => {
      const selected = String(option.value) === String(field.value) ? ' selected' : '';
      return `<option value="${escapeAdminHtml(option.value)}"${selected}>${escapeAdminHtml(option.label)}</option>`;
    }).join('');
    return `
      <div class="form-group">
        <label class="form-label" for="${id}">${escapeAdminHtml(field.label)}</label>
        <select id="${id}" class="form-input"${required}>${options}</select>
      </div>`;
  }

  if (field.type === 'textarea') {
    return `
      <div class="form-group">
        <label class="form-label" for="${id}">${escapeAdminHtml(field.label)}</label>
        <textarea id="${id}" class="form-textarea" rows="3" placeholder="${escapeAdminHtml(field.placeholder || '')}"${required}>${escapeAdminHtml(field.value || '')}</textarea>
      </div>`;
  }

  if (field.type === 'checkbox') {
    return `
      <div class="form-group admin-checkbox-field">
        <label class="checkbox-label">
          <input type="checkbox" id="${id}"${field.value ? ' checked' : ''}>
          <span>${escapeAdminHtml(field.label)}</span>
        </label>
      </div>`;
  }

  const type = field.type || 'text';
  const min = field.min !== undefined ? ` min="${field.min}"` : '';
  const max = field.max !== undefined ? ` max="${field.max}"` : '';

  return `
    <div class="form-group">
      <label class="form-label" for="${id}">${escapeAdminHtml(field.label)}</label>
      <input type="${type}" id="${id}" class="form-input" value="${escapeAdminHtml(field.value ?? '')}" placeholder="${escapeAdminHtml(field.placeholder || '')}"${min}${max}${required}>
    </div>`;
}

function openAdminModal(config) {
  adminFormContext = {
    type: config.type,
    id: config.id === undefined ? null : config.id
  };

  document.getElementById('admin-modal-category').innerText = config.category || 'Form';
  document.getElementById('admin-modal-title').innerText = config.title || 'Tambah Data';
  document.getElementById('admin-modal-submit').innerText = config.submitLabel || 'Simpan';
  document.getElementById('admin-form-fields').innerHTML = config.fields.map(adminFieldMarkup).join('');
  document.getElementById('admin-modal').classList.add('open');

  setTimeout(() => {
    const firstField = document.querySelector('#admin-form-fields input, #admin-form-fields select, #admin-form-fields textarea');
    if (firstField) firstField.focus();
  }, 40);
}

function closeAdminModal() {
  if (adminSubmitting) return;

  const modal = document.getElementById('admin-modal');
  if (modal) modal.classList.remove('open');
  adminFormContext = null;
}

function handleAdminModalBackdrop(event) {
  if (event.target.id === 'admin-modal') closeAdminModal();
}

// --- Open Forms ---
function openMotherForm(id) {
  const mother = adminData.mothers.find(item => item.id === id);
  if (!mother) return;

  openAdminModal({
    type: 'mother',
    id: mother.id,
    category: 'Data Ibu',
    title: 'Edit Data Ibu',
    submitLabel: 'Simpan Perubahan',
    fields: [
      { name: 'name', label: 'Nama Lengkap', required: true, value: mother.name || '' },
      { name: 'email', label: 'Email', type: 'email', required: true, value: mother.email || '' },
      { name: 'phone', label: 'No. Telepon', value: mother.phone || '', placeholder: '08xxxxxxxxxx' },
      { name: 'birth_date', label: 'Tanggal Lahir', type: 'date', value: mother.birthDate || '' },
      { name: 'delivery_date', label: 'Tanggal Persalinan', type: 'date', value: mother.deliveryDate || '' },
      { name: 'phase_day', label: 'Hari Nifas / Fase', type: 'number', min: 0, max: 365, value: mother.phaseDay ?? '' },
      { name: 'bio', label: 'Bio Singkat', type: 'textarea', value: mother.bio || '', placeholder: 'Catatan singkat tentang ibu...' }
    ]
  });
}

function openSessionForm(id) {
  const session = (id !== undefined && id !== null)
    ? adminData.sessions.find(item => item.id === id)
    : null;

  openAdminModal({
    type: 'session',
    id: session ? session.id : null,
    category: 'Relaksasi & Pengingat',
    title: session ? 'Edit Sesi Relaksasi' : 'Tambah Sesi Relaksasi',
    submitLabel: session ? 'Simpan Perubahan' : 'Tambah Sesi',
    fields: [
      { name: 'title', label: 'Judul Sesi', required: true, value: session?.title || '', placeholder: 'Contoh: Pernapasan Tenang' },
      { name: 'duration', label: 'Durasi (menit)', type: 'number', min: 1, max: 60, value: session?.duration || 3 },
      { name: 'desc', label: 'Deskripsi Sesi', type: 'textarea', value: session?.desc || '', placeholder: 'Tujuan dan manfaat sesi...' }
    ]
  });
}

function openReminderForm(id) {
  const reminder = (id !== undefined && id !== null)
    ? adminData.reminders.find(item => item.id === id)
    : null;

  openAdminModal({
    type: 'reminder',
    id: reminder ? reminder.id : null,
    category: 'Relaksasi & Pengingat',
    title: reminder ? 'Edit Pengingat' : 'Tambah Pengingat',
    submitLabel: reminder ? 'Simpan Perubahan' : 'Tambah Pengingat',
    fields: [
      { name: 'title', label: 'Nama Pengingat', required: true, value: reminder?.title || '', placeholder: 'Contoh: Pengingat mood check-in' },
      { name: 'time', label: 'Jadwal Pengingat', type: 'time', required: true, value: reminder?.time || '19:00' },
      { name: 'active', label: 'Aktifkan pengingat ini', type: 'checkbox', value: reminder ? reminder.active : true }
    ]
  });
}

function openProfessionalForm(id) {
  const professional = (id !== undefined && id !== null)
    ? adminData.professionals.find(item => item.id === id)
    : null;

  openAdminModal({
    type: 'professional',
    id: professional ? professional.id : null,
    category: 'Direktori Profesional',
    title: professional ? 'Edit Mitra Profesional' : 'Tambah Mitra Profesional',
    submitLabel: professional ? 'Simpan Perubahan' : 'Tambah Mitra',
    fields: [
      { name: 'name', label: 'Nama Lengkap & Gelar', required: true, value: professional?.name || '', placeholder: 'Contoh: Rina Kusuma, M.Psi., Psikolog' },
      { name: 'spec', label: 'Spesialisasi', required: true, value: professional?.spec || '', placeholder: 'Contoh: Psikolog Klinis Perinatal' },
      { name: 'license', label: 'Nomor Lisensi / SIP', value: professional?.license || '', placeholder: 'Contoh: SIP: 1029/PSI/2020' },
      { name: 'fee', label: 'Tarif per Sesi', value: professional?.fee || '', placeholder: 'Contoh: Rp 200.000 / sesi' },
      { name: 'verified', label: 'Tandai sebagai mitra terverifikasi', type: 'checkbox', value: professional ? professional.verified : true }
    ]
  });
}

// --- Submit & CRUD ---
function setAdminSubmitting(submitting) {
  adminSubmitting = submitting;
  const button = document.getElementById('admin-modal-submit');
  if (!button) return;
  button.disabled = submitting;
  if (submitting) {
    button.dataset.label = button.innerText || 'Simpan';
    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Menyimpan...';
  } else {
    button.innerText = button.dataset.label || 'Simpan';
  }
}

async function submitAdminForm(event) {
  event.preventDefault();
  if (!adminFormContext || adminSubmitting) return;

  const { type, id } = adminFormContext;
  let endpoint = '';
  let payload = null;
  let successMessage = 'Data berhasil disimpan.';
  let collection = '';

  if (type === 'mother') {
    const name = readAdminField('name');
    const email = readAdminField('email');
    const phone = readAdminField('phone');
    const birthDate = readAdminField('birth_date');
    const deliveryDate = readAdminField('delivery_date');
    const phaseDay = readAdminField('phase_day');
    const bio = readAdminField('bio');

    if (!name || !email) {
      showToast('Nama dan email ibu wajib diisi.');
      return;
    }

    endpoint = `/api/admin/mothers/${id}`;
    payload = {
      name,
      email,
      phone: phone || null,
      birth_date: birthDate || null,
      delivery_date: deliveryDate || null,
      phase_day: phaseDay === '' ? null : Number(phaseDay),
      bio: bio || null
    };
    successMessage = 'Data ibu berhasil diperbarui.';
    collection = 'mothers';
  } else if (type === 'session') {
    const title = readAdminField('title');
    const desc = readAdminField('desc');
    const duration = Number(readAdminField('duration')) || 3;

    if (!title) {
      showToast('Judul sesi relaksasi wajib diisi.');
      return;
    }

    endpoint = id !== null ? `/api/admin/sessions/${id}` : '/api/admin/sessions';
    payload = {
      title,
      desc: desc || 'Sesi relaksasi terpandu untuk menenangkan pikiran.',
      duration
    };
    successMessage = id !== null ? 'Sesi relaksasi berhasil diperbarui.' : 'Sesi relaksasi berhasil ditambahkan.';
    collection = 'sessions';
  } else if (type === 'reminder') {
    const title = readAdminField('title');
    const time = readAdminField('time');
    const active = readAdminCheckbox('active');

    if (!title || !time) {
      showToast('Nama dan jadwal pengingat wajib diisi.');
      return;
    }

    endpoint = id !== null ? `/api/admin/reminders/${id}` : '/api/admin/reminders';
    payload = { title, time, active };
    successMessage = id !== null ? 'Pengingat berhasil diperbarui.' : 'Pengingat berhasil ditambahkan.';
    collection = 'reminders';
  } else if (type === 'professional') {
    const name = readAdminField('name');
    const spec = readAdminField('spec');
    const license = readAdminField('license');
    const fee = readAdminField('fee');
    const verified = readAdminCheckbox('verified');

    if (!name || !spec) {
      showToast('Nama dan spesialisasi mitra wajib diisi.');
      return;
    }

    endpoint = id !== null ? `/api/admin/professionals/${id}` : '/api/admin/professionals';
    payload = {
      name,
      spec,
      license: license || 'Belum terdaftar',
      fee: fee || 'Menyesuaikan',
      verified
    };
    successMessage = id !== null ? 'Data mitra profesional berhasil diperbarui.' : 'Mitra profesional berhasil ditambahkan.';
    collection = 'professionals';
  } else {
    return;
  }

  setAdminSubmitting(true);

  try {
    const result = await apiFetch(endpoint, { method: id !== null ? 'PUT' : 'POST', body: payload });
    const saved = type === 'mother' ? result?.user : result;

    if (id !== null) {
      const index = adminData[collection].findIndex(item => item.id === id);
      if (index !== -1 && saved) adminData[collection][index] = saved;
    } else {
      adminData[collection].push(saved);
    }

    adminSubmitting = false;
    setAdminSubmitting(false);
    closeAdminModal();
    renderAdminAll();
    refreshAdminOverview();
    showToast(type === 'mother' ? (result?.message || successMessage) : successMessage);
  } catch (err) {
    setAdminSubmitting(false);
    showToast(err.message || 'Gagal menyimpan data.');
  }
}

function deleteAdminRecord(type, id) {
  const config = {
    session: { collection: 'sessions', endpoint: 'sessions', label: 'sesi relaksasi', nameKey: 'title' },
    reminder: { collection: 'reminders', endpoint: 'reminders', label: 'pengingat', nameKey: 'title' },
    professional: { collection: 'professionals', endpoint: 'professionals', label: 'mitra profesional', nameKey: 'name' }
  }[type];

  if (!config) return;

  const item = adminData[config.collection].find(entry => entry.id === id);
  if (!item) return;

  const name = item[config.nameKey] || 'data ini';
  const label = config.label;

  showConfirm({
    title: `Hapus ${label}?`,
    message: `"${name}" akan dihapus dari admin panel. Tindakan ini tidak dapat dibatalkan.`,
    confirmLabel: 'Ya, Hapus',
    danger: true,
    icon: 'fa-trash',
    onConfirm: async () => {
      try {
        await apiFetch(`/api/admin/${config.endpoint}/${id}`, { method: 'DELETE' });
        adminData[config.collection] = adminData[config.collection].filter(entry => entry.id !== id);
        renderAdminAll();
        refreshAdminOverview();
        showToast(`${label.charAt(0).toUpperCase() + label.slice(1)} berhasil dihapus.`);
      } catch (err) {
        showToast(err.message || 'Gagal menghapus data.');
      }
    }
  });
}

// --- Article Preview & Validation ---
function openAdminArticlePreview(id) {
  activeAdminArticleId = id;
  renderAdminArticlePreview();
  document.getElementById('admin-article-preview-modal')?.classList.add('open');
}

function closeAdminArticlePreview() {
  document.getElementById('admin-article-preview-modal')?.classList.remove('open');
  activeAdminArticleId = null;
}

function handleAdminArticlePreviewBackdrop(event) {
  if (event.target.id === 'admin-article-preview-modal') closeAdminArticlePreview();
}

function renderAdminArticlePreview() {
  if (activeAdminArticleId === null) return;

  const article = adminData.articles.find(item => item.id === activeAdminArticleId);
  if (!article) {
    closeAdminArticlePreview();
    return;
  }

  const validated = article.status === 'Tervalidasi';
  document.getElementById('admin-article-preview-category').innerText = article.catLabel || article.category || 'Edukasi';
  document.getElementById('admin-article-preview-title').innerText = article.title || '';
  document.getElementById('admin-article-preview-meta').innerText =
    `Oleh: ${article.author || '-'} - ${article.readTime || '3 mnt baca'} - ${formatAdminDate(article.createdAt)}`;
  document.getElementById('admin-article-preview-snippet').innerText = article.snippet || '';
  document.getElementById('admin-article-preview-content').innerHTML =
    article.content || `<p>${escapeAdminHtml(article.snippet || '')}</p>`;

  const button = document.getElementById('admin-article-preview-validate');
  if (button) {
    button.className = validated ? 'btn btn-outline' : 'btn btn-primary';
    button.innerHTML = `<i class="fa-solid ${validated ? 'fa-rotate-left' : 'fa-check'}" aria-hidden="true"></i> ${validated ? 'Batalkan Validasi' : 'Validasi Artikel'}`;
  }
}

function toggleArticleValidationFromPreview() {
  if (activeAdminArticleId === null) return;
  toggleArticleValidation(activeAdminArticleId);
}

async function toggleArticleValidation(id) {
  try {
    const data = await apiFetch(`/api/admin/articles/${id}/validate`, { method: 'PATCH' });
    const index = adminData.articles.findIndex(item => item.id === id);
    if (index !== -1 && data?.article) {
      adminData.articles[index] = data.article;
    }
    renderAdminAll();
    refreshAdminOverview();
    if (activeAdminArticleId === id) renderAdminArticlePreview();
    showToast(data?.message || 'Validasi artikel diperbarui.');
  } catch (err) {
    showToast(err.message || 'Gagal memperbarui validasi artikel.');
  }
}

async function toggleReminder(id, checked) {
  const reminder = adminData.reminders.find(item => item.id === id);
  if (!reminder) return;

  try {
    const saved = await apiFetch(`/api/admin/reminders/${id}`, {
      method: 'PUT',
      body: { title: reminder.title, time: reminder.time, active: Boolean(checked) }
    });

    const index = adminData.reminders.findIndex(item => item.id === id);
    if (index !== -1 && saved) adminData.reminders[index] = saved;
    renderAdminReminders();
    showToast(saved?.active ? 'Pengingat diaktifkan.' : 'Pengingat dinonaktifkan.');
  } catch (err) {
    renderAdminReminders();
    showToast(err.message || 'Gagal memperbarui pengingat.');
  }
}

async function togglePaymentVerification(id) {
  try {
    const data = await apiFetch(`/api/admin/payments/${id}/verify`, { method: 'PATCH' });
    const index = adminData.payments.findIndex(item => item.id === id);
    if (index !== -1 && data?.payment) {
      adminData.payments[index] = data.payment;
    }
    renderAdminPayments();
    showToast(data?.message || 'Status verifikasi pembayaran diperbarui.');
  } catch (err) {
    showToast(err.message || 'Gagal memperbarui verifikasi pembayaran.');
  }
}

async function toggleProfessionalVerification(id) {
  try {
    const data = await apiFetch(`/api/admin/professionals/${id}/verify`, { method: 'PATCH' });
    const index = adminData.professionals.findIndex(item => item.id === id);
    if (index !== -1 && data?.professional) {
      adminData.professionals[index] = data.professional;
    }
    renderAdminProfessionals();
    showToast(data?.message || 'Verifikasi mitra diperbarui.');
  } catch (err) {
    showToast(err.message || 'Gagal memperbarui verifikasi mitra.');
  }
}

// --- Init ---
async function initAdmin() {
  const user = getAuthUser();
  if (!user || user.role !== 'admin') {
    window.location.replace('/login');
    return;
  }

  const initialTab = new URLSearchParams(window.location.search).get('tab');
  if (['dashboard', 'edukasi', 'ibu', 'pembayaran', 'relaksasi', 'direktori'].includes(initialTab)) {
    switchAdminTab(initialTab);
  }

  renderAdminAll();

  try {
    await loadAdminData();
    renderAdminAll();
  } catch (err) {
    console.error('Gagal memuat data admin:', err);
    showToast(err.message || 'Gagal memuat data admin.');
  }

  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (document.getElementById('admin-article-preview-modal')?.classList.contains('open')) {
      closeAdminArticlePreview();
      return;
    }
    closeAdminModal();
  });
}

initAdmin();
