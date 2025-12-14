<?php

namespace App\Controllers\Olimpiade;

use App\Models\Olimpiade\PaketSoalDetailModel;
use App\Models\Olimpiade\JawabanModel;
use App\Models\Olimpiade\SesiUjianModel;
use App\Models\Olimpiade\TokenModel;
use App\Models\Olimpiade\SoalModel;

class Ujian extends BaseController
{
   public function index()
{
    $id_token = session()->get('id_token');
    $id_user  = session()->get('id');

    $siswaModel = new \App\Models\Olimpiade\SiswaModel();
    $siswa = $siswaModel->where('id_user', $id_user)->first();

    $data['metode'] = $siswa['metode_jawab'] ?? 'Select';
    
    $detailModel = new PaketSoalDetailModel();
    $data['soalList'] = $detailModel->getSoalByToken($id_token);

    $tokenModel = new \App\Models\Olimpiade\TokenModel();
    $token = $tokenModel->find($id_token);

    // Pastikan token ditemukan
    if (!$token) {
        return redirect()->back()->with('error', 'Token ujian tidak ditemukan.');
    }

    // Kirim waktu aktif_sampai ke view dalam format string (misal Y-m-d H:i:s)
    $data['waktu_selesai'] = $token['aktif_sampai'];

    return view('olimpiade/ujian/ujian', $data);
}


   public function simpanJawaban()
{
    $id_soal = $this->request->getPost('id_soal');
    $jawaban = $this->request->getPost('jawaban');
    $id_sesi = session()->get('id_sesi');

    $soalModel = new \App\Models\Olimpiade\SoalModel();
    $soal = $soalModel->find($id_soal);

    if (!$soal) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Soal tidak ditemukan']);
    }

    $benar = ($jawaban === $soal['jawaban_benar']) ? 1 : 0;

    $jawabanModel = new \App\Models\Olimpiade\JawabanModel();

    $existing = $jawabanModel
        ->where('id_sesi', $id_sesi)
        ->where('id_soal', $id_soal)
        ->first();

    if ($existing) {
        // Update jawaban terakhir
        $jawabanModel->update($existing['id_jawaban'], [
            'jawaban' => $jawaban,
            'benar' => $benar,
            'waktu_jawab' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    } else {
        // Insert jawaban baru
        $jawabanModel->insert([
            'id_sesi' => $id_sesi,
            'id_soal' => $id_soal,
            'jawaban' => $jawaban,
            'benar' => $benar,
            'waktu_jawab' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    return $this->response->setJSON(['status' => 'success', 'benar' => $benar]);
}

    public function logkamera()
    {
        $image = $this->request->getPost('image');
        if ($image) {
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $data = base64_decode($image);

            $filename = WRITEPATH . 'uploads/log_' . time() . '.png';
            file_put_contents($filename, $data);
        }
    }

    public function selesai()
    {
        $id_sesi = session()->get('id_sesi');
        $sesiModel = new SesiUjianModel();
        $sesiModel->update($id_sesi, [
            'status' => 'Selesai',
            'waktu_selesai' => date('Y-m-d H:i:s')
        ]);
        session()->destroy();
        return redirect()->to('/olimpiade/selesai');
    }
    public function diselesaikan()
    {
        $id_sesi = session()->get('id_sesi');
        $sesiModel = new SesiUjianModel();
        $sesiModel->update($id_sesi, [
            'status' => 'Dihentikan',
            'waktu_selesai' => date('Y-m-d H:i:s')
        ]);
        session()->destroy();
        return redirect()->to('/olimpiade/selesai');
    }
}
