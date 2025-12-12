<div class="card p-3 card-cafe">
    <?php $isEdit = isset($item); ?>
    <h4><?= $isEdit ? 'Edit' : 'Tambah' ?> Pelanggan</h4>
    <form method="post" action="index.php?p=<?= $isEdit ? 'pelanggan_update' : 'pelanggan_store' ?>">
        <?php if($isEdit): ?><input type="hidden" name="id_pelanggan" value="<?=$item['id_pelanggan']?>"><?php endif; ?>
        <div class="mb-2"><input class="form-control" name="nama" required value="<?= $isEdit ? htmlspecialchars($item['nama_pelanggan']) : '' ?>" placeholder="nama"></div>
        <div class="mb-2"><input class="form-control" name="notelp" value="<?= $isEdit ? htmlspecialchars($item['no_telp']) : '' ?>" placeholder="no telp (opsional)"></div>
        <div class="d-flex gap-2"><button class="btn btn-dark">Simpan</button><a class="btn btn-secondary" href="index.php?p=pelanggan">Batal</a></div>
    </form>
</div>