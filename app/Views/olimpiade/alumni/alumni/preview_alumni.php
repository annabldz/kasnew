  <div class="pagetitle">
    <h1>Preview Data Alumni</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
        <li class="breadcrumb-item active">Import Preview</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Preview Data Alumni</h5>

            <form action="<?= base_url('alumni/import/save_import') ?>" method="post">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead class="table-light">
                    <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <th>NIS</th>
                      <th>Jurusan</th>
                      <th>Tahun Lulusan</th>
                      <th>Tempat Lahir</th>
                      <th>Tanggal Lahir</th>
                      <th>Alamat</th>
                      <th>No HP</th>
                      <th>Username</th>
                      <th>Password</th>
                      <th>Email</th>
                      <th>Foto</th>
                      <th>Rombel</th>
                    </tr>
                  </thead>
                  <tbody>
  <?php
  $no = 1;
  foreach ($sheet as $key => $row) {
    if ($key == 1) continue;

    $originalLink = $row['M'];
    preg_match('/\/d\/(.*?)\//', $originalLink, $match);
    $fotoId = $match[1] ?? '';
    $fotoUrl = ("https://drive.google.com/uc?export=view&id=" . $fotoId);
  ?>
    <tr>
      <td><?= $no ?></td>
      <td><?= $row['B'] ?></td>
      <td><?= $row['C'] ?></td>
      <td><?= $row['D'] ?></td>
      <td><?= $row['E'] ?></td>
      <td><?= $row['F'] ?></td>
      <td><?= $row['G'] ?></td>
      <td><?= $row['H'] ?></td>
      <td><?= $row['I'] ?></td>
      <td><?= $row['J'] ?></td>
      <td><?= $row['K'] ?></td>
      <td><?= $row['L'] ?></td>
      <td><img src="<?= $fotoUrl ?>" width="50"></td>
      <td><?= $row['N'] ?></td>

      <!-- Hidden Inputs -->
      <input type="hidden" name="data[<?= $no ?>][nama]" value="<?= $row['B'] ?>">
      <input type="hidden" name="data[<?= $no ?>][nis]" value="<?= $row['C'] ?>">
      <input type="hidden" name="data[<?= $no ?>][jurusan]" value="<?= $row['D'] ?>">
      <input type="hidden" name="data[<?= $no ?>][tahun]" value="<?= $row['E'] ?>">
      <input type="hidden" name="data[<?= $no ?>][tempat]" value="<?= $row['F'] ?>">
      <input type="hidden" name="data[<?= $no ?>][tanggal]" value="<?= $row['G'] ?>">
      <input type="hidden" name="data[<?= $no ?>][alamat]" value="<?= $row['H'] ?>">
      <input type="hidden" name="data[<?= $no ?>][nomor]" value="<?= $row['I'] ?>">
      <input type="hidden" name="data[<?= $no ?>][username]" value="<?= $row['J'] ?>">
      <input type="hidden" name="data[<?= $no ?>][password]" value="<?= $row['K'] ?>">
      <input type="hidden" name="data[<?= $no ?>][email]" value="<?= $row['L'] ?>">
      <input type="hidden" name="data[<?= $no ?>][foto]" value="<?= $fotoUrl ?>">
      <input type="hidden" name="data[<?= $no ?>][rombel]" value="<?= $row['N'] ?>">
    </tr>
  <?php $no++; } ?>
</tbody>

                </table>
              </div>
              <button type="submit" class="btn btn-primary mt-3">Simpan ke Database</button>
            </form>

          </div>
        </div>

      </div>
    </div>
  </section>
