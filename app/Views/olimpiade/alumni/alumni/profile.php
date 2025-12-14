<!-- Tambahkan di bagian <head> atau sebelum </body> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<!-- Bagian Profile -->
<div class="pagetitle">
  <h1>Profile</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Users</li>
      <li class="breadcrumb-item active">Profile</li>
    </ol>
  </nav>
</div>

<section class="section profile">
  <div class="row">
    <div class="col-xl-4">
      <div class="card">
        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
          <img src="<?= base_url('assets_alumni/img/'.$prof->foto);?>" alt="Profile" class="rounded-circle">
          <h2><?= $prof->nama_siswa?></h2>
          <h3><?= $prof->level?></h3>
        </div>
      </div>
    </div>

    <div class="col-xl-8">
      <div class="card">
        <div class="card-body pt-3">
          <ul class="nav nav-tabs nav-tabs-bordered">
            <li class="nav-item">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-photo">Change Photo</button>
            </li>
             <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button> 
            </li>
          </ul>

          <div class="tab-content pt-2">
            <div class="tab-pane fade show active profile-overview" id="profile-overview">
              <h5 class="card-title">Profile Details</h5>
              <div class="row"><div class="col-lg-3 col-md-4 label">Nama Lengkap</div><div class="col-lg-9 col-md-8"><?= $prof->nama_siswa?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">NIS</div><div class="col-lg-9 col-md-8"><?= $prof->nis?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Rombel</div><div class="col-lg-9 col-md-8"><?= isset($bels) && $bels ? $bels->nama_r : 'Belum diisi' ?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Jurusan</div><div class="col-lg-9 col-md-8"><?= $prof->jurusan?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Email</div><div class="col-lg-9 col-md-8"><?= $prof->email?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Tahun Lulusan</div><div class="col-lg-9 col-md-8"><?= $prof->tahun_lulusan?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Tempat Lahir</div><div class="col-lg-9 col-md-8"><?= $prof->tempat_lahir?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Tanggal Lahir</div><div class="col-lg-9 col-md-8"><?= $prof->tanggal_lahir?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Alamat</div><div class="col-lg-9 col-md-8"><?= $prof->alamat?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Nomor HP</div><div class="col-lg-9 col-md-8"><?= $prof->no_hp?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Status Pendidikan</div><div class="col-lg-9 col-md-8"><?= $prof->pendidikan?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Tempat Pendidikan</div><div class="col-lg-9 col-md-8"><?= $prof->tempat_pendidikan ? $prof->tempat_pendidikan : '-' ?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Status Bekerja</div><div class="col-lg-9 col-md-8"><?= $prof->bekerja?></div></div>
              <div class="row"><div class="col-lg-3 col-md-4 label">Tempat Bekerja</div>  <div class="col-lg-9 col-md-8"><?= $prof->tempat_bekerja ? $prof->tempat_bekerja : '-' ?></div></div>
            </div>

            <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
            <form action="<?= site_url('profile/update_profile') ?>" method="POST" enctype="multipart/form-data">
               <div class="row mb-3">
                      <label for="email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="email" type="text" class="form-control" id="email" value="<?= $prof->email ?>">
                      </div>
                    </div>
                  <div class="row mb-3">
                      <label for="alamat" class="col-md-4 col-lg-3 col-form-label">Alamat</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="alamat" type="text" class="form-control" id="alamat" value="<?= $prof->alamat ?>">
                      </div>
                    </div>
                    <div class="row mb-3">
                      <label for="nomor" class="col-md-4 col-lg-3 col-form-label">Nomor Handphone</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="nomor" type="number" class="form-control" id="nomor" value="<?= $prof->no_hp ?>">
                      </div>
                    </div>
                    <div class="row mb-3">
                      <label class="col-md-4 col-lg-3 col-form-label">Kelas Saat Ini</label>
                      <div class="col-md-8 col-lg-9">
                        <?php foreach ($rombel as $bel): ?>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="id_rombel" id="rombel_<?= $bel->id_rombel ?>" value="<?= $bel->id_rombel ?>"
                              <?= (isset($bels) && $bels->id_rombel == $bel->id_rombel) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="rombel_<?= $bel->id_rombel ?>">
                              <?= htmlspecialchars($bel->nama_r, ENT_QUOTES, 'UTF-8') ?>
                            </label>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    </div>
                <div class="row mb-3"><br>
                  <label class="col-md-4 col-lg-3 col-form-label">Status Pendidikan</label>
                  <div class="col-md-8 col-lg-9">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_pendidikan" value="SMA" id="sma" <?= ($prof->pendidikan == 'SMA') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="sma">SMA</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_pendidikan" value="SMK" id="smk" <?= ($prof->pendidikan == 'SMK') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="smk">SMK</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_pendidikan" value="Kuliah" id="kuliah" <?= ($prof->pendidikan == 'Kuliah') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="kuliah">Kuliah</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="status_pendidikan" value="Tidak" id="tidak" <?= ($prof->pendidikan == 'Tidak') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="tidak">Tidak</label>
                    </div>
                  </div>
                </div>

                <div class="row mb-3" id="tempatSMADiv" style="display: none;">
                  <label class="col-md-4 col-lg-3 col-form-label">Tempat SMA</label>
                  <div class="col-md-8 col-lg-9">
                    <input type="text" name="tempat_sma" class="form-control" value="<?= ($prof->pendidikan == 'SMA') ? $prof->tempat_pendidikan : '' ?>">
                  </div>
                </div>

                <div class="row mb-3" id="tempatSMKDiv" style="display: none;">
                  <label class="col-md-4 col-lg-3 col-form-label">Tempat SMK</label>
                  <div class="col-md-8 col-lg-9">
                    <input type="text" name="tempat_smk" class="form-control" value="<?= ($prof->pendidikan == 'SMK') ? $prof->tempat_pendidikan : '' ?>">
                  </div>
                </div>

                <div class="row mb-3" id="tempatKuliahDiv" style="display: none;">
                  <label class="col-md-4 col-lg-3 col-form-label">Tempat Kuliah</label>
                  <div class="col-md-8 col-lg-9">
                    <input type="text" name="tempat_kuliah" class="form-control" value="<?= ($prof->pendidikan == 'Kuliah') ? $prof->tempat_pendidikan : '' ?>">
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-md-4 col-lg-3 col-form-label">Status Bekerja</label>
                  <div class="col-md-8 col-lg-9">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="bekerja" value="Iya" id="bekerja_ya" <?= $prof->bekerja == 'Iya' ? 'checked' : '' ?>>
                      <label class="form-check-label" for="bekerja_ya">Iya</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="bekerja" value="Tidak" id="bekerja_tidak" <?= $prof->bekerja == 'Tidak' ? 'checked' : '' ?>>
                      <label class="form-check-label" for="bekerja_tidak">Tidak</label>
                    </div>
                  </div>
                </div>

                <div class="row mb-3" id="tempatBekerjaDiv" style="<?= $prof->bekerja == 'Iya' ? '' : 'display:none;' ?>">
                  <label class="col-md-4 col-lg-3 col-form-label">Tempat Bekerja</label>
                  <div class="col-md-8 col-lg-9">
                    <input type="text" name="tempat_bekerja" class="form-control" value="<?= $prof->tempat_bekerja ?>">
                  </div>
                </div>
                 <div class="mt-2 d-flex">
                      <button type="submit" class="btn btn-primary btn-sm me-2">
                        <i class="bi bi-upload"></i> Simpan
                      </button>
                    </div>
            </form>
         </div>
         <div class="tab-pane fade profile-edit pt-3" id="profile-photo">
            <form action="<?= site_url('alumni/profile/update_foto') ?>" method="POST" enctype="multipart/form-data">
              <div class="row mb-3">
                <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                <div class="col-md-8 col-lg-9">
                  <img src="<?= base_url('assets_alumni/img/'.$prof->foto);?>" alt="Profile" style="width: 210px; height: 135px; object-fit: cover;">
                  <div class="pt-2">
                    <input type="file" id="imageInput" name="foto" class="form-control" accept="image/*">
                    <img id="previewImage" src="#" alt="Preview" class="img-fluid mt-2" style="max-width: 300px; display:none;">
                    
                    <div class="mt-2 d-flex">
                      <button type="submit" class="btn btn-primary btn-sm me-2">
                        <i class="bi bi-upload"></i> Simpan
                      </button>
                      <?php if (!empty($prof->foto)): ?>
                        <a href="<?= site_url('alumni/profile/hapus_foto') ?>" class="btn btn-danger btn-sm">
                          <i class="bi bi-trash"></i> Hapus Foto
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </form>
         </div>
                <div class="tab-pane fade pt-3" id="profile-change-password">
                    <form action="<?= base_url('alumni/profile/changepassword') ?>" method="post">
                        <?php if (session()->getFlashdata('password_error')): ?>
                          <div class="alert alert-danger"><?= session()->getFlashdata('password_error'); ?></div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('password_success')): ?>
                          <div class="alert alert-success"><?= session()->getFlashdata('password_success'); ?></div>
                        <?php endif; ?>

                    <div class="row mb-3">
                      <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="password" type="password" class="form-control" id="currentPassword">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="newpassword" type="password" class="form-control" id="newPassword">
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="renewpassword" type="password" class="form-control" id="renewPassword">
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Change Password</button>
                    </div>
                  </form>

                </div>
          </div><!-- End Bordered Tabs -->
        </div>
      </div>
    </div>
  </div>
</section>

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
<?php if (session()->getFlashdata('password_error') || session()->getFlashdata('password_success')): ?>
    document.addEventListener('DOMContentLoaded', function () {
      const tabTrigger = document.querySelector('[data-bs-target="#profile-change-password"]');
      if (tabTrigger) {
        new bootstrap.Tab(tabTrigger).show();
      }
    });
  <?php endif; ?>

</script>
