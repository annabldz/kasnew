<?php

namespace App\Controllers\Olimpiade;

use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;
use App\Models\Olimpiade\KelasModel;

class Guru extends BaseController
{
    protected $absenModel;
    protected $menuModel;
     protected $kelasModel;
    protected $deleteAlumniModel;
    protected $session;

    public function __construct()
    {
        $this->absenModel = new M_belajar();
        $this->M_belajar = new M_belajar();
        $this->kelasModel = new KelasModel();
        $this->session = session();
         $this->db = \Config\Database::connect();
        helper(['url', 'log']);
    }

    public function index()
    {
		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2 || $level == 3) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->guru();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Guru.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/guru/guru', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function getBySekolah()
    {
        $id_sekolah = $this->request->getPost('id_sekolah');
        $kelas = $this->kelasModel->where('id_sekolah', $id_sekolah)->findAll();

        echo '<option value="">-- Pilih Kelas --</option>';
        foreach ($kelas as $k) {
            echo '<option value="' . $k['id_kelas'] . '">' . $k['nama_kelas'] . '</option>';
        }
    }

	public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->gurudelete();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted guru.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/guru/deleted', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function edit($id)
    {
            
            $level = $this->session->get('level');
            $id_user = $this->session->get('id');
            if ($level == 1 || $level == 2) {

            $where = ['guru.id_guru' => $id];
            $hehe['love'] = $this->absenModel->jguru('guru', 'user', 'sekolah', 'guru.id_user=user.id_user',  'guru.sekolah=sekolah.id_sekolah', $where);
            $hehe['kelas'] = $this->M_belajar->kelas();
            $hehe['sekolah'] = $this->M_belajar->sekolah();

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->level();
            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/guru/editguru', $hehe);
            echo view('olimpiade/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $email = $request->getPost('username');
        $password = $request->getPost('password');

        $foto = $request->getFile('file');
        $namaFileFoto = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFileFoto = $foto->getRandomName();
            $foto->move('assets_olimpiade/img/', $namaFileFoto); // Pastikan folder ini ada

            $idUser = $request->getPost('id_user');
            $userLama = $this->absenModel->getWhere('user', ['id_user' => $idUser]); // ✔️ Benar

            if ($userLama && $userLama->foto && file_exists('assets_olimpiade/img/' . $userLama->foto)) {
            unlink('assets_olimpiade/img/' . $userLama->foto);
        }
        }

        $dataAlumni = [
            'nik' => $request->getPost('nik'),
            'sekolah' => $request->getPost('sekolah'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $whereAlumni = ['id_guru' => $id];
        $this->absenModel->edit('guru', $dataAlumni, $whereAlumni);

        $dataUser = [
            'username' => $email,
            'nama' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($namaFileFoto) {
            $dataUser['foto'] = $namaFileFoto;
        }


        $whereUser = ['id_user' => $request->getPost('id_user')];

        $this->absenModel->edit('user', $dataUser, $whereUser);

        log_activity(session()->get('id'), 'Mengedit data guru ' . $dataUser['nama'] . ' dengan ID: ' . $id);

        return redirect()->to('olimpiade/guru');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->deleteguru($id_alumni);
        log_activity(session()->get('id'), "Menghapus data guru dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Guru berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Data Guru tidak ditemukan');
        }

        return redirect()->to('olimpiade/guru/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restoreguru($id_alumni);
        log_activity(session()->get('id'), "Merestore data guru dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Guru berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Data Guru tidak ditemukan');
        }

        return redirect()->to('olimpiade/guru');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['kelas'] = $this->M_belajar->kelas();
            $hehe['sekolah'] = $this->M_belajar->sekolah();

            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Guru.');
            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/guru/inputguru', $hehe);
            echo view('olimpiade/admin/footer');
        }
    }
public function inputsave()
{
    $session = session();

    $file = $this->request->getFile('file');
    $filename = '';

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $filename = $file->getRandomName();
        $file->move('assets_olimpiade/img', $filename);
    }

    $password = md5($this->request->getPost('password'));

    $userData = [
        'foto' => $filename,
        'nama' => $this->request->getPost('nama'),
        'username' => $this->request->getPost('username'),
        'password' => $password,
        'level' => 3,
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $id_user = $this->M_belajar->input('user', $userData);

    $siswaData = [
        'id_user' => $id_user,
        'nik' => $this->request->getPost('nik'),
        'sekolah' => $this->request->getPost('sekolah'),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    // Simpan siswa
    $this->M_belajar->input('guru', $siswaData);

    log_activity($session->get('id'), "Menambahkan user dan guru: {$userData['nama']} (ID user: $id_user)");

    return redirect()->to(base_url('olimpiade/guru'));
}


}