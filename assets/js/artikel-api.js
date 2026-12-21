const container = document.getElementById('daftar-artikel');
const form = document.getElementById('form-artikel');
const pesan = document.getElementById('pesan-api');
const { api, csrf, login } = container.dataset;

async function kirim(url, method = 'GET', data) {
  const options = { method, headers: {} };
  if (method !== 'GET') options.headers['X-CSRF-Token'] = csrf;
  if (data) {
    options.headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(data);
  }
  const response = await fetch(url, options);
  const result = await response.json().catch(() => ({}));
  if (!response.ok || !result.success) {
    throw new Error(result.message || `HTTP ${response.status}`);
  }
  return result;
}

function tombol(teks, aksi) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'link-danger';
  button.textContent = teks;
  button.addEventListener('click', aksi);
  return button;
}

async function ubahData(url, method, data) {
  try {
    pesan.textContent = (await kirim(url, method, data)).message;
    await loadArtikel();
    return true;
  } catch (error) {
    pesan.textContent = 'Gagal: ' + error.message;
    return false;
  }
}

async function loadArtikel() {
  container.textContent = 'Memuat data...';
  try {
    const { data } = await kirim(api);
    container.replaceChildren();
    data.forEach((artikel) => {
      const item = document.createElement('article');
      const judul = document.createElement('h3');
      const isi = document.createElement('p');
      judul.textContent = artikel.judul; // textContent: HTML tidak dieksekusi
      isi.textContent = artikel.isi;
      item.append(judul, isi);
      if (login === '1') {
        const url = `${api}?id=${artikel.id}`;
        item.append(
          tombol('Ubah judul', () => {
            const baru = prompt('Judul baru:', artikel.judul);
            if (baru !== null) ubahData(url, 'PATCH', { judul: baru });
          }),
          tombol('Hapus', () => {
            if (confirm('Hapus artikel ini?')) ubahData(url, 'DELETE');
          })
        );
      }
      container.appendChild(item);
    });
    if (data.length === 0) container.textContent = 'Belum ada artikel.';
  } catch (error) {
    container.textContent = 'Gagal memuat data: ' + error.message;
    console.error(error);
  }
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  pesan.textContent = 'Mengirim data...';
  const ok = await ubahData(api, 'POST', {
    judul: document.getElementById('judul').value.trim(),
    isi: document.getElementById('isi').value.trim()
  });
  if (ok) form.reset();
});

loadArtikel();
