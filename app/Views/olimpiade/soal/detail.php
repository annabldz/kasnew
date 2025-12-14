<div class="container mt-4">
  <h3>Bank Soal: <?= esc($mapel->nama_mapel) ?></h3>
  <a href="<?= base_url('olimpiade/soal') ?>" class="btn btn-primary mb-3" style="color:white;">
  < Back to Page
</a>
  <a href="<?= base_url('olimpiade/soal/input/' . $mapel->id_mapel) ?>" class="btn btn-success mb-3">
  + Tambah Soal
</a>

  <hr>

<form method="get" class="row mb-3">
<div class="row mb-3">
  <div class="col-md-4">
    <label for="kelas">Filter Kelas:</label>
    <select name="tingkat" id="kelas" class="form-control" onchange="this.form.submit()">
      <option value="">Semua Kelas</option>
      <?php foreach ($tingkatList as $t): ?>
        <option value="<?= esc($t->tingkat) ?>" <?= ($_GET['tingkat'] ?? '') == $t->tingkat ? 'selected' : '' ?>>
          <?= esc($t->tingkat) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-4">
    <label for="kesulitan">Filter Kesulitan:</label>
    <select name="kesulitan" id="kesulitan" class="form-control" onchange="this.form.submit()">
      <option value="">Semua Tingkat</option>
      <?php foreach ($kesulitanList as $k): ?>
        <option value="<?= esc($k->kesulitan) ?>" <?= ($_GET['kesulitan'] ?? '') == $k->kesulitan ? 'selected' : '' ?>>
          <?= esc($k->kesulitan) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

</form>

  <?php if (count($soal) > 0): ?>
    <?php foreach ($soal as $s): ?>
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Soal</h5>
          <p><?= esc($s->pertanyaan) ?></p>

          <?php if ($s->gambar): ?>
            <img src="<?= base_url('assets_olimpiade/img/' . $s->gambar) ?>" class="img-fluid mb-2" alt="Gambar Soal">
          <?php endif; ?>

          <ul>
            <li><strong>A.</strong> <?= esc($s->opsi_a) ?></li>
            <li><strong>B.</strong> <?= esc($s->opsi_b) ?></li>
            <li><strong>C.</strong> <?= esc($s->opsi_c) ?></li>
            <li><strong>D.</strong> <?= esc($s->opsi_d) ?></li>
          </ul>

          <p><strong>Jawaban Benar:</strong> <?= esc($s->jawaban_benar) ?></p>
          <p><strong>Kelas:</strong> <?= esc($s->tingkat) ?> | <strong>Tingkat:</strong> <?= esc($s->kesulitan) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Tidak ada soal untuk mapel ini.</p>
  <?php endif; ?>
</div>
