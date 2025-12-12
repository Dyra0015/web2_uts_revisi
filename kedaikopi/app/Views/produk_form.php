<div class="card p-3 card-cafe">
    <?php $isEdit = isset($item); ?>

    <!-- TAMPILKAN ERROR DI SINI -->
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    <!-- END ERROR -->

    <h4><?= $isEdit ? 'Edit' : 'Tambah' ?> Produk</h4>

    <form method="post" action="index.php?p=<?= $isEdit ? 'produk_update' : 'produk_store' ?>">

        <?php if ($isEdit): ?>
            <input type="hidden" name="kode_produk" value="<?= htmlspecialchars($item['kode_produk']) ?>">
        <?php endif; ?>

        <!-- Kode Produk -->
        <div class="mb-2">
            <input
                class="form-control"
                name="kode_produk"
                placeholder="Kode Produk"
                value="<?= $isEdit 
                    ? htmlspecialchars($item['kode_produk']) 
                    : htmlspecialchars($kodeOtomatis ?? '') ?>"
                readonly>
        </div>


        <!-- Nama Produk -->
        <div class="mb-2">
            <input
                class="form-control"
                name="nama"
                required
                placeholder="Nama Produk"
                value="<?= $isEdit ? htmlspecialchars($item['nama_produk']) : '' ?>">
        </div>

        <!-- Harga -->
        <div class="mb-2">
            <input
                type="number"
                class="form-control"
                name="harga"
                required
                min="0"
                placeholder="Harga"
                value="<?= $isEdit ? htmlspecialchars($item['harga']) : '' ?>">
        </div>

        <!-- Kategori -->
        <div class="mb-2">
            <select class="form-control" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($kategoriList as $k): ?>
                    <option 
                        value="<?= $k ?>"
                        <?= ($isEdit && $item['kategori'] == $k) ? 'selected' : '' ?>>
                        <?= $k ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Stok -->
        <div class="mb-2">
            <input
                type="number"
                class="form-control"
                name="stok"
                required
                min="0"
                placeholder="Stok"
                value="<?= $isEdit ? htmlspecialchars($item['stok']) : '' ?>">
        </div>

        <!-- Tombol -->
        <div class="d-flex gap-2">
            <button class="btn btn-dark">Simpan</button>
            <a class="btn btn-secondary" href="index.php?p=produk">Batal</a>
        </div>

    </form>
</div>

