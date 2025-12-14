<form class="row g-3" id="editRombelForm" action="<?= base_url('olimpiade/rombel/editsave') ?>" method="POST" enctype="multipart/form-data">

  <!-- Sekolah -->
  <div class="col-12">
    <label for="sekolah">Sekolah</label>
    <select name="sekolah" id="sekolah" class="form-control" required>
      <option value="">-- Pilih Sekolah --</option>
      <?php foreach ($sekolah as $s): ?>
        <option value="<?= $s->id_sekolah ?>" <?= $love->id_sekolah == $s->id_sekolah ? 'selected' : '' ?>>
          <?= $s->nama_sekolah ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- Kelas -->
  <div class="col-12" id="kelasWrapper" style="display: none;">
    <label for="id_kelas" class="form-label">Pilih Kelas:</label>
    <select class="form-control" name="id_kelas" id="id_kelas" required>
      <option value="">-- Pilih Kelas --</option>
      <?php foreach ($kelas as $k): ?>
        <option value="<?= $k->id_kelas ?>" <?= $k->id_kelas == $love->id_kelas ? 'selected' : '' ?>>
          Tingkat <?= $k->tingkat ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- Nama Rombel -->
  <div class="col-12" id="namaKelasWrapper" style="display: none;">
    <label for="nama" class="form-label">Nama Rombel:</label>
    <input type="text" class="form-control" id="nama" name="nama" value="<?= $love->nama_rombel ?>">
  </div>

  <!-- Hidden Input -->
<input type="hidden" name="id" value="<?= $love->id_rombel ?>">
  <input type="hidden" name="id_sekolah_lama" value="<?= $love->id_sekolah ?>">
  <input type="hidden" name="id_kelas_lama" value="<?= $love->id_kelas ?>">

  <div class="text-center">
    <button type="submit" class="btn btn-primary">Submit</button>
    <button type="reset" class="btn btn-secondary">Reset</button>
  </div>
</form>

<script>
  const sekolah = document.getElementById('sekolah');
  const kelasWrapper = document.getElementById('kelasWrapper');
  const namaKelasWrapper = document.getElementById('namaKelasWrapper');
  const namaInput = document.getElementById('nama');
  const kelas = document.getElementById('id_kelas');

  function updateVisibility() {
    const sekolahSelected = sekolah.value !== "";
    const kelasSelected = kelas.value !== "";

    kelasWrapper.style.display = sekolahSelected ? 'block' : 'none';
    namaKelasWrapper.style.display = (sekolahSelected && kelasSelected) ? 'block' : 'none';

    namaInput.required = sekolahSelected && kelasSelected;
  }

  sekolah.addEventListener('change', updateVisibility);
  kelas.addEventListener('change', updateVisibility);

  // Trigger visibility on load in case of edit mode
  window.addEventListener('DOMContentLoaded', updateVisibility);
</script>
