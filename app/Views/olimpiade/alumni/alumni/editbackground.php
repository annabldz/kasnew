<div class="container">
    <h2>Edit Background</h2>
    <form class="row g-3" id="form-web" action="<?= base_url('alumni/filter/savebackground') ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="fotoweb">Upload Background Image</label>
            <input type="file" id="fotoweb" name="background_image" class="form-control" accept="image/*" required>
        </div>

        <div class="form-group mt-3" style="display:none;" id="crop-container">
            <h5>Crop Image</h5>
            <img id="crop-preview" style="max-width: 100%; max-height: 500px;" alt="Preview untuk crop" />
        </div>

        <div class="form-group mt-3" style="display:none;" id="preview-result-container">
            <h5>Preview Hasil Crop</h5>
            <img id="preview-logo-web" style="max-width: 100%; max-height: 300px;" alt="Preview hasil crop" />
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary mt-3">Update Background</button>
        </div>
    </form>
</div>


<script>
  let cropperWeb;
  const inputLogoWeb = document.getElementById('fotoweb');
  const cropContainer = document.getElementById('crop-container');
  const previewCrop = document.getElementById('crop-preview');
  const previewResultContainer = document.getElementById('preview-result-container');
  const previewLogoWeb = document.getElementById('preview-logo-web');
  const formWeb = document.getElementById('form-web');

  inputLogoWeb.addEventListener('change', function (event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
      previewCrop.src = e.target.result;
      cropContainer.style.display = 'block';
      previewResultContainer.style.display = 'none';
      previewLogoWeb.src = '';

      if (cropperWeb) {
        cropperWeb.destroy();
      }

      cropperWeb = new Cropper(previewCrop, {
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
  });

  formWeb.addEventListener('submit', function (e) {
    if (!cropperWeb) {
      alert('Pilih dan crop gambar terlebih dahulu.');
      e.preventDefault();
      return;
    }
    e.preventDefault();

    // Ambil file dan tentukan type asli + ekstensi
    const originalFile = inputLogoWeb.files[0];
    const originalType = originalFile.type;
    const extension = originalType === 'image/png' ? 'png' : 'jpg';

    cropperWeb.getCroppedCanvas({
      width: 1280,
      height: 720,
      imageSmoothingQuality: 'high'
    }).toBlob(function (blob) {
      const croppedFile = new File([blob], `cropped_background.${extension}`, { type: originalType });

      const url = URL.createObjectURL(blob);
      previewLogoWeb.src = url;
      previewResultContainer.style.display = 'block';

      const dt = new DataTransfer();
      dt.items.add(croppedFile);
      inputLogoWeb.files = dt.files;

      setTimeout(() => {
        formWeb.submit();
      }, 1000);
    }, originalType);
  });
</script>
