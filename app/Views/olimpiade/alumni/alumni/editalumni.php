<div id="content">

<div class="pagetitle">
  <h1>Edit Alumni</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Tables</li>
      <li class="breadcrumb-item active">Data</li>
    </ol>
  </nav>
</div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Alumni</h5>
          <form class="row g-3" id="editAlumniForm" action="/alumni/alumni/savealumni" method="POST" enctype="multipart/form-data" >

            <div class="col-12">
              <label for="nama" class="form-label">Nama Alumni</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?= $anjas->nama_siswa ?>">
            </div>

            <div class="col-12">
              <label for="nis" class="form-label">NIS</label>
              <input type="number" class="form-control" id="nis" name="nis" value="<?= $anjas->nis ?>">
            </div>

            <div class="col-12">
              <label for="jurusan" class="form-label">Jurusan</label>
              <select class="form-control" name="jurusan" required>
                <option value="">Pilih Jurusan</option>
                <option value="5" <?= ($anjas->jurusan == '5') ? 'selected' : '' ?>>SMP Permata Harapan</option>

                <option value="2" <?= ($anjas->jurusan == '2') ? 'selected' : '' ?>>Rekayasa Perangkat Lunak</option>

                <option value="4" <?= ($anjas->jurusan == '4') ? 'selected' : '' ?>>Bisnis Daring Pemasaran</option>
                <option value="3" <?= ($anjas->jurusan == '3') ? 'selected' : '' ?>>Akuntansi dan Lembaga Keuangan</option>
              </select>
            </div>

            <div class="col-12">
              <label for="tahun" class="form-label">Tahun Lulusan</label>
              <input type="text" class="form-control" id="tahun" name="tahun" value="<?= $anjas->tahun_lulusan ?>">
            </div>
            <div class="col-12">
              <label for="email" class="form-label">Email</label>
              <input type="text" class="form-control" id="email" name="email" value="<?= $anjas->email ?>">
            </div>

            <div class="col-12">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak diubah">
            </div>
            <div class="col-12">
              <label for="tempat" class="form-label">Tempat Lahir</label>
              <input type="text" class="form-control" id="tempat" name="tempat" value="<?= $anjas->tempat_lahir ?>">
            </div>

            <div class="col-12">
              <label for="tanggal" class="form-label">Tanggal Lahir</label>
              <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= $anjas->tanggal_lahir ?>">
            </div>

            <div class="col-12">
              <label for="alamat" class="form-label">Alamat</label>
              <input type="text" class="form-control" id="alamat" name="alamat" value="<?= $anjas->alamat ?>">
            </div>

            <div class="col-12">
              <label for="nomor" class="form-label">No HP</label>
              <input type="text" class="form-control" id="nomor" name="nomor" value="<?= $anjas->no_hp ?>">
            </div>
            <div class="col-12">
              <label>Status Pendidikan</label><br>
              <input type="radio" name="status_pendidikan" value="SMA" id="sma" <?= ($anjas->status_pendidikan == 'SMA') ? 'checked' : '' ?>> SMA
              <input type="radio" name="status_pendidikan" value="SMK" id="smk" <?= ($anjas->status_pendidikan == 'SMK') ? 'checked' : '' ?>> SMK
              <input type="radio" name="status_pendidikan" value="Kuliah" id="kuliah" <?= ($anjas->status_pendidikan == 'Kuliah') ? 'checked' : '' ?>> Kuliah
              <input type="radio" name="status_pendidikan" value="Tidak" id="tidak" <?= ($anjas->status_pendidikan == 'Tidak') ? 'checked' : '' ?>> Tidak
            </div>

            <div id="tempatSMADiv" style="display: none; margin-top: 10px;">
              <label>Tempat SMA:</label>
              <input type="text" name="tempat_sma" class="form-control" value="<?= ($anjas->status_pendidikan == 'SMA') ? $anjas->tempat_pendidikan : '' ?>">
            </div>

            <div id="tempatSMKDiv" style="display: none; margin-top: 10px;">
              <label>Tempat SMK:</label>
              <input type="text" name="tempat_smk" class="form-control" value="<?= ($anjas->status_pendidikan == 'SMK') ? $anjas->tempat_pendidikan : '' ?>">
            </div>

            <div id="tempatKuliahDiv" style="display: none; margin-top: 10px;">
              <label>Tempat Kuliah:</label>
              <input type="text" name="tempat_kuliah" class="form-control" value="<?= ($anjas->status_pendidikan == 'Kuliah') ? $anjas->tempat_pendidikan : '' ?>">
            </div>

            <!-- Status Bekerja -->
            <div class="col-12 mt-2">
              <label>Status Bekerja</label><br>
              <input type="radio" name="bekerja" value="Iya" id="bekerjaIya" <?= ($anjas->bekerja == 'Iya') ? 'checked' : '' ?>> Iya
              <input type="radio" name="bekerja" value="Tidak" id="bekerjaTidak" <?= ($anjas->bekerja == 'Tidak') ? 'checked' : '' ?>> Tidak
            </div>
            <div id="tempatBekerjaDiv" style="display: none; margin-top: 10px;">
              <label>Tempat Bekerja:</label>
              <input type="text" name="tempat_bekerja" class="form-control" value="<?= $anjas->tempat_bekerja ?>">
            </div>

            <input type="hidden" name="id" value="<?= $anjas->id_siswa ?>">
            <input type="hidden" name="id_user" value="<?= $anjas->user ?>">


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

<script>


  document.querySelector('#editAlumniForm').addEventListener('submit', function (e) {
  e.preventDefault(); 
 
  if (cropper) {
    cropper.getCroppedCanvas().toBlob((blob) => {
      const fileInput = document.getElementById('file');
      const newFile = new File([blob], "cropped.png", { type: "image/png" });
      const dataTransfer = new DataTransfer();
      dataTransfer.items.add(newFile);
      fileInput.files = dataTransfer.files;

      const formData = new FormData(this);

      fetch('<?= base_url("alumni/alumni/savealumni") ?>', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        alert("Data berhasil diperbarui!");
        window.location.href = '<?= base_url("alumni/alumni") ?>'; 
      })
      .catch(error => {
        console.error('Error:', error);
        alert("Terjadi kesalahan saat memperbarui data.");
      });
    });
  }
});


</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const pendidikanRadios = document.querySelectorAll('input[name="status_pendidikan"]');
  const tempatSMADiv = document.getElementById('tempatSMADiv');
  const tempatSMKDiv = document.getElementById('tempatSMKDiv');
  const tempatKuliahDiv = document.getElementById('tempatKuliahDiv');

  tempatSMADiv.style.display = "none";
  tempatSMKDiv.style.display = "none";
  tempatKuliahDiv.style.display = "none";

  const selectedPendidikan = document.querySelector('input[name="status_pendidikan"]:checked');
  if (selectedPendidikan) {
    if (selectedPendidikan.value === "SMA") {
      tempatSMADiv.style.display = "block";
    } else if (selectedPendidikan.value === "SMK") {
      tempatSMKDiv.style.display = "block";
    } else if (selectedPendidikan.value === "Kuliah") {
      tempatKuliahDiv.style.display = "block";
    }
  }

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

  const bekerjaRadios = document.querySelectorAll('input[name="bekerja"]');
  const tempatBekerjaDiv = document.getElementById('tempatBekerjaDiv');

  const selectedBekerja = document.querySelector('input[name="bekerja"]:checked');
  if (selectedBekerja && selectedBekerja.value === "Iya") {
    tempatBekerjaDiv.style.display = "block";
  } else {
    tempatBekerjaDiv.style.display = "none";
  }

  bekerjaRadios.forEach(radio => {
    radio.addEventListener('change', function () {
      if (this.value === "Iya") {
        tempatBekerjaDiv.style.display = "block";
      } else {
        tempatBekerjaDiv.style.display = "none";
      }
    });
  });

}); 
</script>
