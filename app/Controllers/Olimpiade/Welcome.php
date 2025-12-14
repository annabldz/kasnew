<?php

namespace App\Controllers\Olimpiade;

use App\Models\Olimpiade\SesiUjianModel;
use CodeIgniter\I18n\Time;

class Welcome extends BaseController
{
   public function index()
{
    if (!session()->get('id_sesi')) {
        return redirect()->to('/olimpiade/token');
    }

    $db = \Config\Database::connect();

    $tokenData = $db->table('sesi_ujian')
        ->select('paket_soal.nama_paket')
        ->join('token_ujian', 'token_ujian.id_token = sesi_ujian.id_token')
        ->join('paket_soal', 'paket_soal.id_paket = token_ujian.id_paket')
        ->where('sesi_ujian.id_sesi', session()->get('id_sesi'))
        ->get()
        ->getRow();

    $nama_paket = $tokenData ? $tokenData->nama_paket : 'Tidak Diketahui';

    return view('olimpiade/welcome/welcome', [
        'nama_paket' => $nama_paket
    ]);
}


    public function start()
    {
        $id_sesi  = session()->get('id_sesi');
        $id_token = session()->get('id_token');

        // Ambil aktif_sampai dari database
        $tokenModel = new \App\Models\Olimpiade\TokenModel();
        $token      = $tokenModel->find($id_token);

        if (!$token) {
            return redirect()->back()->with('error', 'Token ujian tidak ditemukan.');
        }

        $waktu_mulai   = Time::now();
        $waktu_selesai = Time::parse($token['aktif_sampai']); // langsung pakai waktu aktif_sampai dari DB

        $sesiModel = new SesiUjianModel();
        $sesiModel->update($id_sesi, [
            'waktu_mulai'   => $waktu_mulai->toDateTimeString(),
            'waktu_selesai' => $waktu_selesai->toDateTimeString(),
            'status'        => 'Berjalan',
        ]);

        session()->set('waktu_mulai', $waktu_mulai->toDateTimeString());
        session()->set('waktu_selesai', $waktu_selesai->toDateTimeString());

        return redirect()->to('/olimpiade/ujian');
    }

}
