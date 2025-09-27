// script.js
// Pastikan file ini disimpan sebagai script.js dan di-include lewat <script src="script.js" defer></script>

// ======================================================
// Utility & Cache
// ======================================================
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

const createEl = (tag, attrs = {}, children = []) => {
  const el = document.createElement(tag);
  for (const k in attrs) {
    if (k === 'class') el.className = attrs[k];
    else if (k === 'text') el.textContent = attrs[k];
    else if (k === 'html') el.innerHTML = attrs[k];
    else el.setAttribute(k, attrs[k]);
  }
  children.forEach(c => el.appendChild(c));
  return el;
};

// ======================================================
// DOMContentLoaded - attach behaviors
// ======================================================
document.addEventListener('DOMContentLoaded', () => {
  initSmoothScroll();
  initRecipeButtons();     // tombol "Lihat Resep" pada markup awal
  initDarkModeToggle();    // buat tombol dark mode + persist di localStorage
  initKeyboardModalClose();
  // optional: coba fetch daftar resep dari public API (jika bisa)
  loadExternalRecipes();
});

// ======================================================
// 1) Smooth scrolling for nav links
// ======================================================
function initSmoothScroll() {
  const navLinks = $$('#beranda, #tentang, #resep, #kontak'); // fallback no-op
  // Instead use nav anchor links
  const anchors = $$('nav a[href^="#"]');
  anchors.forEach(a => {
    a.addEventListener('click', (e) => {
      e.preventDefault();
      const targetId = a.getAttribute('href').slice(1);
      const target = document.getElementById(targetId);
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // untuk aksesibilitas: fokus ke target
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
        setTimeout(() => target.removeAttribute('tabindex'), 1000);
      }
    });
  });
}

// ======================================================
// 2) Modal untuk menampilkan detail resep (DOM manipulation)
//    - modal dibuat dinamis (tidak perlu ubah HTML/CSS)
//    - ditrigger dari tombol .btn-primary yang ada
// ======================================================
function initRecipeButtons() {
  // gunakan event delegation pada container #resep
  const resepContainer = $('#resep');
  if (!resepContainer) return;

  resepContainer.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-primary');
    if (!btn) return;
    e.preventDefault();

    // cari judul & deskripsi tetang artikel terdekat
    const article = btn.closest('article');
    const title = article ? (article.querySelector('h3')?.textContent || 'Resep') : 'Resep';
    const desc = article ? (article.querySelector('p')?.textContent || 'Deskripsi tidak tersedia.') : '';

    showRecipeModal({ title, desc, content: generateDummyRecipeContent(title) });
  });
}

// Helper: isi resep dummy (bisa kamu ganti dengan data nyata)
function generateDummyRecipeContent(title) {
  return `
    <h4>Bahan-bahan</h4>
    <ul>
      <li>2 piring nasi (untuk ${escapeHtml(title)})</li>
      <li>2 sdm minyak</li>
      <li>2 siung bawang putih, cincang</li>
      <li>Garam dan merica secukupnya</li>
    </ul>
    <h4>Langkah</h4>
    <ol>
      <li>Panaskan minyak, tumis bawang putih hingga harum.</li>
      <li>Masukkan nasi, aduk rata. Tambahkan garam dan merica.</li>
      <li>Masak selama 3-5 menit. Sajikan hangat.</li>
    </ol>
  `;
}

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str;
  return div.innerHTML;
}

let modalOverlay = null;
function showRecipeModal({ title = 'Resep', desc = '', content = '' } = {}) {
  // jika modal sudah ada, hapus dulu
  removeModal();

  // overlay
  modalOverlay = createEl('div', { class: 'recipe-modal-overlay', role: 'dialog', 'aria-modal': 'true' });

  // modal
  const modal = createEl('div', { class: 'recipe-modal' });
  const header = createEl('div', { class: 'recipe-modal-header' }, [
    createEl('h3', { text: title }),
    createEl('button', { class: 'recipe-modal-close', 'aria-label': 'Tutup' , text: '✕' })
  ]);
  const body = createEl('div', { class: 'recipe-modal-body', html: `<p>${escapeHtml(desc)}</p>${content}` });
  const footer = createEl('div', { class: 'recipe-modal-footer' }, [
    createEl('button', { class: 'btn btn-primary recipe-modal-ok', text: 'Tutup' })
  ]);

  modal.appendChild(header);
  modal.appendChild(body);
  modal.appendChild(footer);
  modalOverlay.appendChild(modal);
  document.body.appendChild(modalOverlay);

  // focus trap minimal
  const closeButtons = $$('.recipe-modal-close, .recipe-modal-ok', modalOverlay);
  closeButtons.forEach(btn => btn.addEventListener('click', removeModal));
  modalOverlay.addEventListener('click', (ev) => {
    if (ev.target === modalOverlay) removeModal();
  });

  // beri focus ke modal untuk aksesibilitas
  modal.setAttribute('tabindex', '-1');
  modal.focus();

  // tambahkan styles modal secara dinamis (agar tidak perlu ubah CSS file mu)
  injectModalStyles();
}

function removeModal() {
  if (modalOverlay && modalOverlay.parentElement) {
    modalOverlay.parentElement.removeChild(modalOverlay);
  }
  modalOverlay = null;
}

function initKeyboardModalClose() {
  document.addEventListener('keydown', (e) => {
    if ((e.key === 'Escape' || e.key === 'Esc') && modalOverlay) {
      removeModal();
    }
  });
}

function injectModalStyles() {
  if (document.getElementById('recipe-modal-styles')) return;
  const css = `
    .recipe-modal-overlay{
      position: fixed;
      inset: 0;
      display:flex;
      align-items:center;
      justify-content:center;
      background: rgba(0,0,0,0.5);
      z-index: 9999;
      padding: 1rem;
    }
    .recipe-modal{
      max-width: 720px;
      width: 100%;
      background: #fff;
      border-radius: 10px;
      padding: 1rem;
      box-shadow: 0 6px 30px rgba(0,0,0,0.2);
      max-height: 90vh;
      overflow:auto;
    }
    .recipe-modal-header{ display:flex; justify-content: space-between; align-items: center; gap:0.5rem; }
    .recipe-modal-header h3{ margin:0; color: #e65100; }
    .recipe-modal-close{ background:transparent; border:0; font-size:1.25rem; cursor:pointer; }
    .recipe-modal-body p{ margin-top:0.5rem; }
    .recipe-modal-footer{ display:flex; justify-content:flex-end; padding-top:1rem; }
    .recipe-modal .btn{ padding: 0.5rem 0.75rem; border-radius:6px; }
  `;
  const style = createEl('style', { id: 'recipe-modal-styles', text: css });
  document.head.appendChild(style);
}

// ======================================================
// 3) Dark Mode Toggle (external, persisted via localStorage)
//    - tombol dibuat dinamically di header (tidak perlu ubah HTML)
// ======================================================
function initDarkModeToggle() {
  // buat tombol di header (jika ada)
  const header = document.querySelector('header');
  if (!header) return;

  const wrapper = createEl('div', { class: 'darkmode-wrapper' });
  const btn = createEl('button', { class: 'darkmode-toggle btn', type: 'button', text: 'Dark Mode' });
  wrapper.appendChild(btn);
  // taruh di ujung kanan header; karena header mungkin simple, append secara visual
  header.appendChild(wrapper);

  // inject minimal styles untuk tombol
  injectDarkModeStyles();

  // restore preference
  const stored = localStorage.getItem('site-darkmode');
  if (stored === 'enabled') enableDarkMode(false);
  else disableDarkMode(false);

  btn.addEventListener('click', () => {
    const enabled = document.documentElement.classList.contains('dark-mode');
    if (enabled) {
      disableDarkMode(true);
    } else {
      enableDarkMode(true);
    }
  });
}

function enableDarkMode(persist = true) {
  document.documentElement.classList.add('dark-mode');
  if (persist) localStorage.setItem('site-darkmode', 'enabled');
}

function disableDarkMode(persist = true) {
  document.documentElement.classList.remove('dark-mode');
  if (persist) localStorage.setItem('site-darkmode', 'disabled');
}

function injectDarkModeStyles() {
  if (document.getElementById('darkmode-styles')) return;
  const css = `
    /* dark mode tweaks */
    .dark-mode body { background:#121212; color:#e0e0e0; }
    .dark-mode header{ background:#222 !important; color:#fff; }
    .dark-mode nav a{ color: #fff !important; }
    .dark-mode section, .dark-mode .card, .dark-mode #resep article {
      background: #1b1b1b;
      box-shadow: 0 2px 8px rgba(0,0,0,0.6);
      border-color: rgba(255,255,255,0.03);
    }
    .dark-mode footer { background:#1f1f1f !important; color:#ddd; }
    .darkmode-wrapper { position: absolute; right: 1rem; top: 1rem; }
    .darkmode-toggle { padding: 0.35rem 0.6rem; border-radius:6px; background:#fff; color:#e65100; border: none; cursor: pointer; font-weight:600;}
    .dark-mode .darkmode-toggle { background:#333; color:#ffd180; }
    @media (max-width: 768px) {
      .darkmode-wrapper { position: static; display:flex; justify-content:center; margin-top:0.5rem; }
    }
  `;
  const style = createEl('style', { id: 'darkmode-styles', text: css });
  document.head.appendChild(style);
}

// ======================================================
// 4) Optional: fetch external recipe list and append to #resep
//    - safe: jika fetch gagal => ignore (non-blocking)
//    - contoh API: https://restaurant-api.dicoding.dev/list
//    - ini bersifat opsional / demo; jika API tidak respons, fungsi tidak mengganggu
// ======================================================
async function loadExternalRecipes() {
  const API = 'https://restaurant-api.dicoding.dev/list';
  const container = $('#resep');
  if (!container) return;

  try {
    const resp = await fetch(API, { method: 'GET' });
    if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
    const data = await resp.json();
    if (!data || !Array.isArray(data.restaurants) && !Array.isArray(data)) {
      // beberapa API membungkus data berbeda; coba handle generik
      const arr = data.restaurants || data;
      if (!Array.isArray(arr)) return;
      appendExternalRecipes(arr.slice(0,6), container);
      return;
    }

    const list = data.restaurants || data;
    appendExternalRecipes(list.slice(0,6), container);
  } catch (err) {
    // silent fail: console log agar developer tahu
    console.warn('Gagal memuat resep eksternal (opsional):', err);
    // tidak mengganggu pengalaman pengguna
  }
}

function appendExternalRecipes(list, container) {
  // buat elemen article untuk setiap item
  list.forEach(item => {
    // beberapa API punya properti name/description/pictureId
    const title = item.name || item.title || 'Resep Eksternal';
    const desc = item.description || item.city || (item?.menus ? 'Resep tersedia' : 'Deskripsi tidak tersedia');
    const article = createEl('article', {}, [
      createEl('h3', { text: title }),
      createEl('p', { text: desc }),
      createEl('a', { href: '#', class: 'btn btn-primary', text: 'Lihat Resep' })
    ]);
    container.appendChild(article);
  });
}

// ======================================================
//  Tambahkan transisi smooth Light <-> Dark mode
// ======================================================
function injectSmoothTransition() {
  if (document.getElementById('smooth-transition-styles')) return;
  const css = `
    html, body, header, section, footer, .card, #resep article {
      transition: background-color 0.4s ease, color 0.4s ease,
                  border-color 0.4s ease, box-shadow 0.4s ease;
    }
  `;
  const style = document.createElement('style');
  style.id = 'smooth-transition-styles';
  style.textContent = css;
  document.head.appendChild(style);
}

// panggil setelah DOM ready
document.addEventListener('DOMContentLoaded', () => {
  injectSmoothTransition();
});

// Data resep contoh (tanpa lorem ipsum)
const resepData = [
  {
    title: 'Nasi Goreng Sederhana',
    img: 'https://source.unsplash.com/400x300/?fried-rice',
    desc: 'Nasi goreng praktis dengan bumbu rumahan.',
    link: '#'
  },
  {
    title: 'Soto Ayam',
    img: 'https://source.unsplash.com/400x300/?chicken-soup',
    desc: 'Soto ayam hangat khas Indonesia.',
    link: '#'
  },
  {
    title: 'Rendang Daging',
    img: 'https://source.unsplash.com/400x300/?rendang',
    desc: 'Rendang padang autentik bumbu kaya rempah.',
    link: '#'
  }
];

// Tampilkan resep ke #resep
const resepContainer = document.getElementById('resep');
resepData.forEach(item => {
  const card = document.createElement('article');
  card.innerHTML = `
    <img src="${item.img}" alt="${item.title}">
    <h3>${item.title}</h3>
    <p>${item.desc}</p>
    <a href="${item.link}" class="btn btn-primary">Lihat Resep</a>
  `;
  resepContainer.appendChild(card);
});

// Dark mode toggle
const toggleModeBtn = document.getElementById('toggleMode');
toggleModeBtn.addEventListener('click', () => {
  document.body.classList.toggle('dark-mode');
  toggleModeBtn.textContent = document.body.classList.contains('dark-mode') ? '☀️ Light Mode' : '🌙 Dark Mode';
});

// Tambahkan gaya dark-mode via JS (bisa juga di CSS file)
const styleDark = document.createElement('style');
styleDark.textContent = `
  body.dark-mode {
    background-color: #121212;
    color: #eee;
  }
  body.dark-mode header {
    background-color: #333;
  }
  body.dark-mode section {
    background-color: #1e1e1e;
  }
  body.dark-mode footer {
    background-color: #333;
  }
  body.dark-mode #resep article {
    background-color: #1e1e1e;
    border-color: #444;
  }
  body.dark-mode h1, 
  body.dark-mode h2,
  body.dark-mode h3,
  body.dark-mode a {
    color: #ff9800;
  }
`;
document.head.appendChild(styleDark);



// ======================================================
// End of script.js
// ======================================================
