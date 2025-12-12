<?php
// Tentukan mode edit atau tambah
$isEdit = isset($_GET['no']);
$p = new Produk();

if ($isEdit) {
    $m = new Transaksi();
    $items = $m->findByTransaksi($_GET['no']);
    if (!$items) die("Transaksi tidak ditemukan.");
} else {
    // tambah 
    $items = [[
        'id_transaksi' => uniqid("TR-"),
        'nama_pembeli' => '',
        'notelp' => '',
        'nama_produk' => '',
        'jumlah' => 1,
        'tanggal' => date('Y-m-d')
    ]];
}

// Ambil id_transaksi
$idTransaksi = $items[0]['id_transaksi'];
?>

<div class="card p-3 card-cafe">
    <h4><?= $isEdit ? 'Edit' : 'Tambah' ?> Transaksi</h4>

    <form method="post" action="index.php?p=<?= $isEdit ? 'transaksi_update' : 'transaksi_store' ?>">

        <!-- Hidden input untuk edit -->
        <?php if ($isEdit): ?>
            <input type="hidden" name="id_transaksi_old" value="<?= $idTransaksi ?>">
            <input type="hidden" name="nama_pembeli_old" value="<?= htmlspecialchars($items[0]['nama_pembeli']) ?>">
        <?php endif; ?>

        <!-- ID Transaksi -->
        <div class="mb-2">
            <label class="form-label mb-0">ID Transaksi</label>
            <input type="text" class="form-control" value="<?= $idTransaksi ?>" readonly>
        </div>

        <!-- Nama Pembeli -->
        <div class="mb-2">
            <label class="form-label mb-0">Nama Pembeli</label>
            <input type="text" class="form-control" name="nama_pembeli" required
                value="<?= htmlspecialchars($items[0]['nama_pembeli']) ?>">
        </div>

        <!-- No Telp (Opsional) -->
        <div class="mb-2">
            <label class="form-label mb-0">No Telp (Opsional)</label>
            <input type="text" class="form-control" name="notelp"
                value="<?= $isEdit ? htmlspecialchars($items[0]['notelp'] ?? '') : '' ?>"
                placeholder="Opsional">
        </div>

        <hr>
        <h5>Produk yang Dibeli</h5>
        <div id="product-list">
            <?php foreach ($items as $i => $row): ?>
                <div class="d-flex gap-2 mb-2 product-row">
                    <!-- Produk -->
                    <div class="flex-grow-1">
                        <select name="nama_produk[]" class="form-select" required>
                            <option value="">-- pilih produk --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['kode_produk'] ?>"
                                    <?= $row['nama_produk'] == $p['kode_produk'] ? 'selected' : '' ?>>
                                    <?= $p['nama_produk'] ?> (<?= $p['kode_produk'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Jumlah -->
                    <div style="width:100px;">
                        <input type="number" name="jumlah[]" class="form-control" min="1"
                            value="<?= $row['jumlah'] ?>">
                    </div>

                    <!-- Tombol Hapus -->
                    <button type="button" class="btn btn-danger btn-sm remove-product"
                        <?= $i == 0 ? 'style="display:none"' : '' ?>>X</button>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Tombol tambah produk -->
        <button type="button" id="add-product-btn" class="btn btn-secondary btn-sm mt-2">
            + Tambah Produk
        </button>

        <!-- Tanggal -->
        <div class="mb-2 mt-3">
            <label class="form-label mb-0">Tanggal</label>
            <input type="date" class="form-control" name="tanggal"
                value="<?= $items[0]['tanggal'] ?>">
        </div>

        <button class="btn btn-dark mt-3">Simpan</button>
        <a href="index.php?p=transaksi" class="btn btn-secondary mt-3">Batal</a>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const list = document.getElementById('product-list');
    const addButton = document.getElementById('add-product-btn');

    function addRow() {
        let first = list.querySelector('.product-row');
        let clone = first.cloneNode(true);

        clone.querySelector('select').selectedIndex = 0;
        clone.querySelector('input[name="jumlah[]"]').value = 1;

        clone.querySelector('.remove-product').style.display = "block";
        clone.querySelector('.remove-product').onclick = () => clone.remove();

        list.appendChild(clone);
    }

    addButton.addEventListener('click', addRow);

   
    document.querySelectorAll('.remove-product').forEach(btn => {
        btn.onclick = () => btn.parentElement.remove();
    });
});
</script>
