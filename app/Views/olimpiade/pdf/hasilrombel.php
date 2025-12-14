<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body {
    font-family: Arial, sans-serif;
    font-size: 12pt;
}
.header {
    text-align: center;
    border-bottom: 2px solid black;
    padding-bottom: 10px;
}
.header img {
    width: 80px;
    position: absolute;
    left: 60px;
    top: 20px;
}
h1 {
    font-size: 18pt;
    margin: 0;
}
.table-info {
    margin-top: 20px;
    width: 100%;
}
.table-info td {
    padding: 5px;
}
.table-nilai {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.table-nilai th, .table-nilai td {
    border: 1px solid black;
    padding: 5px;
    text-align: center;
}
.footer {
    margin-top: 50px;
    text-align: right;
    padding-right: 50px;
}
</style>
</head>
<body>

<div class="header">
    <h1>SERTIFIKAT HASIL TES OLIMPIADE</h1>
</div>

<?php if(!empty($data)): ?>
<table class="table-info">
    <tr><td>Kelas</td><td>: <?= $data[0]['tingkat']; ?> - <?= $data[0]['nama_rombel']; ?></td></tr>
    <tr><td>Asal Sekolah</td><td>: <?= $data[0]['nama_sekolah']; ?></td></tr>
    <tr><td>Paket Soal</td><td>: <?= $data[0]['nama_paket']; ?></td></tr>
</table>
<?php endif; ?>


<table class="table-nilai">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>NIS</th>
            <th>Mapel</th>
            <th>Total Soal</th>
            <th>Total Benar</th>
            <th>Nilai</th>
            <th>Status</th>
            <th>Waktu Mulai</th>
            <th>Waktu Selesai</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($data as $d): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($d['nama']) ?></td>
            <td><?= esc($d['nis']) ?></td>
            <td><?= esc($d['nama_mapel']) ?></td>
            <td><?= esc($d['total_soal']) ?></td>
            <td><?= esc($d['total_benar']) ?></td>
            <td><?= round($d['nilai'], 2) ?></td>
            <td><?= esc($d['status']) ?></td>
            <td><?= $d['waktu_mulai'] ? date('d M Y H:i', strtotime($d['waktu_mulai'])) : '-' ?></td>
            <td><?= $d['waktu_selesai'] ? date('d M Y H:i', strtotime($d['waktu_selesai'])) : '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
