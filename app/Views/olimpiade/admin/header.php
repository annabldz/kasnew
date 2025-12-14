<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= $mey->nama?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">
 <link href="<?= base_url('assets_olimpiade/img/'.$mey->foto);?>" style="border-radius: 50px;" rel="icon">
  <link href="<?= base_url('assets_olimpiade/img/apple-touch-icon.png')?>" rel="apple-touch-icon">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('assets_olimpiade/vendor/bootstrap/css/bootstrap.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_olimpiade/vendor/bootstrap-icons/bootstrap-icons.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_olimpiade/vendor/boxicons/css/boxicons.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_olimpiade/vendor/quill/quill.snow.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_olimpiade/vendor/quill/quill.bubble.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_olimpiade/vendor/remixicon/remixicon.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_olimpiade/vendor/simple-datatables/style.css')?>" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?= base_url('assets_olimpiade/css/style.css')?>" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: Sep 18 2023 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="<?= base_url('assets_olimpiade/img/'.$mey->foto);?>" style="border-radius: 25px;" alt="">
        <span class="d-none d-lg-block">Quiz Time!</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <!-- <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div> -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

       

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="<?= base_url('assets_olimpiade/img/'.$prof->foto)?>" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?= $prof->username?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              
              <h6><?= $prof->nama?></h6>
              <span><?= $prof->nama_level?></span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
<!-- 
            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li> -->

            <!-- <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li> -->

            <li>
              <a class="dropdown-item d-flex align-items-center" href="<?=base_url('olimpiade/login/logout')?>">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
  </header>
  
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="<?=base_url('olimpiade/dashboard')?>">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
         <li class="nav-heading">Data Master</li>
          
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#data-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Tabel Data</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="data-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="<?= base_url('olimpiade/user')?>">
              <i class="bi bi-circle"></i><span>User</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/siswa')?>">
              <i class="bi bi-circle"></i><span>Siswa</span>
            </a>
          </li>
           <li>
            <a href="<?= base_url('olimpiade/guru')?>">
              <i class="bi bi-circle"></i><span>Guru</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/user/log')?>">
              <i class="bi bi-circle"></i><span>Log Activity</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/level')?>">
              <i class="bi bi-circle"></i><span>Level</span>
            </a>
          </li>
           <li>
            <a href="<?= base_url('olimpiade/kelas')?>">
              <i class="bi bi-circle"></i><span>Kelas</span>
            </a>
          </li>
          
           <li>
            <a href="<?= base_url('olimpiade/sekolah')?>">
              <i class="bi bi-circle"></i><span>Sekolah</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/rombel')?>">
              <i class="bi bi-circle"></i><span>Rombel</span>
            </a>
          </li>
        </ul>
      </li><!-- End Components Nav -->

     <li class="nav-heading">Pembelajaran</li>
         
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tabel-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Bahan Olimpiade</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tabel-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="<?= base_url('olimpiade/mapel')?>">
              <i class="bi bi-circle"></i><span>Mapel</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/token')?>">
              <i class="bi bi-circle"></i><span>Token Ujian</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/soal')?>">
              <i class="bi bi-circle"></i><span>Bank Soal</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/paket')?>">
              <i class="bi bi-circle"></i><span>Paket Soal</span>
            </a>
          </li>
          <li>
            <a href="<?= base_url('olimpiade/riwayat/pengerjaan')?>">
              <i class="bi bi-circle"></i><span>Riwayat Pengerjaan Soal</span>
            </a>
          </li>
        </ul>
      </li>
         
      
      <li class="nav-heading">Detail</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= base_url('olimpiade/profile')?>">
          <i class="bi bi-person"></i>
          <span>Profile</span>
        </a>
      </li><!-- End Profile Page Nav -->


      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= base_url('olimpiade/login/logout')?>">
          <i class="bi bi-envelope"></i>
          <span>Logout</span>
        </a>
      </li><!-- End Contact Page Nav -->
  <a href="<?=base_url('olimpiade/chatbot')?>" class="btn btn-primary">Chat dengan Bot</a>

    
    </ul>

  </aside><!-- End Sidebar-->
  <main id="main" class="main">