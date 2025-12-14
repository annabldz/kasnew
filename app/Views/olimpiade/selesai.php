<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ujian Selesai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .selesai-container {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      flex-direction: column;
      padding: 2rem;
    }
    .selesai-card {
      background: white;
      padding: 2.5rem;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    .btn-kembali {
      margin-top: 2rem;
    }
  </style>
</head>
<body>

<div class="selesai-container">
  <div class="selesai-card">
    <h2 class="mb-3">🎉 Terima kasih!</h2>
    <p class="lead">Kamu telah menyelesaikan seluruh soal Olimpiade dengan baik.</p>
    <p class="mt-2">Semoga hasil terbaik menyertaimu. Good luck and keep shining! 🌟</p>
    
    <a href="<?= base_url('olimpiade/login') ?>" class="btn btn-primary btn-kembali">
      Kembali ke Halaman Login
    </a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
  confetti({
    particleCount: 150,
    spread: 70,
    origin: { y: 0.6 }
  });
</script>

</body>
</html>
