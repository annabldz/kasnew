<div class="container mt-4">
  <div class="row">
    <?php foreach ($mapel as $m): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title"><?= esc($m->nama_mapel) ?></h5>
            <p class="card-text">Jumlah Soal: <?= $m->jumlah_soal ?></p>
            <a href="<?= base_url('olimpiade/soal/detail/' . $m->id_mapel) ?>" class="btn btn-primary">Lihat Soal</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
