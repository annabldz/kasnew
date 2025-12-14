<div class="pagetitle">
      <h1>Tabel Website</h1>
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
                    <li class="list-group-item border-0 ps-0 pt-0 text-sm">
                        <strong class="text-dark">Foto Web:</strong> &nbsp; <img src="<?= base_url('assets/img/'.$mey->foto);?>"  class="img-thumbnail" style="width: 150px; height: 150px;">
                        </li>
                        <pre></pre>

                    <li class="list-group-item border-0 ps-0 pt-0 text-sm">
                        <strong class="text-dark">Nama Web:</strong> &nbsp; <?= $mey->nama ?>
                        </li>
                        <pre></pre>

                  </ul>
                  <div class="col d-flex align-items-end" class="form-control">
                      <a href="<?= base_url('web/editweb/'.$mey->id)?>" class="btn btn-primary"
                      onclick="return confirm('Apakah Anda yakin ingin mengedit setting web?')">
                        Edit Website</a>
                  </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>