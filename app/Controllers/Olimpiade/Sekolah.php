<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Sekolah extends BaseController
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
        $hehe['love'] = $this->M_belajar->sekolah();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Sekolah.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/sekolah/sekolah', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->sekolahdelete();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted sekolah.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/sekolah/deleted', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1) {

            $where = ['id_sekolah' => $id];
            $hehe['love'] = $this->M_belajar->getwhere('sekolah', $where);

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->sekolah();
            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Edit Sekolah.');
            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/sekolah/editsekolah', $hehe);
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
            'nama_sekolah' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_sekolah' => $id];
        $this->M_belajar->edit('sekolah', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data sekolah ' . $dataAlumni['nama_sekolah'] . ' dengan ID: ' . $id);

        return redirect()->to('olimpiade/sekolah');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeletesekolah($id_alumni);
        log_activity(session()->get('id'), "Menghapus data sekolah dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data sekolah berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Data sekolah tidak ditemukan');
        }

        return redirect()->to('olimpiade/sekolah/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restoresekolah($id_alumni);
        log_activity(session()->get('id'), "Merestore data sekolah dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Sekolah berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Data Sekolah tidak ditemukan');
        }

        return redirect()->to('olimpiade/sekolah');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->sekolah();

            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Sekolah.');
            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/sekolah/inputsekolah', $hehe);
            echo view('olimpiade/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'nama_sekolah' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('sekolah', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan sekolah: {$userData['nama_sekolah']}");

        return redirect()->to(base_url('olimpiade/sekolah'));
    }
}