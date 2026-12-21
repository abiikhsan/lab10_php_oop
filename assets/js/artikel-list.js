const input = document.getElementById('keyword');
const list = document.getElementById('article-list');
const pager = document.getElementById('pagination');
const info = document.getElementById('status');
const { base, csrf, login } = list.dataset;
let timer;
let terakhir = 0;

function el(tag, text) {
  const node = document.createElement(tag);
  node.textContent = text; // data server tidak diperlakukan sebagai HTML
  return node;
}

async function ambil(url, options) {
  const response = await fetch(url, options);
  const result = await response.json();
  if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
  return result;
}

async function loadArticles(page = 1) {
  const nomor = ++terakhir;
  info.textContent = 'Memuat data...';
  try {
    const params = new URLSearchParams({ q: input.value.trim(), page });
    const { data, pagination: p } = await ambil(`${base}/api/artikel-list.php?${params}`);
    if (nomor !== terakhir) return; // abaikan respons lama
    if (page > 1 && page > p.total_pages) return loadArticles(Math.max(p.total_pages, 1));
    list.replaceChildren(...data.map(baris));
    if (!data.length) list.textContent = 'Data tidak ditemukan.';
    info.textContent = `${p.total} data ditemukan.`;
    halaman(p);
  } catch (error) {
    if (nomor !== terakhir) return;
    list.textContent = 'Data gagal dimuat.';
    pager.replaceChildren();
    info.textContent = 'Terjadi kesalahan saat mengambil data.';
    console.error(error);
  }
}

function baris(item) {
  const article = document.createElement('article');
  article.append(el('h3', item.judul), el('p', item.isi));
  if (login === '1') {
    const ubah = el('a', 'Ubah');
    ubah.href = `${base}/artikel/ubah?id=${item.id}`;
    const hapus = el('button', 'Hapus');
    hapus.className = 'link-danger';
    hapus.onclick = async () => {
      if (!confirm('Hapus artikel ini?')) return;
      try {
        await ambil(`${base}/api/artikel.php?id=${item.id}`, { method: 'DELETE', headers: { 'X-CSRF-Token': csrf } });
        loadArticles(Number(pager.dataset.page || 1));
      } catch (error) {
        info.textContent = 'Gagal: ' + error.message;
      }
    };
    article.append(ubah, ' ', hapus);
  }
  return article;
}

function halaman(p) {
  pager.dataset.page = p.current_page;
  pager.replaceChildren();
  if (p.total_pages <= 1) return;
  const tombol = (teks, tujuan, mati) => {
    const button = el('button', teks);
    button.className = 'btn';
    button.disabled = mati;
    button.onclick = () => loadArticles(tujuan);
    return button;
  };
  pager.append(
    tombol('Sebelumnya', p.current_page - 1, p.current_page <= 1),
    ` Halaman ${p.current_page} dari ${p.total_pages} `,
    tombol('Berikutnya', p.current_page + 1, p.current_page >= p.total_pages),
  );
}

input.addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(() => loadArticles(1), 350);
});
loadArticles();
