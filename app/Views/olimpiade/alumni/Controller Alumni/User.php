<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\Alumni\M_user;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\M_softdelete;
use App\Models\Alumni\MenuModel;

class User extends BaseController
{
    protected $mUser;
    protected $mAbsen;
    protected $mSoftdelete;
    protected $menuModel;
    protected $session;

    public function __construct()
    {
        $this->mUser = new M_user();
        $this->mAbsen = new M_absen();
        $this->mSoftdelete = new M_softdelete();
        $this->menuModel = new MenuModel();
        $this->session = session();
        helper(['url', 'log', 'form']);
    }

    public function index()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1) {
            $dataSettings['mey'] = $this->mAbsen->settings();

            $whereUser = 'id_user';
            $userData = [
                'title' => 'Data User',
                'anjas' => $this->mAbsen->tampiluser('user', $whereUser),
                'deleted_user' => $this->mSoftdelete->getDeletedUser(),
                'showWelcome' => false,
            ];

            $menuData['group'] = $this->menuModel->getGroup($level);
            $menuData['menus'] = $this->menuModel->getMenusWithAccess($level);

            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->mAbsen->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->mAbsen->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            log_message('info', 'Mengakses halaman data User oleh ' . $id_user);

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $merged = array_merge($dataSettings, $hee, $akses);

            echo view('alumni/header', $merged);
            echo view('alumni/user', $userData);
            echo view('alumni/footer');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }

    public function inputuser()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1) {
            $dataSettings['mey'] = $this->mAbsen->settings();

            $data['anjas'] = $this->mAbsen->tampil('user', 'id_user');

            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);

            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->mAbsen->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->mAbsen->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);

            $merged = array_merge($dataSettings, $hee, $akses);

            echo view('alumni/header', $merged);
            echo view('alumni/inputuser', $data);
            echo view('alumni/footer');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }

    public function saveuser()
    {
        $file = $this->request->getFile('file');
        $filename = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filename = $file->getRandomName();
            $file->move(FCPATH . 'assets_alumni/img/', $filename);
        }

        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        $userData = [
            'foto' => $filename,
            'username' => $this->request->getPost('username'),
            'password' => $password,
            'level' => $this->request->getPost('id_group'),
            'email' => $this->request->getPost('mail'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->mAbsen->input('user', $userData);

        log_activity($this->session->get('id'), "Menambahkan user: " . $userData['username']);

        return redirect()->to(base_url('alumni/user'));
    }
}
