<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Olimpiade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <style>
        body {
            background: #f8f9fa;
            font-family: "Poppins", sans-serif;
            
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2, h3 {
            font-weight: bold;
        }
        .btn-custom {
            background: #007bff;
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 1.1rem;
        }
        .btn-custom:hover {
            background: #0056b3;
            color: white;
        }
        
    </style>
</head>
<body>

<div class="container my-5">
    <div class="card p-4">
        <h3 class="text-center mb-3">Selamat Datang di Olimpiade <?= esc($nama_paket) ?>!</h3>

        <h4><i class="far fa-flag"></i> Peraturan Ujian</h4> 

        <ul>
            <li>Dilarang membuka tab lain (ujian akan dihentikan)</li>
            <li>Tidak diperbolehkan melakukan kecurangan</li>
            <li>Gunakan metode jawaban yang sesuai (radio atau kamera)</li>
        </ul>

        <h4><i class="far fa-lightbulb"></i> Tutorial Pengerjaan</h4> 

        <ul>
            <li>Pilih jawaban dengan klik pilihan A/B/C/D atau tunjukkan jari kepada kamera</li>
            <li>Gunakan tombol navigasi soal di kanan layar</li>
            <li>Pastikan semua soal dijawab sebelum waktu habis</li>
        </ul>

        <form action="<?= base_url('/olimpiade/welcome/start') ?>" method="post" onsubmit="return cekCheckbox()" class="mt-3">
            <div class="form-check mb-3">
                <input type="checkbox" id="setuju" class="form-check-input">
                <label class="form-check-label" for="setuju">
                    Saya menyetujui semua peraturan olimpiade
                </label>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-custom"> Mulai Olimpiade</button>
            </div>
        </form>
    </div>
</div>

<script>
    function cekCheckbox() {
        if (!document.getElementById('setuju').checked) {
            alert("Silakan centang persetujuan terlebih dahulu.");
            return false;
        }
        return true;
    }
</script>

</body>
</html>
