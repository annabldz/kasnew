<div class="container mt-4">
  <div class="pagetitle">
  <h3>Tambah Soal - <?= esc($mapel->nama_mapel) ?></h3>
</div>
  <form method="post" action="<?= base_url('olimpiade/soal/inputsave/' . $mapel->id_mapel) ?>">
    <div class="mb-3">
      <label>Pertanyaan</label>
      <textarea name="pertanyaan" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label>Opsi A</label>
      <input type="text" name="opsi_a" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Opsi B</label>
      <input type="text" name="opsi_b" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Opsi C</label>
      <input type="text" name="opsi_c" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Opsi D</label>
      <input type="text" name="opsi_d" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jawaban Benar</label>
      <select name="jawaban_benar" class="form-control" required>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Kelas</label>
      <select name="kelas" class="form-control" required>
        <option value="">-- Pilih Kelas --</option>
        <?php foreach ($kelas as $k): ?>
          <option value="<?= $k->id_kelas ?>"><?= $k->tingkat ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Tingkat</label>
      <select name="tingkat" class="form-control" required>
        <option value="Mudah">Mudah</option>
        <option value="Sedang">Sedang</option>
        <option value="Sulit">Sulit</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Soal</button>
  </form>
</div>
