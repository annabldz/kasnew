
<style>
.switch {
  position: relative;
  display: inline-block;
  width: 46px;
  height: 24px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  background-color: #ccc;
  top: 0; left: 0; right: 0; bottom: 0;
  transition: .4s;
  border-radius: 24px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}

input:checked + .slider {
  background-color: #4CAF50;
}

input:checked + .slider:before {
  transform: translateX(22px);
}
</style>
<div class="card">
            <div class="card-body">
              <h5 class="card-title">Input Token</h5>
              <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form action="<?= base_url('olimpiade/token/save') ?>" method="post" id="form-token" >
<div class="form-group">
  <!-- Sekolah tetap tampil -->
  <label for="id_sekolah">Sekolah</label>
  <select name="id_sekolah" id="id_sekolah" onchange="loadRombel()" class="form-control" required>
    <option value="">-- Pilih Sekolah --</option>
    <?php foreach ($sekolah as $s): ?>
      <option value="<?= $s->id_sekolah ?>"><?= esc($s->nama_sekolah) ?></option>
    <?php endforeach ?>
  </select>
</div>

<div id="rombel-container" class="form-group" style="display:none">
  <label for="id_rombel">Rombel</label>
  <select name="id_rombel" id="id_rombel" onchange="loadPaketSoal()" class="form-control" required>
    <option value="">-- Pilih Rombel --</option>
  </select>
</div>

<div id="paket-container" class="form-group" style="display:none">
  <label for="id_paket">Paket Soal</label>
  <select name="id_paket" id="id_paket" onchange="showFormDetail()" class="form-control" required>
    <option value="">-- Pilih Paket Soal --</option>
  </select>
</div>

<!-- Semua yang di bawah ini akan disembunyikan sampai pilih paket soal -->
<div id="form-detail" style="display:none">
  <div class="form-group mt-3">
    <label for="kode_token">Kode Token</label>
    <div class="input-group">
      <input type="text" class="form-control" id="kode_token" name="kode_token" readonly>
      <div class="input-group-append">
        <button type="button" class="btn btn-secondary" onclick="generateToken()">Generate</button>
      </div>
    </div>
  </div>

  <div class="form-group">
    <label for="durasi">Durasi (menit)</label>
    <input type="number" class="form-control" id="durasi" name="durasi" required min="1">
  </div>

  <div class="form-group">
    <label for="aktif_dari">Aktif Dari</label>
    <input type="datetime-local" name="aktif_dari" id="aktif_dari" class="form-control" required>
  </div>

  <div class="form-group">
    <label for="aktif_sampai">Aktif Sampai</label>
    <input type="datetime-local" name="aktif_sampai" id="aktif_sampai" class="form-control" required>
  </div>

  <div class="form-group">
    <label for="metode_jawaban">Metode Jawaban</label>
    <select name="metode_jawaban" id="metode_jawaban" class="form-control" required>
      <option value="Select">Select</option>
      <option value="Kamera">Kamera</option>
    </select>
  </div>

  <div class="form-group">
    <label for="boleh_pilih">Izinkan Pilih Metode Jawaban</label><br>
    <label class="switch">
      <input type="checkbox" name="boleh_pilih" id="boleh_pilih" value="1">
      <span class="slider round"></span>
    </label>
  </div>
</div>
<pre></pre>
    <button type="submit" class="btn btn-primary">Simpan Token</button>

</form>
            </div></div>
<script>


document.getElementById('form-token').addEventListener('submit', function(e) {
  const kode = document.getElementById('kode_token').value.trim();
  const paket = document.getElementById('id_paket').value;
  const durasi = parseInt(document.getElementById('durasi').value);
  const aktifDariInput = document.getElementById('aktif_dari').value;
  const aktifSampaiInput = document.getElementById('aktif_sampai').value;

  let errorMsg = '';

  if (!kode) {
    errorMsg += 'Kode token harus diisi.\n';
  }

  if (!paket) {
    errorMsg += 'Paket soal harus dipilih.\n';
  }

  if (durasi <= 0 || isNaN(durasi)) {
    errorMsg += 'Durasi harus lebih dari 0.\n';
  }

  if (!aktifDariInput || !aktifSampaiInput) {
    errorMsg += 'Waktu aktif harus diisi.\n';
  } else {
    const aktifDari = new Date(aktifDariInput);
    const aktifSampai = new Date(aktifSampaiInput);

    if (aktifDari >= aktifSampai) {
      errorMsg += 'Waktu "Aktif Sampai" harus setelah "Aktif Dari".\n';
    }

    const selisihMenit = Math.floor((aktifSampai - aktifDari) / 60000); // 60000 ms = 1 menit
    if (durasi !== selisihMenit) {
      errorMsg += `Durasi (${durasi} menit) tidak sesuai dengan rentang waktu aktif (${selisihMenit} menit).\n`;
    }
  }

  if (errorMsg) {
    e.preventDefault();
    alert(errorMsg);
  }
});
</script>
<script>
function loadRombel() {
  const id_sekolah = document.getElementById('id_sekolah').value;
  document.getElementById('rombel-container').style.display = id_sekolah ? 'block' : 'none';
  document.getElementById('paket-container').style.display = 'none';
  document.getElementById('form-detail').style.display = 'none';

  if (!id_sekolah) return;

  fetch(`<?= base_url('olimpiade/token/getRombel') ?>/${id_sekolah}`)
    .then(res => res.json())
    .then(data => {
      const rombelSelect = document.getElementById('id_rombel');
      rombelSelect.innerHTML = '<option value="">-- Pilih Rombel --</option>';
      data.forEach(r => {
        rombelSelect.innerHTML += `<option value="${r.id_rombel}">${r.nama_rombel}</option>`;
      });
    })
    .catch(err => console.error('Error ambil rombel:', err));
}

function loadPaketSoal() {
  const id_rombel = document.getElementById('id_rombel').value;
  document.getElementById('paket-container').style.display = id_rombel ? 'block' : 'none';
  document.getElementById('form-detail').style.display = 'none';

  if (!id_rombel) return;

  fetch(`<?= base_url('olimpiade/token/getPaketSoal') ?>/${id_rombel}`)
    .then(res => res.json())
    .then(data => {
      const paketSelect = document.getElementById('id_paket');
      paketSelect.innerHTML = '<option value="">-- Pilih Paket Soal --</option>';
      data.forEach(p => {
        paketSelect.innerHTML += `<option value="${p.id_paket}">${p.nama_paket}</option>`;
      });
    })
    .catch(err => console.error('Error ambil paket soal:', err));
}


function showFormDetail() {
  const id_paket = document.getElementById('id_paket').value;
  document.getElementById('form-detail').style.display = id_paket ? 'block' : 'none';
}
</script>

<script>
  function generateToken() {
    const length = 6; // panjang token (misal: 6 karakter)
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let token = '';

    for (let i = 0; i < length; i++) {
      token += characters.charAt(Math.floor(Math.random() * characters.length));
    }

    document.getElementById('kode_token').value = token;
  }

  window.onload = function() {
  generateToken();
};

</script>
