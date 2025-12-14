<form class="row g-3" id="editTransaksiForm" action="<?= base_url('kas/transaksi/editsave') ?>" method="POST" enctype="multipart/form-data">

  <!-- RUMAH IBADAH -->
  <div class="col-12">
    <label for="ibadah" class="form-label">Pilih Rumah Ibadah:</label>
    <select class="form-control" name="ibadah" id="ibadah" required>
      <option value="">-- Pilih Rumah Ibadah --</option>
      <?php foreach ($ibadah as $r): ?>
        <option value="<?= $r->id_rumah ?>" <?= $r->id_rumah == $love->id_rumah ? 'selected' : '' ?>>
          <?= $r->nama ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- KOTA -->
  <div class="col-12">
    <label for="kota" class="form-label">Pilih Kota:</label>
    <select class="form-control" name="kota" id="kota" required>
      <option value="">-- Pilih Kota --</option>
      <?php foreach ($kota as $k): ?>
        <option value="<?= $k->id_kota ?>" <?= $k->id_kota == $love->id_kota ? 'selected' : '' ?>>
          <?= $k->nama_kota ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- CABANG -->
  <div class="col-12">
    <label for="cabang" class="form-label">Pilih Cabang:</label>
    <select class="form-control" name="cabang" id="cabang" required>
      <option value="">-- Pilih Cabang --</option>
      <?php foreach ($cabang as $c): ?>
        <option value="<?= $c->id_cabang ?>" <?= $c->id_cabang == $love->id_cabang ? 'selected' : '' ?>>
          <?= $c->nama_cabang ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- TANGGAL -->
  <div class="col-12">
    <label for="tanggal" class="form-label">Tanggal:</label>
    <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= $love->tanggal ?>" required>
  </div>

  <!-- KATEGORI -->
  <div class="col-12">
    <label for="id_kategori" class="form-label">Pilih Kategori:</label>
    <select class="form-control" name="id_kategori" id="id_kategori" required>
      <option value="">-- Pilih Kategori --</option>
      <?php foreach ($kategori as $k): ?>
        <option value="<?= $k->id_kategori ?>" <?= $k->id_kategori == $love->id_kategori ? 'selected' : '' ?>>
          <?= $k->nama_kategori ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- JENIS -->
  <div class="col-12">
    <label for="jenis">Jenis</label>
    <select name="jenis" id="jenis" class="form-control" required>
      <option value="">-- Pilih Jenis --</option>
      <option value="Pemasukan" <?= ($love->jenis == 'Pemasukan') ? 'selected' : '' ?>>Pemasukan</option>
      <option value="Pengeluaran" <?= ($love->jenis == 'Pengeluaran') ? 'selected' : '' ?>>Pengeluaran</option>
    </select>
  </div>

  <!-- KETERANGAN -->
  <div class="col-12">
    <label for="keterangan" class="form-label">Keterangan:</label>
    <input type="text" class="form-control" id="keterangan" name="keterangan" value="<?= $love->keterangan ?>" required>
  </div>

  <!-- JUMLAH -->
  <div class="col-12">
    <label for="jumlah" class="form-label">Jumlah (Rp):</label>
    <input type="text" class="form-control" id="jumlah" name="jumlah" value="Rp <?= number_format($love->jumlah, 0, ',', '.') ?>" required>
  </div>

  <input type="hidden" name="id" value="<?= $love->id_transaksi ?>">

  <div class="text-center">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <button type="reset" class="btn btn-secondary">Reset</button>
  </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
  // Saat rumah ibadah diganti
  $('#ibadah').change(function() {
    const id_rumah = $(this).val();
    $('#kota').html('<option value="">Memuat...</option>');
    $('#cabang').html('<option value="">-- Pilih Cabang --</option>');
    $('#kategori').html('<option value="">-- Pilih Kategori --</option>');

    if (id_rumah) {
      // get kota by rumah
      $.get("<?= base_url('kas/transaksi/getKotaByRumah') ?>/" + id_rumah, function(data) {
        let options = '<option value="">-- Pilih Kota --</option>';
        data.forEach(k => options += `<option value="${k.id_kota}">${k.nama_kota}</option>`);
        $('#kota').html(options);
      });

      // get kategori by rumah
      $.get("<?= base_url('kas/transaksi/getKategoriByRumah') ?>/" + id_rumah, function(data) {
        let options = '<option value="">-- Pilih Kategori --</option>';
        data.forEach(k => options += `<option value="${k.id_kategori}">${k.nama_kategori}</option>`);
        $('#kategori').html(options);
      });
    }
  });

  // Saat kota diganti
  $('#kota').change(function() {
    const id_kota = $(this).val();
    const id_rumah = $('#ibadah').val();
    $('#cabang').html('<option value="">Memuat...</option>');
    if (id_kota && id_rumah) {
      $.get("<?= base_url('kas/transaksi/getCabangByKota') ?>/" + id_kota + "/" + id_rumah, function(data) {
        let options = '<option value="">-- Pilih Cabang --</option>';
        data.forEach(c => options += `<option value="${c.id_cabang}">${c.nama_cabang}</option>`);
        $('#cabang').html(options);
      });
    }
  });

  // Format Rupiah
  const inputJumlah = document.getElementById('jumlah');
  inputJumlah.addEventListener('keyup', function(e) {
    this.value = formatRupiah(this.value);
  });

  function formatRupiah(angka) {
    let number_string = angka.replace(/[^,\d]/g, '').toString();
    let split = number_string.split(',');
    let sisa  = split[0].length % 3;
    let rupiah  = split[0].substr(0, sisa);
    let ribuan  = split[0].substr(sisa).match(/\d{3}/gi);
    if (ribuan) {
      let separator = sisa ? '.' : '';
      rupiah += separator + ribuan.join('.');
    }
    return 'Rp ' + (split[1] !== undefined ? rupiah + ',' + split[1] : rupiah);
  }
});
</script>
