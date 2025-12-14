<?php
namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;
use App\Models\Kas\M_transaksi;

use Config\Database;

class Dashboard extends BaseController
{
    protected $db;
    protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->baseUrl = 'https://api-inference.huggingface.co/models/';
        $this->model = 'microsoft/DialoGPT-medium';
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Kas\M_belajar();
        $this->db = Database::connect();  
        helper(['url', 'logkas']);
    }

    public function index()
    {
            $model = new \App\Models\Kas\M_transaksi();

// Ambil filter dari GET
$id_rumah    = $this->request->getGet('id_rumah');
$id_kota     = $this->request->getGet('id_kota');
$id_cabang   = $this->request->getGet('id_cabang');
$id_kategori = $this->request->getGet('id_kategori');
$start       = $this->request->getGet('start');
$end         = $this->request->getGet('end');

// Kirim ke model supaya prediksi sesuai filter
$prediksi = $model->getPrediksiDanaAI($id_rumah, $id_kota, $id_cabang, $id_kategori, $start, $end);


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

        if ($id_kategori) {
            $filterCabang .= " AND t.id_kategori = '$id_kategori'";
        }

        // --- filter tanggal ---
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
        } else {
            // default 6 bulan terakhir
            $endDate   = date("Y-m-t");
            $startDate = date("Y-m-01", strtotime("-5 months"));
        }

        // 🔹 Filter hirarki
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

        // 🔹 Query laporan (chart)
        $laporan = $db->query("
            SELECT 
                DATE_FORMAT(t.tanggal, '%Y-%m') AS periode,
                SUM(CASE WHEN t.jenis = 'Pemasukan' THEN t.jumlah ELSE 0 END) AS pemasukan,
                SUM(CASE WHEN t.jenis = 'Pengeluaran' THEN t.jumlah ELSE 0 END) AS pengeluaran
            FROM transaksi t
            WHERE t.deleted_at IS NULL
              $filterCabang
              AND t.tanggal BETWEEN '$startDate' AND '$endDate'
            GROUP BY DATE_FORMAT(t.tanggal, '%Y-%m')
            ORDER BY periode ASC
        ")->getResultArray();

        // ✅ kalau kosong, kasih data default
        if (empty($laporan)) {
            $laporan = [[
                'periode' => '',
                'pemasukan' => 0,
                'pengeluaran' => 0
            ]];
        }

        $data['laporan'] = $laporan;

        // 🔹 Query transaksi tabel
        $transaksi = $db->query("
            SELECT t.*, kat.nama_kategori
            FROM transaksi t
            LEFT JOIN kategori kat ON t.id_kategori = kat.id_kategori
            WHERE t.deleted_at IS NULL
              $filterCabang
              AND t.tanggal BETWEEN '$startDate' AND '$endDate'
            ORDER BY t.tanggal DESC
            LIMIT 10
        ")->getResultArray();

        $data['transaksi'] = $transaksi ?? [];

        // 🔹 Hitung total (pie chart)
        $total = $db->query("
            SELECT 
                SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) AS total_pemasukan,
                SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) AS total_pengeluaran
            FROM transaksi t
            WHERE t.deleted_at IS NULL
              $filterCabang
              AND t.tanggal BETWEEN '$startDate' AND '$endDate'
        ")->getRowArray();

        if (!$total) {
            $total = ['total_pemasukan' => 0, 'total_pengeluaran' => 0];
        }
        $data ['prediksi'] = $prediksi;
        $data['total'] = $total;
        $data['start'] = $start;
        $data['end']   = $end;

        return view('kas/dashboard', $data);
    }

    // ==============================
    // AJAX Dropdown
    // ==============================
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

    public function getPrediksiDanaAI()
{
    $db = db_connect();
    $data = $db->query("
        SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, SUM(jumlah) AS total
        FROM transaksi
        WHERE jenis = 'Pemasukan'
        GROUP BY bulan
        ORDER BY bulan DESC
        LIMIT 6
    ")->getResultArray();

    if (empty($data)) {
        return ['bulan_depan' => date('F Y', strtotime('+1 month')), 'prediksi' => 'Tidak ada data'];
    }

    $bulan = array_column($data, 'bulan');
    $total = array_column($data, 'total');
    $trend = round(array_sum($total) / count($total));

    // 🔹 Kirim ke AI (Hugging Face)
    $prompt = "Berdasarkan data pemasukan per bulan berikut: " . json_encode($data) .
              ". Prediksi berapa total pemasukan bulan depan dalam format angka saja.";

    $response = $this->callAI($prompt);

    return [
        'bulan_depan' => date('F Y', strtotime('+1 month')),
        'prediksi' => $response ?? $trend
    ];
}

private function callAI($prompt)
{
    $apiKey = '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';
    $url = 'https://api-inference.huggingface.co/models/meta-llama/Llama-3-8b-instruct';

    $headers = [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ];

    $postData = json_encode([
        "inputs" => $prompt,
        "parameters" => ["max_new_tokens" => 64]
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => $postData
    ]);

    $result = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($result, true);
    return $data[0]['generated_text'] ?? null;
}

}
