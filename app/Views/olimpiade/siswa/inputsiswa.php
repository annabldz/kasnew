<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Siswa</h5>
    <form class="row g-3" action="<?= base_url('olimpiade/siswa/inputsave') ?>" method="POST" enctype="multipart/form-data">
      
      <div class="col-12">
        <label for="file" class="form-label">Foto</label>
        <input type="file" class="form-control" id="file" name="file" accept="image/*" required>
      </div>

      <div class="col-12">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
      </div>

      <div class="col-12">
        <label for="nis" class="form-label">NIS</label>
        <input type="text" class="form-control" id="nis" name="nis" required>
      </div>

      <div class="col-12">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required>
      </div>

      <div class="col-12">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <div class="col-12">
        <label for="sekolah" class="form-label">Sekolah</label>
        <select name="sekolah" id="sekolah" class="form-control" required>
          <option value="">-- Pilih Sekolah --</option>
          <?php foreach ($sekolah as $s): ?>
            <option value="<?= $s->id_sekolah ?>"><?= $s->nama_sekolah ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12">
        <label for="rombel" class="form-label">Rombel</label>
        <select name="rombel" id="rombel" class="form-control" required>
          <option value="">-- Pilih Rombel --</option>
        </select>
      </div>

      <div class="text-center">
        <input type="hidden" name="user" id="user">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>
    </form>
  </div>
</div>

<!-- jQuery -->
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
</script>
