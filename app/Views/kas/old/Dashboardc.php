<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;
use Config\Database;

class Dashboard extends BaseController
{
    protected $db;
 	protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Kas\M_belajar();
        $this->db = Database::connect();  
		helper(['url', 'logkas']);
    }

    public function index()
    {
        $data['mey'] = $this->M_belajar->settings();
        $db = db_connect();

        $start = $this->request->getGet('start'); 
        $end   = $this->request->getGet('end');   

        if ($start && $end) {
            $startDate = date("Y-m-01", strtotime($start));
            $endDate   = date("Y-m-t", strtotime($end));

            $diffMonth = ((date('Y', strtotime($endDate)) - date('Y', strtotime($startDate))) * 12) 
                    + (date('m', strtotime($endDate)) - date('m', strtotime($startDate))) + 1;

            if ($diffMonth > 6) {
                return redirect()->back()->with('error', 'Maksimal pilih 6 bulan');
            }

            // 🔹 Reports (line chart)
            $query = $db->query("
                SELECT 
                    DATE_FORMAT(tanggal, '%Y-%m') AS periode,
                    SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
                    SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran
                FROM transaksi
                WHERE tanggal BETWEEN '$startDate' AND '$endDate'
                AND deleted_at IS NULL
                GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
                ORDER BY periode ASC
            ");
            $data['laporan'] = $query->getResultArray();

            // 🔹 Pie Chart
            $totalQuery = $db->query("
                SELECT 
                    SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS total_pemasukan,
                    SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS total_pengeluaran
                FROM transaksi
                WHERE tanggal BETWEEN '$startDate' AND '$endDate'
                AND deleted_at IS NULL
            ");
            $data['total'] = $totalQuery->getRowArray();

            // 🔹 Transaksi terbaru (10 transaksi terakhir)
            $transaksiQuery = $db->query("
                SELECT transaksi.*, kategori.nama_kategori
                FROM transaksi
                JOIN kategori ON transaksi.id_kategori=kategori.id_kategori
                WHERE transaksi.tanggal BETWEEN '$startDate' AND '$endDate'
                AND transaksi.deleted_at IS NULL
                ORDER BY transaksi.tanggal DESC
                LIMIT 10
            ");
            $data['transaksi'] = $transaksiQuery->getResultArray();

        } else {
            // 🔹 Reports (line chart, 6 bulan terakhir)
            $query = $db->query("
                SELECT 
                    DATE_FORMAT(tanggal, '%Y-%m') AS periode,
                    SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
                    SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran
                FROM transaksi
                WHERE deleted_at IS NULL
                AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
                ORDER BY periode ASC
            ");
            $data['laporan'] = $query->getResultArray();

            // 🔹 Pie Chart (hanya dari 6 bulan terakhir)
            $totalQuery = $db->query("
                SELECT 
                    SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS total_pemasukan,
                    SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS total_pengeluaran
                FROM transaksi
                WHERE deleted_at IS NULL
                AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            ");
            $data['total'] = $totalQuery->getRowArray();

            // 🔹 Transaksi terbaru (10 transaksi terakhir dari 6 bulan terakhir)
            $transaksiQuery = $db->query("
                SELECT transaksi.*, kategori.nama_kategori
                FROM transaksi
                JOIN kategori ON transaksi.id_kategori=kategori.id_kategori
                WHERE transaksi.deleted_at IS NULL
                AND transaksi.tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                ORDER BY transaksi.tanggal DESC
                LIMIT 10
            ");
            $data['transaksi'] = $transaksiQuery->getResultArray();
        }

        $data['start'] = $start;
        $data['end']   = $end;

        return view('kas/dashboard', $data);
    }
}