<?php

namespace App\Controllers\Olimpiade;

use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;
use App\Models\Olimpiade\KelasModel;
use App\Models\Olimpiade\RombelModel;

class Siswa extends BaseController
{
    protected $absenModel;
    protected $M_belajar;
    protected $kelasModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->absenModel = new M_belajar();
        $this->M_belajar = new M_belajar();
        $this->kelasModel = new KelasModel();
        $this->rombelModel = new RombelModel();
        $this->session = session();
        $this->db = \Config\Database::connect();
        helper(['url', 'log']);
    }

    public function index()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if (in_array($level, [1, 2, 3])) {
            $data['mey'] = $this->M_belajar->settings();
            $data['love'] = $this->M_belajar->siswa(); // Pastikan fungsi ini sudah update relasi rombel

            $data['prof'] = ($level <= 3) ? $this->M_belajar->profile() : null;
            log_activity($id_user, 'Mengakses data Siswa.');

            echo view('olimpiade/admin/header', $data);
            echo view('olimpiade/siswa/siswa', $data);
            echo view('olimpiade/admin/footer');
        }
    }

    public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if (in_array($level, [1, 2])) {
            $data['mey'] = $this->M_belajar->settings();
            $data['sekolah'] = $this->M_belajar->sekolah();
            $data['rombel'] = $this->M_belajar->rombel(); // pastikan ada di model

            $data['prof'] = $this->M_belajar->profile();
            log_activity($id_user, 'Mengakses halaman Input Siswa.');

            echo view('olimpiade/admin/header', $data);
            echo view('olimpiade/siswa/inputsiswa', $data);
            echo view('olimpiade/admin/footer');
        }
    }

    public function inputsave()
    {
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
            'level' => 4,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $id_user = $this->M_belajar->input('user', $userData);

        $siswaData = [
            'id_user' => $id_user,
            'nis' => $this->request->getPost('nis'),
            'id_rombel' => $this->request->getPost('rombel'), // disesuaikan
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->M_belajar->input('siswa', $siswaData);

        log_activity(session()->get('id'), "Menambahkan siswa baru: {$userData['nama']}");

        return redirect()->to('olimpiade/siswa');
    }

    public function edit($id)
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if (in_array($level, [1, 2])) {
            $data['mey'] = $this->M_belajar->settings();
            $data['prof'] = $this->M_belajar->profile();
            $data['level'] = $this->M_belajar->level();

            $data['love'] = $this->M_belajar->getSiswaDetailById($id); // update: ambil detail berdasarkan id
            $data['rombel'] = $this->M_belajar->rombel();
            $data['kelas'] = $this->M_belajar->kelas();
            $data['sekolah'] = $this->M_belajar->sekolah();

            echo view('olimpiade/admin/header', $data);
            echo view('olimpiade/siswa/editsiswa', $data);
            echo view('olimpiade/admin/footer');
        }
    }

   public function editsave()
{
    $request = service('request');
    $id = $request->getPost('id');
    $idUser = $request->getPost('id_user');

    $foto = $request->getFile('file');
    $namaFileFoto = null;

    if ($foto && $foto->isValid() && !$foto->hasMoved()) {
        $namaFileFoto = $foto->getRandomName();
        $foto->move('assets_olimpiade/img/', $namaFileFoto);

        $userLama = $this->absenModel->getWhere('user', ['id_user' => $idUser]);
        if ($userLama && $userLama->foto && file_exists('assets_olimpiade/img/' . $userLama->foto)) {
            unlink('assets_olimpiade/img/' . $userLama->foto);
        }
    }

    $dataSiswa = [
        'nis'         => $request->getPost('nis'),
        'id_rombel'   => $request->getPost('rombel'),
        'updated_at'  => date('Y-m-d H:i:s'),
    ];
    $this->absenModel->edit('siswa', $dataSiswa, ['id_siswa' => $id]);

    $dataUser = [
        'username'    => $request->getPost('username'),
        'nama'        => $request->getPost('nama'),
        'updated_at'  => date('Y-m-d H:i:s'),
    ];

    if ($namaFileFoto) {
        $dataUser['foto'] = $namaFileFoto;
    }

    $password = $request->getPost('password');
    if (!empty($password)) {
        $dataUser['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $this->absenModel->edit('user', $dataUser, ['id_user' => $idUser]);

    log_activity(session()->get('id'), 'Mengedit data siswa ' . $dataUser['nama']);

    return redirect()->to('olimpiade/siswa')->with('success', 'Data siswa berhasil diupdate.');
}

    public function deleted()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1) {
            $data['mey'] = $this->M_belajar->settings();
            $data['love'] = $this->M_belajar->siswadelete();
            $data['prof'] = $this->M_belajar->profile();

            log_activity($id_user, 'Mengakses data deleted siswa.');
            echo view('olimpiade/admin/header', $data);
            echo view('olimpiade/siswa/deleted', $data);
            echo view('olimpiade/admin/footer');
        }
    }

    public function soft($id)
    {
        $this->M_belajar->deletesiswa($id);
        log_activity(session()->get('id'), "Soft delete siswa ID: $id");
        return redirect()->to('olimpiade/siswa/deleted');
    }

    public function restore($id)
    {
        $this->M_belajar->restoresiswa($id);
        log_activity(session()->get('id'), "Restore siswa ID: $id");
        return redirect()->to('olimpiade/siswa');
    }

    public function getRombelBySekolah()
    {
        $id = $this->request->getPost('id_sekolah');
        $rombel = $this->rombelModel->where('id_sekolah', $id)->findAll();

        $options = '<option value="">-- Pilih Rombel --</option>';
        foreach ($rombel as $r) {
            $options .= '<option value="' . $r['id_rombel'] . '">' . $r['nama_rombel'] . '</option>';
        }
        return $options;
    }
}
