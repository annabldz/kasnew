<div class="container mt-4">
  <h3>Detail Paket Soal</h3>
 
    <div class="mb-3">
    <strong>Nama Paket:</strong> <?= esc($paket['nama_paket']) ?><br>
    <strong>Kelas:</strong> <?= esc($paket['tingkat']) ?><br>
    <strong>Jumlah Soal:</strong> <?= count($soal) ?><br>
    <strong>Deskripsi:</strong> <?= esc($paket['deskripsi']) ?><br>
    <strong>Pembuat:</strong> <?= esc($paket['username']) ?><br>
    <strong>Dibuat Pada:</strong> <?= esc($paket['created_at']) ?>
    </div>


  <h5>Soal dalam Paket:</h5>
  <?php if (count($soal) > 0): ?>
    <ul>
      <?php foreach ($soal as $s): ?>
        <li><?= esc($s['pertanyaan']) ?>
        <a href="<?= base_url('olimpiade/paket/delete_soal/' . $paket['id_paket'] . '/' . $s['id_soal']) ?>" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Yakin ingin menghapus soal ini dari paket?')"><i class="fas fa-trash-alt"></i></a>
        <pre></pre>
      </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p><em>Belum ada soal di paket ini.</em></p>
  <?php endif; ?>
<a href="<?= base_url('olimpiade/paket/tambah_soal/' . $paket['id_paket']) ?>" class="btn btn-success mt-3">+ Tambah Soal</a>

  <a href="<?= base_url('olimpiade/paket') ?>" class="btn btn-secondary mt-3">Kembali</a>
</div>
