<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Mapel extends BaseController
{

 	protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
        $this->db = \Config\Database::connect();
		helper(['url', 'log']);
    }

    public function index () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->mapel();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Mapel.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/mapel/mapel', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->mapeldelete();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted mapel.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/mapel/deleted', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1) {

            $where = ['id_mapel' => $id];
            $hehe['love'] = $this->M_belajar->getwhere('mapel', $where);

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->mapel();
            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/mapel/editmapel', $hehe);
            echo view('olimpiade/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $email = $request->getPost('email');
        $password = $request->getPost('password');

        $dataAlumni = [
            'nama_mapel' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_mapel' => $id];
        $this->M_belajar->edit('mapel', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data mapel ' . $dataAlumni['nama_mapel'] . ' dengan ID: ' . $id);

        return redirect()->to('olimpiade/mapel');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeleteMapel($id_alumni);
        log_activity(session()->get('id'), "Menghapus data mapel dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Mapel berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Mapel tidak ditemukan');
        }

        return redirect()->to('olimpiade/mapel/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restoreMapel($id_alumni);
        log_activity(session()->get('id'), "Merestore data mapel dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Mapel berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Mapel tidak ditemukan');
        }

        return redirect()->to('olimpiade/mapel');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->mapel();

            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Mapel.');
            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/mapel/inputmapel', $hehe);
            echo view('olimpiade/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'nama_mapel' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('mapel', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan mapel: {$userData['nama_mapel']}");

        return redirect()->to(base_url('olimpiade/mapel'));
    }
}