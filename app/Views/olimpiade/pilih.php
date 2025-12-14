<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #f4f6f9;
            margin: 0;
        }
        .container {
            text-align: center;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 350px;
        }
        h2 {
            margin-bottom: 25px;
            color: #333;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            margin: 10px 0;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: white;
            border: 2px solid transparent;
        }
        .btn-olimpiade {
            border-color: #87b1dd;
            color: #000;
        }
        .btn-olimpiade:hover {
            background-color: #87b1dd;
            color: white;
        }
        .btn-dashboard {
            border-color: #74b483;
            color: #000;
        }
        .btn-dashboard:hover {
            background-color: #74b483;
            color: white;
        }
         @media (max-width: 480px) {
        .container {
            padding: 20px;
            width: 70%;
            max-width: 350px;
        }
        h2 {
            font-size: 18px;
        }
        .btn {
            padding: 16px;
            font-size: 18px;
        }
        .btn-olimpiade {
            border-color: #87b1dd;
            color: #000;
        }
        .btn-olimpiade:hover {
            background-color: #87b1dd;
            color: white;
        }
        .btn-dashboard {
            border-color: #74b483;
            color: #000;
        }
        .btn-dashboard:hover {
            background-color: #74b483;
            color: white;
        }
    }
    </style>
</head>
<body>

    <div class="container">
        <h2>Pilih Mode Login</h2>
        <button class="btn btn-olimpiade" onclick="window.location.href='<?= base_url('olimpiade/token/siswa') ?>'">
            Mengerjakan Olimpiade  <i class="fa-solid fa-arrow-right"></i>
        </button>
        <button class="btn btn-dashboard" onclick="window.location.href='<?= base_url('olimpiade/riwayat') ?>'">
           <i class="fa-solid fa-arrow-left"></i> Melihat Hasil Olimpiade  
        </button>
    </div>

</body>
</html>
