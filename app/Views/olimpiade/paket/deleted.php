
<div class="container mt-4">
  <h3>Daftar Deleted Paket Soal</h3>
<a href="<?= base_url('olimpiade/paket') ?>" class="btn btn-info mb-3 text-white">Back to List Paket Soal</a>
  <?php if (count($paket) > 0): ?>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Nama Paket</th>
          <th>Kelas</th>
          <th>Jumlah Soal</th>
          <th>Pembuat</th>
          <th>Dibuat Pada</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($paket as $p): ?>
          <tr>
            <td><?= esc($p->nama_paket) ?></td>
            <td><?= esc($p->tingkat) ?></td>
            <td><?= esc($p->jumlah_soal) ?></td>
            <td><?= esc($p->username) ?></td>
            <td><?= esc($p->created_at) ?></td>
            <td>
              
              <a href="<?= base_url('olimpiade/paket/restore/' . $p->id_paket) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin mengembalikan paket ini?')">Restore</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>Tidak ada deleted paket soal.</p>
  <?php endif; ?>
</div>