<div id="content">

<div class="pagetitle">
  <h1>Edit Kategori</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Tables</li>
      <li class="breadcrumb-item active">Edit Kategori</li>
    </ol>
  </nav>
</div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Kategori</h5>
          <form class="row g-3" id="editAlumniForm" action="<?=base_url('kas/kategori/editsave')?>" method="POST" enctype="multipart/form-data" >

            <div class="col-12" id="kelasWrapper" >
              <label for="ibadah" class="form-label">Pilih Jenis Rumah Ibadah:</label>
              <select class="form-control" name="ibadah" id="ibadah" required>
                <option value="">-- Pilih Rumah Ibadah --</option>
                <?php foreach ($ibadah as $k): ?>
                  <option value="<?= $k->id_rumah ?>" <?= $k->id_rumah == $love->id_rumah ? 'selected' : '' ?>>
                    <?= $k->nama ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label for="nama" class="form-label">Nama Kategori:</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?= $love->nama_kategori ?>">
            </div>

           
            <input type="hidden" name="id" value="<?= $love->id_kategori ?>">


            <div class="text-center">
              <button type="submit" class="btn btn-primary">Submit</button>
              <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>