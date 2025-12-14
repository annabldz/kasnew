<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Data Cabang Rumah Ibadah</h5>
    <form class="row g-3" action="<?= base_url('kas/cabang/inputsave')?>" method="POST" enctype="multipart/form-data">

      <div class="col-12" id="kelasWrapper" >
        <label for="rumah">Jenis Rumah Ibadah:</label>
        <select name="rumah" id="rumah" class="form-control" required>
          <option value="">-- Pilih Jenis Rumah Ibadah --</option>
          <?php foreach ($ibadah as $k): ?>
            <option value="<?= $k->id_rumah ?>"><?= $k->nama ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    
      <div class="col-12" id="kelasWrapper" >
        <label for="kota">Kota:</label>
        <select name="kota" id="kota" class="form-control" required>
          <option value="">-- Pilih Kota --</option>
          <?php foreach ($kota as $k): ?>
            <option value="<?= $k->id_kota ?>"><?= $k->nama_kota ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12" id="namaKelasWrapper" >
        <label for="nama" class="form-label">Nama Cabang</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
      </div>

      <div class="col-12" id="namaKelasWrapper" >
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="alamat" name="alamat" required>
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
  const jumlahInput = document.getElementById('jumlah');

  jumlahInput.addEventListener('keyup', function(e) {
    let angka = this.value.replace(/[^,\d]/g, '');
    let split = angka.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
      let separator = sisa ? '.' : '';
      rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    this.value = 'Rp ' + rupiah;
  });

  document.querySelector("form").addEventListener("submit", function(e) {
    let raw = jumlahInput.value.replace(/[^0-9]/g, ""); 
    jumlahInput.value = raw; // misalnya 100000
  });
</script>
