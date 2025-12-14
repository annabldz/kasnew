<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\MenuModel;
use App\Models\Alumni\Background_model;


class Filter extends BaseController
{
    protected $absenModel;
    protected $menuModel;
    protected $backgroundModel;
    protected $session;

    public function __construct()
    {
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
        $this->backgroundModel = new Background_model();
        $this->session = session();
        helper(['url', 'form', 'log']);
    }

    public function index()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();
        $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
        $data['alumni'] = $this->absenModel->getAlumniByTahun(null);
        $data['background'] = $this->absenModel->getBackground();

        $data['group'] = $this->menuModel->getGroup($level);
        $data['menus'] = $this->menuModel->getMenusWithAccess($level);
        $data['menus_akses'] = $this->menuModel->getMenusByGroup($level);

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

        return view('alumni/header', $merged)
            . view('alumni/filter', $data)
            . view('alumni/footer');
    }}

    public function get_carousel_by_tahun()
    {
        $tahun = $this->request->getGet('tahun');
        $data['tahun_lulusan'] = $this->absenModel->getDistinctTahunLulusan();
        $data['alumni'] = $this->absenModel->getAlumniByTahun($tahun);
        $data['background'] = $this->absenModel->getBackground();

        return view('alumni/partials/carousel_alumni', $data);
    }

    public function edit_background($id)
    {
       $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();
        $data['background'] = $this->absenModel->getBackground();
        $data['group'] = $this->menuModel->getGroup($level);
        $data['menus'] = $this->menuModel->getMenusWithAccess($level);
        $data['menus_akses'] = $this->menuModel->getMenusByGroup($level);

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

        return view('alumni/header', $merged)
            . view('alumni/editbackground', $data)
            . view('alumni/footer');
    }}

    public function edit($id)
    {
        $data['bg'] = $this->backgroundModel->get_by_id($id);
        return view('alumni/partials/carousel_background', $data);
    }

    public function savebackground()
    {
        $file = $this->request->getFile('background_image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets_alumni/img/', $newName);

            $db = \Config\Database::connect();
            $db->table('background')->update([], [
                'background_file' => $newName
            ]);

            return redirect()->to('alumni/filter')->with('success', 'Background berhasil diperbarui.');
        }

        return redirect()->to('alumni/filter')->with('error', 'Gagal mengunggah gambar.');
    }

}
