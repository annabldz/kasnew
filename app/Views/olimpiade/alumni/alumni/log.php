<div class="pagetitle">
      <h1>Tabel Log Activity</h1>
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
              <div class="table-responsive">
              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama User</th>
                    <th scope="col">Activity</th>
                    <th scope="col">Created At</th>
                    <th scope="col">IP Address</th>
                   
                  </tr>
                </thead>
                <tbody>
                <?php 
                      $ms = 1;
                      foreach ($anjas as $key => $value) {
                          ?>
                  <tr>
                    <th scope="row"><?= $ms++ ?></th>
                    <td><?= $value->username ?></td>
                    <td><?= $value->activity ?></td>
                    <td><?= $value->created_at ?></td>
                    <td><?= $value->ip_address ?></td>
                  </tr>
                      <?php } ?>
                </tbody>
              </table>

            </div>
          </div>
       </div>
        </div>
      </div>
    </section>
