<div class="d-flex justify-content-between align-items-center mb-2">
    <h4>Transaksi</h4>
    <a class="btn btn-dark" href="index.php?p=transaksi_create">Tambah</a>
</div>

<div class="card p-3 card-cafe">
    <table class="table">
        <thead>
            <tr>
                <th>ID Trans</th>
                <th>Pembeli</th>
                <th>Total</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $row): ?>
            <tr>
                <td><?=htmlspecialchars($row['id_transaksi'])?></td>
                <td><?=htmlspecialchars($row['nama_pembeli'])?></td>
                <td>Rp <?=number_format($row['total_transaksi'],0,',','.')?></td>
                <td><?=$row['tanggal']?></td>
                <td>
                    <a class="btn btn-sm btn-info detail-btn" href="#"
                       data-items='<?= json_encode($row['items']) ?>'>Detail</a>

                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
