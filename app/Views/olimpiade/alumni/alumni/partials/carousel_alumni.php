<?php
$backgroundImage = '';
if (!empty($background) && isset($background->background_file)) {
    $backgroundImage = base_url('assets_alumni/img/' . $background->background_file);
} else {
    // Jika background tidak ada, gunakan gambar default
    $backgroundImage = base_url('assets_alumni/img/default_background.jpg'); // Fallback image
}
?>

<div id="carouselAlumni" class="carousel slide" data-ride="carousel" style="background-image: url('<?= $backgroundImage ?>');">
        <?php
$session = session();
if ($session->get('level') == '1' || $session->get('level') == '2' || $session->get('level') == '14'):
?>
        <a href="<?= base_url('alumni/filter/edit_background/' . ($background ? $background->id_background : '')) ?>" class="btn btn-edit-background hide-in-fullscreen">
            <i class="fa fa-edit"></i> Edit Background
        </a>
    <?php endif; ?>

    <button class="btn btn-edit-background hide-in-fullscreen" id="toggleFullscreen" style="top: 70px;">
        <i class="fa fa-expand" id="fullscreenIcon"></i> <span id="fullscreenText">Fullscreen</span>
    </button>

    <div class="carousel-inner">
        <?php 
        $active = true;
        foreach ($alumni as $a): ?>
        <div class="carousel-item <?= $active ? 'active' : '' ?>">
            <div class="container-carousel d-flex justify-content-center align-items-center">
                <div class="alumni-slide-overlay">
                    <div class="alumni-slide-content">
                        <img src="<?= base_url('assets_alumni/img/sph.png') ?>" alt="Logo Sekolah" class="school-logo">

                        <!-- Header Tengah -->
                        <div class="alumni-header">
                            <h2>KELULUSAN PESERTA DIDIK</h2>
                            <h2>SEKOLAH PERMATA HARAPAN</h2>
                            <h3>Tahun Ajaran <?= isset($_GET['tahun']) ? $_GET['tahun'] : '....' ?></h3>
                        </div>

                        <!-- Foto Alumni -->
                        <div class="alumni-photo">
                            <img src="<?= base_url('assets_alumni/img/' . $a->foto) ?>" alt="Foto Alumni">
                        </div>

                        <!-- Info Alumni -->
                        <div class="alumni-info">
                            <div class="info-box">
                                <h4><?= $a->nama_siswa ?></h4>
                                <p>NIS: <?= $a->nis ?></p>
                            </div>
                            <div class="info-box">
                                <p><?= $a->nama_jurusan ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $active = false; endforeach; ?>
    </div>

    <a class="carousel-control-prev" href="#carouselAlumni" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Sebelumnya</span>
    </a>
    <a class="carousel-control-next" href="#carouselAlumni" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Selanjutnya</span>
    </a>
</div>


<script>
    document.getElementById('toggleFullscreen').addEventListener('click', function() {
        let element = document.getElementById('carouselAlumni');

        // Toggle fullscreen mode
        if (!document.fullscreenElement) {
            if (element.requestFullscreen) {
                element.requestFullscreen();
            } else if (element.mozRequestFullScreen) { // Firefox
                element.mozRequestFullScreen();
            } else if (element.webkitRequestFullscreen) { // Chrome, Safari and Opera
                element.webkitRequestFullscreen();
            } else if (element.msRequestFullscreen) { // IE/Edge
                element.msRequestFullscreen();
            }

            document.getElementById('fullscreenText').textContent = 'Fullscreen';
            document.getElementById('fullscreenIcon').classList.remove('fa-expand');
            document.getElementById('fullscreenIcon').classList.add('fa-compress');
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.mozCancelFullScreen) { // Firefox
                document.mozCancelFullScreen();
            } else if (document.webkitExitFullscreen) { // Chrome, Safari and Opera
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) { // IE/Edge
                document.msExitFullscreen();
            }

            document.getElementById('fullscreenText').textContent = 'Fullscreen';
            document.getElementById('fullscreenIcon').classList.remove('fa-compress');
            document.getElementById('fullscreenIcon').classList.add('fa-expand');
        }
    });
</script>
