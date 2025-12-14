<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= $mey->nama?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?= base_url('assets_alumni/img/'.$mey->foto);?>" rel="icon">
  <link href="<?= base_url('assets_alumni/img/apple-touch-icon.png')?>" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
<!-- CropperJS CSS -->
<link href="https://unpkg.com/cropperjs/dist/cropper.min.css" rel="stylesheet"/>

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('assets_alumni/vendor/bootstrap/css/bootstrap.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_alumni/vendor/bootstrap-icons/bootstrap-icons.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_alumni/vendor/boxicons/css/boxicons.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_alumni/vendor/quill/quill.snow.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_alumni/vendor/quill/quill.bubble.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_alumni/vendor/remixicon/remixicon.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets_alumni/vendor/simple-datatables/style.css')?>" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.css"/>
  <script src="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.js"></script>
  <!-- Template Main CSS File -->
  <link href="<?= base_url('assets_alumni/css/style.css')?>" rel="stylesheet">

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
        <img src="<?= base_url('assets_alumni/img/'.$mey->foto);?>" alt="">
        <span class="d-none d-lg-block"><?= $mey->nama?></span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
      <div class="me-3" id="google_translate_element"></div>

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src=<?= base_url('assets_alumni/img/'.$prof->foto);?> alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?= $prof->username?></span>
          </a><!-- End Profile Iamge Icon -->
 
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?= $prof->level?></h6>
              <?php 
             if (session()->get('level') == "14") { ?>
              <span><?= $prof->tahun_lulusan?></span>
              <?php } ?>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <?php 
              if (session()->get('level') == "14") { ?>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="Profile">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <?php } ?>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="/landing_page_erp/Home/dashboard">
                <i class="bi bi-box-arrow-right"></i>
                <span>Back</span>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
  </header>

  <aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">
    <?php foreach ($menus as $menu): ?>
        <?php if (!empty($menu->children)) : ?>
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#menu-<?= $menu->id_menu ?>" data-bs-toggle="collapse" href="#">
                    <i class="<?= $menu->icon ?> me-2"></i>
                    <span><?= $menu->title ?></span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="menu-<?= $menu->id_menu ?>" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <?php foreach ($menu->children as $child): ?>
                        <li>
                            <a href="<?= base_url($child->link) ?>">
                                <i class="<?= $child->icon ?>"></i> <span><?= $child->title ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url($menu->link) ?>">
                    <i class="<?= $menu->icon ?>"></i>
                    <span><?= $menu->title ?></span>
                </a>
            </li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>

  </aside>
  <main id="main" class="main">