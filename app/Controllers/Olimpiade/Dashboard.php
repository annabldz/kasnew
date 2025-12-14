<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Dashboard extends BaseController
{

 	protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
		helper(['url', 'log']);
    }

    public function index () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		$jumlahLog = $logModel->where('id_user', $id_user)
                      ->where('activity', 'Berhasil login!')
                      ->countAllResults();

		$firstLogin = ($jumlahLog <= 1);

		$apel['mey'] = $this->M_belajar->settings();

		if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		
		$headerData = array_merge($apel, $hee);
		$hehe = array_merge($hee, ['firstLogin' => $firstLogin]);
		log_activity($id_user, 'Mengakses dashboard.');
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/dashboard', $hehe);
        echo view('olimpiade/admin/footer');
    }

    public function pilih () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		$jumlahLog = $logModel->where('id_user', $id_user)
                      ->where('activity', 'Berhasil login!')
                      ->countAllResults();

		$firstLogin = ($jumlahLog <= 1);

		$apel['mey'] = $this->M_belajar->settings();

		if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		
		$headerData = array_merge($apel, $hee);
		$hehe = array_merge($hee, ['firstLogin' => $firstLogin]);
		log_activity($id_user, 'Mengakses halaman pilih login.');
        echo view('olimpiade/pilih', $hehe);
    }
}