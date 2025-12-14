<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Rombel</h5>
    <form class="row g-3" action="<?= base_url('olimpiade/rombel/inputsave')?>" method="POST" enctype="multipart/form-data">

      <div class="col-12">
        <label for="sekolah">Sekolah</label>
        <select name="sekolah" id="sekolah" class="form-control" required>
          <option value="">-- Pilih Sekolah --</option>
          <?php foreach ($sekolah as $s): ?>
            <option value="<?= $s->id_sekolah ?>"><?= $s->nama_sekolah ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12" id="kelasWrapper" style="display: none;">
        <label for="kelas">Kelas</label>
        <select name="kelas" id="kelas" class="form-control" required>
          <option value="">-- Pilih Kelas --</option>
          <?php foreach ($kelas as $k): ?>
            <option value="<?= $k->id_kelas ?>"><?= $k->tingkat ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12" id="namaKelasWrapper" style="display: none;">
        <label for="nama" class="form-label">Nama Rombel</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
      </div>

      <div class="text-center">
        <input type="hidden" name="user" id="user">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>

    </form>
  </div>
</div>

<script>
  const sekolah = document.getElementById('sekolah');
  const kelasWrapper = document.getElementById('kelasWrapper');
  const namaKelasWrapper = document.getElementById('namaKelasWrapper');
  const namaInput = document.getElementById('nama');

  sekolah.addEventListener('change', function () {
    const value = this.value;

    if (value) {
      kelasWrapper.style.display = 'block';
    } else {
      kelasWrapper.style.display = 'none';
      namaKelasWrapper.style.display = 'none';
      namaInput.removeAttribute('required');
    }
  });

  const kelas = document.getElementById('kelas');
  kelas.addEventListener('change', function () {
    if (this.value) {
      namaKelasWrapper.style.display = 'block';
      namaInput.setAttribute('required', true);
    } else {
      namaKelasWrapper.style.display = 'none';
      namaInput.removeAttribute('required');
    }
  });
</script>
