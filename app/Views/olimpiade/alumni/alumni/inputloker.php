
<div class="card">
            <div class="card-body">
              <h5 class="card-title">Input Loker</h5>
              <form class="row g-3" method="post" action="<?= site_url('alumni/loker/saveloker') ?>">
              <div class="col-12">
                 <label class="form-label">Judul Loker</label><br>
                <input type="text" class="form-control" name="judul" required><br><br>
              </div>
              <div class="col-12">
        <label class="form-label">Nama Perusahaan</label><br>
        <input type="text" class="form-control" name="perusahaan" required><br><br>
        </div>
        <div class="col-12">
        <label class="form-label">Deskripsi Loker</label><br>
        <textarea name="deskripsi" class="form-control" rows="2" required></textarea><br><br>
        </div>
        <div class="col-12">
        <label class="form-label">Contact Person (No. WA)</label><br>
        <input type="text" class="form-control" name="contact" required><br><br>
        </div>
        <div class="text-center">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= site_url('alumni/loker') ?>" class="btn btn-warning" >Kembali ke List Loker</a>
        </div>
    </form>

    <br>
   
</body>
</html>
