<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;

class Kota extends BaseController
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
        $hehe['love'] = $this->M_belajar->kota();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Kota.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/kota/kota', $hehe);
        echo view('kas/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->kotadelete();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted kota.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/kota/deleted', $hehe);
        echo view('kas/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {

            $where = ['id_kota' => $id];
            $hehe['love'] = $this->M_belajar->getwhere('kota', $where);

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
            echo view('kas/kota/editkota', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');

        $dataAlumni = [
            'nama_kota' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_kota' => $id];
        $this->M_belajar->edit('kota', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data kota ' . $dataAlumni['nama_kota'] . ' dengan ID: ' . $id);

        return redirect()->to('kas/kota');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeleteRumah($id_alumni);
        log_activity(session()->get('id'), "Menghapus data kota dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Kota berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Data Kota tidak ditemukan');
        }

        return redirect()->to('kas/kota/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restoreRumah($id_alumni);
        log_activity(session()->get('id'), "Merestore data kota dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Kota berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Data Kota tidak ditemukan');
        }

        return redirect()->to('kas/kota');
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

            log_activity($id_user, 'Mengakses halaman Input Kota.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/kota/inputkota', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'nama_kota' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('kota', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan kota: {$userData['nama_kota']}");

        return redirect()->to(base_url('kas/kota'));
    }
}