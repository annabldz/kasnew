<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Sistem Olimpiade</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="<?= base_url('assets_olimpiade/img/yey.jpg')?>" rel="icon" type="image/png" sizes="512x512">
  <link href="<?= base_url('assets_olimpiade/img/yey.jpg')?>" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('assetslanding/vendor/bootstrap/css/bootstrap.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assetslanding/vendor/bootstrap-icons/bootstrap-icons.css')?>" rel="stylesheet">
  <link href="<?= base_url('assetslanding/vendor/aos/aos.css')?>" rel="stylesheet">
  <link href="<?= base_url('assetslanding/vendor/glightbox/css/glightbox.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assetslanding/vendor/swiper/swiper-bundle.min.css')?>" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= base_url('assetslanding/css/main.css')?>" rel="stylesheet">

  <style>
    .client-logo {
      max-height: 50px; 
      object-fit: contain;
    }

    .logo-img {
      max-height: 60px; 
      width: auto;
    }
  </style>

  <!-- =======================================================
  * Template Name: FlexStart
  * Template URL: https://bootstrapmade.com/flexstart-bootstrap-startup-template/
  * Updated: Nov 01 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <!-- <a href="index.html" class="logo d-flex align-items-center me-auto">
        <img src="<?= base_url('assets_olimpiade/img/yey.jpg')?>" alt="" class="logo-img"><pre></pre>
        <h1 class="sitename">Sistem Olimpiade</h1>
      </a> -->
      <a href="<?= base_url('olimpiade/olim')?>" class="logo d-flex align-items-center me-auto">
  <img src="<?= base_url('assets_olimpiade/img/yey.jpg')?>" alt="" class="logo-img me-2">
  <h1 class="sitename">Sistem Olimpiade</h1>
</a>


      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Home<br></a></li>
          <li><a href="#values">Nilai Utama</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted flex-md-shrink-0" href="<?=base_url('olimpiade/login')?>">Log In</a>

    </div>
  </header>

  <main class="main">

    <section id="hero" class="hero section">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <h1 data-aos="fade-up">Sistem Aplikasi Olimpiade Sekolah</h1>
            <p data-aos="fade-up" data-aos-delay="100">Sistem Aplikasi Olimpiade Sekolah</b> adalah platform digital yang dirancang untuk membantu sekolah dalam mengelola dan menyelenggarakan olimpiade secara lebih mudah, cepat, dan terstruktur. Fitur yang tersedia meliputi <b>manajemen soal, pembuatan paket ujian, pengelolaan peserta, hingga laporan hasil ujian secara otomatis.</b></p>
            <div class="d-flex flex-column flex-md-row" data-aos="fade-up" data-aos-delay="200">
              <a href="<?=base_url('olimpiade/login')?>" class="btn-get-started"> Get Started<i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out">
            <img src="<?= base_url('assetslanding/img/hero-img.png')?>" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section>

<section id="values" class="values section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Main Value</h2>
    <p>Nilai Utama Sistem Aplikasi Olimpiade Sekolah</p>
  </div>

  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card">
          <img src="<?= base_url('assetslanding/img/values-1.png')?>" class="img-fluid" alt="">
          <h3>Transparansi</h3>
          <p>Hasil ujian dan penilaian ditampilkan secara terbuka, akurat, dan dapat diakses langsung oleh sekolah maupun peserta.</p>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card">
          <img src="<?= base_url('assetslanding/img/values-2.png')?>" class="img-fluid" alt="">
          <h3>Kemudahan</h3>
          <p>Proses pembuatan soal, pengelolaan peserta, hingga laporan hasil ujian menjadi lebih sederhana dan cepat.</p>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card">
          <img src="<?= base_url('assetslanding/img/values-3.png')?>" class="img-fluid" alt="">
          <h3>Integritas</h3>
          <p>Mendukung pelaksanaan olimpiade yang jujur, adil, dan bebas kecurangan melalui sistem yang terkontrol.</p>
        </div>
      </div>

    </div>
  </div>
</section>


    <div class="container copyright text-center mt-4">
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> -->
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="<?= base_url('assetslanding/vendor/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
  <script src="<?= base_url('assetslanding/vendor/php-email-form/validate.js')?>"></script>
  <script src="<?= base_url('assetslanding/vendor/aos/aos.js')?>"></script>
  <script src="<?= base_url('assetslanding/vendor/glightbox/js/glightbox.min.js')?>"></script>
  <script src="<?= base_url('assetslanding/vendor/purecounter/purecounter_vanilla.js')?>"></script>
  <script src="<?= base_url('assetslanding/vendor/imagesloaded/imagesloaded.pkgd.min.js')?>"></script>
  <script src="<?= base_url('assetslanding/vendor/isotope-layout/isotope.pkgd.min.js')?>"></script>
  <script src="<?= base_url('assetslanding/vendor/swiper/swiper-bundle.min.js')?>"></script>

  <!-- Main JS File -->
  <script src="<?= base_url('assetslanding/js/main.js')?>"></script>

</body>

</html>