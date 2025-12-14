<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\M_log;

use App\Models\Alumni\M_user;
use App\Models\Alumni\MenuModel;

class Dashboard extends BaseController {

    protected $userModel;
    protected $absenModel;
    protected $menuModel;

    public function __construct()
    {
        $this->userModel = new M_user();
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
    }


    public function index()
    {
        $session = session(); 
        if ($session->get('id') > 0) {
            $joyce = new \App\Models\Alumni\M_absen();

            $id = $session->get('id');
            $level = $session->get('level');

            $where = ['id_user' => $id];
            $wendy['anjas'] = $joyce->getwhere('user', $where);
            $apel['mey'] = $joyce->settings();
            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);
            if ($level == "14") {
                $where = ['siswa.user' => $id];
                $hee['prof'] = $joyce->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level == "1" || $level == "2") {
                $where = ['id_user' => $id];
                $hee['prof'] = $joyce->getwhere('user', $where);
            } else {
                $where = ['siswa.id_user' => $id];
                $hee['prof'] = $joyce->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            }

            helper('log');
            log_activity($id, 'Mengakses halaman Dashboard');
            $akses['menus'] = $this->menuModel->getMenusByGroup($level);

            $hehe = array_merge($apel, $hee, $akses);
            echo view('alumni/header', $hehe);
            echo view('alumni/dashboard', $wendy);
            echo view('alumni/footer');
        } else {
            return redirect()->to('login');
        }
    }

}
