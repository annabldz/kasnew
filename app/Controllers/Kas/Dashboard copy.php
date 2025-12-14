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

        // --- ambil semua rumah ibadah ---
        $data['rumahIbadah'] = $db->query("SELECT * FROM rumah_ibadah WHERE status_delete = 0")->getResultArray();

        // --- ambil filter dari GET ---
        $id_rumah    = $this->request->getGet('id_rumah');
        $id_kota     = $this->request->getGet('id_kota');
        $id_cabang   = $this->request->getGet('id_cabang');
        $id_kategori = $this->request->getGet('id_kategori');

        $data['id_rumah']    = $id_rumah;
        $data['id_kota']     = $id_kota;
        $data['id_cabang']   = $id_cabang;
        $data['id_kategori'] = $id_kategori;

        // ✅ Ambil dropdown kota dan cabang otomatis
        if ($id_rumah) {
            $data['kota'] = $db->query("
                SELECT DISTINCT k.id_kota, k.nama_kota
                FROM cabang c
                JOIN kota k ON c.id_kota = k.id_kota
                WHERE c.id_rumah = '$id_rumah' AND k.status_delete = 0
            ")->getResultArray();
        } else {
            $data['kota'] = [];
        }

        if ($id_kota) {
            $data['cabang'] = $db->query("
                SELECT * FROM cabang 
                WHERE id_kota = '$id_kota' AND status_delete = 0
            ")->getResultArray();
        } else {
            $data['cabang'] = [];
        }

        // inisialisasi filter
        $filterCabang = "";

        // jika kategori difilter
        if ($id_kategori) {
            $filterCabang .= " AND t.id_kategori = '$id_kategori'";
        }

        // --- filter tanggal (kode kamu tetap) ---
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

            // 🔹 filter berdasarkan hierarki (rumah → kota → cabang)
            if ($id_cabang) {
                $filterCabang .= " AND t.id_cabang = '$id_cabang'";
            } elseif ($id_kota) {
                $filterCabang .= " AND t.id_cabang IN (
                    SELECT id_cabang FROM cabang WHERE id_kota = '$id_kota' AND id_rumah = '$id_rumah'
                )";
            } elseif ($id_rumah) {
                $filterCabang .= " AND t.id_cabang IN (
                    SELECT id_cabang FROM cabang WHERE id_rumah = '$id_rumah'
                )";
            }

            // 🔹 Reports (line chart)
            $query = $db->query("
                SELECT 
                    DATE_FORMAT(t.tanggal, '%Y-%m') AS periode,
                    r.nama AS rumah_ibadah,
                    k.nama_kota AS kota,
                    c.nama_cabang AS cabang,
                    kat.nama_kategori AS kategori,
                    SUM(CASE WHEN t.jenis = 'Pemasukan' THEN t.jumlah ELSE 0 END) AS pemasukan,
                    SUM(CASE WHEN t.jenis = 'Pengeluaran' THEN t.jumlah ELSE 0 END) AS pengeluaran
                FROM transaksi t
                JOIN cabang c ON t.id_cabang = c.id_cabang
                JOIN kota k ON c.id_kota = k.id_kota
                JOIN rumah_ibadah r ON c.id_rumah = r.id_rumah
                LEFT JOIN kategori kat ON t.id_kategori = kat.id_kategori
                WHERE DATE(t.tanggal) BETWEEN '$startDate' AND '$endDate'
                  AND t.deleted_at IS NULL
                  $filterCabang
                GROUP BY 
                    DATE_FORMAT(t.tanggal, '%Y-%m'),
                    r.nama,
                    k.nama_kota,
                    c.nama_cabang,
                    kat.nama_kategori
                ORDER BY periode ASC
            ");

            $data['laporan'] = $query->getResultArray();

            // 🔹 Pie Chart
            $totalQuery = $db->query("
                SELECT 
                    SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS total_pemasukan,
                    SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS total_pengeluaran
                FROM transaksi t
                WHERE DATE(tanggal) BETWEEN '$startDate' AND '$endDate'
                AND deleted_at IS NULL
                $filterCabang
            ");
            $data['total'] = $totalQuery->getRowArray();

            // 🔹 Transaksi terbaru
           $transaksiQuery = $db->query("
    SELECT t.*, kategori.nama_kategori
    FROM transaksi t
    JOIN kategori ON t.id_kategori = kategori.id_kategori
    WHERE t.tanggal BETWEEN '$startDate' AND '$endDate'
    AND t.deleted_at IS NULL
    $filterCabang
    ORDER BY t.tanggal DESC
    LIMIT 10
");
$data['transaksi'] = $transaksiQuery->getResultArray();


        } else {
            // 🔹 default: 6 bulan terakhir
            $endDate   = date("Y-m-t");
            $startDate = date("Y-m-01", strtotime("-5 months"));

            if ($id_cabang) {
                $filterCabang .= " AND t.id_cabang = '$id_cabang'";
            } elseif ($id_kota) {
                $filterCabang .= " AND t.id_cabang IN (
                    SELECT id_cabang FROM cabang WHERE id_kota = '$id_kota' AND id_rumah = '$id_rumah'
                )";
            } elseif ($id_rumah) {
                $filterCabang .= " AND t.id_cabang IN (
                    SELECT id_cabang FROM cabang WHERE id_rumah = '$id_rumah'
                )";
            }

            $query = $db->query("
                SELECT 
                    DATE_FORMAT(t.tanggal, '%Y-%m') AS periode,
                    r.nama AS rumah_ibadah,
                    k.nama_kota AS kota,
                    c.nama_cabang AS cabang,
                    kat.nama_kategori AS kategori,
                    SUM(CASE WHEN t.jenis = 'Pemasukan' THEN t.jumlah ELSE 0 END) AS pemasukan,
                    SUM(CASE WHEN t.jenis = 'Pengeluaran' THEN t.jumlah ELSE 0 END) AS pengeluaran
                FROM transaksi t
                JOIN cabang c ON t.id_cabang = c.id_cabang
                JOIN kota k ON c.id_kota = k.id_kota
                JOIN rumah_ibadah r ON c.id_rumah = r.id_rumah
                LEFT JOIN kategori kat ON t.id_kategori = kat.id_kategori
                WHERE t.tanggal BETWEEN '$startDate' AND '$endDate'
                  AND t.deleted_at IS NULL
                  $filterCabang
                GROUP BY 
                    DATE_FORMAT(t.tanggal, '%Y-%m'),
                    r.nama,
                    k.nama_kota,
                    c.nama_cabang,
                    kat.nama_kategori
                ORDER BY periode ASC
            ");
            $data['laporan'] = $query->getResultArray();

            $totalQuery = $db->query("
                SELECT 
                    SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS total_pemasukan,
                    SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS total_pengeluaran
                FROM transaksi t
                WHERE deleted_at IS NULL
                AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                $filterCabang
            ");
            $data['total'] = $totalQuery->getRowArray();

           $transaksiQuery = $db->query("
    SELECT t.*, kategori.nama_kategori
    FROM transaksi t
    JOIN kategori ON t.id_kategori = kategori.id_kategori
    WHERE t.deleted_at IS NULL
    AND t.tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    $filterCabang
    ORDER BY t.tanggal DESC
    LIMIT 10
");
$data['transaksi'] = $transaksiQuery->getResultArray();

        }

        $data['start'] = $start;
        $data['end']   = $end;

        return view('kas/dashboard', $data);
    }

    // =============================
    // AJAX: Ambil Kota berdasarkan Rumah Ibadah
    // =============================
    public function getKotaByRumah($id_rumah = null)
    {
        $id_rumah = $id_rumah ?? $this->request->getGet('id_rumah');

        $query = $this->db->query("
            SELECT DISTINCT k.id_kota, k.nama_kota
            FROM cabang c
            JOIN kota k ON c.id_kota = k.id_kota
            WHERE c.id_rumah = '$id_rumah'
            ORDER BY k.nama_kota ASC
        ");
        return $this->response->setJSON($query->getResultArray());
    }

    // =============================
    // AJAX: Ambil Cabang berdasarkan Kota
    // =============================
    public function getCabangByKota()
    {
        $id_kota  = $this->request->getGet('id_kota');
        $id_rumah = $this->request->getGet('id_rumah');

        $query = $this->db->query("
            SELECT id_cabang, nama_cabang
            FROM cabang
            WHERE id_kota = '$id_kota' 
            AND id_rumah = '$id_rumah'
            AND status_delete = 0
            ORDER BY nama_cabang ASC
        ");
        return $this->response->setJSON($query->getResultArray());
    }

    // =============================
    // AJAX: Ambil Kategori berdasarkan Rumah Ibadah
    // =============================
    public function getKategoriByRumah()
    {
        $id_rumah = $this->request->getGet('id_rumah');

        $query = $this->db->query("
            SELECT id_kategori, nama_kategori
            FROM kategori
            WHERE id_rumah = '$id_rumah' 
            AND status = 0
            ORDER BY nama_kategori ASC
        ");
        return $this->response->setJSON($query->getResultArray());
    }
}
