<form action="<?= base_url('olimpiade/siswa/editsave/' . $love->id_siswa) ?>" method="POST" enctype="multipart/form-data">

  <div class="col-12">
    <label for="file" class="form-label">Foto</label>
    <input type="file" class="form-control" id="file" name="file" accept="image/*">
    <small>*Kosongkan jika tidak ingin mengganti foto</small>
  </div>

  <div class="col-12">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" class="form-control" id="nama" name="nama" required value="<?= esc($love->nama) ?>">
  </div>

  <div class="col-12">
    <label for="nis" class="form-label">NIS</label>
    <input type="text" class="form-control" id="nis" name="nis" required value="<?= esc($love->nis) ?>">
  </div>

  <div class="col-12">
    <label for="username" class="form-label">Username</label>
    <input type="text" class="form-control" id="username" name="username" required value="<?= esc($love->username) ?>">
  </div>

  <div class="col-12">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control" id="password" name="password">
    <small>*Kosongkan jika tidak ingin mengganti password</small>
  </div>

  <div class="col-12">
    <label for="sekolah" class="form-label">Sekolah</label>
    <select name="sekolah" id="sekolah" class="form-control" required>
      <option value="">-- Pilih Sekolah --</option>
      <?php foreach ($sekolah as $s): ?>
        <option value="<?= $s->id_sekolah ?>" <?= ($love->id_sekolah == $s->id_sekolah) ? 'selected' : '' ?>>
          <?= esc($s->nama_sekolah) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-12">
    <label for="rombel" class="form-label">Rombel</label>
    <select name="rombel" id="rombel" class="form-control" required>
      <option value="">-- Pilih Rombel --</option>
      <?php foreach ($rombel as $r): ?>
        <option value="<?= $r->id_rombel ?>" <?= ($love->id_rombel == $r->id_rombel) ? 'selected' : '' ?>>
          <?= esc($r->nama_rombel) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="text-center">
    <input type="hidden" name="id" value="<?= $love->id_siswa ?>">
    <input type="hidden" name="id_user" value="<?= $love->id_user ?>">

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= base_url('olimpiade/siswa') ?>" class="btn btn-secondary">Kembali</a>
  </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $('#sekolah').change(function () {
      var id_sekolah = $(this).val();
      $('#rombel').html('<option>Loading...</option>');

      $.ajax({
        url: "<?= base_url('olimpiade/siswa/getRombelBySekolah') ?>",
        method: "POST",
        data: { id_sekolah: id_sekolah },
        success: function (data) {
          $('#rombel').html(data);
        }
      });
    });
  });
  var selectedSekolah = '<?= $love->id_sekolah ?>';
var selectedRombel = '<?= $love->id_rombel ?>';

if (selectedSekolah) {
  $.ajax({
    url: "<?= base_url('olimpiade/siswa/getRombelBySekolah') ?>",
    method: "POST",
    data: { id_sekolah: selectedSekolah },
    success: function (data) {
      $('#rombel').html(data);
      $('#rombel').val(selectedRombel); // set rombel terpilih
    }
  });
}

</script>
