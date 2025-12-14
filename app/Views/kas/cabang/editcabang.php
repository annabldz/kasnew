<form class="row g-3" id="editRombelForm" action="<?= base_url('kas/cabang/editsave') ?>" method="POST" enctype="multipart/form-data">

  <div class="col-12" id="kelasWrapper" >
    <label for="id_rumah" class="form-label">Pilih Jenis Rumah Ibadah:</label>
    <select class="form-control" name="id_rumah" id="id_rumah" required>
      <option value="">-- Pilih Rumah Ibadah --</option>
      <?php foreach ($ibadah as $k): ?>
        <option value="<?= $k->id_rumah ?>" <?= $k->id_rumah == $love->id_rumah ? 'selected' : '' ?>>
           <?= $k->nama ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-12" id="kelasWrapper" >
    <label for="id_kota" class="form-label">Pilih Kota:</label>
    <select class="form-control" name="id_kota" id="id_kota" required>
      <option value="">-- Pilih Kota --</option>
      <?php foreach ($kota as $k): ?>
        <option value="<?= $k->id_kota ?>" <?= $k->id_kota == $love->id_kota ? 'selected' : '' ?>>
           <?= $k->nama_kota ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-12" id="namaKelasWrapper" >
    <label for="nama" class="form-label">Nama Cabang:</label>
    <input type="text" class="form-control" id="nama" name="nama" value="<?= $love->nama_cabang ?>">
  </div>
  
  <div class="col-12" id="namaKelasWrapper" >
    <label for="alamat" class="form-label">Alamat:</label>
    <input type="text" class="form-control" id="alamat" name="alamat" value="<?= $love->alamat ?>">
  </div>


  <input type="hidden" name="id" value="<?= $love->id_cabang ?>">

  <div class="text-center">
    <button type="submit" class="btn btn-primary">Submit</button>
    <button type="reset" class="btn btn-secondary">Reset</button>
  </div>
</form>
<script>
  const inputJumlah = document.getElementById('jumlah');

  inputJumlah.addEventListener('keyup', function(e) {
    this.value = formatRupiah(this.value);
  });

  function formatRupiah(angka) {
    // hilangkan karakter selain angka
    let number_string = angka.replace(/[^,\d]/g, '').toString();
    let split = number_string.split(',');
    let sisa  = split[0].length % 3;
    let rupiah  = split[0].substr(0, sisa);
    let ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

    // tambahin titik ribuan
    if (ribuan) {
      let separator = sisa ? '.' : '';
      rupiah += separator + ribuan.join('.');
    }

    return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
  }
</script>
