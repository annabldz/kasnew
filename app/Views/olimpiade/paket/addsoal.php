

<div class="container mt-4">
    <?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>
  <h3>Tambah Soal ke Paket: <?= esc($paket['nama_paket']) ?></h3>

 <form action="<?= base_url('olimpiade/paket/insert_soal') ?>" method="post">
  <input type="hidden" name="id_paket" value="<?= $paket['id_paket'] ?>">

  <div id="soal-wrapper">
    <div class="soal-row mb-2 input-group">
      <select name="id_soal[]" class="form-select" required>
        <option value="">-- Pilih Soal --</option>
        <?php foreach ($soal as $s): ?>
          <option value="<?= $s['id_soal'] ?>"><?= esc($s['pertanyaan']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="button" class="btn btn-success btn-add ms-2">+</button>
    </div>
  </div>

  <button type="submit" class="btn btn-primary mt-3">Simpan Semua</button>
  <a href="<?= base_url('olimpiade/paket/detail/' . $paket['id_paket']) ?>" class="btn btn-secondary mt-3">Kembali</a>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const wrapper = document.getElementById('soal-wrapper');

  wrapper.addEventListener('click', function (e) {
    if (e.target.classList.contains('btn-add')) {
      const row = e.target.closest('.soal-row');

      // Clone row baru
      const clone = row.cloneNode(true);
      clone.querySelector('select').value = '';
      wrapper.appendChild(clone);

      updateButtons();
    } 
    else if (e.target.classList.contains('btn-remove')) {
      e.target.closest('.soal-row').remove();
      updateButtons();
    }
  });

  function updateButtons() {
    const rows = wrapper.querySelectorAll('.soal-row');

    rows.forEach((row, index) => {
      // Hapus semua tombol dulu
      row.querySelectorAll('button').forEach(btn => btn.remove());

      // Selalu ada tombol hapus (-)
      const removeBtn = document.createElement('button');
      removeBtn.type = 'button';
      removeBtn.className = 'btn btn-danger btn-remove ms-2';
      removeBtn.textContent = '-';
      row.appendChild(removeBtn);

      // Hanya di baris terakhir ada tombol tambah (+)
      if (index === rows.length - 1) {
        const addBtn = document.createElement('button');
        addBtn.type = 'button';
        addBtn.className = 'btn btn-success btn-add ms-2';
        addBtn.textContent = '+';
        row.appendChild(addBtn);
      }
    });
  }

  updateButtons();
});



</script>
