
    <div class="pagetitle">
      <h1>Tabel User</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Tables</li>
          <li class="breadcrumb-item active">Data</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <pre></pre>
                <a href="<?= site_url('alumni/user/inputuser') ?>" class="btn btn-success">Tambah User</a>
                <br><br>
              <div class="table-responsive">

              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">No</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">Level</th>
                  </tr>
                </thead>
                <tbody>
                <?php 
                      $ms = 1;
                      foreach ($anjas as $key => $value) {
                          ?>
                  <tr>
                    <th scope="row"><?= $ms++ ?></th>
                    <td><img src="<?= base_url('assets_alumni/img/'.$value->foto);?>" width="45px" class="rounded-circle"></td>
                    <td><?= $value->username ?></td>
                    <td><?= $value->email ?></td>
                    <td><?= $value->level ?></td>
                  </tr>
                      <?php } ?>
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>
        </div>

        </div>
      </div>
    </section>
