<div id="content">

<div class="pagetitle">
  <h1>Edit Data Rumah Ibadah</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Tables</li>
      <li class="breadcrumb-item active">Edit Data Rumah Ibadah</li>
    </ol>
  </nav>
</div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Data Rumah Ibadah</h5>
          <form class="row g-3" id="editAlumniForm" action="<?=base_url('kas/ibadah/editsave')?>" method="POST" enctype="multipart/form-data" >

            <div class="col-12">
              <label for="nama" class="form-label">Nama Rumah Ibadah:</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?= $love->nama ?>">
            </div>

           
            <input type="hidden" name="id" value="<?= $love->id_rumah ?>">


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