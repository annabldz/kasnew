<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= $mey->nama?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link href="<?= base_url('assets/img/'.$mey->foto);?>" rel="icon">
  <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">

  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700" rel="stylesheet">

  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.snow.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.bubble.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/remixicon/remixicon.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/simple-datatables/style.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">

  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

<div class="d-flex justify-content-center py-4">
  <a href="<?= base_url() ?>" class=" flex-column align-items-center text-center" >
    <img 
      src="<?= base_url('assets/img/'.$mey->foto);?>" 
      class="shadow border border-2 rounded-circle"
      style="width: 100px; height: 100px; object-fit: cover;">
  </a>
</div>



              <div class="card mb-3">
                <div class="card-body">
                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Login ke Akunmu</h5>
                    <p class="text-center small">Masukkan username & password</p>
                  </div>

                  <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger text-center">
                      <?= $this->session->flashdata('error') ?>
                    </div>
                  <?php endif; ?>

                  <form action="<?= base_url('login/aksi_login') ?>" method="post" class="row g-3 needs-validation" novalidate>
                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Username</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">@</span>
                        <input type="text" name="user" class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Masukkan username!</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="pass" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Masukkan password!</div>
                    </div>

                    <div class="col-12" id="g-recaptcha-wrapper">
                      <div class="g-recaptcha" data-sitekey="6Le4jzorAAAAAD590zVnJ_ghswkKKCM4vIDPXhdx"></div>
                    </div>

                    <div class="col-12" id="math-captcha" style="display:none;">
                      <label>Berapa hasil dari <?= $soal_captcha ?? '...' ?>?</label>
                      <input type="text" name="captcha_jawaban" class="form-control">
                    </div>

                    <input type="hidden" name="is_online" id="is_online" value="0">

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0 text-center"><a href="<?= base_url('login/lupa_password') ?>">Lupa password?</a></p>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS -->
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/apexcharts/apexcharts.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/chart.js/chart.umd.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/echarts/echarts.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/quill/quill.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/simple-datatables/simple-datatables.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>

  <script>
    window.addEventListener('load', function() {
      const isOnline = navigator.onLine;
      document.getElementById('is_online').value = isOnline ? '1' : '0';

      const gCaptcha = document.getElementById('g-recaptcha-wrapper');
      const mathCaptcha = document.getElementById('math-captcha');

      if (isOnline) {
        gCaptcha.style.display = 'block';
        mathCaptcha.style.display = 'none';
      } else {
        gCaptcha.style.display = 'none';
        mathCaptcha.style.display = 'block';
      }
    });
  </script>
</body>
</html>
