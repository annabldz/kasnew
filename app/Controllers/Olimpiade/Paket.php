<?php

namespace App\Controllers\Olimpiade;

use App\Models\Olimpiade\PaketSoalModel;
use App\Models\Olimpiade\PaketSoalDetailModel;
use App\Models\Olimpiade\SoalModel;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Paket extends BaseController
{
    protected $paketModel;
    protected $session;
    protected $M_belajar;
    protected $paketDetailModel;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
        $this->paketModel = new PaketSoalModel();
        $this->SoalModel = new SoalModel();
        $this->paketDetailModel = new PaketSoalDetailModel();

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

        $data['paket'] = $this->paketModel->nih();

        if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Paket Soal.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/paket/soal', $data);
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
        $data['kelas'] = $this->M_belajar->kelas();
        $data['paket'] = $this->paketModel->findAll();

        if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses halaman Input Paket Soal.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/paket/input', $data);
        echo view('olimpiade/admin/footer');
    }}

    public function store()
    {
        $data = [
            'nama_paket'   => $this->request->getPost('nama_paket'),
            'kelas'        => $this->request->getPost('kelas'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'dibuat_oleh'  => session()->get('id'), 
            'created_at'   => date('Y-m-d H:i:s')
        ];

        $this->paketModel->insert($data);
        return redirect()->to('/olimpiade/paket')->with('success', 'Paket soal berhasil ditambahkan.');
    }
    public function detail($id)
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->level();

        $paket = $this->paketModel
            ->select('paket_soal.*, user.username, kelas.tingkat')
            ->join('user', 'user.id_user = paket_soal.dibuat_oleh')
            ->join('kelas', 'paket_soal.kelas=kelas.id_kelas')
            ->find($id);

        $soal = $this->paketDetailModel
            ->select('paket_soal_detail.*, soal.pertanyaan')
            ->join('soal', 'soal.id_soal = paket_soal_detail.id_soal')
            ->where('paket_soal_detail.id_paket', $id)
            ->where('paket_soal_detail.status_delete', 0)
            ->findAll();
        
        if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses halaman Edit Paket Soal.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/paket/detail',  [
            'paket' => $paket,
            'soal' => $soal,
        ]);
        echo view('olimpiade/admin/footer');

    }}

    public function edit($id)
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->level();
        $hehe['kelas'] = $this->M_belajar->kelas();
        $kelas = $this->M_belajar->kelas();
        $paket = $this->paketModel->find($id);

        if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses halaman Edit Paket Soal.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/paket/edit', ['paket' => $paket, 'kelas' => $kelas]);
        echo view('olimpiade/admin/footer');
    }}

    public function update($id)
    {
        $this->paketModel->update($id, [
            'nama_paket'   => $this->request->getPost('nama_paket'),
            'kelas'        => $this->request->getPost('kelas'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('olimpiade/paket'))->with('success', 'Paket soal berhasil diperbarui.');
    }
     public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['paket'] = $this->M_belajar->paketdelete();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted paket soal.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/paket/deleted', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeletepaket($id_alumni);
        log_activity(session()->get('id'), "Menghapus data paket soal dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Paket Soal berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Paket Soal tidak ditemukan');
        }

        return redirect()->to('olimpiade/paket/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restorepaket($id_alumni);
        log_activity(session()->get('id'), "Merestore data paket soal dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Paket Soal berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Paket Soal tidak ditemukan');
        }

        return redirect()->to('olimpiade/paket');
    }
    public function tambah_soal($id_paket)
    {
        
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2 || $level == 3) {
		$apel['mey'] = $this->M_belajar->settings();
        
        $data['paket'] = $this->paketModel->find($id_paket);
        $data['soal'] = $this->SoalModel->findAll(); 

		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses halaman input soal ke paket soal.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/paket/addsoal', $data);
        echo view('olimpiade/admin/footer');
    }}

    public function insert_soal()
{
    $idPaket = $this->request->getPost('id_paket');
    $idSoalList = $this->request->getPost('id_soal'); // array

    if (!$idSoalList || !is_array($idSoalList)) {
        return redirect()->back()->with('error', 'Harap pilih setidaknya satu soal.');
    }

    $dataToInsert = [];

    foreach ($idSoalList as $idSoal) {
        // Cek apakah kombinasi sudah ada
        $exist = $this->paketDetailModel
            ->where('id_paket', $idPaket)
            ->where('id_soal', $idSoal)
            ->first();

        if (!$exist) {
            $dataToInsert[] = [
                'id_paket' => $idPaket,
                'id_soal' => $idSoal
            ];
        }
    }

    if (!empty($dataToInsert)) {
        $this->paketDetailModel->insertBatch($dataToInsert);
        return redirect()->to('olimpiade/paket/detail/' . $idPaket)->with('success', 'Soal berhasil ditambahkan.');
    } else {
        return redirect()->back()->with('error', 'Semua soal sudah ada dalam paket.');
    }
}
public function delete_soal($id_paket, $id_soal)
{
    $this->paketDetailModel
        ->where('id_paket', $id_paket)
        ->where('id_soal', $id_soal)
        ->delete();

    return redirect()->to(base_url('olimpiade/paket/detail/' . $id_paket))->with('success', 'Soal berhasil dihapus dari paket.');
}


}
