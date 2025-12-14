<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\TokenModel;
use App\Models\Olimpiade\PaketSoalModel;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;
use App\Models\Olimpiade\SiswaModel;
use App\Models\Olimpiade\SesiUjianModel;

class Token extends BaseController
{
    protected $tokenModel;
    protected $paketModel;


 public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
         $this->tokenModel = new TokenModel();
        $this->paketModel = new PaketSoalModel();

        $this->db = \Config\Database::connect();
		helper(['url', 'log']);
    }

    public function index()
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->level();

        	$data['sekolahList'] = $this->M_belajar->getAllSekolah(); // kamu bisa buat method ini
    $id_sekolah = $this->request->getGet('sekolah'); // dari dropdown

    // Query token
    $tokenQuery = $this->tokenModel
        ->select('token_ujian.*, paket_soal.nama_paket, kelas.tingkat, rombel.nama_rombel, sekolah.nama_sekolah')
        ->join('paket_soal', 'token_ujian.id_paket = paket_soal.id_paket')
        ->join('rombel', 'token_ujian.id_rombel = rombel.id_rombel')
        ->join('kelas', 'rombel.id_kelas=kelas.id_kelas')
        ->join('sekolah', 'rombel.id_sekolah=sekolah.id_sekolah')
        ->where('token_ujian.status_delete', 0);

    if ($id_sekolah) {
        $tokenQuery->where('sekolah.id_sekolah', $id_sekolah);
    }

    $data['tokens'] = $tokenQuery->findAll();
    $data['selected_sekolah'] = $id_sekolah;

        if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Token.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/token/token', $data);
        echo view('olimpiade/admin/footer');
        
    }}

    public function create()
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->level();

        $data['paket_soal'] = $this->paketModel
            ->select('paket_soal.nama_paket')
            ->join('kelas', 'paket_soal.kelas=kelas.id_kelas')
            ->where('paket_soal.status_delete', 0)
            ->findAll();

        $data['sekolah'] = $this->M_belajar->sekolah();
        $data['rombel'] = $this->M_belajar->rombel();
        $data['kelas'] = $this->M_belajar->kelas();
        if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses halaman Input Token.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/token/input', $data);
        echo view('olimpiade/admin/footer');
    }}

    public function save()
    {

        helper('text');
        $aktif_dari   = $this->request->getPost('aktif_dari');
        $aktif_sampai = $this->request->getPost('aktif_sampai');
        $durasi       = (int)$this->request->getPost('durasi');

        $start  = new \DateTime($aktif_dari);
        $end    = new \DateTime($aktif_sampai);
        $diff   = $start->diff($end);
        $selisih_menit = ($diff->h * 60) + $diff->i; // jam ke menit + menit

        if ($selisih_menit !== $durasi) {
            return redirect()->back()->withInput()->with('error', 'Durasi tidak sesuai dengan rentang waktu aktif.');
        }

       $validation = \Config\Services::validation();

        $rules = [
            'kode_token' => 'required',
            'id_paket' => 'required|integer',
            'durasi' => 'required|integer',
            'aktif_dari' => 'required',
            'aktif_sampai' => 'required',
            'metode_jawaban' => 'required|in_list[Select,Kamera]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode('<br>', $validation->getErrors()));
        }
    // do {
    //     $kode_token = strtoupper(random_string('alnum', 6));
    // } while ($this->tokenModel->where('kode_token', $kode_token)->first());

        $data = [
            'id_rombel'      => $this->request->getPost('id_rombel'),
            'kode_token' => $this->request->getPost('kode_token'),
            'id_paket'       => $this->request->getPost('id_paket'),
            'durasi'         => $this->request->getPost('durasi'),
            'aktif_dari'     => $this->request->getPost('aktif_dari'),
            'aktif_sampai'   => $this->request->getPost('aktif_sampai'),
            'metode_jawaban' => $this->request->getPost('metode_jawaban'),
            'boleh_pilih'    => $this->request->getPost('boleh_pilih') ? 1 : 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ];

        $this->tokenModel->insert($data);

        return redirect()->to('/olimpiade/token')->with('success', 'Token berhasil ditambahkan');
    }
public function getRombel($id_sekolah)
{
    $rombel = $this->db->table('rombel')
        ->where('id_sekolah', $id_sekolah)
        ->get()->getResult();

    return $this->response->setJSON($rombel);
}

public function getPaketSoal($id_rombel)
{
    $rombel = $this->M_belajar->getRombelById($id_rombel); // ambil rombel berdasarkan ID
    $id_kelas = $rombel->id_kelas;

    $paketSoal = $this->paketModel
        ->select('id_paket, nama_paket')
        ->where('kelas', $id_kelas)
        ->where('status_delete', 0)
        ->findAll();

    return $this->response->setJSON($paketSoal);
}


    // TAMPILKAN FORM EDIT
    public function edit($id)
    {
        $data['token'] = $this->tokenModel->find($id);
        $data['paket_soal'] = $this->paketModel
            ->where('status_delete', 0)
            ->findAll();

        return view('olimpiade/token/form', $data);
    }

    // UPDATE TOKEN
    public function update($id)
    {
        $data = [
            'kode_token'     => $this->request->getPost('kode_token'),
            'id_paket'       => $this->request->getPost('id_paket'),
            'durasi'         => $this->request->getPost('durasi'),
            'aktif_dari'     => $this->request->getPost('aktif_dari'),
            'aktif_sampai'   => $this->request->getPost('aktif_sampai'),
            'metode_jawaban' => $this->request->getPost('metode_jawaban'),
            'boleh_pilih'    => $this->request->getPost('boleh_pilih') ? 1 : 0,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        $this->tokenModel->update($id, $data);

        return redirect()->to('/olimpiade/token')->with('success', 'Token berhasil diperbarui');
    }

    // SOFT DELETE TOKEN
    public function delete($id)
    {
        $this->tokenModel->update($id, [
            'deleted_at' => date('Y-m-d H:i:s'),
            'status_delete' => 1,
        ]);

        return redirect()->to('/olimpiade/token')->with('success', 'Token berhasil dihapus');
    }
    public function siswa()
    {
        return view('/olimpiade/token/siswa');
    }
public function cek()
{
    $kode_token = $this->request->getPost('kode_token');
    $id_user    = session()->get('id');

    $tokenModel = new TokenModel();
    $sesiModel  = new SesiUjianModel();
    $siswaModel = new SiswaModel();

    // 1. Ambil data token
    $token = $tokenModel->where('kode_token', $kode_token)
                        ->where('status_delete', 0)
                        ->first();

    if (!$token) {
        return redirect()->back()->with('error', 'Token tidak ditemukan!');
    }

    // 2. Cek masa aktif token
    $now = date('Y-m-d H:i:s');
    if ($now < $token['aktif_dari'] || $now > $token['aktif_sampai']) {
        return redirect()->back()->with('error', 'Token belum aktif atau sudah kadaluarsa!');
    }

    // 3. Cek rombel siswa
    $siswa = $siswaModel->where('id_user', $id_user)->first();
    if (!$siswa || $siswa['id_rombel'] != $token['id_rombel']) {
        return redirect()->back()->with('error', 'Token tidak sesuai dengan kelas Anda!');
    }

    // 4. Cek apakah user sudah pernah pakai token ini
    $cekSesi = $sesiModel->where('id_user', $id_user)
                         ->where('id_token', $token['id_token'])
                         ->first();

    if ($cekSesi) {
        return redirect()->back()->with('error', 'Token ini sudah pernah digunakan. Anda tidak bisa mengerjakan lagi.');
    }

    // 5. Buat sesi ujian baru
    $sesi = [
        'id_user'        => $id_user,
        'id_token'       => $token['id_token'],
        'waktu_mulai'    => null, // nanti saat mulai
        'waktu_selesai'  => null,
        'metode_jawaban' => $token['metode_jawaban'],
        'status'         => 'Belum Berjalan',
        'skor'           => 0,
        'created_at'     => date('Y-m-d H:i:s'),
    ];

    $id_sesi = $sesiModel->insert($sesi);

    // 6. Set session ujian
    session()->set('id_token', $token['id_token']);
    session()->set('id_sesi', $id_sesi);
    session()->set('durasi', $token['durasi']);
    session()->set('metode_jawaban', $token['metode_jawaban']);
    session()->set('boleh_pilih', $token['boleh_pilih']);

    return redirect()->to('/olimpiade/welcome');
}

}
