<div class="pagetitle">
  <h1>Data Loker</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('alumni/dashboard') ?>">Home</a></li>
      <li class="breadcrumb-item active">Loker</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<!-- Filter Tombol -->
<div class="filter-options mb-3">
  <a href="<?= base_url('alumni/loker/viewloker?filter=saya_buat') ?>" class="btn <?= ($filter == 'saya_buat') ? 'btn-primary' : 'btn-outline-primary' ?>">Loker yang Saya Buat</a>
  <a href="<?= base_url('alumni/loker/viewloker?filter=semua') ?>" class="btn <?= ($filter == 'semua') ? 'btn-primary' : 'btn-outline-primary' ?>">Semua Loker</a>
</div>

<?php if ($filter == 'saya_buat') { ?>
  <div class="card">
    <div class="card-body">
      <pre></pre>
      <a href="<?= site_url('alumni/loker/inputviewloker') ?>" class="btn btn-success mb-3">Tambah Loker</a>
      <div class="table-responsive">
        <table class="table datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Perusahaan</th>
              <th>Deskripsi</th>
              <th>Contact</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($loker as $l) { ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($l['judul']) ?></td>
                <td><?= htmlspecialchars($l['perusahaan']) ?></td>
                <td><?= nl2br(htmlspecialchars($l['deskripsi'])) ?></td>
                <td><?= htmlspecialchars($l['contact']) ?></td>
                <td><?= htmlspecialchars($l['status']) ?></td>
                <td>
                  <?php if (session()->get('level') == '1' || session()->get('level') == '2'): ?>
                    <?php if ($l['status'] == 'Pending'): ?>
                      <a href="<?= site_url('alumni/loker/konfirmasi/'.$l['id_loker']) ?>" class="btn btn-warning btn-sm">Konfirmasi</a>
                    <?php endif; ?>
                  <?php else: ?>
                    <?php if ($l['status'] == 'Pending'): ?>
                      <span class="text-warning">Menunggu Konfirmasi</span>
                    <?php elseif ($l['status'] == 'Valid'): ?>
                      <a href="<?= site_url('alumni/loker/selesai/'.$l['id_loker']) ?>" class="btn btn-primary btn-sm" onclick="return confirm('Apakah Anda yakin ingin menyelesaikan loker ini?')">Selesaikan Loker</a>
                    <?php else: ?>
                      <span class="text-success">Selesai</span>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

<?php } else { ?>
  <div class="card">
    <div class="card-body">
      <div class="row">
        <?php foreach ($loker as $value) { ?>
          <div class="col-md-4">
            <div class="card mb-3">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($value['judul']) ?> - <?= htmlspecialchars($value['perusahaan']) ?></h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($value['deskripsi'])) ?></p>
                <a href="https://wa.me/62<?= htmlspecialchars($value['contact']) ?>" target="_blank" class="btn btn-primary btn-sm">Contact via WhatsApp</a>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
<?php } ?>
