<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Olimpiade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Poppins", sans-serif; background-color: #f8f9fa; }
        #camera { border-radius: 10px; border: 2px solid #007bff; }
        #timer { font-weight: bold; color: #dc3545; }
        .opsi-text label {
            display: block;
            margin-bottom: 5px;
            padding-left: 24px;
            position: relative;
            cursor: default;
        }
        .opsi-text label::before {
            content: "◯";
            position: absolute;
            left: 0;
            color: #888;
        }
        .opsi-text label.active::before {
            content: "⬤";
            color: green;
            transform: scale(1.3);
            transition: transform 0.2s ease, color 0.2s ease;
        }
        .navigation button {
            min-width: 40px;
            margin: 2px;
        }
        .navigation-btn.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .navigation-btn.answered {
            position: relative;
        }
        .navigation-btn.answered::after {
            content: "✓";
            position: absolute;
            top: -5px;
            right: -5px;
            background: green;
            color: white;
            font-size: 10px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .navigation {
                margin-top: 20px;
            }
        }
    </style>
</head>
<body class="p-3">

<div class="container">
    <h1 class="mb-2">🧠 Ujian Olimpiade</h1>
    <?php 
    $waktuSelesai = session()->get('waktu_selesai'); 
?>
    <p>Waktu selesai: <strong><?= session()->get('waktu_selesai') ?></strong></p>
    <p>Countdown: <span id="timer" style="font-size:1.2em; color:#28a745; font-weight:bold;"></span></p>


    <!-- Metode Jawaban -->
    <div class="mb-3">
        <label for="metodeSelect" class="form-label">Pilih metode jawaban:</label>
        <select id="metodeSelect" class="form-select" onchange="toggleMetode()">
            <option value="radio" <?= $metode == 'radio' ? 'selected' : '' ?>>Radio</option>
            <option value="kamera" <?= $metode == 'kamera' ? 'selected' : '' ?>>Kamera</option>
        </select>
    </div>

    <!-- Kamera -->
   <div id="camera-container" class="mb-4" style="<?= $metode == 'kamera' ? '' : 'display:none;' ?>">
    <div class="row align-items-center">
        <div class="col-auto">
            <video id="camera" width="320" height="240" autoplay muted playsinline></video>
        </div>
        <div class="col">
            <p id="status-jari" class="fw-bold text-secondary">Jari belum terdeteksi</p>
        </div>
    </div>
</div>


    <!-- Layout Soal + Navigasi -->
    <div class="row">
        <!-- Soal -->
        <div class="col-lg-8">
            <?php foreach ($soalList as $index => $soal): ?>
                <div id="soal-<?= $index ?>" style="<?= $index == 0 ? '' : 'display:none;' ?>">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5>Soal <?= $index + 1 ?></h5>
                            <p><?= $soal['pertanyaan'] ?></p>

                            <!-- Opsi Radio -->
                            <div class="opsi-radio" style="<?= $metode == 'radio' ? '' : 'display:none;' ?>">
                                <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jawaban<?= $index ?>" value="<?= $opt ?>"
                                               onclick="simpanJawaban(<?= $soal['id_soal'] ?>, '<?= $opt ?>')">
                                        <label class="form-check-label">
                                            <?= $opt ?>. <?= $soal['opsi_' . strtolower($opt)] ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Opsi Kamera -->
                            <div class="opsi-kamera opsi-text" style="<?= $metode == 'kamera' ? '' : 'display:none;' ?>">
                                <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
                                    <label class="opsi-item opsi-<?= $opt ?>">
                                        <?= $opt ?>. <?= $soal['opsi_' . strtolower($opt)] ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Navigasi -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5>Navigasi Soal</h5>
                    <div class="mb-3">
                        <?php foreach ($soalList as $index => $soal): ?>
                            <button id="nav-btn-<?= $index ?>" class="btn btn-outline-primary btn-sm navigation-btn" onclick="tampilkanSoal(<?= $index ?>)">
                                <?= $index + 1 ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <button class="btn btn-danger w-100" onclick="selesai()">Selesai Ujian</button>
                </div>
            </div>
        </div>
    </div>
</div>




    <!-- MediaPipe -->
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js"></script>

    <script>
        const metodeSelect = document.getElementById("metodeSelect");
        let metode = metodeSelect.value;
        let currentIndex = 0;
        let jawabanTerakhir = {};

        const soalList = <?= json_encode($soalList) ?>;

        function startCountdown() {
            const waktuSelesai = new Date("<?= $waktuSelesai ?>").getTime();

            const timer = setInterval(function() {
                const sekarang = new Date().getTime();
                const selisih = waktuSelesai - sekarang;

                if (selisih <= 0) {
                    clearInterval(timer);
                    document.getElementById("timer").innerHTML = "Waktu Habis!";
                    // Auto selesai ujian
                    window.location.href = "<?= base_url('/olimpiade/ujian/selesai') ?>";
                } else {
                    const jam   = Math.floor((selisih / (1000 * 60 * 60)) % 24);
                    const menit = Math.floor((selisih / (1000 * 60)) % 60);
                    const detik = Math.floor((selisih / 1000) % 60);

                    document.getElementById("timer").innerHTML = 
                        jam.toString().padStart(2, '0') + ":" + 
                        menit.toString().padStart(2, '0') + ":" + 
                        detik.toString().padStart(2, '0');
                }
            }, 1000);
        }


        function simpanJawaban(id_soal, jawaban) {
            jawabanTerakhir[id_soal] = jawaban;

            // Tandai nomor navigasi sebagai answered
            const index = soalList.findIndex(s => s.id_soal === id_soal);
            if (index !== -1) {
                document.getElementById('nav-btn-' + index).classList.add('answered');
            }

            fetch("<?= base_url('/olimpiade/ujian/simpanJawaban') ?>", {
                method: "POST",
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_soal=${id_soal}&jawaban=${jawaban}`
            });
        }


        function handleTabLeave() {
    document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
            alert("Anda meninggalkan tab. Ujian otomatis selesai.");
            setTimeout(() => {
                window.location.href = "<?= base_url('/olimpiade/ujian/diselesaikan') ?>";
            }, 10000); // jeda 3 detik biar user punya waktu
        }
    });
}



        function updateRadioSelection() {
            const soalDiv = document.getElementById('soal-' + currentIndex);
            if (!soalDiv) return;

            const jawaban = jawabanTerakhir[soalList[currentIndex].id_soal];
            const radios = soalDiv.querySelectorAll('input[type=radio]');
            radios.forEach(radio => {
                radio.checked = (radio.value === jawaban);
            });
        }
        function updateKameraIndicator() {
            // matikan semua indikator
            document.querySelectorAll(`#soal-${currentIndex} .opsi-text label`)
                .forEach(lbl => lbl.classList.remove("active"));

            const jawaban = jawabanTerakhir[soalList[currentIndex].id_soal];
            if (jawaban) {
                const el = document.querySelector(`#soal-${currentIndex} .opsi-${jawaban}`);
                if (el) el.classList.add("active");
            }
        }

        function tampilkanSoal(index) {
            document.querySelectorAll('[id^="soal-"]').forEach(el => el.style.display = "none");
            document.getElementById("soal-" + index).style.display = "block";
            currentIndex = index;

            // Reset semua tombol navigasi
            document.querySelectorAll('.navigation-btn').forEach(btn => btn.classList.remove('active'));
            // Set tombol aktif
            document.getElementById('nav-btn-' + index).classList.add('active');

            if (metode === 'radio') {
                updateRadioSelection();
            } else if (metode === 'kamera') {
                updateKameraIndicator();
            }
        }

        function selesai() {
            if (confirm("Selesai ujian?")) {
                window.location.href = "<?= base_url('/olimpiade/ujian/selesai') ?>";
            }
        }

        function toggleMetode() {
            metode = metodeSelect.value;
            document.querySelectorAll('.opsi-radio').forEach(el => el.style.display = metode === 'radio' ? '' : 'none');
            document.querySelectorAll('.opsi-kamera').forEach(el => el.style.display = metode === 'kamera' ? '' : 'none');
            document.getElementById("camera-container").style.display = metode === 'kamera' ? '' : 'none';

            if (metode === 'kamera') {
                checkCameraPermissionAndStart();
            } else {
                if (camera) camera.stop();
                updateRadioSelection();
            }
        }

        // === MediaPipe Hands ===
        const videoElement = document.getElementById('camera');
        const hands = new Hands({ locateFile: file => `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}` });

        hands.setOptions({
            maxNumHands: 1,
            modelComplexity: 1,
            minDetectionConfidence: 0.7,
            minTrackingConfidence: 0.7
        });
let lastSavedAnswer = {};
let lastSaveTime = {};

function simpanJawabanDebounced(id_soal, jawaban) {
    const now = Date.now();

    // Cek kalau sama dengan jawaban terakhir -> jangan simpan
    if (lastSavedAnswer[id_soal] === jawaban) return;

    // Cek minimal jeda 1 detik
    if (lastSaveTime[id_soal] && now - lastSaveTime[id_soal] < 1000) return;

    lastSavedAnswer[id_soal] = jawaban;
    lastSaveTime[id_soal] = now;

    simpanJawaban(id_soal, jawaban); // panggil fungsi aslinya
}

        hands.onResults(results => {
            const statusEl = document.getElementById('status-jari');
            if (results.multiHandLandmarks && results.multiHandLandmarks.length > 0) {
                const landmarks = results.multiHandLandmarks[0];
                const tips = [8, 12, 16, 20];
                let extended = tips.filter(i => landmarks[i].y < landmarks[i - 2].y).length;

                let jawaban = '';
                let statusText = '';

                if (extended === 1) { jawaban = 'A'; statusText = `1 jari terdeteksi, opsi A.`; }
                else if (extended === 2) { jawaban = 'B'; statusText = `2 jari terdeteksi, opsi B.`; }
                else if (extended === 3) { jawaban = 'C'; statusText = `3 jari terdeteksi, opsi C.`; }
                else if (extended === 4) { jawaban = 'D'; statusText = `4 jari terdeteksi, opsi D.`; }
                else { statusText = `Jari belum terdeteksi / tidak sesuai.`; }

                statusEl.innerText = statusText;

                if (jawaban) {
                    const id_soal = soalList[currentIndex].id_soal;
                    jawabanTerakhir[id_soal] = jawaban;
                    simpanJawabanDebounced(id_soal, jawaban);
                    updateKameraIndicator();
                }

            } else {
                statusEl.innerText = 'Jari belum terdeteksi.';
            }
        });

        const camera = new Camera(videoElement, {
            onFrame: async () => {
                if (metode === 'kamera') {
                    await hands.send({ image: videoElement });
                }
            },
            width: 320,
            height: 240
        });

        async function checkCameraPermissionAndStart() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                videoElement.srcObject = stream;
                camera.start();
            } catch (err) {
                alert("Tidak bisa akses kamera. Coba cek izin.");
            }
        }

        window.onload = () => {
            startCountdown();
            handleTabLeave();
            toggleMetode();
            if (metode === 'kamera') checkCameraPermissionAndStart();
            else updateRadioSelection();
        };

        
    </script>
</body>
</html>
