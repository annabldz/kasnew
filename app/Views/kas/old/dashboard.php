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
      <div class="col-md-3">
        <label>Bulan Awal</label>
        <input type="month" name="start" class="form-control" value="<?= esc($start ?? '') ?>" required>
      </div>
      <div class="col-md-3">
        <label>Bulan Akhir</label>
        <input type="month" name="end" class="form-control" value="<?= esc($end ?? '') ?>" required>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <!-- <button type="submit" class="btn btn-primary">Filter</button> -->
        <a href="<?= base_url('kas/dashboard') ?>" class="btn btn-secondary">Reset</a>
      </div>
    </form>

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
          filterForm.submit();
        }
      }

      startInput.addEventListener('change', validateAndSubmit);
      endInput.addEventListener('change', validateAndSubmit);
    </script>

    <section class="section dashboard">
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