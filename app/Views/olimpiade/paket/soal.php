
<div class="container mt-4">
  <h3>Daftar Paket Soal</h3>
  <a href="<?= base_url('olimpiade/paket/create') ?>" class="btn btn-primary mb-3">+ Buat Paket Soal</a>
  <a href="<?= base_url('olimpiade/paket/deleted') ?>" class="btn btn-warning mb-3 text-black">Deleted Paket Soal</a>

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
              <a href="<?= base_url('olimpiade/paket/detail/' . $p->id_paket) ?>" class="btn btn-sm btn-info">Detail</a>
              <a href="<?= base_url('olimpiade/paket/edit/' . $p->id_paket) ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="<?= base_url('olimpiade/paket/soft/' . $p->id_paket) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus paket ini?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>Tidak ada paket soal.</p>
  <?php endif; ?>
</div>