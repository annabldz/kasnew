<?php

namespace App\Controllers;

use App\Models\M_absen;
use App\Models\M_web;
use App\Models\MenuModel;
use App\Models\M_deletealumni;
use CodeIgniter\Controller;

class Web extends BaseController
{
    protected $absenModel;
    protected $webModel;
    protected $menuModel;
    protected $deleteAlumniModel;
    protected $session;

    public function __construct()
    {
        $this->absenModel = new M_absen();
        $this->webModel = new M_web();
        $this->menuModel = new MenuModel();
        $this->deleteAlumniModel = new M_deletealumni();
        $this->session = session();
        helper(['url', 'form', 'log']);
    }

    public function index()
    {
        if ($this->session->get('id_group') != 1) {
            return redirect()->to('/login');
        }

        $apel['mey'] = $this->absenModel->settings();
        $id_group = $this->session->get('id_group');

        $data['group'] = $this->menuModel->getGroup($id_group);
        $data['menus'] = $this->menuModel->getMenusWithAccess($id_group);

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == "Alumni") {
            $where = ['alumni.id_user' => $id_user];
            $hee['prof'] = $this->absenModel->jwhere1('user', 'alumni', 'user.id_user=alumni.id_user', $where);
        } elseif (in_array($level, ['Admin', 'Superadmin'])) {
            $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
        }

        $akses['menus'] = $this->menuModel->getMenusByGroup($id_group);
        $data = array_merge($apel, $hee ?? [], $akses);

        return view('header', $data)
            . view('web', $apel)
            . view('footer');
    }

    public function editweb($id)
    {
        if ($this->session->get('id_group') != 1) {
            return redirect()->to('/login');
        }

        $apel['mey'] = $this->absenModel->settings();
        $wendy['mey'] = $this->absenModel->getWhere('setting', ['id' => $id]);

        $id_group = $this->session->get('id_group');
        $data['group'] = $this->menuModel->getGroup($id_group);
        $data['menus'] = $this->menuModel->getMenusWithAccess($id_group);

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == "Alumni") {
            $hee['prof'] = $this->absenModel->jwhere1('user', 'alumni', 'user.id_user=alumni.id_user', ['alumni.id_user' => $id_user]);
        } elseif (in_array($level, ['Admin', 'Superadmin'])) {
            $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
        }

        $akses['menus'] = $this->menuModel->getMenusByGroup($id_group);
        $data = array_merge($apel, $hee ?? [], $akses);

        return view('header', $data)
            . view('editweb', $apel)
            . view('footer');
    }

    public function saveweb()
    {
        $oldFoto = $this->request->getPost('fotoweb_lama');
        $file = $this->request->getFile('fotoweb');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets_alumni/img/', $newName);

            if (!empty($oldFoto) && file_exists(FCPATH . 'assets_alumni/img/' . $oldFoto)) {
                unlink(FCPATH . 'assets_alumni/img/' . $oldFoto);
            }
        } else {
            $newName = $oldFoto;
        }

        $data = [
            'nama' => $this->request->getPost('namaweb'),
            'foto' => $newName,
        ];

        $this->webModel->update_setting($data);

        session()->setFlashdata('success', 'Setting web berhasil diperbarui!');
        return redirect()->to(base_url('alumni/web'));
    }
}
