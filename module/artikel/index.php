<h2>Daftar Artikel</h2>
<label for="keyword">Cari artikel</label>
<input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off" maxlength="150">
<p id="status" aria-live="polite"></p>
<div id="article-list" data-base="<?= e($baseUrl) ?>" data-csrf="<?= e($_SESSION["csrf_token"]) ?>" data-login="<?= Auth::check() ? 1 : 0 ?>"></div>
<nav id="pagination" class="pager" aria-label="Navigasi halaman"></nav>
<script src="<?= e($baseUrl) ?>/assets/js/artikel-list.js"></script>
