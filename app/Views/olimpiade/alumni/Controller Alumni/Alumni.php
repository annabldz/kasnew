<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\MenuModel;
use App\Models\Alumni\M_deletealumni;
use App\Models\Alumni\M_user;

class Alumni extends BaseController
{
    protected $absenModel;
    protected $menuModel;
    protected $deleteAlumniModel;
    protected $session;

    public function __construct()
    {
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
        $this->deleteAlumniModel = new M_deletealumni();
        $this->session = session();
        helper(['url', 'log']);
    }

    public function index()
    {
		$level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $data = [
                'title' => 'Data Alumni',
                'anjas' => $this->absenModel->alumni(),
                // 'deleted_user' => $this->deleteAlumniModel->getDeletedAlumni(),
                'showWelcome' => false
            ];

            $apel['mey'] = $this->absenModel->settings();
            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);

            
            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }
			
            $akses['menus'] = $this->menuModel->getMenusByGroup($level);

            $headerData = array_merge($apel, $hee, $akses);

            echo view('alumni/header', $headerData);
            echo view('alumni/alumni', $data);
            echo view('alumni/footer');

            log_activity($id_user, 'Mengakses halaman data Alumni');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }

	public function deleted_alumni()
    {
		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1) {
            $apel['mey'] = $this->absenModel->settings();

            $data['title'] = 'Data Alumni';
            $data['anjas'] = $this->absenModel->alumni();
            $data['deleted_user'] = $this->deleteAlumniModel->getDeletedAlumni();
            $data['showWelcome'] = false;

            $id_group = session()->get('id_group');
            $data['group'] = $this->menuModel->getGroup($id_group);
            $data['menus'] = $this->menuModel->getMenusWithAccess($id_group);
            $data['menus2'] = $this->menuModel->getMenusByGroup($id_group);

            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            log_activity(session()->get('id'), 'Mengakses halaman data Alumni yang Terhapus');
			$akses['menus'] = $this->menuModel->getMenusByGroup($level);
			$headerData = array_merge($apel, $hee, $akses);
            return view('alumni/header', $headerData)
                . view('alumni/deleted_alumni', $data)
                . view('alumni/footer');
        }

            return redirect()->to('/landing_page_erp/Home/dashboard');
    }

    public function editalumni($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->absenModel->settings();

            $where = ['siswa.id_siswa' => $id];
            $data['anjas'] = $this->absenModel->jwhere1('siswa', 'user', 'siswa.user=user.id_user', $where);

            $id_group = session()->get('id_group');
            $data['group'] = $this->menuModel->getGroup($id_group);
            $data['menus'] = $this->menuModel->getMenusWithAccess($id_group);

            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            return view('alumni/editalumni', $data);
        }

            return redirect()->to('/landing_page_erp/Home/dashboard');
    }

    public function savealumni()
    {
        $request = service('request');

        $statusPendidikan = $request->getPost('status_pendidikan');
        $tempatPendidikan = '-';
        if ($statusPendidikan == "SMA") {
            $tempatPendidikan = $request->getPost('tempat_sma');
        } elseif ($statusPendidikan == "SMK") {
            $tempatPendidikan = $request->getPost('tempat_smk');
        } elseif ($statusPendidikan == "Kuliah") {
            $tempatPendidikan = $request->getPost('tempat_kuliah');
        }

        $statusBekerja = $request->getPost('bekerja');
        $tempatBekerja = ($statusBekerja == "Iya") ? $request->getPost('tempat_bekerja') : '-';

        $id = $request->getPost('id');
        $email = $request->getPost('email');
        $password = $request->getPost('password');

        $dataAlumni = [
            'nama_siswa' => $request->getPost('nama'),
            'jurusan' => $request->getPost('jurusan'),
            'tahun_lulusan' => $request->getPost('tahun'),
            'nis' => $request->getPost('nis'),
            'tempat_lahir' => $request->getPost('tempat'),
            'tanggal_lahir' => $request->getPost('tanggal'),
            'alamat' => $request->getPost('alamat'),
            'no_hp' => $request->getPost('nomor'),
            'status_pendidikan' => $statusPendidikan,
            'tempat_pendidikan' => $tempatPendidikan,
            'bekerja' => $statusBekerja,
            'tempat_bekerja' => $tempatBekerja,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_siswa' => $id];
        $this->absenModel->edit('siswa', $dataAlumni, $whereAlumni);

        $dataUser = [
            'email' => $email,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if (!empty($password)) {
            $dataUser['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $whereUser = ['id_user' => $request->getPost('id_user')];
        $this->absenModel->edit('user', $dataUser, $whereUser);

        log_activity(session()->get('id'), 'Mengedit data alumni ' . $dataAlumni['nama_siswa'] . ' dengan ID: ' . $id);

        return redirect()->to('/alumni/alumni');
    }

    public function hapusalumni($id_alumni)
    {
        $result = $this->deleteAlumniModel->softDelete($id_alumni);
        log_activity(session()->get('id'), "Menghapus data alumni dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'User berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'User tidak ditemukan');
        }

        return redirect()->to('/alumni/alumni/deleted_alumni');
    }

    public function restorealumni($id_alumni)
    {
        $result = $this->deleteAlumniModel->restore($id_alumni);
        log_activity(session()->get('id'), "Merestore data alumni dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'User berhasil direstore');
        } else {
            session()->setFlashdata('error', 'User tidak ditemukan');
        }

        return redirect()->to('/alumni/alumni');
    }


	public function inputalumni()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->absenModel->settings();
            $joyce = new M_absen();
            $mey = new M_user();
            $data['anjas'] = $joyce->tampil('siswa', 'id_siswa');
            $data['user']  = $joyce->tampil('user', 'id_user');
            $data['iyah']  = $joyce->inputalumni('siswa', 'user', 'siswa.user=user.id_user');
            $data['rombel'] = $mey->tampilrombel();
            $id_group = $this->session->get('id_group');
            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);

            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            return view('alumni/inputalumni', $data);
        }

            return redirect()->to('/landing_page_erp/Home/dashboard');
    }

    public function saveialumni()
    {
        $session = session();
        $joyce = new M_absen();

        $file = $this->request->getFile('file');
        $filename = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filename = $file->getRandomName();
            $file->move('assets_alumni/img', $filename);
        }

        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        $userData = [
            'foto' => $filename,
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => $password,
            'level' => 14,
            'jenjang' => 0,
            'jabatan' => 0,
            'pendaftaran' => 0,
            // 'id_group' => 3,
            'email' => $this->request->getPost('mail'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // $joyce->input('user', $userData);
        $success = $joyce->input('user', $userData);

        if (!$success) {
    echo "GAGAL INSERT USER";
    exit;
}
        $db = \Config\Database::connect();
        $id_user = $db->insertID();

        $statusPendidikan = $this->request->getPost('status_pendidikan');
        $tempatPendidikan = '-';
        if ($statusPendidikan === "SMA") {
            $tempatPendidikan = $this->request->getPost('tempat_sma');
        } elseif ($statusPendidikan === "SMK") {
            $tempatPendidikan = $this->request->getPost('tempat_smk');
        } elseif ($statusPendidikan === "Kuliah") {
            $tempatPendidikan = $this->request->getPost('tempat_kuliah');
        }
        $id_rombel = $this->request->getPost('id_rombel');
        $statusBekerja = $this->request->getPost('bekerja');
        $tempatBekerja = ($statusBekerja === "Iya") ? $this->request->getPost('tempat_bekerja') : '-';

        $alumniData = [
            'user' => $id_user,
            'nama_siswa' => $this->request->getPost('nama'),
            'nis' => $this->request->getPost('nis'),
            'jurusan' => $this->request->getPost('jurusan'),
            'tahun_lulusan' => $this->request->getPost('tahun'),
            'tempat_lahir' => $this->request->getPost('tempat'),
            'tanggal_lahir' => $this->request->getPost('tanggal'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('nomor'),
            'status_pendidikan' => $statusPendidikan,
            'tempat_pendidikan' => $tempatPendidikan,
            'bekerja' => $statusBekerja,
            'tempat_bekerja' => $tempatBekerja,
            'rombel'         => $id_rombel,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $joyce->input('siswa', $alumniData);
        if (!$success) {
            echo "GAGAL INSERT SISWA";
            exit;
        }

        // Logging activity (pastikan ada fungsi log_activity CI4-compatible)
        log_activity($session->get('id'), "Menambahkan alumni: {$alumniData['nama_siswa']} dengan ID user: {$id_user}");

        return redirect()->to(base_url('alumni/alumni'));
    }

    public function valid_password($str): bool
    {
        if (preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $str)) {
            return true;
        }

        session()->setFlashdata('error', 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.');
        return false;
    }
}