<div class="pagetitle">
  <h1>Import Excel</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
      <li class="breadcrumb-item active">Import Excel</li>
    </ol>
  </nav>
</div>

<div class="card">
  <div class="card-body">
    <pre></pre>
    <a href="<?= base_url('alumni/import/download_excel') ?>" class="btn btn-success float-end">Download Template</a>
    <br><br>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('alumni/import/upload_excel') ?>" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="excel_file" class="form-label"><b>Upload File Excel</b></label>
        <input type="file" name="excel_file" id="excel_file" class="form-control" required>
      </div>
      <div class="mb-3">
        <button type="submit" class="btn btn-primary">Upload</button>
      </div>
    </form>
  </div>
</div>
