
<div class="card">
            <div class="card-body">
              <h5 class="card-title">Input User</h5>
              <form class="row g-3" action="<?= base_url('kas/user/inputsave')?>" method="POST" enctype="multipart/form-data" >
                <div class="col-12">
                  <label for="file" class="form-label">Foto</label>
 <input type="file" id="imageInput" name="file" class="form-control" accept="img/*">
                    <img id="previewImage" src="#" alt="Preview" class="img-fluid mt-2" style="max-width: 300px; display:none;">
                          <input type="hidden" id="croppedImage" name="cropped_image">                </div>
                <div class="col-12">
                  <label for="nama" class="form-label">Nama</label>
                  <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="col-12">
                  <label for="username" class="form-label">Username</label>
                  <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="col-12">
                     <label for="username" class="form-label">Password:</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="col-12">
                <label class="form-label">Level</label><br>
                <?php foreach ($level as $lvl): ?>
                    <div class="form-check">
                    <input class="form-check-input" type="radio" name="level" id="level<?= $lvl->id_level ?>" value="<?= $lvl->id_level ?>" required>
                    <label class="form-check-label" for="level<?= $lvl->id_level ?>"><?= $lvl->nama_level ?></label>
                    </div>
                <?php endforeach; ?>
                </div>

                <div class="text-center">
                  <input type="hidden" name="user" id="user">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form>

            </div>
          </div>



<!-- Modal Cropper -->
<div class="modal fade" id="cropperModal" tabindex="-1" aria-labelledby="cropperModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Crop Gambar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 500px; overflow: auto;">
        <div style="max-width: 100%; overflow: hidden;">
          <img id="cropperImage" src="#" style="max-width: 100%;" class="img-fluid">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="cropButton" class="btn btn-primary" data-bs-dismiss="modal">Crop & Preview</button>
      </div>
    </div>
  </div>
</div>

<script>
let cropper;
const imageInput = document.getElementById('imageInput');
const cropperImage = document.getElementById('cropperImage');
const previewImage = document.getElementById('previewImage');
const croppedImageInput = document.getElementById('croppedImage');

imageInput.addEventListener('change', function (e) {
  const file = e.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = function (event) {
    cropperImage.src = event.target.result;
    const modal = new bootstrap.Modal(document.getElementById('cropperModal'));
    modal.show();
  };
  reader.readAsDataURL(file);
});

document.getElementById('cropperModal').addEventListener('shown.bs.modal', function () {
  if (cropper) cropper.destroy();
  cropper = new Cropper(cropperImage, {
    aspectRatio: 1,
    viewMode: 1,
    autoCropArea: 1,
    responsive: true,
    scalable: true
  });
});

document.getElementById('cropButton').addEventListener('click', function () {
  const canvas = cropper.getCroppedCanvas({
    width: 300,
    height: 300,
    imageSmoothingQuality: 'high'
  });
  const dataURL = canvas.toDataURL('image/jpeg');
  previewImage.src = dataURL;
  previewImage.style.display = 'block';
  croppedImageInput.value = dataURL;
});

</script>
