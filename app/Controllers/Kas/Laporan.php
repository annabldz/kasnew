<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Kas\M_belajar(); 
        helper(['url', 'logkas']);
    }

public function excel()
{
$start = $this->request->getGet('start');
$end   = $this->request->getGet('end');

if ($start && $end) {
    // kalau input cuma bulan, tambahin -01 sama -t (tanggal terakhir)
    if (preg_match('/^\d{4}-\d{2}$/', $start)) {
        $start .= '-01';
    }
    if (preg_match('/^\d{4}-\d{2}$/', $end)) {
        $end .= '-' . date('t', strtotime($end . '-01'));
    }
} else {
    $end   = date('Y-m-d');
    $start = date('Y-m-d', strtotime('-6 months', strtotime($end)));
}


    $db = \Config\Database::connect();

    $builder = $db->table('transaksi t')
        ->select('t.id_transaksi, k.nama_kategori, t.jenis, t.keterangan, t.jumlah, t.tanggal')
        ->join('kategori k', 't.id_kategori = k.id_kategori', 'left')
        ->where('t.status', 0)
        ->where('t.tanggal >=', $start)
        ->where('t.tanggal <=', $end);

    $query = $builder->get()->getResultArray();

    // === buat spreadsheet ===
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // judul laporan
    $judul = "Laporan Pemasukan & Pengeluaran \nPeriode: " . date('d-m-Y', strtotime($start)) . " s/d " . date('d-m-Y', strtotime($end));
    $sheet->setCellValue('A1', $judul);
    $sheet->mergeCells('A1:F1'); // merge biar judul di tengah
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // header kolom (mulai baris ke-3 biar ga tabrakan sama judul)
    $sheet->setCellValue('A3', 'No.');
    $sheet->setCellValue('B3', 'Kategori');
    $sheet->setCellValue('C3', 'Keterangan');
    $sheet->setCellValue('D3', 'Tanggal');
    $sheet->setCellValue('E3', 'Pemasukan');
    $sheet->setCellValue('F3', 'Pengeluaran');

    // isi data
    $row = 4;
    $m = 1;
    $totalPemasukan = 0;
    $totalPengeluaran = 0;

    foreach ($query as $q) {
        $sheet->setCellValue('A' . $row, $m++);
        $sheet->setCellValue('B' . $row, $q['nama_kategori']);
        $sheet->setCellValue('C' . $row, $q['keterangan']);
        $sheet->setCellValue('D' . $row, $q['tanggal']);

        if ($q['jenis'] === 'Pemasukan') {
            $sheet->setCellValue('E' . $row, $q['jumlah']);
            $sheet->setCellValue('F' . $row, '-');
            $totalPemasukan += $q['jumlah'];
        } else {
            $sheet->setCellValue('E' . $row, '-');
            $sheet->setCellValue('F' . $row, $q['jumlah']);
            $totalPengeluaran += $q['jumlah'];
        }

        $row++;
    }
    
    // format kolom jumlah
    $sheet->getStyle('E4:F' . $row)->getNumberFormat()->setFormatCode('#,##0.00');

    // total di bawah
      // total di bawah (harus sesuai baris terakhir)
    $judul2 = "TOTAL";
    $sheet->setCellValue('A' . $row, $judul2);
    $sheet->mergeCells('A' . $row . ':D' . $row);

    // bikin bold + rata tengah
    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->setCellValue('E' . $row, $totalPemasukan);
    $sheet->setCellValue('F' . $row, $totalPengeluaran);
    $sheet->getStyle('E' . $row . ':F' . $row)->getFont()->setBold(true);

    // kasih border ke semua tabel (dari header A3 sampai total)
    $styleBorder = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000'],
            ],
        ],
    ];
    $sheet->getStyle('A3:F' . $row)->applyFromArray($styleBorder);


    // download
    $filename = 'laporan_transaksi_' . date('YmdHis') . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit();
}

}
