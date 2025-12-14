<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Kelas extends BaseController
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
        $hehe['love'] = $this->M_belajar->kelas();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Kelas.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/kelas/kelas', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->kelasdelete();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted kelas.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/kelas/deleted', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1) {

            $where = ['id_kelas' => $id];
            $hehe['love'] = $this->M_belajar->getwhere('kelas', $where);

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->level();
            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/kelas/editkelas', $hehe);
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
            'tingkat' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_kelas' => $id];
        $this->M_belajar->edit('kelas', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data kelas ' . $dataAlumni['tingkat'] . ' dengan ID: ' . $id);

        return redirect()->to('olimpiade/kelas');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeletekelas($id_alumni);
        log_activity(session()->get('id'), "Menghapus data kelas dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Kelas berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Kelas tidak ditemukan');
        }

        return redirect()->to('olimpiade/kelas/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restorekelas($id_alumni);
        log_activity(session()->get('id'), "Merestore data kelas dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Kelas berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Kelas tidak ditemukan');
        }

        return redirect()->to('olimpiade/kelas');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->kelas();

            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Kelas.');
            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/kelas/inputkelas', $hehe);
            echo view('olimpiade/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'tingkat' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('kelas', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan kelas: {$userData['tingkat']}");

        return redirect()->to(base_url('olimpiade/kelas'));
    }
}