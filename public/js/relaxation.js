// ============================================================
// POSTPARTUM CARE — MICRO-RELAXATION PLAYER
// ============================================================

let audioTimer = null;
let currentSeconds = 0;
let totalDuration = 180;
let isPlaying = false;
let selectedSessionId = null;

function togglePlayAudio() {
  if (isPlaying) {
    pauseAudio();
  } else {
    playAudio();
  }
}

function setPlayIcon(playing) {
  const icon = document.getElementById('play-icon');
  if (icon) {
    icon.innerHTML = playing
      ? '<i class="fa-solid fa-pause" aria-hidden="true"></i>'
      : '<i class="fa-solid fa-play" aria-hidden="true"></i>';
  }

  const btn = document.getElementById('btn-play-pause');
  if (btn) btn.title = playing ? 'Jeda' : 'Putar';
}

function formatClock(seconds) {
  const min = Math.floor(seconds / 60);
  const sec = seconds % 60;
  return `${String(min).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;
}

function playAudio() {
  if (!totalDuration || totalDuration <= 0) {
    showToast('Belum ada sesi relaksasi yang tersedia.');
    return;
  }

  isPlaying = true;
  setPlayIcon(true);

  clearInterval(audioTimer);
  audioTimer = setInterval(() => {
    if (currentSeconds < totalDuration) {
      currentSeconds++;
      updateAudioProgress();
      updateBreathingVisual();
    } else {
      stopAudio();
      showToast('Sesi relaksasi selesai. Semoga hatimu lebih tenang.');
    }
  }, 1000);
}

function pauseAudio() {
  isPlaying = false;
  setPlayIcon(false);
  clearInterval(audioTimer);
}

function stopAudio() {
  pauseAudio();
  currentSeconds = 0;
  updateAudioProgress();
  resetBreathingVisual();
}

function rewindAudio(sec) {
  currentSeconds = Math.max(0, currentSeconds - sec);
  updateAudioProgress();
}

function seekAudio(e) {
  const bg = e.currentTarget;
  const rect = bg.getBoundingClientRect();
  const clickX = e.clientX - rect.left;
  const pct = Math.min(1, Math.max(0, clickX / rect.width));
  currentSeconds = Math.floor(pct * totalDuration);
  updateAudioProgress();
}

function updateAudioProgress() {
  const currentEl = document.getElementById('player-current-time');
  if (currentEl) currentEl.innerText = formatClock(currentSeconds);

  const totalEl = document.getElementById('player-total-time');
  if (totalEl) totalEl.innerText = formatClock(totalDuration);

  const pct = totalDuration > 0 ? (currentSeconds / totalDuration) * 100 : 0;
  const progress = document.getElementById('player-progress');
  if (progress) progress.style.width = `${pct}%`;
}

function updateBreathingVisual() {
  const cycle = currentSeconds % 12; // 4s Tarik, 4s Tahan, 4s Hembus
  const circle = document.getElementById('breath-circle');
  const actionText = document.getElementById('breath-text');
  const countText = document.getElementById('breath-count');
  if (!circle || !actionText || !countText) return;

  if (cycle < 4) {
    circle.className = 'breathing-circle-outer inhale';
    actionText.innerText = 'Tarik Napas...';
    countText.innerText = `${4 - cycle} Detik`;
  } else if (cycle < 8) {
    circle.className = 'breathing-circle-outer inhale';
    actionText.innerText = 'Tahan Sejenak...';
    countText.innerText = `${8 - cycle} Detik`;
  } else {
    circle.className = 'breathing-circle-outer exhale';
    actionText.innerText = 'Hembuskan Perlahan...';
    countText.innerText = `${12 - cycle} Detik`;
  }
}

function resetBreathingVisual() {
  const circle = document.getElementById('breath-circle');
  if (circle) circle.className = 'breathing-circle-outer';
  const actionText = document.getElementById('breath-text');
  if (actionText) actionText.innerText = 'Tarik Napas';
  const countText = document.getElementById('breath-count');
  if (countText) countText.innerText = '4 Detik';
}

function renderSessionsGrid() {
  const grid = document.getElementById('relax-sessions-grid');
  if (!grid) return;

  if (!state.sessions.length) {
    grid.innerHTML = '<div class="empty-state grid-empty">Belum ada sesi relaksasi yang tersedia.</div>';
    return;
  }

  grid.innerHTML = state.sessions.map((session, index) => {
    const active = session.id === selectedSessionId;
    const duration = Number(session.duration) || 3;
    return `
      <div class="session-card${active ? ' active-session' : ''}" onclick="selectSession(${session.id})">
        <div class="session-badge">Sesi ${index + 1} • ${duration} Menit</div>
        <h3 class="session-title">${escapeHtml(session.title)}</h3>
        <p class="session-desc">${escapeHtml(session.desc || 'Sesi relaksasi terpandu untuk menenangkan pikiran.')}</p>
        <span class="session-action">${active
          ? '<i class="fa-solid fa-circle-check" aria-hidden="true"></i> Sedang Dipilih'
          : '<i class="fa-solid fa-play" aria-hidden="true"></i> Putar Sesi Ini'}</span>
      </div>`;
  }).join('');
}

function applySelectedSession() {
  const session = state.sessions.find(s => s.id === selectedSessionId);
  if (!session) return;

  totalDuration = (Number(session.duration) || 3) * 60;
  currentSeconds = 0;

  const titleEl = document.getElementById('relax-track-title');
  if (titleEl) titleEl.innerText = session.title;

  const descEl = document.getElementById('relax-track-desc');
  if (descEl) descEl.innerText = session.desc || 'Audio panduan suara lembut dengan instrumen alam pengantar relaksasi';

  updateAudioProgress();
  resetBreathingVisual();
}

function selectSession(id) {
  selectedSessionId = id;
  applySelectedSession();
  renderSessionsGrid();
  playAudio();
  const session = state.sessions.find(s => s.id === id);
  if (session) showToast(`Memulai: ${session.title}`);
}

async function initRelaxation() {
  hydrateMoodFaces();

  try {
    const sessions = await apiFetch('/api/sessions');
    state.sessions = Array.isArray(sessions) ? sessions : [];
  } catch (err) {
    console.error('Gagal memuat sesi relaksasi:', err);
    state.sessions = [];
  }

  if (state.sessions.length) {
    selectedSessionId = state.sessions[0].id;
    applySelectedSession();
  } else {
    updateAudioProgress();
    resetBreathingVisual();
  }

  renderSessionsGrid();
}

initRelaxation();
