<!-- Tambahkan di HEAD (sekali saja, jangan dobel) -->
<link href="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.css" rel="stylesheet">
<script src="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.js"></script>

<section class="section">
  <div class="row">
    <div class="card">
      <div class="card-body">
        <div class="col-lg-500 col-md-11 col-8 mx-auto">
          <h3 class="card-title">Edit Setting Web</h3>

          <form id="form-web" action="/web/saveweb" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Logo Web</label><br>
              <!-- Preview Image -->
              <img id="preview-logo-web" src="<?= base_url('assets/img/'.$mey->foto); ?>" style="max-width: 100%; display:block; margin-bottom:10px;">
              <input type="file" class="form-control" name="fotoweb" id="fotoweb" accept="image/*" onchange="previewLogoWeb(event)" required>
            </div>

            <div class="mb-3">
              <label for="namaweb" class="form-label">Nama Web</label>
              <input type="text" class="form-control" id="namaweb" name="namaweb" value="<?= $mey->nama ?>">
            </div>

            <input type="hidden" name="id" value="<?= $mey->id ?>">

            <button type="submit" class="btn btn-dark" onclick="return confirm('Apakah Anda yakin ingin menyimpan perubahan ini?')">Simpan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SCRIPT (di bawah body atau sebelum penutup </body>) -->
<script>
  let cropperWeb;
  const inputLogoWeb = document.getElementById('fotoweb');
  const previewWeb = document.getElementById('preview-logo-web');

  function previewLogoWeb(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
      previewWeb.src = e.target.result;
      previewWeb.style.display = 'block';

      if (cropperWeb) {
        cropperWeb.destroy();
      }

      cropperWeb = new Cropper(previewWeb, {
        aspectRatio: 1,
        viewMode: 1,
        guides: true,
        autoCropArea: 1,
        background: false,
        responsive: true,
        zoomable: true,
        movable: true,
        cropBoxResizable: true
      });
    };
    reader.readAsDataURL(file);
  }

  document.getElementById('form-web').addEventListener('submit', function (e) {
    if (cropperWeb) {
      e.preventDefault();
      cropperWeb.getCroppedCanvas().toBlob(function (blob) {
        const file = new File([blob], "cropped_logo.png", { type: "image/png" });
        const dt = new DataTransfer();
        dt.items.add(file);
        inputLogoWeb.files = dt.files;
        e.target.submit();
      });
    }
  });
</script>
