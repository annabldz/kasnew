<div class="pagetitle">
  <h1>Token Ujian</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
      <li class="breadcrumb-item">Ujian</li>
      <li class="breadcrumb-item active">Token</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Daftar Token Ujian</h5>

<div class="d-flex justify-content-between align-items-center ">

  <form method="get" class="d-flex align-items-center gap-2">
      <label for="sekolah">Filter Sekolah</label>
      <select name="sekolah" id="sekolah" class="form-select" onchange="this.form.submit()">
        <option value="">-- Semua Sekolah --</option>
        <?php foreach ($sekolahList as $sekolah): ?>
          <option value="<?= $sekolah['id_sekolah'] ?>" <?= ($selected_sekolah == $sekolah['id_sekolah']) ? 'selected' : '' ?>>
            <?= $sekolah['nama_sekolah'] ?>
          </option>
        <?php endforeach ?>
      </select>
</form>
          <a href="<?= base_url('olimpiade/token/create') ?>" class="btn btn-success mb-3 text-white">
            <i class="bi bi-plus-circle"></i> Input Token
          </a>
        </div>
          <!-- Tabel Responsif -->
          <div class="table-responsive">
            <table class="table table-bordered table-striped ">
              <thead>
                <tr>

                  <th>Kode Token</th>
                  <th>Paket Soal</th>
                  <th>Untuk</th>
                  <th>Durasi</th>
                  <th>Metode</th>
                  <th>Boleh Pilih</th>
                  <th>Waktu Aktif</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($tokens as $token): ?>
                  <?php
                        $now = date('Y-m-d H:i:s');
                        $aktif_dari = strtotime($token['aktif_dari']);
                        $aktif_sampai = strtotime($token['aktif_sampai']);
                        $waktu_sekarang = strtotime($now);

                        if ($waktu_sekarang < $aktif_dari) {
                            $row_class = 'table-secondary '; // Belum aktif
                        } elseif ($waktu_sekarang >= $aktif_dari && $waktu_sekarang <= $aktif_sampai) {
                            $row_class = 'table-success'; // Aktif
                        } else {
                            $row_class = 'table-danger'; // Sudah habis
                        }
                    ?>
                <tr class="<?= $row_class ?>">

                    <td><?= $token['kode_token'] ?></td>
                    <td><?= $token['nama_paket'] ?></td>
                    <td><?= $token['nama_sekolah'] ?> - <?= $token['nama_rombel'] ?> (<?= $token['tingkat'] ?>)</td>
                    <td><?= esc($token['durasi']) ?> menit</td>
                    <td><?= esc($token['metode_jawaban']) ?></td>
                    <td><?= $token['boleh_pilih'] ? '✅' : '❌' ?></td>
                    <td>
                    <?= date('d/m/Y H:i', strtotime($token['aktif_dari'])) ?>
                    <br>
                    s/d
                    <br>
                    <?= date('d/m/Y H:i', strtotime($token['aktif_sampai'])) ?>
                    </td>
                    <td>
                    <!-- <a href="<?= base_url('olimpiade/token/edit/' . $token['id_token']) ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a> -->
                    <a href="<?= base_url('olimpiade/token/delete/' . $token['id_token']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus token ini?')">
                        <i class="bi bi-trash"></i>
                    </a>
                    </td>

                  </tr>
                <?php endforeach ?>
              </tbody>
            </table>
          </div><!-- End table-responsive -->

        </div>
      </div>

    </div>
  </div>
</section>
