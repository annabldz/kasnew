<div class="card">
  <div class="card-body">
    <h2 class="card-title">Silakan Lengkapi Data Akun Anda</h2>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('alumni/profile/save_first_login') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <label>Email:</label><br>
      <input type="text" name="email" required class="form-control" value="<?= old('email') ?>"><br> 

      <label>Jurusan Saat ini (bukan setelah lulus):</label><br>
      <select class="form-control" name="jurusan" required>
        <option value="" disabled selected>Pilih Jurusan</option>
        <option value="5">SMP Permata Harapan</option>
        <option value="2">Rekayasa Perangkat Lunak</option>
        <option value="4">Bisnis Daring Pemasaran</option>
        <option value="3">Akuntansi dan Lembaga Keuangan</option>
      </select><br>

      <label>Password Baru:</label><br>
      <input type="password" name="password" class="form-control" required><br>

      <label>Foto Profil:</label><br>
      <input type="file" name="file" id="file" accept="image/*" class="form-control" required><br>

      <div id="cropper-container" style="margin-top:10px; max-height: 500px; overflow: hidden; border: 1px solid #ccc;">
        <img id="imagePreview" style="max-width: 100%; display: none;" />
      </div>

      <div style="margin-top:10px;">
        <strong>Preview Hasil:</strong><br>
        <div class="preview" style="width:100px; height:100px; border:1px solid #aaa; overflow:hidden;">
          <img id="croppedPreview" style="width:100%; display:block;" />
        </div><br>
      </div>

      <div class="col-12">
        <label>Melanjutkan Pendidikan ke</label><br>
        <input type="radio" name="status_pendidikan" value="SMA" id="sma" required> SMA
        <input type="radio" name="status_pendidikan" value="SMK" id="smk"> SMK
        <input type="radio" name="status_pendidikan" value="Kuliah" id="kuliah"> Kuliah
        <input type="radio" name="status_pendidikan" value="Tidak" id="tidak"> Tidak
      </div>

      <div id="tempatSMADiv" style="display: none; margin-top: 10px;">
        <label>Tempat SMA:</label>
        <input type="text" name="tempat_sma" class="form-control">
      </div>

      <div id="tempatSMKDiv" style="display: none; margin-top: 10px;">
        <label>Tempat SMK / Jurusan:</label>
        <input type="text" name="tempat_smk" class="form-control"> 
      </div>

      <div id="tempatKuliahDiv" style="display: none; margin-top: 10px;">
        <label>Tempat Kuliah / Jurusan:</label>
        <input type="text" name="tempat_kuliah" class="form-control">
      </div>

      <div class="col-12 mt-2">
        <label>Status Bekerja</label><br>
        <input type="radio" name="bekerja" value="Iya" id="bekerjaIya" required> Iya
        <input type="radio" name="bekerja" value="Tidak" id="bekerjaTidak"> Tidak
      </div>

      <div id="tempatBekerjaDiv" style="display: none; margin-top: 10px;">
        <label>Tempat Bekerja:</label>
        <input type="text" name="tempat_bekerja" class="form-control">
      </div>

      <br>
      <button type="submit" class="btn btn-success">Simpan</button>
    </form>
  </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.css"/>
<script src="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.js"></script>

<script>
  let cropper;
  const input = document.getElementById('file');
  const image = document.getElementById('imagePreview');
  const previewImage = document.getElementById('croppedPreview');

  input.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
      image.src = event.target.result;
      image.style.display = 'block';

      if (cropper) cropper.destroy();

      cropper = new Cropper(image, {
        aspectRatio: 1,
        viewMode: 2,
        autoCropArea: 0.8,
        guides: true,
        center: true,
        highlight: true,
        background: true,
        movable: false,
        zoomable: true,
        cropBoxMovable: true,
        cropBoxResizable: true,
        minContainerHeight: 400,
        crop(event) {
          const canvas = cropper.getCroppedCanvas({ width: 100, height: 100 });
          previewImage.src = canvas.toDataURL();
        }
      });
    };
    reader.readAsDataURL(file);
  });

  document.querySelector('form').addEventListener('submit', function (e) {
    if (cropper) {
      e.preventDefault();
      cropper.getCroppedCanvas().toBlob((blob) => {
        const fileInput = document.getElementById('file');
        const newFile = new File([blob], "cropped.png", { type: "image/png" });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(newFile);
        fileInput.files = dataTransfer.files;
        this.submit();
      });
    }
  });

  document.addEventListener("DOMContentLoaded", function () {
    const pendidikanRadios = document.querySelectorAll('input[name="status_pendidikan"]');
    const tempatSMADiv = document.getElementById('tempatSMADiv');
    const tempatSMKDiv = document.getElementById('tempatSMKDiv');
    const tempatKuliahDiv = document.getElementById('tempatKuliahDiv');
    const tempatSMAInput = document.querySelector('input[name="tempat_sma"]');
    const tempatSMKInput = document.querySelector('input[name="tempat_smk"]');
    const tempatKuliahInput = document.querySelector('input[name="tempat_kuliah"]');

    pendidikanRadios.forEach(radio => {
      radio.addEventListener('change', function () {
        tempatSMADiv.style.display = "none";
        tempatSMKDiv.style.display = "none";
        tempatKuliahDiv.style.display = "none";
        tempatSMAInput.required = false;
        tempatSMKInput.required = false;
        tempatKuliahInput.required = false;

        if (this.value === "SMA") {
          tempatSMADiv.style.display = "block";
          tempatSMAInput.required = true;
        } else if (this.value === "SMK") {
          tempatSMKDiv.style.display = "block";
          tempatSMKInput.required = true;
        } else if (this.value === "Kuliah") {
          tempatKuliahDiv.style.display = "block";
          tempatKuliahInput.required = true;
        }
      });
    });

    const bekerjaRadios = document.querySelectorAll('input[name="bekerja"]');
    const tempatBekerjaDiv = document.getElementById('tempatBekerjaDiv');
    const tempatBekerjaInput = document.querySelector('input[name="tempat_bekerja"]');

    bekerjaRadios.forEach(radio => {
      radio.addEventListener('change', function () {
        if (this.value === "Iya") {
          tempatBekerjaDiv.style.display = "block";
          tempatBekerjaInput.required = true;
        } else {
          tempatBekerjaDiv.style.display = "none";
          tempatBekerjaInput.required = false;
        }
      });
    });
  });
</script>
