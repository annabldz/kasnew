<div class="pagetitle">
  <h1>Detail Jawaban - <?= $siswa->nama ?></h1>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
            <pre></pre>
          <a href="<?= base_url('olimpiade/riwayat/pengerjaan') ?>" class="btn btn-secondary mb-3">← Kembali</a>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Pertanyaan</th>
                  <th>Jawaban</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1; foreach ($jawaban as $j): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $j->pertanyaan ?></td>
                    <td><?= $j->jawaban ?></td>
                    <td><?= $j->benar ? '✅ Benar' : '❌ Salah' ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
