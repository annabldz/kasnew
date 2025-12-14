<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
 
  <title><?= $mey->nama?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="<?= base_url('assets_kas/img/'.$mey->foto);?>" style="border-radius: 50px;" rel="icon">
  <link href="<?= base_url('assets_olimpiade/img/apple-touch-icon.png')?>" rel="apple-touch-icon">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <link href="<?= base_url('assets_kas/vendor/bootstrap/css/bootstrap.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_kas/vendor/bootstrap-icons/bootstrap-icons.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_kas/vendor/boxicons/css/boxicons.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_kas/vendor/quill/quill.snow.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_kas/vendor/quill/quill.bubble.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_kas/vendor/remixicon/remixicon.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_kas/vendor/simple-datatables/style.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_kas/css/style.css')?>" rel="stylesheet">

</head>

<body>

  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="#" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
        <span class="d-none d-lg-block"><?= $mey->nama?></span>
      </a>
    </div>
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">


          <?php if(!session()->get('isLoggedIn')): ?>
            <a href="<?= base_url('kas/login') ?>" class="btn btn-primary">Login</a>
          <?php else: ?>
            <pre></pre>
            <a href="<?= base_url('kas/halaman') ?>" class="btn btn-success me-2 mb-3">
              <i class="bi bi-house-door"></i> Kembali ke View Admin
            </a>
            <a href="<?= base_url('kas/laporan/excel?start='.$start.'&end='.$end) ?>" class="btn btn-success mb-3">
              <i class="bi bi-file-earmark-excel"></i> Download Excel
            </a>
          <?php endif; ?>
        </li>
      </ul>
    </nav>

  </header>

  <main id="main" class="main">

 
<form method="get" action="<?= base_url('kas/dashboard') ?>" class="row g-3 mb-3" id="filterForm">

      <!-- Rumah Ibadah -->
         <div class="col-md-4">
    <label>Rumah Ibadah</label>
    <select name="id_rumah" id="id_rumah" class="form-select" required>
      <option value="">-- Pilih Rumah Ibadah --</option>
      <?php foreach ($rumahIbadah as $r): ?>
        <option value="<?= $r['id_rumah'] ?>" <?= isset($id_rumah) && $id_rumah == $r['id_rumah'] ? 'selected' : '' ?>>
          <?= esc($r['nama']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

      <!-- Kota -->
       <div class="col-md-4">
    <label>Kota</label>
    <select name="id_kota" id="id_kota" class="form-select" required>
      <option value="">-- Pilih Kota --</option>
    </select>
  </div>

<!--  
      <script>
    $('#id_rumah').change(function() {
  var id_rumah = $(this).val();
  if (id_rumah) {
    $.get("<?= base_url('kas/dashboard/getKotaByRumah') ?>", { id_rumah: id_rumah }, function(data) {
      let options = '<option value="">-- Pilih Kota --</option>';
      data.forEach(function(k) {
        options += `<option value="${k.id_kota}">${k.nama_kota}</option>`;
      });
      $('#id_kota').html(options); // ✅ benar
    });
  } else {
    $('#id_kota').html('<option value="">-- Pilih Kota --</option>');
  }
});


      </script> -->
      <!-- Cabang -->
        <div class="col-md-4">
    <label>Cabang</label>
    <select name="id_cabang" id="id_cabang" class="form-select" required>
      <option value="">-- Pilih Cabang --</option>
    </select>
  </div>
  <!-- Kategori -->
<div class="col-md-4">
  <label>Kategori</label>
  <select name="id_kategori" id="id_kategori" class="form-select" required>
    <option value="">-- Pilih Kategori --</option>
  </select>
</div>

      <!-- Bulan Awal -->
      <div class="col-md-2">
    <label>Bulan Awal</label>
    <input type="month" name="start" class="form-control" value="<?= esc($start ?? '') ?>" required>
  </div>

      <!-- Bulan Akhir -->
      <div class="col-md-2">
    <label>Bulan Akhir</label>
    <input type="month" name="end" class="form-control" value="<?= esc($end ?? '') ?>" required>
  </div>
<input type="hidden" name="id_rumah" id="hidden_id_rumah">
<input type="hidden" name="id_kota" id="hidden_id_kota">
<input type="hidden" name="id_cabang" id="hidden_id_cabang">
<input type="hidden" name="id_kategori" id="hidden_id_kategori">

  <div class="col-md-2 d-flex align-items-end">
    <a href="<?= base_url('kas/dashboard') ?>" class="btn btn-secondary w-100">Reset</a>
  </div>
</form>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const rumahSelect = document.getElementById('id_rumah');
  const kotaSelect = document.getElementById('id_kota');
  const cabangSelect = document.getElementById('id_cabang');
  const kategoriSelect = document.getElementById('id_kategori');

  const urlParams = new URLSearchParams(window.location.search);
  const id_rumah = urlParams.get('id_rumah');
  const id_kota = urlParams.get('id_kota');
  const id_cabang = urlParams.get('id_cabang');
  const id_kategori = urlParams.get('id_kategori');

  if (id_rumah) {
    fetch(`<?= base_url('kas/dashboard/getKotaByRumah') ?>/${id_rumah}`)
      .then(res => res.json())
      .then(data => {
        let opt = '<option value="">-- Pilih Kota --</option>';
        data.forEach(k => {
          const selected = (k.id_kota == id_kota) ? 'selected' : '';
          opt += `<option value="${k.id_kota}" ${selected}>${k.nama_kota}</option>`;
        });
        kotaSelect.innerHTML = opt;

        if (id_kota) {
          fetch(`<?= base_url('kas/dashboard/getCabangByKota') ?>?id_kota=${id_kota}&id_rumah=${id_rumah}`)
            .then(res => res.json())
            .then(data => {
              let opt = '<option value="">-- Pilih Cabang --</option>';
              data.forEach(c => {
                const selected = (c.id_cabang == id_cabang) ? 'selected' : '';
                opt += `<option value="${c.id_cabang}" ${selected}>${c.nama_cabang}</option>`;
              });
              cabangSelect.innerHTML = opt;
            });
        }
      });

    // Load kategori
    fetch(`<?= base_url('kas/dashboard/getKategoriByRumah') ?>?id_rumah=${id_rumah}`)
      .then(res => res.json())
      .then(data => {
        let opt = '<option value="">-- Pilih Kategori --</option>';
        data.forEach(k => {
          const selected = (k.id_kategori == id_kategori) ? 'selected' : '';
          opt += `<option value="${k.id_kategori}" ${selected}>${k.nama_kategori}</option>`;
        });
        kategoriSelect.innerHTML = opt;
      });
  }
});
</script>

   <script>
const rumahSelect = document.getElementById('id_rumah');
const kotaSelect = document.getElementById('id_kota');
const cabangSelect = document.getElementById('id_cabang');
const kategoriSelect = document.getElementById('id_kategori');

// ✅ Saat rumah ibadah berubah
rumahSelect.addEventListener('change', () => {
  const id_rumah = rumahSelect.value;
  kotaSelect.innerHTML = '<option value="">Memuat...</option>';
  cabangSelect.innerHTML = '<option value="">-- Pilih Cabang --</option>';
  kategoriSelect.innerHTML = '<option value="">-- Pilih Kategori --</option>';

  if (id_rumah) {
    // Ambil kota
    fetch(`<?= base_url('kas/dashboard/getKotaByRumah') ?>/${id_rumah}`)
      .then(res => res.json())
      .then(data => {
        kotaSelect.innerHTML = '<option value="">-- Pilih Kota --</option>';
        data.forEach(k => {
          kotaSelect.innerHTML += `<option value="${k.id_kota}">${k.nama_kota}</option>`;
        });
      });

 
// Ambil kategori sesuai rumah
const id_kategori = "<?= $id_kategori ?? '' ?>";
// reload kategori
fetch(`<?= base_url('kas/dashboard/getKategoriByRumah') ?>?id_rumah=${id_rumah}`)
  .then(res => res.json())
  .then(data => {
    let opts = '<option value="">-- Pilih Kategori --</option>';
    data.forEach(k => {
      const selected = (k.id_kategori == id_kategori) ? 'selected' : '';
      opts += `<option value="${k.id_kategori}" ${selected}>${k.nama_kategori}</option>`;
    });
    document.getElementById('id_kategori').innerHTML = opts;
  });


  }
});

// ✅ Saat kota berubah → ambil cabang
kotaSelect.addEventListener('change', () => {
  const id_kota = kotaSelect.value;
  const id_rumah = rumahSelect.value;
  cabangSelect.innerHTML = '<option value="">Memuat...</option>';

  fetch(`<?= base_url('kas/dashboard/getCabangByKota') ?>?id_kota=${id_kota}&id_rumah=${id_rumah}`)
    .then(res => res.json())
    .then(data => {
      cabangSelect.innerHTML = '<option value="">-- Pilih Cabang --</option>';
      data.forEach(c => {
        cabangSelect.innerHTML += `<option value="${c.id_cabang}">${c.nama_cabang}</option>`;
      });
    });
});
// [rumahSelect, kotaSelect, cabangSelect, kategoriSelect].forEach(select => {
//   select.addEventListener('change', () => {
//     const form = document.getElementById('filterForm');
//     if (rumahSelect.value && kotaSelect.value && cabangSelect.value && kategoriSelect.value) {
//       form.submit();
//     }
//   });
// });

</script>



  <script>
  const filterForm = document.getElementById('filterForm');
  const startInput = filterForm.querySelector('input[name="start"]');
  const endInput   = filterForm.querySelector('input[name="end"]');

  function monthDiff(start, end) {
    const startDate = new Date(start + '-01');
    const endDate = new Date(end + '-01');
    return (endDate.getFullYear() - startDate.getFullYear()) * 12 + (endDate.getMonth() - startDate.getMonth()) + 1;
  }

  function validateAndSubmit() {
    const start = startInput.value;
    const end = endInput.value;

    if (start && end) {
      if (monthDiff(start, end) > 6) {
        alert('Maksimal pilih 6 bulan!');
        return;
      }
      const params = new URLSearchParams(window.location.search);

      ['id_rumah', 'id_kota', 'id_cabang', 'id_kategori'].forEach(key => {
  const select = document.getElementById(key);
  if (select) {
    params.delete(key);

    if (select.value && select.value.trim() !== "") {
      params.set(key, select.value);
    } else {
      const existing = new URLSearchParams(window.location.search).get(key);
      if (existing) params.set(key, existing);
    }
  }
});
      params.set('start', startInput.value);
      params.set('end', endInput.value);

      window.location.search = params.toString();
    }
  }

  startInput.addEventListener('change', validateAndSubmit);
  endInput.addEventListener('change', validateAndSubmit);
</script>
<script>
['id_rumah', 'id_kota', 'id_cabang', 'id_kategori'].forEach(id => {
  const select = document.getElementById(id);
  if (select) {
    select.addEventListener('change', () => {
      const rumah = document.getElementById('id_rumah').value;
      const kota = document.getElementById('id_kota').value;
      const cabang = document.getElementById('id_cabang').value;
      const kategori = document.getElementById('id_kategori').value;
      const start = document.querySelector('[name="start"]').value;
      const end = document.querySelector('[name="end"]').value;

      if (rumah && kota && cabang && kategori ) {
        const params = new URLSearchParams();

        params.set('id_rumah', rumah);
        params.set('id_kota', kota);
        params.set('id_cabang', cabang);
        params.set('id_kategori', kategori);
    
        window.location.search = params.toString();
      } else {
        console.log('Belum lengkap semua, tidak direfresh.');
      }
    });
  }
});
</script>


   <section class="section dashboard" id="dashboardSection"
  style="<?= ($id_rumah && $id_kota && $id_cabang) ? '' : 'display:none;' ?>">


 <div class="card shadow-sm border-0 p-3 mb-4">
  <h5 class="fw-bold mb-2">Prediksi Dana Bulan Selanjutnya</h5>
  <p>Berdasarkan pola data sebelumnya, diperkirakan bahwa total pemasukan pada 
     <b><?= $prediksi['bulan_depan'] ?></b> adalah:</p>
<h3 class="text-success fw-bold">
  <?= is_numeric($prediksi['prediksi'])
      ? "Rp " . number_format($prediksi['prediksi'], 0, ',', '.')
      : $prediksi['prediksi'] ?>
</h3>

</div>


      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-8">
          <div class="row">

            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Reports 
                    <span>
                        <?php if($start && $end): ?>
                            | <?= date('M Y', strtotime($start)) ?> s/d <?= date('M Y', strtotime($end)) ?>
                        <?php else: ?>
                            | 6 Bulan Terakhir
                        <?php endif; ?>
                    </span>
                  </h5>
                 <div id="reportsChart"></div>
                    <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        let periode     = <?= json_encode(array_column($laporan, 'periode')) ?>;
                        let pemasukan   = <?= json_encode(array_column($laporan, 'pemasukan')) ?>;
                        let pengeluaran = <?= json_encode(array_column($laporan, 'pengeluaran')) ?>;

                        let selisih = pemasukan.map((val, i) => val - pengeluaran[i]);

                        let showSelisih = periode.length > 1;

                        let series = [
                          { name: 'Pemasukan', data: pemasukan },
                          { name: 'Pengeluaran', data: pengeluaran }
                        ];

                        if (showSelisih) {
                          series.push({ name: 'Selisih', data: selisih });
                        }

                        new ApexCharts(document.querySelector("#reportsChart"), {
                          series: series,
                          chart: {
                            height: 350,
                            type: 'area',
                            toolbar: { show: false }
                          },
                          markers: { size: 4 },
                          colors: ['#2eca6a', '#ff771d', '#4154f1'],
                          fill: {
                            type: "gradient",
                            gradient: {
                              shadeIntensity: 1,
                              opacityFrom: 0.3,
                              opacityTo: 0.4,
                              stops: [0, 90, 100]
                            }
                          },
                          dataLabels: { enabled: false },
                          stroke: { curve: 'smooth', width: 2 },
                          xaxis: { categories: periode },
                          tooltip: {
                            y: {
                              formatter: function (val) {
                                return "Rp " + new Intl.NumberFormat().format(val);
                              }
                            }
                          }
                        }).render();
                    });
                    </script>
                </div>
              </div>
            </div>

          <div class="col-12">
            <div class="card recent-sales overflow-auto">

              <div class="card-body">
                <h5 class="card-title">Transaksi Terbaru 
              <span>
                  <?php if($start && $end): ?>
                      | <?= date('M Y', strtotime($start)) ?> s/d <?= date('M Y', strtotime($end)) ?>
                  <?php else: ?>
                      | 6 Bulan Terakhir
                  <?php endif; ?>
              </span>
          </h5>

          <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Tanggal</th>
                  <th scope="col">Kategori</th>
                  <th scope="col">Jenis</th>
                  <th scope="col">Keterangan</th>
                  <th scope="col">Jumlah</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($transaksi)): ?>
                  <?php $no = 1; ?>
                  <?php foreach ($transaksi as $row): ?>
                    <tr>
                      <th scope="row"><?= esc($no++) ?></th>
                      <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                      <td><?= esc($row['nama_kategori']) ?></td>
                      <td>
                        <span class="badge bg-<?= $row['jenis'] == 'Pemasukan' ? 'success' : 'danger' ?>">
                          <?= esc($row['jenis']) ?>
                        </span>
                      </td>
                      <td><?= esc($row['keterangan']) ?></td>
                      <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center">Belum ada transaksi</td>
                  </tr>
                <?php endif; ?>
              </tbody>
          </table>
          </div>
        </div>
      </div>
    </div>
  </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">
         <div class="card">
          <div class="card-body pb-0">
            <h5 class="card-title">Perbandingan<span>
            <?php if($start && $end): ?>
                    | <?= date('M Y', strtotime($start)) ?> s/d <?= date('M Y', strtotime($end)) ?>
                <?php else: ?>
                    | 6 Bulan Terakhir
                <?php endif; ?>
              </span></h5>

          <div id="trafficChart" style="min-height: 400px;" class="echart"></div>
            <script>
            document.addEventListener("DOMContentLoaded", () => {
                echarts.init(document.querySelector("#trafficChart")).setOption({
                    tooltip: { trigger: 'item' },
                    legend: { top: '5%', left: 'center' },
                    series: [{
                        name: 'Transaksi',
                        type: 'pie',
                        radius: ['40%', '70%'],
                        avoidLabelOverlap: false,
                        label: { show: false, position: 'center' },
                        emphasis: {
                            label: { show: true, fontSize: '18', fontWeight: 'bold' }
                        },
                        labelLine: { show: false },
                        data: [
                            { value: <?= $total['total_pemasukan'] ?? 0 ?>, name: 'Pemasukan' },
                            { value: <?= $total['total_pengeluaran'] ?? 0 ?>, name: 'Pengeluaran' }
                        ]
                    }]
                });
            });
            </script>
          </div>
        </div>
      </div><!-- End Right side columns -->
      </div>
    </section>

  </main>
<script>
const rumahSelect = document.getElementById('id_rumah');
const kotaSelect = document.getElementById('id_kota');
const cabangSelect = document.getElementById('id_cabang');
const kategoriSelect = document.getElementById('id_kategori');
const dashboardSection = document.getElementById('dashboardSection');

// 🔹 Load Kota, Cabang, dan Kategori sesuai pilihan Rumah
rumahSelect.addEventListener('change', () => {
  const id_rumah = rumahSelect.value;

  kotaSelect.innerHTML = '<option value="">Memuat...</option>';
  cabangSelect.innerHTML = '<option value="">-- Pilih Cabang --</option>';
  kategoriSelect.innerHTML = '<option value="">-- Pilih Kategori --</option>';

  if (!id_rumah) return;

  // Ambil kota
  fetch(`<?= base_url('kas/dashboard/getKotaByRumah') ?>/${id_rumah}`)
    .then(res => res.json())
    .then(data => {
      let opt = '<option value="">-- Pilih Kota --</option>';
      data.forEach(k => opt += `<option value="${k.id_kota}">${k.nama_kota}</option>`);
      kotaSelect.innerHTML = opt;
    });

  // Ambil kategori
  fetch(`<?= base_url('kas/dashboard/getKategoriByRumah') ?>?id_rumah=${id_rumah}`)
    .then(res => res.json())
    .then(data => {
      let opt = '<option value="">-- Pilih Kategori --</option>';
      data.forEach(k => opt += `<option value="${k.id_kategori}">${k.nama_kategori}</option>`);
      kategoriSelect.innerHTML = opt;
    });
});

// 🔹 Load Cabang berdasarkan Kota
kotaSelect.addEventListener('change', () => {
  const id_kota = kotaSelect.value;
  const id_rumah = rumahSelect.value;
  if (!id_kota || !id_rumah) return;

  cabangSelect.innerHTML = '<option value="">Memuat...</option>';
  fetch(`<?= base_url('kas/dashboard/getCabangByKota') ?>?id_kota=${id_kota}&id_rumah=${id_rumah}`)
    .then(res => res.json())
    .then(data => {
      let opt = '<option value="">-- Pilih Cabang --</option>';
      data.forEach(c => opt += `<option value="${c.id_cabang}">${c.nama_cabang}</option>`);
      cabangSelect.innerHTML = opt;
    });
});

// 🔹 Saat semua filter lengkap → muat dashboard tanpa reload
[cabangSelect, kategoriSelect].forEach(sel => {
  sel.addEventListener('change', () => {
    const id_rumah = rumahSelect.value;
    const id_kota = kotaSelect.value;
    const id_cabang = cabangSelect.value;
    const id_kategori = kategoriSelect.value;
    const start = document.querySelector('[name="start"]').value;
    const end = document.querySelector('[name="end"]').value;

    // ✅ Pastikan kategori juga harus dipilih
    if (id_rumah && id_kota && id_cabang && id_kategori && start && end) {
      fetch(`<?= base_url('kas/dashboard') ?>?id_rumah=${id_rumah}&id_kota=${id_kota}&id_cabang=${id_cabang}&id_kategori=${id_kategori}&start=${start}&end=${end}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(res => res.text())
      .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newDashboard = doc.querySelector('#dashboardSection');
        if (newDashboard) {
          dashboardSection.innerHTML = newDashboard.innerHTML;
          dashboardSection.style.display = 'block';
          evalScripts(dashboardSection);
        }
      });
    }
  });
});

// 🔹 Fungsi buat ngejalanin ulang <script> di hasil AJAX
function evalScripts(el) {
  el.querySelectorAll('script').forEach(script => {
    const newScript = document.createElement('script');
    if (script.src) newScript.src = script.src;
    else newScript.textContent = script.textContent;
    document.body.appendChild(newScript);
  });
}
</script>

 <!-- <script>
// window.addEventListener('DOMContentLoaded', () => {
//   const id_rumah = document.getElementById('id_rumah')?.value;
//   const id_kota = document.getElementById('id_kota')?.value;
//   const id_cabang = document.getElementById('id_cabang')?.value;
//   const dashboardSection = document.getElementById('dashboardSection');

//   if (id_rumah && id_kota && id_cabang) {
//     dashboardSection.style.display = 'block'; // langsung tampil kalau sudah dipilih lewat URL
//   } else {
//     dashboardSection.style.display = 'none';
//   }
// });
// </script> -->

  <script src="<?= base_url(
    'assets_olimpiade/vendor/apexcharts/apexcharts.min.js')?>"></script>
  <script src="<?= base_url(
    'assets_olimpiade/vendor/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
  <script src="<?= base_url(
    'assets_olimpiade/vendor/chart.js/chart.umd.js')?>"></script>
  <script src="<?= base_url(
    'assets_olimpiade/vendor/echarts/echarts.min.js')?>"></script>
  <script src="<?= base_url(
    'assets_olimpiade/vendor/quill/quill.min.js')?>"></script>
  <script src="<?= base_url(
    'assets_olimpiade/vendor/simple-datatables/simple-datatables.js')?>"></script>
  <script src="<?= base_url(
    'assets_olimpiade/vendor/tinymce/tinymce.min.js')?>"></script>
  <script src="<?= base_url(
    'assets_olimpiade/vendor/php-email-form/validate.js')?>"></script>

  <!-- Template Main JS File -->
  <script src="<?= base_url(
    'assets_olimpiade/js/main.js')?>"></script>

</body>

</html>