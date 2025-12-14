<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Virtual Assistant</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f5f6fa;
    }
    .card-app {
      cursor: pointer;
      transition: 0.2s;
    }
    .card-app:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="container py-4">
  <h4 class="mb-4">Dashboard ERP Sekolah</h4>

  <div class="row g-4">
    <!-- Absensi -->
    <div class="col-md-3">
      <div class="card card-app" onclick="location.href='<?=base_url ('absen/absen/dashboard')?>'">
        <div class="card-body text-center">
          <h6>Aplikasi Absensi</h6>
          <p class="text-muted small">Kelola kehadiran Siswa dan Guru</p>
        </div>
      </div>
    </div>


    <!-- Keuangan -->
    <div class="col-md-3">
      <div class="card card-app" onclick="location.href='<?=base_url ('absen/absen/dashboard')?>'">
        <div class="card-body text-center">
          <h6>Aplikasi Olimpiade</h6>
          <p class="text-muted small">Mengelola Data Olimpiade</p>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
