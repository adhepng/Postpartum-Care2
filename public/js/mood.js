// ============================================================
// POSTPARTUM CARE — MOOD CHECK-IN
// ============================================================

const MOOD_MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const MOOD_MONTHS_LONG = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

let moodChartDate = todayStamp();
let moodSaving = false;

function selectMood(el) {
  document.querySelectorAll('.mood-option').forEach(opt => {
    opt.classList.remove('selected');
    const badge = opt.querySelector('.sel-mark');
    if (badge) badge.remove();
  });

  el.classList.add('selected');
  const mark = document.createElement('span');
  mark.className = 'sel-mark';
  mark.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i> Dipilih';
  el.appendChild(mark);

  const key = el.getAttribute('data-mood-key') || 'netral';
  state.selectedMoodKey = key;
  state.selectedMood = MOOD_OPTIONS[key]?.label || key;
}

function toggleChip(el) {
  el.classList.toggle('active');
}

async function saveMoodCheckin() {
  if (moodSaving) return;

  const noteInput = document.getElementById('mood-note');
  const note = noteInput?.value.trim() || '';
  const activeChips = Array.from(document.querySelectorAll('#factor-tags .tag-chip.active'))
    .map(c => c.innerText.trim())
    .filter(Boolean);

  moodSaving = true;

  try {
    const created = await apiFetch('/api/moods', {
      method: 'POST',
      body: {
        mood_key: state.selectedMoodKey || 'netral',
        tags: activeChips,
        note
      }
    });

    state.moodHistory.unshift(created);
    moodChartDate = todayStamp();
    const chartDateInput = document.getElementById('mood-chart-date');
    if (chartDateInput) chartDateInput.value = moodChartDate;

    renderMoodHistory();
    if (noteInput) noteInput.value = '';

    showToast('Catatan suasana hati berhasil disimpan!');
  } catch (err) {
    showToast(err.message || 'Gagal menyimpan suasana hati.');
  } finally {
    moodSaving = false;
  }
}

function renderMoodHistory() {
  const listEl = document.getElementById('mood-history-list');
  if (!listEl) return;

  if (!state.moodHistory.length) {
    listEl.innerHTML = '<div class="empty-state">Belum ada catatan mood. Mulai check-in pertamamu hari ini.</div>';
    renderMoodChart();
    return;
  }

  listEl.innerHTML = state.moodHistory.slice(0, 5).map(item => {
    const mood = MOOD_OPTIONS[item.moodKey] || MOOD_OPTIONS.netral;

    return `
    <div class="history-card">
      <div class="hist-dot" style="background-color: ${escapeHtml(item.color)}"></div>
      <div class="hist-content">
        <div class="hist-top">
          <span class="hist-date">${escapeHtml(item.date)}</span>
          <span class="hist-time">${escapeHtml(item.time)}</span>
        </div>
        <div class="hist-mood">
          ${moodFace(item.moodKey, 'mood-face--sm')}
          <span>${mood.label}</span>
        </div>
        <div class="hist-tags">${escapeHtml(item.tags)}</div>
        <div class="hist-note">"${escapeHtml(item.note)}"</div>
      </div>
    </div>`;
  }).join('');

  renderMoodChart();
}

function changeMoodChartDate(value) {
  moodChartDate = /^\d{4}-\d{2}-\d{2}$/.test(value) ? value : todayStamp();
  renderMoodChart();
}

function renderMoodChart() {
  const chart = document.getElementById('mood-chart');
  const summary = document.getElementById('mood-chart-summary');
  const legend = document.getElementById('mood-chart-legend');
  const detail = document.getElementById('mood-chart-detail');
  const dateInput = document.getElementById('mood-chart-date');
  if (!chart) return;

  if (dateInput && dateInput.value !== moodChartDate) dateInput.value = moodChartDate;

  const [year, month, selectedDay] = moodChartDate.split('-').map(Number);
  const daysInMonth = new Date(year, month, 0).getDate();
  const monthName = MOOD_MONTHS_LONG[month - 1] || '';
  const monthShort = MOOD_MONTHS_SHORT[month - 1] || '';

  const entriesByDay = new Map();
  for (const item of state.moodHistory) {
    if (!item.dayStamp) continue;
    const [itemYear, itemMonth, itemDay] = item.dayStamp.split('-').map(Number);
    if (itemYear !== year || itemMonth !== month) continue;
    if (!entriesByDay.has(itemDay)) entriesByDay.set(itemDay, item);
  }

  if (legend) {
    legend.innerHTML = MOOD_ORDER.map(key => `
      <span class="mood-legend-item">
        ${moodFace(key, 'mood-face--xs')}
        <span>${MOOD_OPTIONS[key].label}</span>
      </span>`).join('');
  }

  const columns = [];
  for (let day = 1; day <= daysInMonth; day++) {
    const item = entriesByDay.get(day);
    const isSelected = day === selectedDay;

    if (item) {
      const mood = MOOD_OPTIONS[item.moodKey] || MOOD_OPTIONS.netral;
      const score = MOOD_SCORES[item.moodKey] || 3;
      const height = Math.max(14, Math.round((score / 5) * 100));

      columns.push(`
        <div class="mood-chart-col${isSelected ? ' is-selected' : ''}" title="${day} ${monthShort} • ${mood.label}">
          <div class="mood-chart-track">
            <div class="mood-chart-bar mood-chart-bar--${escapeHtml(item.moodKey)}" style="height: ${height}%">
              ${moodFace(item.moodKey, 'mood-face--xs')}
            </div>
          </div>
          <span class="mood-chart-label">${day}</span>
        </div>`);
    } else {
      columns.push(`
        <div class="mood-chart-col is-empty${isSelected ? ' is-selected' : ''}" title="${day} ${monthShort} • Belum ada catatan">
          <div class="mood-chart-track">
            <div class="mood-chart-empty-bar"></div>
          </div>
          <span class="mood-chart-label">${day}</span>
        </div>`);
    }
  }
  chart.innerHTML = columns.join('');

  const monthEntries = [...entriesByDay.values()];

  if (summary) {
    if (monthEntries.length === 0) {
      summary.innerHTML = `Belum ada catatan di ${monthName} ${year}`;
    } else {
      const average = monthEntries.reduce((total, item) => total + (MOOD_SCORES[item.moodKey] || 3), 0) / monthEntries.length;
      const nearest = MOOD_ORDER
        .slice()
        .sort((a, b) => Math.abs(MOOD_SCORES[a] - average) - Math.abs(MOOD_SCORES[b] - average))[0];
      summary.innerHTML = `Rata-rata: <strong>${MOOD_OPTIONS[nearest].label}</strong> • ${monthEntries.length} hari tercatat`;
    }
  }

  if (detail) {
    const item = entriesByDay.get(selectedDay);

    if (!item) {
      detail.innerHTML = `<p class="mood-chart-detail-empty">Belum ada catatan mood pada ${selectedDay} ${monthName} ${year}.</p>`;
    } else {
      const mood = MOOD_OPTIONS[item.moodKey] || MOOD_OPTIONS.netral;
      detail.innerHTML = `
        <div class="mood-chart-detail-head">
          ${moodFace(item.moodKey, 'mood-face--sm')}
          <div>
            <strong>${selectedDay} ${monthName} ${year}</strong>
            <span>${mood.label}${item.time ? ' • ' + escapeHtml(item.time) : ''}</span>
          </div>
        </div>
        ${item.note ? `<p>"${escapeHtml(item.note)}"</p>` : ''}
        ${item.tags ? `<span class="mood-chart-detail-tags">${escapeHtml(item.tags)}</span>` : ''}`;
    }
  }
}

async function initMood() {
  hydrateMoodFaces();

  moodChartDate = todayStamp();
  const dateInput = document.getElementById('mood-chart-date');
  if (dateInput) {
    dateInput.value = moodChartDate;
    dateInput.max = todayStamp();
  }

  const selected = document.querySelector('.mood-option.selected');
  if (selected) {
    state.selectedMoodKey = selected.getAttribute('data-mood-key') || 'lelah';
    state.selectedMood = MOOD_OPTIONS[state.selectedMoodKey]?.label || 'Lelah / Kewalahan';
  }

  renderMoodChart();

  try {
    const moods = await apiFetch('/api/moods');
    state.moodHistory = Array.isArray(moods) ? moods : [];
  } catch (err) {
    console.error('Gagal memuat riwayat mood:', err);
    state.moodHistory = [];
  }

  renderMoodHistory();
}

initMood();
