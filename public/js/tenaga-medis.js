// ============================================================
// POSTPARTUM CARE — TENAGA MEDIS PANEL (API-backed)
// Dashboard, permintaan konsultasi, jadwal, dan profil.
// ============================================================

const PRO_DAY_NAMES = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
const PRO_DEFAULT_SLOTS = ['09:00', '10:00', '11:00', '14:00', '16:30', '19:30'];
const PRO_MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

let proProfile = null;
let proAvailability = [];
let proConsultations = [];
let proArticles = [];
let proDraftAvatar = '';
let activeProRequestId = null;
let editingProArticleId = null;
let proAvailabilitySaving = false;
let proArticleSubmitting = false;

// --- Helpers ---
function formatProDate(value) {
  if (!value) return '-';
  const date = new Date(`${value}T00:00:00`);
  if (Number.isNaN(date.getTime())) return value;
  return `${date.getDate()} ${PRO_MONTHS_SHORT[date.getMonth()]} ${date.getFullYear()}`;
}

function formatProRupiah(value) {
  const amount = Number(value);
  if (!amount) return '-';
  return 'Rp ' + amount.toLocaleString('id-ID');
}

function proStatusClass(status) {
  return {
    Menunggu: 'waiting',
    Dikonfirmasi: 'confirmed',
    Selesai: 'completed',
    Dibatalkan: 'cancelled'
  }[status] || 'draft';
}

function proPaymentLabel(status) {
  if (status === 'Dibayar') return 'Lunas';
  if (status === 'Menunggu Verifikasi') return 'Menunggu Verifikasi';
  return 'Belum Bayar';
}

function sortByCreatedDesc(items) {
  return items.slice().sort((a, b) => {
    const aTime = new Date(a.createdAt || 0).getTime();
    const bTime = new Date(b.createdAt || 0).getTime();
    return bTime - aTime;
  });
}

function sortBySchedule(items) {
  return items.slice().sort((a, b) => `${a.date} ${a.time}`.localeCompare(`${b.date} ${b.time}`));
}

function getMyConsultations() {
  return sortByCreatedDesc(proConsultations);
}

function defaultProAvailability() {
  return PRO_DAY_NAMES.map((day, index) => ({
    day,
    active: index < 5,
    slots: index < 5 ? ['09:00', '14:00'] : []
  }));
}

// --- Rendering: Identitas & Statistik ---
function renderProIdentity() {
  if (!proProfile) return;

  const badge = document.getElementById('pro-verified-badge');
  const profileBadge = document.getElementById('pro-profile-verified');
  const spec = document.getElementById('pro-identity-spec');

  if (badge) {
    badge.className = `admin-status ${proProfile.verified ? 'ok' : 'draft'}`;
    badge.innerHTML = `<i class="fa-solid ${proProfile.verified ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i> ${proProfile.verified ? 'Terverifikasi' : 'Menunggu Verifikasi'}`;
  }

  if (profileBadge) {
    profileBadge.className = `admin-status ${proProfile.verified ? 'ok' : 'draft'}`;
    profileBadge.innerHTML = `<i class="fa-solid ${proProfile.verified ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i> ${proProfile.verified ? 'Terverifikasi' : 'Menunggu Verifikasi'}`;
  }

  if (spec) spec.innerText = proProfile.specialization || 'Tenaga Profesional Perinatal';
}

function renderProStats() {
  const container = document.getElementById('pro-stat-grid');
  if (!container || !proProfile) return;

  const mine = getMyConsultations();
  const stats = [
    {
      icon: 'fa-inbox',
      tone: 'rose',
      value: mine.filter(item => item.status === 'Menunggu').length,
      label: 'Permintaan Baru'
    },
    {
      icon: 'fa-calendar-day',
      tone: 'sun',
      value: mine.filter(item => item.status === 'Dikonfirmasi').length,
      label: 'Jadwal Mendatang'
    },
    {
      icon: 'fa-circle-check',
      tone: 'mint',
      value: mine.filter(item => item.status === 'Selesai').length,
      label: 'Konsultasi Selesai'
    },
    {
      icon: 'fa-user-group',
      tone: 'blush',
      value: new Set(mine.map(item => item.ibuName)).size,
      label: 'Ibu Terlayani'
    }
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

// --- Rendering: Konsultasi ---
function renderProRecentRequests() {
  const container = document.getElementById('pro-recent-list');
  if (!container) return;

  const recent = getMyConsultations().slice(0, 3);
  if (!recent.length) {
    container.innerHTML = `<div class="admin-empty">Belum ada permintaan konsultasi.</div>`;
    return;
  }

  container.innerHTML = recent.map(item => `
    <div class="admin-manage-item">
      <div class="admin-manage-main">
        <h4>${escapeHtml(item.ibuName)}</h4>
        <p>${formatProDate(item.date)} • ${escapeHtml(item.time)} • ${escapeHtml(item.media)}</p>
      </div>
      <div class="admin-manage-side">
        <span class="admin-status ${proStatusClass(item.status)}">${escapeHtml(item.status)}</span>
        <button type="button" class="admin-icon-btn" title="Lihat detail" onclick="openProRequestDetail(${item.id})">
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </button>
      </div>
    </div>`).join('');
}

function renderProUpcoming() {
  const container = document.getElementById('pro-upcoming-list');
  if (!container) return;

  const upcoming = sortBySchedule(getMyConsultations().filter(item => item.status === 'Dikonfirmasi'));
  if (!upcoming.length) {
    container.innerHTML = `<div class="admin-empty">Belum ada jadwal yang dikonfirmasi.</div>`;
    return;
  }

  container.innerHTML = upcoming.map(item => `
    <div class="admin-manage-item">
      <div class="admin-manage-main">
        <h4>${escapeHtml(item.ibuName)}</h4>
        <p>${formatProDate(item.date)} • ${escapeHtml(item.time)} • ${escapeHtml(item.media)}</p>
      </div>
      <div class="admin-manage-side">
        <span class="admin-status confirmed">Dikonfirmasi</span>
        <button type="button" class="admin-icon-btn" title="Lihat detail" onclick="openProRequestDetail(${item.id})">
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </button>
      </div>
    </div>`).join('');
}

function renderProRequests() {
  const body = document.getElementById('pro-requests-body');
  if (!body) return;

  const filter = document.getElementById('pro-request-filter')?.value || 'Semua';
  const mine = getMyConsultations();
  const filtered = filter === 'Semua' ? mine : mine.filter(item => item.status === filter);

  if (!filtered.length) {
    body.innerHTML = `<tr><td colspan="5" class="admin-empty">Belum ada permintaan pada status ini.</td></tr>`;
    return;
  }

  body.innerHTML = filtered.map(item => {
    const actions = [
      `<button type="button" class="admin-icon-btn" title="Lihat detail" onclick="openProRequestDetail(${item.id})"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>`
    ];

    if (item.status === 'Menunggu') {
      actions.push(`<button type="button" class="admin-icon-btn is-active" title="Konfirmasi jadwal" onclick="updateProRequestStatus(${item.id}, 'Dikonfirmasi')"><i class="fa-solid fa-check" aria-hidden="true"></i></button>`);
    }

    if (item.status === 'Dikonfirmasi') {
      actions.push(`<button type="button" class="admin-icon-btn is-active" title="Tandai selesai" onclick="updateProRequestStatus(${item.id}, 'Selesai')"><i class="fa-solid fa-check-double" aria-hidden="true"></i></button>`);
    }

    if (item.status !== 'Selesai' && item.status !== 'Dibatalkan') {
      actions.push(`<button type="button" class="admin-icon-btn danger" title="Batalkan permintaan" onclick="cancelProRequest(${item.id})"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>`);
    }

    return `
      <tr>
        <td>
          <span class="admin-cell-title">${escapeHtml(item.ibuName)}</span>
          <span class="admin-cell-sub">${escapeHtml(item.notes)}</span>
        </td>
        <td>
          ${formatProDate(item.date)}
          <span class="admin-cell-sub">${escapeHtml(item.time)}</span>
        </td>
        <td>${escapeHtml(item.media)}</td>
        <td>
          <span class="admin-status ${proStatusClass(item.status)}">${escapeHtml(item.status)}</span>
          <span class="payment-status-chip ${item.paymentStatus === 'Dibayar' ? 'paid' : 'unpaid'}">
            <i class="fa-solid ${item.paymentStatus === 'Dibayar' ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i>
            ${escapeHtml(proPaymentLabel(item.paymentStatus))}
          </span>
        </td>
        <td><div class="admin-actions">${actions.join('')}</div></td>
      </tr>`;
  }).join('');
}

function renderProConfirmedSessions() {
  const container = document.getElementById('pro-confirmed-list');
  if (!container) return;

  const confirmed = sortBySchedule(getMyConsultations().filter(item => item.status === 'Dikonfirmasi'));
  if (!confirmed.length) {
    container.innerHTML = `<div class="admin-empty">Belum ada sesi terkonfirmasi.</div>`;
    return;
  }

  container.innerHTML = confirmed.map(item => `
    <div class="admin-manage-item">
      <div class="admin-manage-main">
        <h4>${escapeHtml(item.ibuName)}</h4>
        <p>${formatProDate(item.date)} • ${escapeHtml(item.time)} • ${escapeHtml(item.media)}</p>
      </div>
      <div class="admin-manage-side">
        <button type="button" class="admin-icon-btn" title="Lihat detail" onclick="openProRequestDetail(${item.id})">
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </button>
      </div>
    </div>`).join('');
}

// --- Konten Edukasi ---
function renderProArticles() {
  const body = document.getElementById('pro-articles-body');
  if (!body) return;

  const query = (document.getElementById('pro-article-search')?.value || '').toLowerCase().trim();
  const filtered = proArticles.filter(article => {
    if (!query) return true;
    return `${article.title} ${article.author} ${article.catLabel} ${article.snippet} ${article.status}`
      .toLowerCase()
      .includes(query);
  });

  if (filtered.length === 0) {
    body.innerHTML = `<tr><td colspan="4" class="admin-empty">Belum ada artikel edukasi. Mulai dengan menulis artikel baru.</td></tr>`;
    return;
  }

  body.innerHTML = filtered.map(article => {
    const validated = article.status === 'Tervalidasi';
    return `
      <tr>
        <td>
          <span class="admin-cell-title">${escapeHtml(article.title)}</span>
          <span class="admin-cell-sub">${escapeHtml(article.snippet)}</span>
        </td>
        <td><span class="admin-tag">${escapeHtml(article.catLabel || article.category)}</span></td>
        <td>
          <span class="admin-status ${validated ? 'ok' : 'draft'}">
            <i class="fa-solid ${validated ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i>
            ${validated ? 'Tervalidasi' : 'Menunggu Verifikasi'}
          </span>
        </td>
        <td>
          <div class="admin-actions">
            <button type="button" class="admin-icon-btn" title="Edit artikel" onclick="openProArticleForm(${article.id})">
              <i class="fa-solid fa-pen" aria-hidden="true"></i>
            </button>
            <button type="button" class="admin-icon-btn danger" title="Hapus artikel" onclick="deleteProArticle(${article.id})">
              <i class="fa-solid fa-trash" aria-hidden="true"></i>
            </button>
          </div>
        </td>
      </tr>`;
  }).join('');
}

function proArticleContentToText(html) {
  const container = document.createElement('div');
  container.innerHTML = html || '';
  container.querySelectorAll('br').forEach(br => br.replaceWith('\n'));
  container.querySelectorAll('p').forEach(p => p.append('\n\n'));
  return (container.textContent || '').replace(/\n{3,}/g, '\n\n').trim();
}

function setProArticleSubmitting(submitting) {
  proArticleSubmitting = submitting;
  const button = document.getElementById('pro-article-submit');
  if (!button) return;

  button.disabled = submitting;
  if (submitting) {
    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Menyimpan...';
  } else {
    button.innerHTML = `<i class="fa-solid fa-${button.dataset.mode === 'edit' ? 'floppy-disk' : 'paper-plane'}" aria-hidden="true"></i> ${button.dataset.label || 'Kirim untuk Verifikasi'}`;
  }
}

function openProArticleForm(id) {
  const article = (id !== undefined && id !== null)
    ? proArticles.find(item => item.id === id)
    : null;

  editingProArticleId = article ? article.id : null;
  document.getElementById('pro-article-modal-title').innerText = article ? 'Edit Artikel' : 'Tulis Artikel';
  document.getElementById('pro-article-title').value = article?.title || '';
  document.getElementById('pro-article-category').value = article?.category || 'Mental';
  document.getElementById('pro-article-author').value = article?.author || proProfile?.name || getAuthUser()?.name || '';
  document.getElementById('pro-article-read-time').value = article?.readTime || '3 mnt baca';
  document.getElementById('pro-article-snippet').value = article?.snippet || '';
  document.getElementById('pro-article-content').value = article ? proArticleContentToText(article.content) : '';

  const button = document.getElementById('pro-article-submit');
  button.disabled = false;
  button.dataset.mode = article ? 'edit' : 'create';
  button.dataset.label = article ? 'Simpan Perubahan' : 'Kirim untuk Verifikasi';
  button.innerHTML = `<i class="fa-solid fa-${article ? 'floppy-disk' : 'paper-plane'}" aria-hidden="true"></i> ${button.dataset.label}`;

  document.getElementById('pro-article-modal').classList.add('open');
  setTimeout(() => document.getElementById('pro-article-title')?.focus(), 40);
}

function closeProArticleModal() {
  if (proArticleSubmitting) return;
  document.getElementById('pro-article-modal')?.classList.remove('open');
  editingProArticleId = null;
}

function handleProArticleModalBackdrop(event) {
  if (event.target.id === 'pro-article-modal') closeProArticleModal();
}

async function saveProArticle(event) {
  event.preventDefault();
  if (proArticleSubmitting) return;

  const title = document.getElementById('pro-article-title').value.trim();
  const category = document.getElementById('pro-article-category').value;
  const author = document.getElementById('pro-article-author').value.trim();
  const readTime = document.getElementById('pro-article-read-time').value.trim();
  const snippet = document.getElementById('pro-article-snippet').value.trim();
  const content = document.getElementById('pro-article-content').value.trim();

  if (!title || !snippet) {
    showToast('Judul dan ringkasan artikel wajib diisi.');
    return;
  }

  const id = editingProArticleId;
  const endpoint = id !== null ? `/api/pro/articles/${id}` : '/api/pro/articles';

  setProArticleSubmitting(true);
  try {
    const data = await apiFetch(endpoint, {
      method: id !== null ? 'PUT' : 'POST',
      body: { title, category, author, read_time: readTime, snippet, content }
    });

    const saved = data?.article;
    if (saved) {
      if (id !== null) {
        const index = proArticles.findIndex(item => item.id === id);
        if (index !== -1) proArticles[index] = saved;
      } else {
        proArticles.unshift(saved);
      }
    }

    proArticleSubmitting = false;
    setProArticleSubmitting(false);
    closeProArticleModal();
    renderProArticles();
    showToast(data?.message || (id !== null ? 'Artikel berhasil diperbarui.' : 'Artikel berhasil dikirim.'));
  } catch (err) {
    setProArticleSubmitting(false);
    showToast(err.message || 'Gagal menyimpan artikel.');
  }
}

function deleteProArticle(id) {
  const article = proArticles.find(item => item.id === id);
  if (!article) return;

  showConfirm({
    title: 'Hapus Artikel?',
    message: `"${article.title}" akan dihapus dari konten edukasi Anda. Tindakan ini tidak dapat dibatalkan.`,
    confirmLabel: 'Ya, Hapus',
    danger: true,
    icon: 'fa-trash',
    onConfirm: async () => {
      try {
        await apiFetch(`/api/pro/articles/${id}`, { method: 'DELETE' });
        proArticles = proArticles.filter(item => item.id !== id);
        renderProArticles();
        showToast('Artikel berhasil dihapus.');
      } catch (err) {
        showToast(err.message || 'Gagal menghapus artikel.');
      }
    }
  });
}

function refreshProConsultationViews() {
  renderProStats();
  renderProRecentRequests();
  renderProUpcoming();
  renderProRequests();
  renderProConfirmedSessions();
}

// --- Aksi Permintaan ---
function openProRequestDetail(id) {
  const item = proConsultations.find(entry => entry.id === id);
  if (!item) return;

  activeProRequestId = id;
  document.getElementById('pro-request-title').innerText = item.ibuName;
  document.getElementById('pro-request-body').innerHTML = `
    <div class="pro-request-detail-grid">
      <div class="pro-detail-item">
        <span>Jadwal</span>
        <strong>${formatProDate(item.date)}</strong>
      </div>
      <div class="pro-detail-item">
        <span>Jam</span>
        <strong>${escapeHtml(item.time)}</strong>
      </div>
      <div class="pro-detail-item">
        <span>Media</span>
        <strong>${escapeHtml(item.media)}</strong>
      </div>
      <div class="pro-detail-item">
        <span>Status</span>
        <strong>${escapeHtml(item.status)}</strong>
      </div>
      <div class="pro-detail-item">
        <span>Pembayaran</span>
        <strong>${escapeHtml(item.paymentMethod || 'Belum tercatat')}${item.paymentAmount ? ` • ${formatProRupiah(item.paymentAmount)}` : ''}</strong>
      </div>
      <div class="pro-detail-item">
        <span>Status Bayar</span>
        <strong>
          <span class="admin-status ${item.paymentStatus === 'Dibayar' ? 'ok' : 'draft'}">
            <i class="fa-solid ${item.paymentStatus === 'Dibayar' ? 'fa-circle-check' : 'fa-hourglass-half'}" aria-hidden="true"></i>
            ${escapeHtml(proPaymentLabel(item.paymentStatus))}
          </span>
        </strong>
      </div>
    </div>
    <div class="pro-detail-notes">
      <strong>Catatan dari ibu</strong>
      <p>${escapeHtml(item.notes)}</p>
    </div>`;

  const actions = document.getElementById('pro-request-actions');
  const buttons = [];

  if (item.status === 'Menunggu') {
    buttons.push(`<button type="button" class="btn btn-primary" onclick="updateProRequestStatus(${id}, 'Dikonfirmasi')"><i class="fa-solid fa-check" aria-hidden="true"></i> Konfirmasi Jadwal</button>`);
  }

  if (item.status === 'Dikonfirmasi') {
    buttons.push(`<button type="button" class="btn btn-primary" onclick="updateProRequestStatus(${id}, 'Selesai')"><i class="fa-solid fa-check-double" aria-hidden="true"></i> Tandai Selesai</button>`);
  }

  if (item.status !== 'Selesai' && item.status !== 'Dibatalkan') {
    buttons.push(`<button type="button" class="btn btn-outline" onclick="cancelProRequest(${id})">Batalkan</button>`);
  }

  buttons.push(`<button type="button" class="btn btn-outline" onclick="closeProRequestDetail()">Tutup</button>`);
  actions.innerHTML = buttons.join('');

  document.getElementById('pro-request-modal').classList.add('open');
}

function closeProRequestDetail() {
  const modal = document.getElementById('pro-request-modal');
  if (modal) modal.classList.remove('open');
  activeProRequestId = null;
}

function handleProRequestModalBackdrop(event) {
  if (event.target.id === 'pro-request-modal') closeProRequestDetail();
}

async function updateProRequestStatus(id, status) {
  try {
    const data = await apiFetch(`/api/pro/consultations/${id}/status`, {
      method: 'PATCH',
      body: { status }
    });

    const index = proConsultations.findIndex(entry => entry.id === id);
    if (index !== -1 && data?.consultation) {
      proConsultations[index] = data.consultation;
    }

    closeProRequestDetail();
    refreshProConsultationViews();
    showToast(data?.message || `Status permintaan menjadi ${status}.`);
  } catch (err) {
    showToast(err.message || 'Gagal memperbarui status permintaan.');
  }
}

function cancelProRequest(id) {
  const item = proConsultations.find(entry => entry.id === id);
  if (!item) return;

  showConfirm({
    title: 'Batalkan Permintaan?',
    message: `Permintaan dari ${item.ibuName} akan ditandai sebagai dibatalkan.`,
    confirmLabel: 'Ya, Batalkan',
    danger: true,
    icon: 'fa-xmark',
    onConfirm: () => updateProRequestStatus(id, 'Dibatalkan')
  });
}

// --- Jadwal & Ketersediaan ---
function renderProAvailability() {
  const container = document.getElementById('pro-availability-grid');
  if (!container) return;

  container.innerHTML = proAvailability.map(day => `
    <div class="pro-day-row ${day.active ? '' : 'is-off'}">
      <div class="pro-day-head">
        <label class="admin-switch" title="${day.active ? 'Nonaktifkan hari' : 'Aktifkan hari'}">
          <input type="checkbox" ${day.active ? 'checked' : ''} onchange="toggleProDay('${day.day}', this.checked)">
          <span class="admin-switch-slider"></span>
        </label>
        <span class="pro-day-name">${escapeHtml(day.day)}</span>
      </div>
      <div class="pro-slots">
        ${PRO_DEFAULT_SLOTS.map(slot => {
          const active = (day.slots || []).includes(slot);
          return `<button type="button" class="pro-slot-chip ${active ? 'active' : ''}" onclick="toggleProSlot('${day.day}', '${slot}')">${slot}</button>`;
        }).join('')}
      </div>
    </div>`).join('');
}

async function persistProAvailability(previous) {
  if (proAvailabilitySaving) return;

  proAvailabilitySaving = true;
  try {
    const data = await apiFetch('/api/pro/availability', {
      method: 'PUT',
      body: { days: proAvailability }
    });
    if (Array.isArray(data?.days)) proAvailability = data.days;
  } catch (err) {
    proAvailability = previous;
    renderProAvailability();
    showToast(err.message || 'Gagal menyimpan ketersediaan.');
  } finally {
    proAvailabilitySaving = false;
  }
}

async function toggleProDay(day, checked) {
  const dayData = proAvailability.find(item => item.day === day);
  if (!dayData) return;

  const previous = proAvailability.map(item => ({ ...item, slots: [...(item.slots || [])] }));
  dayData.active = Boolean(checked);
  renderProAvailability();
  await persistProAvailability(previous);
  showToast(`Hari ${day} ${dayData.active ? 'diaktifkan' : 'dinonaktifkan'}.`);
}

async function toggleProSlot(day, slot) {
  const dayData = proAvailability.find(item => item.day === day);
  if (!dayData) return;

  const previous = proAvailability.map(item => ({ ...item, slots: [...(item.slots || [])] }));
  const slots = dayData.slots || [];
  if (slots.includes(slot)) {
    dayData.slots = slots.filter(item => item !== slot);
  } else {
    dayData.slots = [...slots, slot].sort();
  }

  renderProAvailability();
  await persistProAvailability(previous);
}

// --- Profil ---
function updateProAvatarPreview() {
  const preview = document.getElementById('pro-profile-avatar');
  if (!preview) return;

  const name = document.getElementById('pro-name-input')?.value.trim() || '';
  preview.innerHTML = '';
  preview.classList.toggle('has-photo', Boolean(proDraftAvatar));

  if (proDraftAvatar) {
    const img = document.createElement('img');
    img.src = proDraftAvatar;
    img.alt = 'Preview foto profil tenaga medis';
    preview.appendChild(img);
  } else {
    preview.innerText = name ? name.charAt(0).toUpperCase() : 'T';
  }

  const removeBtn = document.getElementById('pro-photo-remove');
  if (removeBtn) removeBtn.hidden = !proDraftAvatar;
}

function updateProBioCounter() {
  const bio = document.getElementById('pro-bio-input');
  const counter = document.getElementById('pro-bio-counter');
  if (bio && counter) counter.innerText = `${bio.value.length}/200`;
}

function initProProfileForm() {
  if (!proProfile) return;

  proDraftAvatar = proProfile.avatar || '';

  document.getElementById('pro-name-input').value = proProfile.name || '';
  document.getElementById('pro-email-input').value = proProfile.email || '';
  document.getElementById('pro-specialization-input').value = proProfile.specialization || '';
  document.getElementById('pro-license-input').value = proProfile.license || '';
  document.getElementById('pro-fee-input').value = proProfile.fee || '';
  document.getElementById('pro-phone-input').value = proProfile.phone || '';
  document.getElementById('pro-bio-input').value = proProfile.bio || '';
  document.getElementById('pro-profile-photo-input').value = '';

  updateProAvatarPreview();
  updateProBioCounter();
}

function handleProPhotoChange(event) {
  const file = event.target.files && event.target.files[0];
  if (!file) return;

  if (!file.type.startsWith('image/')) {
    showToast('Pilih file gambar (JPG/PNG).');
    event.target.value = '';
    return;
  }

  if (file.size > 5 * 1024 * 1024) {
    showToast('Ukuran foto maksimal 5 MB.');
    event.target.value = '';
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    const img = new Image();
    img.onload = () => {
      const size = 256;
      const canvas = document.createElement('canvas');
      canvas.width = size;
      canvas.height = size;
      const ctx = canvas.getContext('2d');
      const scale = Math.max(size / img.width, size / img.height);
      const width = img.width * scale;
      const height = img.height * scale;

      ctx.drawImage(img, (size - width) / 2, (size - height) / 2, width, height);
      proDraftAvatar = canvas.toDataURL('image/jpeg', 0.85);
      updateProAvatarPreview();
      showToast('Foto profil siap disimpan.');
    };
    img.onerror = () => showToast('Gagal membaca gambar. Coba file lain.');
    img.src = reader.result;
  };
  reader.onerror = () => showToast('Gagal membaca file foto.');
  reader.readAsDataURL(file);
}

function removeProPhoto() {
  if (!proDraftAvatar) return;

  showConfirm({
    title: 'Hapus Foto Profil?',
    message: 'Foto profil akan dihapus saat perubahan disimpan.',
    confirmLabel: 'Ya, Hapus',
    danger: true,
    icon: 'fa-camera',
    onConfirm: () => {
      proDraftAvatar = '';
      const photoInput = document.getElementById('pro-profile-photo-input');
      if (photoInput) photoInput.value = '';

      updateProAvatarPreview();
      showToast('Foto profil akan dihapus saat disimpan.');
    }
  });
}

async function saveProProfile(event) {
  event.preventDefault();

  const name = document.getElementById('pro-name-input').value.trim();
  const specialization = document.getElementById('pro-specialization-input').value.trim();
  const license = document.getElementById('pro-license-input').value.trim();
  const fee = document.getElementById('pro-fee-input').value.trim();
  const phone = document.getElementById('pro-phone-input').value.trim();
  const bio = document.getElementById('pro-bio-input').value.trim();

  if (!name) {
    showToast('Nama lengkap tidak boleh kosong.');
    return;
  }

  if (phone && !/^[0-9+\-\s()]{8,20}$/.test(phone)) {
    showToast('Format nomor telepon tidak valid.');
    return;
  }

  try {
    const data = await apiFetch('/api/pro/profile', {
      method: 'PUT',
      body: {
        name,
        specialization,
        license,
        fee,
        phone,
        bio,
        avatar: proDraftAvatar || ''
      }
    });

    if (data?.profile) proProfile = data.profile;
    if (data?.user) setAuthUser(data.user);

    initProProfileForm();
    renderProIdentity();
    syncAuthUI();
    showToast(data?.message || 'Profil tenaga medis berhasil diperbarui.');
  } catch (err) {
    showToast(err.message || 'Gagal menyimpan profil.');
  }
}

// --- Tab Navigation ---
function switchProTab(tab) {
  document.querySelectorAll('#pro-tabs .admin-tab').forEach(button => {
    const isActive = button.dataset.tab === tab;
    button.classList.toggle('active', isActive);
    button.setAttribute('aria-selected', isActive ? 'true' : 'false');
  });

  document.querySelectorAll('.admin-tab-view').forEach(view => {
    view.classList.toggle('active', view.dataset.panel === tab);
  });

  const url = new URL(window.location.href);
  url.searchParams.set('tab', tab);
  window.history.replaceState({}, '', url);
}

// --- Init ---
async function loadProPanel() {
  try {
    const [profile, availability, consultations, articles] = await Promise.all([
      apiFetch('/api/pro/profile'),
      apiFetch('/api/pro/availability'),
      apiFetch('/api/pro/consultations'),
      apiFetch('/api/pro/articles')
    ]);

    proProfile = profile;
    proAvailability = Array.isArray(availability?.days) ? availability.days : defaultProAvailability();
    proConsultations = Array.isArray(consultations) ? consultations : [];
    proArticles = Array.isArray(articles) ? articles : [];
  } catch (err) {
    console.error('Gagal memuat panel tenaga medis:', err);
    showToast(err.message || 'Gagal memuat data panel tenaga medis.');
  }

  if (!proProfile) return;

  renderProIdentity();
  refreshProConsultationViews();
  renderProAvailability();
  renderProArticles();
  initProProfileForm();
}

function initTenagaMedis() {
  const user = getAuthUser();
  if (!user || user.role !== 'pro') {
    window.location.replace('/login');
    return;
  }

  loadProPanel();

  const initialTab = new URLSearchParams(window.location.search).get('tab');
  if (['dashboard', 'permintaan', 'edukasi', 'jadwal', 'profil'].includes(initialTab)) {
    switchProTab(initialTab);
  }

  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (document.getElementById('pro-article-modal')?.classList.contains('open')) {
      closeProArticleModal();
      return;
    }
    closeProRequestDetail();
  });
}

initTenagaMedis();
