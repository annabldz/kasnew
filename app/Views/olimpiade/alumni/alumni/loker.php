<div class="pagetitle">
  <h1>Data Loker</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Tables</li>
      <li class="breadcrumb-item active">Data</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<div class="card">
  <div class="card-body">
    <pre></pre>
    <a href="<?= site_url('alumni/loker/inputloker') ?>" class="btn btn-success mb-3">Tambah Loker</a>
    <div class="table-responsive">
      <table class="table datatable">
        <thead>
          <tr>
            <th scope="col">No</th>
            <th scope="col">Judul</th>
            <th scope="col">Perusahaan</th>
            <th scope="col">Deskripsi</th>
            <th scope="col">Contact</th>
            <th scope="col">Status</th>
            <th scope="col">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            $ms = 1;
            foreach($loker as $l): 
          ?>
            <tr>
              <th scope="row"><?= $ms++ ?></th>
                <td><?= htmlspecialchars($l['judul']) ?></td>
                <td><?= htmlspecialchars($l['perusahaan']) ?></td>
                <td><?= nl2br(htmlspecialchars($l['deskripsi'])) ?></td>
                <td><?= htmlspecialchars($l['contact']) ?></td>
                <td><?= htmlspecialchars($l['status']) ?></td>
                <td>
                  <?php if ($l['status'] == 'Pending'): ?>
                    <a href="<?= site_url('alumni/loker/konfirmasi/'.$l['id_loker']) ?>" class="btn btn-warning btn-sm">Konfirmasi</a>
                  <?php elseif ($l['status'] == 'Valid'): ?>
                    <a href="<?= site_url('alumni/loker/selesai/'.$l['id_loker']) ?>" class="btn btn-primary btn-sm">Selesai</a>
                  <?php else: ?>
                    <span>-</span>
                  <?php endif; ?>
                </td>

            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
