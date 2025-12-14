   <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div>

    <section class="section dashboard">
      <div class="row">

        <div class="col-lg-8">
          <div class="row">

          <?php 
              if (session()->get('level') == "1" || session()->get('level') == "2") { ?>

            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">

              

                <div class="card-body">
                  <h5 class="card-title">Data Alumni <span>| Wisuda</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ri-book-open-fill"></i>
                                       </div>
                    <div class="ps-3">
                    <h6> <a href="alumni" class="btn btn-light">Klik</a></h6>
                      
                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->
<?php } ?>
<?php 
               if (session()->get('level') == "14") { ?>

            <!-- Revenue Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">

              

                <div class="card-body">
                  <h5 class="card-title">Data Loker <span>| Wisuda</span></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ri-book-open-fill"></i>
                                       </div>
                    <div class="ps-3">
                     <h6> <a href="loker/viewloker?filter=saya_buat" class="btn btn-light">Klik</a></h6>
                      
                    </div>
                  </div>
                </div>

              </div>
            </div>

         <?php } ?>