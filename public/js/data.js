// ============================================================
// POSTPARTUM CARE — SHARED DATA & STATE
// ============================================================

const MOOD_OPTIONS = {
  senang: { label: 'Senang / Tenang', detail: 'Pikiran jernih, merasa damai' },
  netral: { label: 'Cukup Netral', detail: 'Biasa saja, menjalani rutinitas' },
  lelah: { label: 'Lelah / Kewalahan', detail: 'Kurang tidur, energi terkuras' },
  cemas: { label: 'Cemas / Khawatir', detail: 'Banyak pikiran, overthinking' },
  sedih: { label: 'Sedih / Rapuh', detail: 'Mudah menangis, butuh pelukan' }
};

const MOOD_ORDER = ['senang', 'netral', 'lelah', 'cemas', 'sedih'];

const MOOD_SCORES = { senang: 5, netral: 4, lelah: 3, cemas: 2, sedih: 1 };

const state = {
  selectedMood: MOOD_OPTIONS.lelah.label,
  selectedMoodKey: 'lelah',
  moodHistory: [],
  journals: [],
  articles: [],
  sessions: [],
  professionals: []
};
