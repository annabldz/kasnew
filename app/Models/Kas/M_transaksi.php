<?php
namespace App\Models\Kas;
use CodeIgniter\HTTP\CURLRequest;

use CodeIgniter\Model;

class M_transaksi extends Model
{
    protected $table = 'transaksi';

    // public function getPrediksiDanaAI()
    // {
    //     $db = db_connect();
    //     $data = $db->query("
    //         SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, SUM(jumlah) AS total
    //         FROM transaksi
    //         WHERE jenis = 'Pemasukan'
    //         GROUP BY bulan
    //         ORDER BY bulan DESC
    //         LIMIT 6
    //     ")->getResultArray();

    //     if (empty($data)) {
    //         return [
    //             'bulan_depan' => date('F Y', strtotime('+1 month')),
    //             'prediksi' => 'Tidak ada data'
    //         ];
    //     }

    //     $bulan = array_column($data, 'bulan');
    //     $total = array_column($data, 'total');
    //     $trend = round(array_sum($total) / count($total));

    //     $prompt = "Berdasarkan data pemasukan per bulan berikut: " . json_encode($data) .
    //               ". Prediksi berapa total pemasukan bulan depan dalam format angka saja.";

    //     $response = $this->callAI($prompt);

    //     return [
    //         'bulan_depan' => date('F Y', strtotime('+1 month')),
    //         'prediksi' => $response ?? $trend
    //     ];
    // }
public function getPrediksiDanaAI($id_rumah = null, $id_kota = null, $id_cabang = null, $id_kategori = null, $start = null, $end = null)
{
    $builder = $this->db->table('transaksi t')
        ->select('MONTH(t.tanggal) AS bulan, YEAR(t.tanggal) AS tahun,
                  SUM(CASE WHEN t.jenis = "Pemasukan" THEN t.jumlah ELSE 0 END) AS total_pemasukan,
                  SUM(CASE WHEN t.jenis = "Pengeluaran" THEN t.jumlah ELSE 0 END) AS total_pengeluaran')
        ->join('rumah_ibadah r', 'r.id_rumah = t.id_rumah', 'left')
        ->join('kota k', 'k.id_kota = t.id_kota', 'left')
        ->join('cabang c', 'c.id_cabang = t.id_cabang', 'left')
        ->join('kategori ka', 'ka.id_kategori = t.id_kategori', 'left')
        ->where('t.status', 0)
        ->groupBy(['tahun', 'bulan'])
        ->orderBy('tahun DESC, bulan DESC');

    if ($id_rumah) $builder->where('t.id_rumah', $id_rumah);
    if ($id_kota) $builder->where('t.id_kota', $id_kota);
    if ($id_cabang) $builder->where('t.id_cabang', $id_cabang);
    if ($id_kategori) $builder->where('t.id_kategori', $id_kategori);
    if ($start && $end) {
        $builder->where("DATE_FORMAT(t.tanggal, '%Y-%m') >=", $start, false);
        $builder->where("DATE_FORMAT(t.tanggal, '%Y-%m') <=", $end, false);
    }

    $query = $builder->get();
    if ($query === false) {
        $error = $this->db->error();
        throw new \Exception('Query gagal: ' . $error['message']);
    }
    $data = $query->getResultArray();

    if (empty($data)) {
        return [
            'bulan_depan' => date('F Y', strtotime('+1 month')),
            'prediksi' => 'Data tidak cukup untuk prediksi.'
        ];
    }

    $totals = array_map(fn($d) => $d['total_pemasukan'] - $d['total_pengeluaran'], $data);
    $prompt = "Berikut data total pemasukan dan pengeluaran per bulan: " 
        . json_encode($data) .
        ". Berdasarkan tren, berikan prediksi realistis untuk total pemasukan bulan depan (hanya angka, tanpa kata lain).";

    $prediksiAI = $this->callAI($prompt);

    // 🧠 Tambahkan fallback sebelum return
    // if ($prediksiAI == "Tidak dapat memprediksi" || empty($prediksiAI) || !is_numeric($prediksiAI)) {
    //     $prediksiAI = round(array_sum($totals) / count($totals));
    // }

    return [
        'bulan_depan' => date('F Y', strtotime('+1 month')),
        'prediksi' => $prediksiAI
    ];
}

    // private function callAI($prompt)
    // {
    //     $apiKey = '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'; // Token Hugging Face kamu
    //     $url = 'https://api-inference.huggingface.co/models/meta-llama/Llama-3-8b-instruct';

    //     $headers = [
    //         "Authorization: Bearer $apiKey",
    //         "Content-Type: application/json"
    //     ];

    //     $postData = json_encode([
    //         "inputs" => $prompt,
    //         "parameters" => ["max_new_tokens" => 64]
    //     ]);

    //     $ch = curl_init($url);
    //     curl_setopt_array($ch, [
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_POST => true,
    //         CURLOPT_HTTPHEADER => $headers,
    //         CURLOPT_POSTFIELDS => $postData
    //     ]);

    //     $result = curl_exec($ch);
    //     curl_close($ch);

    //     $data = json_decode($result, true);
    //     return $data[0]['generated_text'] ?? null;
    // }
private function callAI($prompt)
{
    $apiKey = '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'; // pakai token barumu (yang punya izin inference)
    $url = 'https://api-inference.huggingface.co/models/meta-llama/Llama-3-8b-instruct';

    $headers = [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ];

    $postData = json_encode([
        "inputs" => $prompt,
        "parameters" => [
            "max_new_tokens" => 80,
            "temperature" => 0.2
        ]
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_TIMEOUT => 60
    ]);

    $result = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) return "Error koneksi AI: $error";

    $data = json_decode($result, true);

    // Ambil teks prediksi
    if (isset($data[0]['generated_text'])) {
        $text = trim($data[0]['generated_text']);
    } elseif (isset($data['generated_text'])) {
        $text = trim($data['generated_text']);
    } else {
        return "Tidak dapat memprediksi";
    }

    // Ambil hanya angka dari hasil prediksi
    preg_match('/[0-9.,]+/', $text, $matches);
return isset($matches[0]) ? preg_replace('/[^0-9]/', '', $matches[0]) : "Tidak dapat memprediksi";

}

}
