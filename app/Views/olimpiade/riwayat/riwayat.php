

<div class="pagetitle">
  <h1>Riwayat Pengerjaan</h1>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
            
<div class="table-responsive">
    <pre></pre>
<form method="get">
  <div class="row mb-3 align-items-end">
    <div class="col-md-3">
      <label class="form-label">Paket Soal</label>
      <select name="paket" class="form-select" onchange="this.form.submit()">
        <option value="">-- Pilih Paket --</option>
        <?php foreach ($paketList as $p): ?>
            <option value="<?= $p['id_paket'] ?>" <?= $selectedPaket == $p['id_paket'] ? 'selected' : '' ?>>
                <?= esc($p['nama_paket']) ?>
            </option>
        <?php endforeach; ?>
      </select>
    </div>

    <?php if (!empty($selectedPaket)): ?>
    <div class="col-md-3">
      <label class="form-label">Sekolah</label>
      <select name="sekolah" class="form-select" onchange="this.form.submit()">
        <option value="">-- Pilih Sekolah --</option>
        <?php foreach ($sekolahList as $s): ?>
            <option value="<?= $s['id_sekolah'] ?>" <?= $selectedSekolah == $s['id_sekolah'] ? 'selected' : '' ?>>
                <?= esc($s['nama_sekolah']) ?>
            </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <?php if (!empty($selectedSekolah)): ?>
    <div class="col-md-3">
      <label class="form-label">Kelas</label>
      <select name="kelas" class="form-select" onchange="this.form.submit()">
        <option value="">-- Pilih Kelas --</option>
        <?php foreach ($kelasList as $k): ?>
            <option value="<?= $k['id_kelas'] ?>" <?= $selectedKelas == $k['id_kelas'] ? 'selected' : '' ?>>
                <?= esc($k['tingkat']) ?>
            </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <?php if (!empty($selectedKelas)): ?>
    <div class="col-md-3">
      <label class="form-label">Rombel</label>
      <select name="rombel" class="form-select" onchange="this.form.submit()">
        <option value="">-- Pilih Rombel --</option>
        <?php foreach ($rombelList as $r): ?>
            <option value="<?= $r['id_rombel'] ?>" <?= $selectedRombel == $r['id_rombel'] ? 'selected' : '' ?>>
                <?= esc($r['nama_rombel']) ?>
            </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>
<pre></pre>
    <!-- Tombol di ujung kanan baris -->
    <?php if (!empty($selectedRombel)): ?>
    <div class="col-md-3 d-flex justify-content-end">
      <a href="<?= base_url('olimpiade/riwayat/cetakrombel/'.$selectedRombel) ?>" 
         class="btn btn-danger" target="_blank">
         <i class="fas fa-file-pdf"></i> Cetak PDF Rombel
      </a>
    </div>
    <?php endif; ?>
  </div>
</form>

<pre></pre>

            <table class="table table-bordered">    
                 <thead>
                <tr>
                    <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Sekolah</th>
        <th>Rombel</th>
        <th>Paket</th>
        <th>Total Soal</th>
        <th>Total Benar</th>
        <th>Nilai</th>
        <th>Waktu Mulai</th>
        <th>Waktu Selesai</th>
        <th>Aksi</th>
    </tr></thead>
    <tbody>
    <?php $no = 1; foreach ($riwayat as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($row['nama']) ?></td>
            <td><?= esc($row['tingkat']) ?></td>
            <td><?= esc($row['nama_sekolah']) ?></td>
            <td><?= esc($row['nama_rombel']) ?></td>
            <td><?= esc($row['nama_paket']) ?></td>
            <td><?= esc($row['total_soal']) ?></td>
            <td><?= esc($row['total_benar']) ?></td>
            <td><?= number_format($row['nilai'], 2) ?>%</td>
            <td><?= $row['waktu_mulai'] ? date('d M Y H:i', strtotime($row['waktu_mulai'])) : '-' ?></td>
            <td><?= $row['waktu_selesai'] ? date('d M Y H:i', strtotime($row['waktu_selesai'])) : '-' ?></td>
           <td>
                <div class="d-flex flex-column gap-1">
                    <a href="<?= base_url('olimpiade/riwayat/detail/'.$row['id_sesi']) ?>" 
                    class="btn btn-info btn-sm text-white">
                    <i class="bi bi-eye"></i> Lihat Jawaban
                    </a>
                    <a href="<?= base_url('olimpiade/riwayat/cetakpdf/'.$row['id_sesi']); ?>" 
                    class="btn btn-sm btn-danger" target="_blank">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                    </a>
                </div>
            </td>

        </tr></tbody>
    <?php endforeach; ?>
</table>
</div>

        </div>
      </div>
    </div>
  </div>
</section>