
    <div class="pagetitle">
      <h1>Data Alumni yang Terhapus</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Tables</li>
          <li class="breadcrumb-item active">Data</li>
        </ol>
      </nav>
    </div>
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
            <pre></pre>
                <div class="table-responsive">
              <table class="table datatable">
              <?php if (!empty($deleted_user)): ?>
                <thead>
                  <tr>
                    <th scope="col">No</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Nama Alumni</th>
                    <th scope="col">NIS</th>
                    <th scope="col">Email</th>
                    <th scope="col">Jurusan</th>
                    <th scope="col">Tahun Lulusan</th>
                    <th scope="col">Tempat Lahir</th>
                    <th scope="col">Tanggal Lahir</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">No HP</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                <?php 
                      $ms = 1;
                      foreach ($deleted_user as $key => $value) {
                        ?>
                  <tr>
                    <th scope="row"><?= $ms++ ?></th>
                    <td><img src="<?= base_url('assets_alumni/img/'.$value->foto);?>" width="45px" class="rounded-circle"></td>
                    <td><?= $value->nama_siswa ?></td>
                    <td><?= $value->nis ?></td>
                    <td><?= $value->email ?></td>
                    <td><?= $value->jurusan ?></td>
                    <td><?= $value->tahun_lulusan ?></td>
                    <td><?= $value->tempat_lahir ?></td>
                    <td><?= $value->tanggal_lahir ?></td>
                    <td><?= $value->alamat ?></td>
                    <td><?= $value->no_hp ?></td>
                    <td>
                    <a href="<?= base_url('alumni/alumni/restorealumni/'.$value->id_siswa)?>" class="btn btn-info"
                      onclick="return confirm('Apakah Anda yakin ingin merestore data ini?')">
                      Restore</a>

                    </td>
                  </tr>
                      <?php } ?>
                      <?php else: ?>
                    <p class="text-center">Tidak ada data anggota yang dihapus.</p>
                <?php endif; ?> 
                
                </tbody>
              </table>
            </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    </main>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

