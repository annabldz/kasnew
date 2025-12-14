<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Rancangan Anggaran</h5>
    <form class="row g-3" action="<?= base_url('kas/anggaran/inputsave')?>" method="POST" enctype="multipart/form-data">

      <!-- RUMAH IBADAH -->
      <div class="col-12">
        <label for="ibadah">Jenis Rumah Ibadah</label>
        <select name="ibadah" id="ibadah" class="form-control" required>
          <option value="">-- Pilih Jenis Rumah Ibadah --</option>
          <?php foreach ($ibadah as $k): ?>
            <option value="<?= $k->id_rumah ?>"><?= $k->nama ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- KOTA -->
      <div class="col-12">
        <label for="kota">Kota</label>
        <select name="kota" id="kota" class="form-control" required>
          <option value="">-- Pilih Kota --</option>
        </select>
      </div>

      <!-- CABANG -->
      <div class="col-12">
        <label for="cabang">Cabang</label>
        <select name="cabang" id="cabang" class="form-control" required>
          <option value="">-- Pilih Cabang --</option>
        </select>
      </div>

      <!-- KATEGORI -->
      <div class="col-12">
        <label for="kategori">Kategori</label>
        <select name="kategori" id="kategori" class="form-control" required>
          <option value="">-- Pilih Kategori --</option>
        </select>
      </div>

      <!-- TANGGAL -->
      <div class="col-12">
        <label for="periode" class="form-label">Periode</label>
        <input type="month" class="form-control" id="periode" name="periode" required>
      </div>

      <!-- JENIS -->
      <div class="col-12">
        <label for="jenis">Jenis</label>
        <select name="jenis" id="jenis" class="form-control" required>
          <option value="">-- Pilih Jenis --</option>
          <option value="Pemasukan">Pemasukan</option>
          <option value="Pengeluaran">Pengeluaran</option>
        </select>
      </div>

      <!-- KETERANGAN -->
      <div class="col-12">
        <label for="keterangan" class="form-label">Keterangan</label>
        <input type="text" class="form-control" id="keterangan" name="keterangan" required>
      </div>

      <!-- JUMLAH -->
      <div class="col-12">
        <label for="jumlah" class="form-label">Total Anggaran (Rp)</label>
        <input type="text" class="form-control" id="jumlah" name="jumlah" required>
      </div>

      <div class="text-center">
        <input type="hidden" name="user" id="user">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>
    </form>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  // Ketika pilih rumah ibadah
  $('#ibadah').change(function() {
    var id_rumah = $(this).val();

    // Reset dropdown
    $('#kota').html('<option value="">-- Pilih Kota --</option>');
    $('#cabang').html('<option value="">-- Pilih Cabang --</option>');
    $('#kategori').html('<option value="">-- Pilih Kategori --</option>');

    if (id_rumah) {
      // GET kota berdasarkan rumah ibadah
      $.get("<?= base_url('kas/anggaran/getKotaByRumah2') ?>/" + id_rumah, function(data) {
        data = JSON.parse(data);
        let options = '<option value="">-- Pilih Kota --</option>';
        data.forEach(function(k) {
          options += `<option value="${k.id_kota}">${k.nama_kota}</option>`;
        });
        $('#kota').html(options);
      });

      // GET kategori berdasarkan rumah ibadah
      $.get("<?= base_url('kas/anggaran/getKategoriByRumah2') ?>/" + id_rumah, function(data) {
        data = JSON.parse(data);
        let options = '<option value="">-- Pilih Kategori --</option>';
        data.forEach(function(k) {
          options += `<option value="${k.id_kategori}">${k.nama_kategori}</option>`;
        });
        $('#kategori').html(options);
      });
    }
  });

  // Ketika pilih kota
  $('#kota').change(function() {
    var id_kota = $(this).val();
    var id_rumah = $('#ibadah').val();

    $('#cabang').html('<option value="">Memuat...</option>');
    if (id_kota && id_rumah) {
      $.get("<?= base_url('kas/anggaran/getCabangByKota2') ?>/" + id_kota + "/" + id_rumah, function(data) {
        data = JSON.parse(data);
        let options = '<option value="">-- Pilih Cabang --</option>';
        data.forEach(function(c) {
          options += `<option value="${c.id_cabang}">${c.nama_cabang}</option>`;
        });
        $('#cabang').html(options);
      });
    }
  });

  // Format rupiah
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
    jumlahInput.value = raw;
  });
</script>
