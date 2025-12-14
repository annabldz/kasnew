
<div class="container mt-4">
    <h3>Tambah Paket Soal</h3>

    <form action="<?= base_url('olimpiade/paket/store') ?>" method="post">
        <div class="mb-3">
            <label for="nama_paket" class="form-label">Nama Paket</label>
            <input type="text" name="nama_paket" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
           <select name="kelas" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                <?php foreach ($kelas as $k): ?>
                    <option value="<?= $k->id_kelas ?>">Kelas <?= $k->tingkat ?></option>
                <?php endforeach; ?>
            </select>

        </div>


        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>