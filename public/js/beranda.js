// ============================================================
// POSTPARTUM CARE — BERANDA / DASHBOARD
// ============================================================

function renderDashboardMoodFaces() {
  const container = document.getElementById('dash-mood-faces');
  if (!container) return;

  container.innerHTML = MOOD_ORDER
    .map(key => `<span class="mood-face-wrap">${moodFace(key, 'mood-face--mini')}</span>`)
    .join('');
}

function updateDashboardMoodStatus() {
  const status = document.getElementById('dash-mood-status');
  if (!status) return;

  const today = todayStamp();
  const filledToday = state.moodHistory.some(item => item.dayStamp === today);

  if (filledToday) {
    status.className = 'card-status-badge ok-badge';
    status.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i> Sudah Diisi Hari Ini';
  } else {
    status.className = 'card-status-badge alert-badge';
    status.innerText = 'Belum Diisi Hari Ini';
  }
}

function renderDashboardArticles() {
  const container = document.getElementById('dash-articles');
  if (!container) return;

  if (!state.articles.length) {
    container.innerHTML = '<div class="empty-state grid-empty">Belum ada artikel edukasi yang tervalidasi.</div>';
    return;
  }

  const accents = [
    'linear-gradient(135deg, #FBD9E5, #F283AF)',
    'linear-gradient(135deg, #F3CC97, #FBD9E5)',
    'linear-gradient(135deg, #FBD9E5, #FBF4EB)'
  ];

  container.innerHTML = state.articles.slice(0, 3).map((article, index) => `
    <div class="article-card" onclick="openArticleModal(${article.id})">
      <div class="article-thumb" style="background: ${accents[index % accents.length]};">
        <span class="article-category">${escapeHtml(article.catLabel || article.category)}</span>
      </div>
      <div class="article-body">
        <div class="article-meta"><i class="fa-regular fa-clock" aria-hidden="true"></i> ${escapeHtml(article.readTime)} • ${escapeHtml(article.author)}</div>
        <h3 class="article-title">${escapeHtml(article.title)}</h3>
        <p class="article-snippet">${escapeHtml(article.snippet)}</p>
        <span class="read-more">Baca Panduan Lengkap <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
      </div>
    </div>`).join('');
}

async function initBeranda() {
  renderDashboardMoodFaces();
  updateDashboardMoodStatus();

  try {
    const [moods, articles] = await Promise.all([
      apiFetch('/api/moods'),
      apiFetch('/api/articles?limit=3')
    ]);

    state.moodHistory = Array.isArray(moods) ? moods : [];
    state.articles = Array.isArray(articles) ? articles : [];

    updateDashboardMoodStatus();
    renderDashboardArticles();
  } catch (err) {
    console.error('Gagal memuat beranda:', err);
    renderDashboardArticles();
  }
}

initBeranda();
