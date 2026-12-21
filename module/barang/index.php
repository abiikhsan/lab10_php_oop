<h2>Daftar Barang</h2>
<p><a class="btn" href="<?= e($baseUrl) ?>/barang/tambah">+ Tambah Barang</a></p>
<?php $barang = $db->getAllBarang(); ?>
<table>
    <tr>
        <th>Gambar</th><th>Nama Barang</th><th>Kategori</th>
        <th>Harga Jual</th><th>Harga Beli</th><th>Stok</th><th>Aksi</th>
    </tr>
    <?php if (count($barang) > 0): foreach ($barang as $row): ?>
    <tr>
        <td>
            <?php if (!empty($row["gambar"])): ?>
                <img src="<?= e($baseUrl . "/" . $row["gambar"]) ?>" alt="<?= e($row["nama"]) ?>" width="60">
            <?php else: ?>-<?php endif; ?>
        </td>
        <td><?= e($row["nama"]) ?></td>
        <td><?= e($row["kategori"]) ?></td>
        <td>Rp <?= number_format($row["harga_jual"], 0, ",", ".") ?></td>
        <td>Rp <?= number_format($row["harga_beli"], 0, ",", ".") ?></td>
        <td><?= (int)$row["stok"] ?></td>
        <td class="aksi">
            <a href="<?= e($baseUrl) ?>/barang/ubah?id=<?= (int)$row["id_barang"] ?>">Ubah</a>
            <form method="post" action="<?= e($baseUrl) ?>/barang/hapus"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                <input type="hidden" name="id" value="<?= (int)$row["id_barang"] ?>">
                <button type="submit" class="link-danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; else: ?>
    <tr><td colspan="7">Belum ada data</td></tr>
    <?php endif; ?>
</table>
