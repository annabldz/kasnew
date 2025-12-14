<div class="container mt-4">
  <h3>Edit Paket Soal</h3>

  <form action="<?= base_url('olimpiade/paket/update/' . $paket['id_paket']) ?>" method="post">
    <div class="mb-3">
      <label for="nama_paket" class="form-label">Nama Paket</label>
      <input type="text" name="nama_paket" class="form-control" value="<?= esc($paket['nama_paket']) ?>" required>
    </div>

    <div class="mb-3">
    <label for="kelas" class="form-label">Kelas</label>
    <select name="kelas" class="form-select" required>
        <option value="">-- Pilih Kelas --</option>
        <?php foreach ($kelas as $k): ?>
        <option value="<?= $k->id_kelas ?>" <?= $k->id_kelas == $paket['kelas'] ? 'selected' : '' ?>>
            <?= esc($k->tingkat) ?>
        </option>
        <?php endforeach; ?>
    </select>
    </div>

    <div class="mb-3">
      <label for="deskripsi" class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control"><?= esc( $paket['deskripsi']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= base_url('olimpiade/paket') ?>" class="btn btn-secondary">Batal</a>
  </form>
</div>
