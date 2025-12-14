

    <div class="pagetitle">
      <h1>Tabel Deleted Rancangan Anggaran</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Table Data</li>
          <li class="breadcrumb-item active">Deleted Data Rancangan Anggaran</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <pre></pre>
             <a href="<?= base_url('kas/anggaran') ?>" class="btn btn-info mb-3 text-white">Back to Rancangan Anggaran</a>


              <div class="table-responsive">
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">No</th>
                    <th scope="col">Periode</th>
                    <th scope="col">Rumah Ibadah</th>
                    <th scope="col">Kota</th>
                    <th scope="col">Cabang</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Keterangan</th>
                    <th scope="col">Jenis</th>
                    
                    <th scope="col">Total Perkiraan (RP)</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $ms = 1; foreach ($love as $key => $value) { ?>
                    <tr>
                      <td><?= $ms++ ?></td>
                      <td><?= $value->periode ?></td>
                      <td><?= $value->nama ?></td>
                      <td><?= $value->nama_kota ?></td>
                      <td><?= $value->nama_cabang ?></td>
                      <td><?= $value->nama_kategori ?></td>
                      <td><?= $value->keterangan ?></td>
                      <td><?= $value->jenis ?></td>
                      
                      <td>Rp <?= number_format($value->total_anggaran, 2, ',', '.') ?></td>
                      <td>
                        
                          <a href="<?= base_url('kas/anggaran/restore/' . $value->id_anggaran) ?>" class="btn btn-danger btn-delete"><i class="bi bi-arrow-counterclockwise"></i></a><pre></pre> <!-- restore -->
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

  
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const detailButtons = document.querySelectorAll('.btn-detail');
    const editButtons = document.querySelectorAll('.btn-edit');
    const deleteButtons = document.querySelectorAll('.btn-delete');
    const inputButton = document.querySelector('.btn-inputalumni');

    detailButtons.forEach(button => {
      button.addEventListener('click', function () {
        const alumniId = this.dataset.id;
        const actionDiv = document.getElementById('action-' + alumniId);
        actionDiv.style.display = (actionDiv.style.display === 'none' || actionDiv.style.display === '') ? 'block' : 'none';
      });
    });

    editButtons.forEach(button => {
      button.addEventListener('click', function () {
        const alumniId = this.dataset.id;
        const url = window.location.origin + '/alumni/alumni/editalumni/' + alumniId;


        fetch(url)
          .then(response => response.text())
          .then(data => {
            document.getElementById('content').innerHTML = data;
            history.pushState(null, '', '/alumni/alumni');
            initializeCropper();
            initializeInputAlumniScript();
          })
          .catch(error => console.error('Error:', error));
      });
    });

    deleteButtons.forEach(button => {
      button.addEventListener('click', function () {
        const alumniId = this.dataset.id;
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
          // window.location.href = '<?= base_url("alumni/alumni/hapusalumni/") ?>' + alumniId;
          window.location.href = '<?= rtrim(base_url("alumni/alumni/hapusalumni"), "/") . "/" ?>' + alumniId;

        }
      });
    });

    if (inputButton) {
      inputButton.addEventListener('click', function (e) {
        e.preventDefault(); 
        if (confirm('Apakah Anda yakin ingin menambah data alumni?')) {
          fetch('<?= base_url("alumni/alumni/inputalumni") ?>')
            .then(res => res.text())
            .then(html => {
              document.getElementById('content').innerHTML = html;
              history.pushState(null, '', '/alumni/alumni');
              initializeCropper();
              initializeInputAlumniScript();
            })
            .catch(err => console.error('Gagal load halaman input:', err));
        }
      });
    }
  });

    function initializeCropper() {
  let cropper;
  const input = document.getElementById('file');
  const image = document.getElementById('imagePreview');
  const previewImage = document.getElementById('croppedPreview');

  if (input && image && previewImage) {
    input.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = function (event) {
        image.src = event.target.result;
        image.style.display = 'block';

        if (cropper) cropper.destroy();

        cropper = new Cropper(image, {
          aspectRatio: 1,
          viewMode: 2,
          autoCropArea: 0.8,
          guides: true,
          center: true,
          highlight: true,
          background: true,
          movable: false,
          zoomable: true,
          cropBoxMovable: true,
          cropBoxResizable: true,
          minContainerHeight: 400,
          crop(event) {
            const canvas = cropper.getCroppedCanvas({ width: 100, height: 100 });
            previewImage.src = canvas.toDataURL();
          }
        });
      };
      reader.readAsDataURL(file);
    });

    document.querySelector('form').addEventListener('submit', function (e) {
      if (cropper) {
        e.preventDefault();
        cropper.getCroppedCanvas().toBlob((blob) => {
          const fileInput = document.getElementById('file');
          const newFile = new File([blob], "cropped.png", { type: "image/png" });
          const dataTransfer = new DataTransfer();
          dataTransfer.items.add(newFile);
          fileInput.files = dataTransfer.files;
          this.submit();
        });
      }
    });
  }
}

</script>
