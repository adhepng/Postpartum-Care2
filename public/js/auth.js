// ============================================================
// POSTPARTUM CARE — LOGIN & REGISTER
// ============================================================

let selectedLoginRole = 'ibu';
let selectedRegRole = 'ibu';

const LOGIN_ROLE_HINTS = {
  ibu: 'Masuk sebagai ibu untuk melanjutkan pemulihanmu.',
  pro: 'Masuk ke panel tenaga medis untuk mengelola jadwal dan permintaan konsultasi.',
  admin: 'Masuk sebagai administrator untuk mengelola konten dan direktori.'
};

const REGISTER_ROLE_HINTS = {
  ibu: 'Daftar sebagai ibu untuk mulai memantau pemulihanmu.',
  pro: 'Daftar sebagai tenaga medis untuk mendampingi ibu pascasalin.'
};

function showFormError(elementId, message) {
  const box = document.getElementById(elementId);
  if (!box) return;
  box.innerText = message || '';
  box.hidden = !message;
}

function selectLoginRole(role) {
  if (!LOGIN_ROLE_HINTS[role]) return;
  selectedLoginRole = role;

  document.querySelectorAll('#login-role-tabs .role-tab').forEach(tab => {
    const active = tab.dataset.role === role;
    tab.classList.toggle('active', active);
    tab.setAttribute('aria-selected', String(active));
  });

  const hint = document.getElementById('login-role-hint-text');
  if (hint) hint.innerText = LOGIN_ROLE_HINTS[role];
  showFormError('login-error', '');
}

async function handleLoginSubmit(event) {
  event.preventDefault();

  const email = document.getElementById('login-email').value.trim();
  const password = document.getElementById('login-password').value;
  const remember = Boolean(document.getElementById('remember-me')?.checked);
  const submit = document.getElementById('login-submit');

  showFormError('login-error', '');

  if (!email || !password) {
    showFormError('login-error', 'Harap isi email dan kata sandi terlebih dahulu.');
    return;
  }

  const prevHtml = submit ? submit.innerHTML : '';
  if (submit) {
    submit.disabled = true;
    submit.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Memproses...';
  }

  try {
    const data = await apiFetch('/api/login', {
      method: 'POST',
      body: { email, password, remember, role: selectedLoginRole }
    });
    window.location.href = data.redirect || '/beranda';
  } catch (err) {
    showFormError('login-error', err.message || 'Email atau kata sandi salah.');
    if (submit) {
      submit.disabled = false;
      submit.innerHTML = prevHtml;
    }
  }
}

function initLogin() {
  document.querySelectorAll('#login-role-tabs .role-tab').forEach(tab => {
    tab.addEventListener('click', () => selectLoginRole(tab.dataset.role));
  });

  document.getElementById('login-form')?.addEventListener('submit', handleLoginSubmit);

  const form = document.getElementById('login-form');
  if (form) {
    form.querySelectorAll('.toggle-password').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
      });
    });
  }
}

// --- Register ---
function selectRegRole(role) {
  if (!REGISTER_ROLE_HINTS[role]) return;
  selectedRegRole = role;

  document.querySelectorAll('#reg-role-tabs .role-tab').forEach(tab => {
    const active = tab.dataset.role === role;
    tab.classList.toggle('active', active);
    tab.setAttribute('aria-selected', String(active));
  });

  const deliveryGroup = document.getElementById('reg-delivery-group');
  const deliveryInput = document.getElementById('reg-delivery');
  const specGroup = document.getElementById('reg-spec-group');
  const specInput = document.getElementById('reg-spec');

  if (deliveryGroup) deliveryGroup.hidden = role !== 'ibu';
  if (deliveryInput) {
    deliveryInput.required = role === 'ibu';
    deliveryInput.disabled = role !== 'ibu';
  }

  if (specGroup) specGroup.hidden = role !== 'pro';
  if (specInput) {
    specInput.required = role === 'pro';
    specInput.disabled = role !== 'pro';
  }

  const hint = document.getElementById('reg-role-hint-text');
  if (hint) hint.innerText = REGISTER_ROLE_HINTS[role];
  showFormError('register-error', '');
}

async function handleRegisterSubmit(event) {
  event.preventDefault();

  const name = document.getElementById('reg-name').value.trim();
  const email = document.getElementById('reg-email').value.trim();
  const password = document.getElementById('reg-password').value;
  const passwordConfirm = document.getElementById('reg-confirm').value;
  const agree = Boolean(document.getElementById('reg-agree')?.checked);
  const submit = document.getElementById('register-submit');

  showFormError('register-error', '');

  if (!name || !email) {
    showFormError('register-error', 'Harap lengkapi nama lengkap dan alamat email.');
    return;
  }

  const isPro = selectedRegRole === 'pro';
  const deliveryDate = isPro ? '' : (document.getElementById('reg-delivery')?.value || '');
  const specialization = isPro ? (document.getElementById('reg-spec')?.value.trim() || '') : '';

  if (!isPro && !deliveryDate) {
    showFormError('register-error', 'Harap isi tanggal persalinan.');
    return;
  }

  if (isPro && !specialization) {
    showFormError('register-error', 'Harap isi spesialisasi atau profesi Anda.');
    return;
  }

  if (password.length < 8) {
    showFormError('register-error', 'Kata sandi minimal 8 karakter.');
    return;
  }

  if (password !== passwordConfirm) {
    showFormError('register-error', 'Konfirmasi kata sandi tidak cocok.');
    return;
  }

  if (!agree) {
    showFormError('register-error', 'Anda harus menyetujui pernyataan pendampingan untuk mendaftar.');
    return;
  }

  const prevHtml = submit ? submit.innerHTML : '';
  if (submit) {
    submit.disabled = true;
    submit.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Memproses...';
  }

  try {
    const payload = {
      name,
      email,
      password,
      password_confirmation: passwordConfirm,
      role: selectedRegRole
    };
    if (isPro) payload.specialization = specialization;
    else payload.delivery_date = deliveryDate;

    const data = await apiFetch('/api/register', { method: 'POST', body: payload });
    window.location.href = data.redirect || '/beranda';
  } catch (err) {
    showFormError('register-error', err.message || 'Pendaftaran gagal. Silakan coba lagi.');
    if (submit) {
      submit.disabled = false;
      submit.innerHTML = prevHtml;
    }
  }
}

function initRegister() {
  document.querySelectorAll('#reg-role-tabs .role-tab').forEach(tab => {
    tab.addEventListener('click', () => selectRegRole(tab.dataset.role));
  });

  const deliveryInput = document.getElementById('reg-delivery');
  if (deliveryInput) {
    deliveryInput.max = todayStamp();
  }

  const form = document.getElementById('register-form');
  form?.addEventListener('submit', handleRegisterSubmit);
  if (form) {
    form.querySelectorAll('.toggle-password').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
      });
    });
  }
}
