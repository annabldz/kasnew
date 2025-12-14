<?php

namespace App\Controllers\Alumni;
use App\Controllers\BaseController;

use App\Models\Alumni\M_absen;
use App\Models\Alumni\MenuModel;
 
class Menu extends BaseController
{
    protected $absenModel;
    protected $menuModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
        $this->session = session();
        $this->db = \Config\Database::connect();
        helper(['url', 'log']);
    }

   
    public function akses($level)
    {
        if ($this->session->get('level') == 1) {
            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);
            $apel['mey'] = $this->absenModel->settings();
            // Cek user session level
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

            $dataHeader = array_merge($apel, $hee, $akses);

            echo view('alumni/header', $dataHeader);
            echo view('alumni/akses', $data);
            echo view('alumni/footer');

        } else {
            return redirect()->to('/login');
        }
    }
    public function save()
    {
        $id_group = $this->request->getPost('id_level');
        $selected_menus = $this->request->getPost('menus');

        $db = \Config\Database::connect();
        $builder = $db->table('privileges');
        $builder->where('id_level', $id_group)->delete();

        if (!empty($selected_menus)) {
            $data = [];
            foreach ($selected_menus as $id_menu) {
                $data[] = [
                    'id_level' => $id_group,
                    'id_menu' => $id_menu
                ];
            }
            $builder->insertBatch($data);
        }

        return redirect()->to('alumni/menu/akses/' . $id_group);
    }
}
