// ============================================================
// POSTPARTUM CARE — SHARED APP SHELL & AUTH (API-backed)
// ============================================================

const __APP__ = window.__APP__ || { csrfToken: '', user: null };

let currentUser = __APP__.user || null;
let confirmCallback = null;

// --- API Helper ---
async function apiFetch(path, options = {}) {
  const method = options.method || 'GET';
  const headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});
  const isFormData = typeof FormData !== 'undefined' && options.body instanceof FormData;

  if (options.body !== undefined && options.body !== null && !isFormData) {
    headers['Content-Type'] = headers['Content-Type'] || 'application/json';
  }
  if (__APP__.csrfToken) headers['X-CSRF-TOKEN'] = __APP__.csrfToken;

  const response = await fetch(path, {
    method,
    headers,
    credentials: 'same-origin',
    body: options.body === undefined ? undefined
      : isFormData ? options.body
        : typeof options.body === 'string' ? options.body
          : JSON.stringify(options.body)
  });

  let data = null;
  const raw = await response.text();
  try {
    data = raw ? JSON.parse(raw) : null;
  } catch {
    data = null;
  }

  if (!response.ok) {
    if (response.status === 401) {
      window.location.href = '/login';
    }
    let message = data?.message || '';
    if (data?.errors) {
      const first = Object.values(data.errors)[0];
      if (Array.isArray(first) && first.length) message = first[0];
    }
    const err = new Error(message || 'Terjadi kesalahan. Silakan coba lagi.');
    err.status = response.status;
    err.errors = data?.errors || null;
    throw err;
  }

  return data;
}

function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, ch => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  }[ch]));
}

function todayStamp() {
  const d = new Date();
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}

// --- Auth State (server session) ---
function getAuthUser() {
  return currentUser || __APP__.user || null;
}

function setAuthUser(user) {
  currentUser = user;
  syncAuthUI();
}

// --- Shared UI Sync ---
function updateAvatarElement(element, user) {
  if (!element) return;

  element.innerHTML = '';
  element.classList.toggle('has-photo', Boolean(user && user.avatar));

  if (user && user.avatar) {
    const img = document.createElement('img');
    img.src = user.avatar;
    img.alt = `Foto profil ${user.name || ''}`.trim();
    element.appendChild(img);
  } else {
    element.innerText = user && user.name ? user.name.charAt(0).toUpperCase() : '?';
  }
}

function syncAuthUI() {
  const user = getAuthUser();
  const nameEl = document.getElementById('header-user-name');
  const avatarEl = document.getElementById('header-user-avatar');
  const authBtn = document.getElementById('header-auth-btn');
  const chip = document.getElementById('header-user-chip');
  const roleEl = document.getElementById('header-user-role');
  const phaseEl = document.getElementById('header-user-phase');
  const isIbu = Boolean(user && user.role === 'ibu');
  const hasPhase = user && user.phaseDay !== '' && user.phaseDay !== undefined && user.phaseDay !== null;
  const phaseDay = hasPhase ? Number(user.phaseDay) : null;
  const heroGreeting = document.getElementById('hero-greeting');
  const heroPhase = document.getElementById('hero-phase');
  const moodName = document.getElementById('mood-user-name');
  const journalLock = document.getElementById('journal-lock-user');
  const displayName = user ? user.name : 'Tamu';

  if (nameEl) nameEl.innerText = user ? user.name : 'Tamu';
  if (roleEl) roleEl.innerText = user ? (user.roleLabel || 'Pengguna') : 'Tamu';
  updateAvatarElement(avatarEl, user);

  if (authBtn) {
    authBtn.innerHTML = user
      ? '<i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Keluar'
      : '<i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Masuk';
  }

  if (chip) {
    chip.title = user ? `Masuk sebagai ${user.name} • Klik untuk edit profil` : 'Belum masuk';
    chip.classList.toggle('active', window.location.pathname === '/profile');
  }

  if (moodName) moodName.innerText = displayName;
  if (journalLock) journalLock.innerText = displayName;

  if (heroGreeting) heroGreeting.innerText = `Halo, ${displayName}!`;

  if (heroPhase) {
    heroPhase.hidden = !isIbu;
    if (isIbu) {
      heroPhase.innerText = phaseDay !== null
        ? `Hari ke-${phaseDay} Masa Pascapersalinan (Fase Adaptasi Awal)`
        : 'Lengkapi tanggal persalinan di profil untuk memantau fase pemulihanmu.';
    }
  }

  if (phaseEl) {
    if (isIbu && phaseDay !== null) {
      phaseEl.innerText = `Hari ke-${phaseDay} Pemulihan`;
      phaseEl.hidden = false;
    } else {
      phaseEl.hidden = true;
    }
  }
}

function handleAuthAction() {
  const user = getAuthUser();

  if (!user) {
    window.location.href = '/login';
    return;
  }

  showConfirm({
    title: 'Keluar dari Akun?',
    message: 'Yakin ingin keluar? Data mood dan jurnalmu tetap tersimpan aman di akun ini.',
    confirmLabel: 'Ya, Keluar',
    danger: true,
    icon: 'fa-right-from-bracket',
    onConfirm: async () => {
      try {
        const data = await apiFetch('/api/logout', { method: 'POST' });
        window.location.href = data?.redirect || '/';
      } catch (err) {
        showToast(err.message || 'Gagal keluar. Coba lagi.');
      }
    }
  });
}

// --- Toast ---
function showToast(msg) {
  const toast = document.getElementById('toast');
  if (!toast) return;

  toast.innerText = msg;
  toast.classList.add('show');
  setTimeout(() => {
    toast.classList.remove('show');
  }, 3500);
}

// --- Header & Navigation ---
function navItems() {
  return [
    { page: '/beranda', label: 'Beranda', icon: 'fa-house' },
    { page: '/mood', label: 'Mood Check-In', icon: 'fa-face-smile' },
    { page: '/journal', label: 'Daily Journal', icon: 'fa-book-open' },
    { page: '/relaxation', label: 'Micro-Relaxation', icon: 'fa-headphones' },
    { page: '/edukasi', label: 'Edukasi', icon: 'fa-book-medical' },
    { page: '/bantuan', label: 'Bantuan Profesional', icon: 'fa-user-doctor' }
  ];
}

function brandMarkup(target = '/beranda') {
  return `
    <a class="brand-logo" href="${target}">
      <span class="logo-icon"><i class="fa-solid fa-spa" aria-hidden="true"></i></span>
      <div class="logo-text">
        <span class="logo-title">PostpartumCare</span>
        <span class="logo-sub">Pendamping Ibu Pascapersalinan</span>
      </div>
    </a>`;
}

function renderHeader() {
  const mount = document.getElementById('app-header');
  if (!mount) return;

  const path = window.location.pathname;
  const user = getAuthUser();
  const role = user?.role || '';

  if (role === 'admin') {
    mount.innerHTML = `
      <header class="app-header admin-app-header">
        <div class="header-container">
          ${brandMarkup('/admin')}
          <span class="admin-header-chip"><i class="fa-solid fa-gear" aria-hidden="true"></i> Admin Panel</span>
          <div class="header-actions">
            <a class="user-chip" id="header-user-chip" href="/profile">
              <div class="user-avatar" id="header-user-avatar">A</div>
              <div class="user-meta">
                <span class="user-name" id="header-user-name">Administrator</span>
                <span class="user-role" id="header-user-role">Admin</span>
              </div>
            </a>
            <button class="btn btn-sm btn-outline header-auth-btn" id="header-auth-btn" onclick="handleAuthAction()"></button>
          </div>
        </div>
      </header>`;
    return;
  }

  if (role === 'pro') {
    mount.innerHTML = `
      <header class="app-header pro-app-header">
        <div class="header-container">
          ${brandMarkup('/tenaga-medis')}
          <span class="pro-header-chip"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i> Panel Tenaga Medis</span>
          <div class="header-actions">
            <a class="user-chip" id="header-user-chip" href="/tenaga-medis?tab=profil">
              <div class="user-avatar" id="header-user-avatar">T</div>
              <div class="user-meta">
                <span class="user-name" id="header-user-name">Tenaga Medis</span>
                <span class="user-role" id="header-user-role">Tenaga Medis</span>
              </div>
            </a>
            <button class="btn btn-sm btn-outline header-auth-btn" id="header-auth-btn" onclick="handleAuthAction()"></button>
          </div>
        </div>
      </header>`;
    return;
  }

  const links = navItems().map(item => `
    <a class="nav-item${item.page === path ? ' active' : ''}" href="${item.page}">
      <i class="nav-icon fa-solid ${item.icon}" aria-hidden="true"></i> ${item.label}
    </a>`).join('');

  mount.innerHTML = `
    <header class="app-header">
      <div class="header-container">
        ${brandMarkup('/beranda')}
        <nav class="nav-links">${links}</nav>
        <div class="header-actions">
          <a class="user-chip" id="header-user-chip" href="/profile">
            <div class="user-avatar" id="header-user-avatar">?</div>
            <div class="user-meta">
              <span class="user-name" id="header-user-name">Ibu</span>
            </div>
          </a>
          <button class="btn btn-sm btn-outline header-auth-btn" id="header-auth-btn" onclick="handleAuthAction()"></button>
        </div>
      </div>
    </header>`;
}

function mountSharedUI() {
  if (!document.getElementById('toast')) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.id = 'toast';
    document.body.appendChild(toast);
  }

  if (!document.getElementById('article-modal')) {
    const wrapper = document.createElement('div');
    wrapper.innerHTML = `
      <div class="modal-backdrop" id="article-modal" onclick="closeArticleModal(event)">
        <div class="modal-content">
          <button class="modal-close" onclick="closeArticleModalDirect()" aria-label="Tutup">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
          <div class="modal-category" id="modal-cat">Kategori</div>
          <h2 class="modal-title" id="modal-title">Judul</h2>
          <div class="modal-author" id="modal-author"></div>
          <div class="modal-body" id="modal-body"></div>
          <div class="modal-footer">
            <button class="btn btn-primary" id="modal-footer-btn" onclick="closeArticleModalDirect()">Selesai Membaca</button>
          </div>
        </div>
      </div>`;
    document.body.appendChild(wrapper.firstElementChild);
  }

  if (!document.getElementById('confirm-modal')) {
    const wrapper = document.createElement('div');
    wrapper.innerHTML = `
      <div class="modal-backdrop" id="confirm-modal" onclick="handleConfirmBackdrop(event)">
        <div class="modal-content confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
          <div class="confirm-icon" id="confirm-icon">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
          </div>
          <h2 class="confirm-title" id="confirm-title">Konfirmasi</h2>
          <p class="confirm-message" id="confirm-message">Apakah Anda yakin?</p>
          <div class="confirm-actions">
            <button type="button" class="btn btn-outline" id="confirm-cancel-btn" onclick="closeConfirm()">Batalkan</button>
            <button type="button" class="btn btn-danger" id="confirm-ok-btn" onclick="acceptConfirm()">Ya</button>
          </div>
        </div>
      </div>`;
    document.body.appendChild(wrapper.firstElementChild);
  }
}

// --- Confirmation Dialog ---
function showConfirm(options = {}) {
  const {
    title = 'Konfirmasi',
    message = 'Apakah Anda yakin?',
    confirmLabel = 'Ya',
    cancelLabel = 'Batalkan',
    danger = false,
    icon = 'fa-triangle-exclamation',
    onConfirm = null
  } = options;

  const modal = document.getElementById('confirm-modal');
  if (!modal) return;

  confirmCallback = typeof onConfirm === 'function' ? onConfirm : null;

  document.getElementById('confirm-title').innerText = title;
  document.getElementById('confirm-message').innerText = message;

  const iconEl = document.getElementById('confirm-icon');
  iconEl.className = 'confirm-icon' + (danger ? ' danger' : '');
  iconEl.innerHTML = `<i class="fa-solid ${icon}" aria-hidden="true"></i>`;

  const okBtn = document.getElementById('confirm-ok-btn');
  okBtn.className = danger ? 'btn btn-danger' : 'btn btn-primary';
  okBtn.innerText = confirmLabel;

  const cancelBtn = document.getElementById('confirm-cancel-btn');
  cancelBtn.innerText = cancelLabel;

  modal.classList.add('open');
}

function closeConfirm() {
  const modal = document.getElementById('confirm-modal');
  if (modal) modal.classList.remove('open');
  confirmCallback = null;
}

function acceptConfirm() {
  const callback = confirmCallback;
  closeConfirm();
  if (callback) callback();
}

function handleConfirmBackdrop(event) {
  if (event.target.id === 'confirm-modal') closeConfirm();
}

// --- Shared Article Modal ---
async function openArticleModal(id) {
  let article = (typeof state !== 'undefined' && Array.isArray(state.articles))
    ? state.articles.find(a => String(a.id) === String(id))
    : null;

  if (!article) {
    try {
      article = await apiFetch(`/api/articles/${id}`);
    } catch (err) {
      showToast(err.message || 'Artikel tidak ditemukan.');
      return;
    }
  }

  if (typeof closeJournalAudio === 'function') closeJournalAudio();

  document.getElementById('modal-cat').innerText = article.catLabel || article.category || 'Edukasi';
  document.getElementById('modal-title').innerText = article.title || '';
  document.getElementById('modal-author').innerText = `Oleh: ${article.author || 'Tim Postpartum Care'} • Ditinjau secara medis`;
  document.getElementById('modal-body').innerHTML = article.content || `<p>${escapeHtml(article.snippet || '')}</p>`;

  const footerBtn = document.getElementById('modal-footer-btn');
  if (footerBtn) footerBtn.innerText = 'Selesai Membaca';

  document.getElementById('article-modal').classList.add('open');
}

function closeArticleModal(e) {
  if (e.target.id === 'article-modal') {
    closeArticleModalDirect();
  }
}

function closeArticleModalDirect() {
  if (typeof closeJournalAudio === 'function') closeJournalAudio();
  const modal = document.getElementById('article-modal');
  if (modal) modal.classList.remove('open');
}

// --- Init ---
function initCommon() {
  renderHeader();
  mountSharedUI();
  syncAuthUI();

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    if (document.getElementById('confirm-modal')?.classList.contains('open')) {
      closeConfirm();
      return;
    }

    closeArticleModalDirect();
  });
}

initCommon();
