<div class="d-flex justify-content-between align-items-center mb-2">
    <h4>Pelanggan</h4>
    <a class="btn btn-dark" href="index.php?p=pelanggan_create">Tambah</a>
</div>
<div class="card p-3 card-cafe">
<table class="table">
<thead><tr><th>ID</th><th>Nama</th><th>NoTelp</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php $i = 1; foreach($items as $row): ?> 
            <tr>
                <td><?=$i++?></td> <td><?=htmlspecialchars($row['nama_pelanggan'])?></td>
                <td><?=htmlspecialchars($row['no_telp'])?></td>
                <td>
                <a class="btn btn-sm btn-danger" href="index.php?p=pelanggan_delete&id=<?=$row['id_pelanggan']?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>