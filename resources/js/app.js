import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, formatDayMonth, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const JB = window.JB || {};
const STAGES = () => JB.stages || [];
const getStage = (id) => STAGES().find((s) => s.id === id) || STAGES()[0] || null;

// salary range, e.g. "R$ 9.000 – R$ 12.000"
function formatSalary(from, to, lang) {
  return `${formatCurrency(from, lang)} – ${formatCurrency(to, lang)}`;
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('salary', () => (from, to) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatSalary(from, to, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('dayMonth', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDayMonth(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: jb-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('jb-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('jb-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: jb-auth ───────────────────────────────────────────────
Alpine.store('auth', {
  user: load('jb-auth', { user: null }).user ?? null,

  init() {
    if (JB.user && !this.user) {
      this.user = JB.user;
    }
    Alpine.effect(() => {
      this.user;
      save('jb-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Search store — key: jb-search (public board filters) ────────────────────
const EMPTY_SEARCH = { query: '', location: '', area: '', level: '', regime: '', mode: '', companyId: '' };
const savedSearch = load('jb-search', {});
Alpine.store('search', {
  ...EMPTY_SEARCH,
  ...savedSearch,

  init() {
    Alpine.effect(() => {
      this.query; this.location; this.area; this.level; this.regime; this.mode; this.companyId;
      save('jb-search', {
        query: this.query, location: this.location, area: this.area,
        level: this.level, regime: this.regime, mode: this.mode, companyId: this.companyId,
      });
    });
  },
  setFilter(key, value) {
    this[key] = value;
  },
  setMany(patch) {
    Object.assign(this, patch);
  },
  reset() {
    Object.assign(this, EMPTY_SEARCH);
  },
});

// ─── Apply store — key: jb-apply (in-progress application draft) ─────────────
const EMPTY_DRAFT = { name: '', email: '', phone: '', linkedin: '', message: '' };
const savedApply = load('jb-apply', {});
Alpine.store('apply', {
  jobSlug: savedApply.jobSlug ?? null,
  draft: savedApply.draft ?? { ...EMPTY_DRAFT },

  init() {
    Alpine.effect(() => {
      this.jobSlug;
      JSON.stringify(this.draft);
      save('jb-apply', { jobSlug: this.jobSlug, draft: this.draft });
    });
  },
  setDraft(slug, patch) {
    const base = this.jobSlug === slug ? this.draft : { ...EMPTY_DRAFT };
    this.jobSlug = slug;
    this.draft = { ...base, ...patch };
  },
  clearDraft() {
    this.jobSlug = null;
    this.draft = { ...EMPTY_DRAFT };
  },
});

// ─── Jobs store — key: jb-jobs (jobs / companies / candidates / applications) ─
let seq = 9000;
const nextId = () => ++seq;
const _JB_OFF = ['1497366216548-37526070297c','1497366811353-6870744d04b2','1542744173-8e7e53415bb0','1568992687947-868a62a9f521','1521737711867-e3b97375f902','1504384308090-c894fdcc538d','1560264280-88b68371db39','1486312338219-ce68d2c6f44d','1521791136064-7986c2920216','1560472354-b33ff0c44a43','1516321318423-f06f85e504b3','1600880292203-757bb62b4baf'];
const _JB_PEO = ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2'];
function _jbHash(s) { s = String(s); var h = 0; for (var i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
const candAv = (id) => `https://images.unsplash.com/photo-${_JB_PEO[_jbHash('jbcand-' + id) % _JB_PEO.length]}?w=120&h=120&fit=crop&q=70&auto=format`;
const colLogo = (id) => `https://images.unsplash.com/photo-${_JB_OFF[_jbHash('jbco-' + id) % _JB_OFF.length]}?w=120&h=120&fit=crop&q=70&auto=format`;
const today = () => new Date().toISOString().slice(0, 10);
const slugify = (s) =>
  s
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');

const savedJobs = load('jb-jobs', {});
Alpine.store('jobs', {
  jobs: savedJobs.jobs ?? (JB.jobs || []),
  companies: savedJobs.companies ?? (JB.companies || []),
  candidates: savedJobs.candidates ?? (JB.candidates || []),
  applications: savedJobs.applications ?? (JB.applications || []),
  jobFilter: savedJobs.jobFilter ?? '',

  init() {
    Alpine.effect(() => {
      this.jobs.length;
      this.companies.length;
      this.candidates.length;
      this.applications.length;
      this.jobFilter;
      // touch statuses/stages so persistence catches lifecycle/move edits
      this.jobs.map((j) => j.status).join(',');
      this.candidates.map((c) => c.stage).join(',');
      save('jb-jobs', {
        jobs: this.jobs,
        companies: this.companies,
        candidates: this.candidates,
        applications: this.applications,
        jobFilter: this.jobFilter,
      });
    });
  },

  // --- Jobs lifecycle ---
  createJob(j) {
    const id = nextId();
    const job = { ...j, id, slug: `${slugify(j.title)}-${id}`, postedAt: today() };
    this.jobs.unshift(job);
    return job;
  },
  updateJob(id, patch) {
    const j = this.jobs.find((x) => x.id === id);
    if (j) Object.assign(j, patch);
  },
  publishJob(id) {
    this.updateJob(id, { status: 'aberta' });
  },
  pauseJob(id) {
    this.updateJob(id, { status: 'pausada' });
  },
  closeJob(id) {
    this.updateJob(id, { status: 'encerrada' });
  },
  removeJob(id) {
    const i = this.jobs.findIndex((j) => j.id === id);
    if (i !== -1) this.jobs.splice(i, 1);
  },

  // --- Companies ---
  createCompany(c) {
    const id = nextId();
    const company = { ...c, id, logo: colLogo(id) };
    this.companies.unshift(company);
    return company;
  },
  updateCompany(id, patch) {
    const c = this.companies.find((x) => x.id === id);
    if (c) Object.assign(c, patch);
  },
  removeCompany(id) {
    const i = this.companies.findIndex((c) => c.id === id);
    if (i !== -1) this.companies.splice(i, 1);
  },

  // --- Candidates / ATS ---
  addCandidate(c) {
    const id = nextId();
    const candidate = { ...c, id, avatar: candAv(id), appliedAt: today() };
    this.candidates.unshift(candidate);
    return candidate;
  },
  updateCandidate(id, patch) {
    const c = this.candidates.find((x) => x.id === id);
    if (c) Object.assign(c, patch);
  },
  removeCandidate(id) {
    const i = this.candidates.findIndex((c) => c.id === id);
    if (i !== -1) this.candidates.splice(i, 1);
  },
  moveStage(id, stage) {
    const c = this.candidates.find((x) => x.id === id);
    if (c) c.stage = stage;
    const app = this.applications.find((a) => a.candidateId === id);
    if (app) app.stage = stage;
  },

  applyToJob(jobId, data) {
    const candidate = this.addCandidate({
      name: data.name,
      headline: data.name,
      email: data.email,
      phone: data.phone ?? '',
      location: '—',
      jobId,
      stage: 'inscrito',
      score: 0,
      skills: data.skills ?? [],
      resume: data.resume || '—',
      source: 'Site de carreiras',
    });
    const application = {
      id: nextId(),
      candidateId: candidate.id,
      jobId,
      stage: 'inscrito',
      appliedAt: candidate.appliedAt,
    };
    this.applications.unshift(application);
    return candidate;
  },

  setJobFilter(jobId) {
    this.jobFilter = jobId;
  },

  // --- lookups ---
  jobTitle(id) {
    return this.jobs.find((j) => j.id === id)?.title ?? '—';
  },
  jobById(id) {
    return this.jobs.find((j) => j.id === id) ?? null;
  },
  companyName(id) {
    return this.companies.find((c) => c.id === id)?.name ?? '—';
  },
  companyById(id) {
    return this.companies.find((c) => c.id === id) ?? null;
  },
  candidateCount(jobId) {
    return this.candidates.filter((c) => c.jobId === jobId).length;
  },
});

// ─── Shared helpers exposed to Alpine x-data components (port of query.ts) ───
const ACTIVE_STAGES = ['triagem', 'entrevista', 'teste', 'proposta'];

const jbHelpers = {
  getStage,
  stages: STAGES,
  series: () => JB.series || { categories: [], applications: [], hires: [] },
  avgTimeToHire: () => JB.avgTimeToHire ?? 27,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatSalary: (a, b) => formatSalary(a, b, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),

  paginate(list, page, pageSize) {
    const start = (page - 1) * pageSize;
    return list.slice(start, start + pageSize);
  },

  // ── Jobs: public search + filters ──
  filterJobs(list, f) {
    let out = list;
    if (f.openOnly) out = out.filter((j) => j.status === 'aberta');
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter(
        (j) =>
          j.title.toLowerCase().includes(q) ||
          j.description.toLowerCase().includes(q) ||
          j.location.toLowerCase().includes(q)
      );
    }
    if (f.location) {
      const l = f.location.trim().toLowerCase();
      out = out.filter((j) => j.location.toLowerCase().includes(l));
    }
    if (f.area) out = out.filter((j) => j.area === f.area);
    if (f.level) out = out.filter((j) => j.level === f.level);
    if (f.regime) out = out.filter((j) => j.regime === f.regime);
    if (f.mode) out = out.filter((j) => j.mode === f.mode);
    if (f.status) out = out.filter((j) => j.status === f.status);
    if (f.companyId) out = out.filter((j) => j.companyId === Number(f.companyId));
    return out;
  },
  jobsByCompany(jobs, companyId) {
    return jobs.filter((j) => j.companyId === companyId);
  },
  openJobsCount(jobs, companyId) {
    return jobs.filter((j) => j.status === 'aberta' && (companyId == null || j.companyId === companyId)).length;
  },
  jobAreas(jobs) {
    const map = new Map();
    for (const j of jobs) map.set(j.area, (map.get(j.area) ?? 0) + 1);
    return [...map.entries()].map(([area, count]) => ({ area, count })).sort((a, b) => b.count - a.count);
  },
  recentJobs(jobs, limit = 5) {
    return [...jobs].sort((a, b) => b.postedAt.localeCompare(a.postedAt)).slice(0, limit);
  },

  // ── Candidates / ATS ──
  candidatesByStage(list, jobId) {
    const out = {};
    for (const s of STAGES()) out[s.id] = [];
    for (const c of list) {
      if (jobId && c.jobId !== Number(jobId)) continue;
      (out[c.stage] ??= []).push(c);
    }
    return out;
  },
  filterCandidates(list, f) {
    let out = list;
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter(
        (c) =>
          c.name.toLowerCase().includes(q) ||
          c.headline.toLowerCase().includes(q) ||
          c.email.toLowerCase().includes(q)
      );
    }
    if (f.jobId) out = out.filter((c) => c.jobId === Number(f.jobId));
    if (f.stage) out = out.filter((c) => c.stage === f.stage);
    if (f.skill) out = out.filter((c) => c.skills.some((s) => s.toLowerCase() === String(f.skill).toLowerCase()));
    return out;
  },
  allSkills(candidates) {
    const set = new Set();
    for (const c of candidates) for (const s of c.skills) set.add(s);
    return [...set].sort((a, b) => a.localeCompare(b));
  },

  // ── Dashboard metrics ──
  computeMetrics(jobs, candidates) {
    return {
      openJobs: jobs.filter((j) => j.status === 'aberta').length,
      candidates: candidates.length,
      hires: candidates.filter((c) => c.stage === 'contratado').length,
      avgTimeToHire: jbHelpers.avgTimeToHire(),
    };
  },
  funnel(candidates) {
    return STAGES()
      .filter((s) => s.id !== 'reprovado')
      .map((s) => ({ stage: s.id, nameKey: s.nameKey, count: candidates.filter((c) => c.stage === s.id).length }));
  },
  applicationsSeries() {
    const s = jbHelpers.series();
    return { categories: s.categories, applications: s.applications, hires: s.hires };
  },
  candidatesByArea(jobs, candidates) {
    const map = new Map();
    for (const c of candidates) {
      const job = jobs.find((j) => j.id === c.jobId);
      if (!job) continue;
      map.set(job.area, (map.get(job.area) ?? 0) + 1);
    }
    return [...map.entries()].map(([area, count]) => ({ area, count })).sort((a, b) => b.count - a.count);
  },
  candidatesToAdvance(candidates, limit = 5) {
    return candidates
      .filter((c) => ACTIVE_STAGES.includes(c.stage))
      .sort((a, b) => b.score - a.score)
      .slice(0, limit);
  },
};

window.jbHelpers = jbHelpers;

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
