// ============================================================
// POSTPARTUM CARE — GUIDED INFORMATION (EDUKASI)
// ============================================================

let activeCategory = 'all';
let articlesLoaded = false;

function renderArticles() {
  const container = document.getElementById('articles-container');
  if (!container) return;

  if (!articlesLoaded) {
    container.innerHTML = '<div class="empty-state grid-empty">Memuat artikel edukasi...</div>';
    return;
  }

  const searchVal = (document.getElementById('article-search-input')?.value || '').toLowerCase();

  const filtered = state.articles.filter(a => {
    const matchCat = (activeCategory === 'all') || (a.category === activeCategory);
    const matchSearch = (a.title || '').toLowerCase().includes(searchVal) ||
      (a.snippet || '').toLowerCase().includes(searchVal);
    return matchCat && matchSearch;
  });

  if (filtered.length === 0) {
    container.innerHTML = `<div class="empty-state grid-empty">${state.articles.length === 0
      ? 'Belum ada artikel edukasi yang tervalidasi.'
      : 'Tidak ditemukan artikel untuk kata kunci tersebut.'}</div>`;
    return;
  }

  const accents = [
    'linear-gradient(135deg, #FBD9E5, #F283AF)',
    'linear-gradient(135deg, #F3CC97, #FBD9E5)',
    'linear-gradient(135deg, #FBD9E5, #FBF4EB)',
    'linear-gradient(135deg, #F7C5D7, #F3CC97)'
  ];

  container.innerHTML = filtered.map((a, index) => `
    <div class="article-card" onclick="openArticleModal(${a.id})">
      <div class="article-thumb" style="background: ${accents[index % accents.length]};">
        <span class="article-category">${escapeHtml(a.catLabel || a.category)}</span>
      </div>
      <div class="article-body">
        <div class="article-meta"><i class="fa-regular fa-clock" aria-hidden="true"></i> ${escapeHtml(a.readTime)} • ${escapeHtml(a.author)}</div>
        <h3 class="article-title">${escapeHtml(a.title)}</h3>
        <p class="article-snippet">${escapeHtml(a.snippet)}</p>
        <span class="read-more">Baca Panduan Lengkap <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
      </div>
    </div>
  `).join('');
}

function filterArticles() {
  renderArticles();
}

function filterCategory(btn, cat) {
  activeCategory = cat;
  document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  renderArticles();
}

async function initEdukasi() {
  renderArticles();
  try {
    const articles = await apiFetch('/api/articles');
    state.articles = Array.isArray(articles) ? articles : [];
  } catch (err) {
    console.error('Gagal memuat artikel:', err);
    state.articles = [];
  }
  articlesLoaded = true;
  renderArticles();
}

initEdukasi();
