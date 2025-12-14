<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;

class Ibadah extends BaseController
{

 	protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Kas\M_belajar(); 
        $this->db = \Config\Database::connect();
		helper(['url', 'logkas']);
    }

    public function index () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->ibadah();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Rumah Ibadah.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/ibadah/ibadah', $hehe);
        echo view('kas/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->rumahdelete();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted rumah ibadah.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/ibadah/deleted', $hehe);
        echo view('kas/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {

            $where = ['id_rumah' => $id];
            $hehe['love'] = $this->M_belajar->getwhere('rumah_ibadah', $where);

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->level();
            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/ibadah/editrumah', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');

        $dataAlumni = [
            'nama' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_rumah' => $id];
        $this->M_belajar->edit('rumah_ibadah', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data rumah ibadah ' . $dataAlumni['nama'] . ' dengan ID: ' . $id);

        return redirect()->to('kas/ibadah');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeleteRumah($id_alumni);
        log_activity(session()->get('id'), "Menghapus data rumah ibadah dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Rumah Ibadah berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Data Rumah Ibadah tidak ditemukan');
        }

        return redirect()->to('kas/ibadah/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restoreRumah($id_alumni);
        log_activity(session()->get('id'), "Merestore data rumah ibadah dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Rumah Ibadah berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Data Rumah Ibadah tidak ditemukan');
        }

        return redirect()->to('kas/ibadah');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->level();

            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Rumah Ibadah.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/ibadah/inputrumah', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'nama' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('rumah_ibadah', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan rumah ibadah: {$userData['nama']}");

        return redirect()->to(base_url('kas/ibadah'));
    }
}