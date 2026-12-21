<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite"
     data-api="<?= e($baseUrl) ?>/api/artikel.php"
     data-csrf="<?= e($_SESSION["csrf_token"]) ?>"
     data-login="<?= Auth::check() ? 1 : 0 ?>">Data akan dimuat...</div>

<h3>Tambah Artikel (tanpa reload)</h3>
<form id="form-artikel" class="auth-form">
    <div class="input"><label for="judul">Judul</label><input type="text" id="judul" maxlength="150" required></div>
    <div class="input"><label for="isi">Isi</label><textarea id="isi" rows="4" required></textarea></div>
    <div class="submit"><button type="submit">Simpan Artikel</button></div>
</form>
<p id="pesan-api" aria-live="polite"></p>
<script src="<?= e($baseUrl) ?>/assets/js/artikel-api.js" defer></script>
