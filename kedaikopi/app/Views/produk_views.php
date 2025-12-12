<!-- halaman utama untuk melihat data produk -->
<div class="d-flex justify-content-between align-items-center mb-2">
    <h4>Produk</h4>
    <a class="btn btn-dark" href="index.php?p=produk_create">Tambah</a>
</div>
<!-- FILTER KATEGORI -->
<form method="GET" class="mb-3">
    <input type="hidden" name="p" value="produk">
    <select name="kategori" class="form-select" onchange="this.form.submit()">
        <?php foreach($kategoriList as $k): ?>
            <option value="<?= $k ?>" <?= ($k == ($_GET['kategori'] ?? 'Semua')) ? 'selected' : '' ?>>
                <?= $k ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<div class="card p-3 card-cafe">
    <table class="table table-striped">
        <!--  -->
        <!-- judul judul tabel -->
        <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        </thead>


        <tbody>
        <?php foreach($items as $row): ?>
            <tr>
                <td><?=htmlspecialchars($row['kode_produk'])?></td> 
                <td><?=htmlspecialchars($row['nama_produk'])?></td>
                <td><?= htmlspecialchars($row['kategori'] ?? '-') ?></td>
                <td>Rp <?=number_format($row['harga'],0,',','.')?></td>
                <td><?=$row['stok']?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="index.php?p=produk_edit&no=<?=htmlspecialchars($row['kode_produk'])?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="index.php?p=produk_delete&no=<?=htmlspecialchars($row['kode_produk'])?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>


            
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
