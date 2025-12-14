
    <div class="pagetitle">
      <?php if ($firstLogin): ?>
	<h1>Selamat datang, <?= $prof->nama ?>!</h1>
<?php else: ?>
	<h1>Selamat datang kembali, <?= $prof->nama ?>!</h1>
<?php endif; ?>

      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-10">
          <div class="row">

            <!-- Sales Card -->
            <div class="col-xxl-3 col-md-5">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">Log Activity</h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="ps-3">
                      <h6>Check Here</h6>
                     <a href="<?= base_url('olimpiade/user/log') ?>" class="btn btn-link p-0 small text-success fw-bold">
                        Klik Disini
                      </a>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <div class="col-xxl-3 col-md-5">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">Token Ujian</h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-key"></i>
                    </div>
                    <div class="ps-3">
                      <h6>Check Here</h6>
                     <a href="<?= base_url('olimpiade/token') ?>" class="btn btn-link p-0 small text-success fw-bold">
                        Klik Disini
                      </a>
                    </div>
                  </div>
                </div>

              </div>
            </div>
<div class="container mt-4">
   <div class="pagetitle">
  <h1 class="mb-4">Tutorial Membuat Ujian</h1>
</div>
  <div class="row g-4">
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-journal-bookmark-fill fs-1 text-primary"></i>
          </div>
          <h5 class="card-title">1. Tambahkan Mapel</h5>
          <p class="card-text">Tambahkan mata pelajaran apabila belum ada di sistem.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-clipboard-data-fill fs-1 text-success"></i>
          </div>
          <h5 class="card-title">2. Buat Bank Soal</h5>
          <p class="card-text">Isi soal dalam mapel yang sudah dibuat untuk menyiapkan ujian.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-files fs-1 text-warning"></i>
          </div>
          <h5 class="card-title">3. Buat Paket Soal</h5>
          <p class="card-text">Klik tombol <b>Detail</b> untuk menambahkan soal ke dalam paket soal.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-check-circle-fill fs-1 text-info"></i>
          </div>
          <h5 class="card-title">4. Paket Selesai</h5>
          <p class="card-text">Paket soal berhasil dibuat dan siap digunakan.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-key-fill fs-1 text-danger"></i>
          </div>
          <h5 class="card-title">5. Buat Token Ujian</h5>
          <p class="card-text">Buat token ujian baru pada menu token untuk diberikan kepada siswa saat ujian.</p>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container mt-5">
  <div class="pagetitle">
  <h1 class="mb-4">Tutorial Menambahkan Rombel</h1>
</div>
  <div class="row g-4">
    <div class="col-md-6 col-lg-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-building-fill fs-1 text-primary"></i>
          </div>
          <h5 class="card-title">1. Tambahkan Data</h5>
          <p class="card-text">Tambahkan data <b>Kelas</b> dan <b>Sekolah</b> di menu masing-masing.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-list-task fs-1 text-success"></i>
          </div>
          <h5 class="card-title">2. Pilih Sekolah</h5>
          <p class="card-text">Masuk ke halaman input rombel, lalu pilih sekolah yang tersedia.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-journal-text fs-1 text-warning"></i>
          </div>
          <h5 class="card-title">3. Pilih Kelas</h5>
          <p class="card-text">Setelah pilih sekolah, sistem akan menampilkan pilihan kelas.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <div class="mb-3">
            <i class="bi bi-check2-circle fs-1 text-danger"></i>
          </div>
          <h5 class="card-title">4. Isi Nama Rombel</h5>
          <p class="card-text">Isi nama rombel sesuai kebutuhan, lalu simpan. Selesai!</p>
        </div>
      </div>
    </div>
  </div>
</div>
