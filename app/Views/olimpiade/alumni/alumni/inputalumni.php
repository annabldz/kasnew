<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Alumni</h5>
    <form class="row g-3" action="/alumni/alumni/saveialumni" method="POST" enctype="multipart/form-data" >
    <div class="col-12">
      <label for="file" class="form-label">Foto</label>
      <input type="file" class="form-control" id="file" name="file" accept="image/*" required>
      <div id="cropper-container" style="margin-top:10px; max-height: 500px; overflow: hidden; border: 1px solid #ccc;">
        <img id="imagePreview" style="max-width: 100%; display: none;" />
      </div>

      <!-- Preview Kecil -->
      <div style="margin-top:10px;">
        <strong>Preview Hasil:</strong>
        <div class="preview" style="width:100px; height:100px; border:1px solid #aaa; overflow:hidden;">
          <img id="croppedPreview" style="width:100%; display:block;" />
        </div>
      </div>
    </div>
      <div class="col-12">
        <label for="nama" class="form-label">Nama Alumni</label>
        <input type="text" class="form-control" id="nama" name="nama" required> 
      </div>
      <div class="col-12">
        <label for="nis" class="form-label">NIS</label>
        <input type="number" class="form-control" id="nis" name="nis" required>
      </div>
      <div class="col-12">
      <label>Kelas:</label><br>
          <?php foreach ($rombel as $bel): ?>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="id_rombel" value="<?= $bel->id_rombel ?>" required>
              <label class="form-check-label">  <?= htmlspecialchars($bel->nama_kelas . ' ' . $bel->nama_r, ENT_QUOTES, 'UTF-8') ?></label>
            </div>

          <?php endforeach; ?>
          </div>

      <div class="col-12">
        <label for="jurusan" class="form-label">Jurusan</label>
        <select class="form-control" name="jurusan">
          <option value="">Pilih Jurusan</option>
          <option value="5">SMP Permata Harapan</option>
          <option value="2">Rekayasa Perangkat Lunak</option>
          <option value="4">Bisnis Daring Pemasaran</option>
          <option value="3">Akuntansi dan Lembaga Keuangan</option>
        </select>
      </div>
      <div class="col-12">
        <label for="tahun" class="form-label">Tahun Ajaran</label>
        <input type="text" class="form-control" id="tahun" name="tahun">
      </div>
      <div class="col-12">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username">
      </div>
      <div class="col-12">
        <label>Password:</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <div class="col-12">
        <label for="mail" class="form-label">Email</label>
        <input type="email" class="form-control" id="mail" name="mail">
      </div>
      <!-- <div class="col-12">
        <label for="level" class="form-label">Level</label>
        <input type="text" class="form-control" id="level" name="level" value="Alumni">
      </div> -->
      <div class="col-12">
        <label for="tempat" class="form-label">Tempat Lahir</label>
        <input type="text" class="form-control" id="tempat" name="tempat">
      </div>
      <div class="col-12">
        <label for="tanggal" class="form-label">Tanggal Lahir</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal">
      </div>
      <div class="col-12">
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="alamat" name="alamat">
      </div>
      <div class="col-12">
        <label for="nomor" class="form-label">No HP</label>
        <input type="text" class="form-control" id="nomor" name="nomor">
      </div>
        <div class="col-12">
        <label >Status Pendidikan</label><br>
        <input type="radio" name="status_pendidikan" value="SMA" id="SMA"> SMA
        <input type="radio" name="status_pendidikan" value="SMK" id="SMK"> SMK
        <input type="radio" name="status_pendidikan" value="Kuliah" id="Kuliah"> Kuliah
        <input type="radio" name="status_pendidikan" value="Tidak" id="Tidak"> Tidak
      </div>
      <div id="tempatSMADiv" style="display: none; margin-top: 10px;">
        <label>Tempat SMA:</label>
        <input type="text" name="tempat_sma" class="form-control">
      </div>
      <div id="tempatSMKDiv" style="display: none; margin-top: 10px;">
        <label>Tempat SMK:</label>
        <input type="text" name="tempat_smk" class="form-control">
      </div>
      <div id="tempatKuliahDiv" style="display: none; margin-top: 10px;">
        <label>Tempat Kuliah:</label>
        <input type="text" name="tempat_kuliah" class="form-control">
      </div>


      <!-- Status Bekerja -->
      <div class="col-12 mt-2">
        <label>Status Bekerja</label><br>
        <input type="radio" name="bekerja" value="Iya" id="bekerjaIya"> Iya
        <input type="radio" name="bekerja" value="Tidak" id="bekerjaTidak"> Tidak
      </div>
      <div id="tempatBekerjaDiv" style="display: none; margin-top: 10px;">
        <label>Tempat Bekerja:</label>
        <input type="text" name="tempat_bekerja" class="form-control">
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>
    </form>
  </div>
</div>

<!-- CropperJS -->
<link rel="stylesheet" href="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.css"/>
<script src="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.js"></script>

<script>
  console.log("Script dimulai");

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

    pendidikanRadios.forEach(radio => {
      radio.addEventListener('change', function () {
        tempatSMADiv.style.display = "none";
        tempatSMKDiv.style.display = "none";
        tempatKuliahDiv.style.display = "none";

        if (this.value === "SMA") {
          tempatSMADiv.style.display = "block";
        } else if (this.value === "SMK") {
          tempatSMKDiv.style.display = "block";
        } else if (this.value === "Kuliah") {
          tempatKuliahDiv.style.display = "block";
        }
      });
    });
  });


    const bekerjaRadios = document.querySelectorAll('input[name="bekerja"]');
    const tempatBekerjaDiv = document.getElementById('tempatBekerjaDiv');

    bekerjaRadios.forEach(radio => {
      radio.addEventListener('change', function () {
        if (this.value === "Iya") {
          tempatBekerjaDiv.style.display = "block";
        } else {
          tempatBekerjaDiv.style.display = "none";
        }
      });
    });

</script>

