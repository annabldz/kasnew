<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\Alumni\LokerModel;
use App\Models\Alumni\MenuModel;
use App\Models\Alumni\M_absen;

class Loker extends BaseController
{
    protected $lokerModel;
    protected $menuModel;
    protected $absenModel;
    protected $session;

    public function __construct()
    {
        $this->lokerModel = new LokerModel();
        $this->menuModel = new MenuModel();
        $this->absenModel = new M_absen();
        $this->session = session();
    }

    public function index()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();

        $data['loker'] = $this->lokerModel->getAll();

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
            $merged = array_merge($dataSettings, $hee, $akses);
        echo view('alumni/header', $merged);
        echo view('alumni/loker', $data);
        echo view('alumni/footer');
    }}

    public function inputLoker()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();

        $data['anjas'] = $this->absenModel->tampil('loker', 'id_loker');
        $data['group'] = $this->menuModel->getGroup($level);
        $data['menus'] = $this->menuModel->getMenusWithAccess($level);

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $merged = array_merge($dataSettings, $hee, $akses);
        echo view('alumni/header', $merged);
        echo view('alumni/inputloker', $data);
        echo view('alumni/footer');
    }}

    public function saveLoker()
    {
        if (!$this->session->get('id')) {
            return redirect()->to('/login');
        }

        $data = [
            'judul' => $this->request->getPost('judul'),
            'perusahaan' => $this->request->getPost('perusahaan'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'contact' => $this->request->getPost('contact'),
            'status' => 'Pending',
            'id_user' => $this->session->get('id')
        ];

        $this->lokerModel->insert($data);
        return redirect()->to('/alumni/loker');
    }

    public function inputViewLoker()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2 || $level == 3) {
            $dataSettings['mey'] = $this->absenModel->settings();

        $data['anjas'] = $this->absenModel->tampil('loker', 'id_loker');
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

        $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $merged = array_merge($dataSettings, $hee, $akses);

        echo view('alumni/header', $merged);
        echo view('alumni/inputviewloker', $data);
        echo view('alumni/footer');
    }}

    public function saveViewLoker()
    {
        if (!$this->session->get('id')) {
            return redirect()->to('/login');
        }

        $data = [
            'judul' => $this->request->getPost('judul'),
            'perusahaan' => $this->request->getPost('perusahaan'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'contact' => $this->request->getPost('contact'),
            'status' => 'Pending',
            'id_user' => $this->session->get('id')
        ];

        $this->lokerModel->insert($data);
        return redirect()->to('/alumni/loker/viewloker?filter=saya_buat');
    }

    public function konfirmasi($id)
    {
        $this->lokerModel->updateStatus($id, 'Valid');
        return redirect()->to('/alumni/loker');
    }

    public function selesai($id)
    {
        $this->lokerModel->updateStatus($id, 'Selesai');
        return redirect()->to('/alumni/loker');
    }

    public function viewLoker()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();

        $filter = $this->request->getGet('filter') ?? 'semua';
        $id_user = $this->session->get('id');

        if ($filter === 'saya_buat') {
            $data['loker'] = $this->lokerModel->where('id_user', $id_user)->findAll();
        } else {
            $data['loker'] = $this->lokerModel->where('status', 'Valid')->findAll();
        }
        $data['filter'] = $filter;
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
            $merged = array_merge($dataSettings, $hee, $akses);

        echo view('alumni/header', $merged);
        echo view('alumni/viewloker', $data);
        echo view('alumni/footer');
    }
}
}