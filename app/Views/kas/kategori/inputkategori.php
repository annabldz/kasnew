
<div class="card">
            <div class="card-body">
              <h5 class="card-title">Input Kategori</h5>
              <form class="row g-3" action="<?= base_url('kas/kategori/inputsave')?>" method="POST" enctype="multipart/form-data" >
                <div class="col-12" id="kelasWrapper" >
                  <label for="ibadah">Jenis Rumah Ibadah:</label>
                  <select name="ibadah" id="ibadah" class="form-control" required>
                    <option value="">-- Pilih Jenis Rumah Ibadah --</option>
                    <?php foreach ($ibadah as $k): ?>
                      <option value="<?= $k->id_rumah ?>"><?= $k->nama ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12">
                  <label for="nama" class="form-label">Nama Kategori</label>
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


