// ============================================================
// POSTPARTUM CARE — PROFILE PAGE
// ============================================================

let profileDraftAvatar = '';

function initProfilePage() {
  const user = getAuthUser();
  if (!user) {
    window.location.href = '/login';
    return;
  }

  const isAdmin = user.role === 'admin';

  profileDraftAvatar = user.avatar || '';

  document.getElementById('profile-name-input').value = user.name || '';
  document.getElementById('profile-email-input').value = user.email || '';
  document.getElementById('profile-phone-input').value = user.phone || '';
  document.getElementById('profile-bio-input').value = user.bio || '';
  document.getElementById('profile-photo-input').value = '';

  const phaseInput = document.getElementById('profile-phase-input');
  if (phaseInput) {
    phaseInput.value = user.phaseDay !== '' && user.phaseDay !== undefined && user.phaseDay !== null
      ? user.phaseDay
      : '';
  }

  const birthInput = document.getElementById('profile-birth-input');
  if (birthInput) {
    birthInput.value = user.birthDate || '';
    birthInput.max = todayStamp();
  }

  applyProfileRole(user, isAdmin);

  updateProfileAvatarPreview();
  updateProfileBioCounter();
}

function applyProfileRole(user, isAdmin) {
  const titleEl = document.getElementById('profile-page-title');
  const subtitleEl = document.getElementById('profile-page-subtitle');
  const nameLabel = document.getElementById('profile-name-label');
  const bioLabel = document.getElementById('profile-bio-label');
  const bioInput = document.getElementById('profile-bio-input');
  const phaseGroup = document.getElementById('profile-phase-group');
  const birthGroup = document.getElementById('profile-birth-group');
  const roleGroup = document.getElementById('profile-role-group');
  const roleInput = document.getElementById('profile-role-input');
  const adminBanner = document.getElementById('profile-admin-banner');
  const cancelLink = document.getElementById('profile-cancel-link');

  if (isAdmin) {
    document.title = 'Profil Administrator — Postpartum Care';
    if (titleEl) titleEl.innerText = 'Profil Administrator';
    if (subtitleEl) subtitleEl.innerText = 'Kelola informasi akun administrator dan foto profil. Perubahan tersimpan aman di akun ini.';
    if (nameLabel) nameLabel.innerText = 'Nama Administrator';
    if (bioLabel) bioLabel.innerText = 'Catatan Singkat';
    if (bioInput) bioInput.placeholder = 'Catatan singkat tentang peran atau tanggung jawab Anda...';
    if (phaseGroup) phaseGroup.hidden = true;
    if (birthGroup) birthGroup.hidden = true;
    if (roleGroup) roleGroup.hidden = false;
    if (roleInput) roleInput.value = user.roleLabel || 'Admin';
    if (adminBanner) adminBanner.hidden = false;
    if (cancelLink) cancelLink.href = '/admin';
    return;
  }

  document.title = 'Profil Saya — Postpartum Care';
  if (titleEl) titleEl.innerText = 'Profil Saya';
  if (subtitleEl) subtitleEl.innerText = 'Kelola nama, fase pemulihan, dan foto profil. Semua data tersimpan aman di akunmu.';
  if (nameLabel) nameLabel.innerText = 'Nama Lengkap';
  if (bioLabel) bioLabel.innerText = 'Bio Singkat';
  if (bioInput) bioInput.placeholder = 'Ceritakan sedikit tentang dirimu...';
  if (phaseGroup) phaseGroup.hidden = false;
  if (birthGroup) birthGroup.hidden = false;
  if (roleGroup) roleGroup.hidden = true;
  if (adminBanner) adminBanner.hidden = true;
  if (cancelLink) cancelLink.href = '/beranda';
}

function updateProfileAvatarPreview() {
  const preview = document.getElementById('profile-edit-avatar');
  if (!preview) return;

  const name = document.getElementById('profile-name-input')?.value.trim() || '';

  preview.innerHTML = '';
  preview.classList.toggle('has-photo', Boolean(profileDraftAvatar));

  if (profileDraftAvatar) {
    const img = document.createElement('img');
    img.src = profileDraftAvatar;
    img.alt = 'Preview foto profil';
    preview.appendChild(img);
  } else {
    preview.innerText = name ? name.charAt(0).toUpperCase() : '?';
  }

  const removeBtn = document.getElementById('profile-photo-remove');
  if (removeBtn) removeBtn.hidden = !profileDraftAvatar;
}

function updateProfileBioCounter() {
  const bio = document.getElementById('profile-bio-input');
  const counter = document.getElementById('profile-bio-counter');
  if (bio && counter) counter.innerText = `${bio.value.length}/160`;
}

function handleProfilePhotoChange(event) {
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
      profileDraftAvatar = canvas.toDataURL('image/jpeg', 0.85);
      updateProfileAvatarPreview();
      showToast('Foto profil siap disimpan.');
    };
    img.onerror = () => showToast('Gagal membaca gambar. Coba file lain.');
    img.src = reader.result;
  };
  reader.onerror = () => showToast('Gagal membaca file foto.');
  reader.readAsDataURL(file);
}

function removeProfilePhoto() {
  if (!profileDraftAvatar) return;

  showConfirm({
    title: 'Hapus Foto Profil?',
    message: 'Foto profil akan dihapus saat perubahan disimpan.',
    confirmLabel: 'Ya, Hapus',
    danger: true,
    icon: 'fa-camera',
    onConfirm: () => {
      profileDraftAvatar = '';
      const photoInput = document.getElementById('profile-photo-input');
      if (photoInput) photoInput.value = '';

      updateProfileAvatarPreview();
      showToast('Foto profil akan dihapus saat disimpan.');
    }
  });
}

async function saveProfileChanges(event) {
  event.preventDefault();

  const user = getAuthUser();
  if (!user) return;

  const isAdmin = user.role === 'admin';
  const name = document.getElementById('profile-name-input').value.trim();
  const phone = document.getElementById('profile-phone-input').value.trim();
  const bio = document.getElementById('profile-bio-input').value.trim();

  if (!name) {
    showToast('Nama lengkap tidak boleh kosong.');
    return;
  }

  if (phone && !/^[0-9+\-\s()]{8,20}$/.test(phone)) {
    showToast('Format nomor telepon tidak valid.');
    return;
  }

  const payload = {
    name,
    avatar: profileDraftAvatar || '',
    bio,
    phone
  };

  if (!isAdmin) {
    const phaseValue = document.getElementById('profile-phase-input').value.trim();
    const birthDate = document.getElementById('profile-birth-input').value || null;

    if (phaseValue !== '') {
      const parsed = Number(phaseValue);
      if (!Number.isFinite(parsed) || parsed < 0 || parsed > 365) {
        showToast('Hari pemulihan harus berada di antara 0-365.');
        return;
      }
      payload.phase_day = parsed;
    } else {
      payload.phase_day = null;
    }

    payload.birth_date = birthDate;
  }

  try {
    const data = await apiFetch('/api/profile', { method: 'PUT', body: payload });
    setAuthUser(data.user);
    applyProfileRole(data.user, isAdmin);
    initProfilePage();
    showToast(data.message || 'Profil berhasil diperbarui.');
  } catch (err) {
    showToast(err.message || 'Gagal menyimpan profil.');
  }
}

initProfilePage();
