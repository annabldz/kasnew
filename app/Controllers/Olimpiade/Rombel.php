<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Rombel extends BaseController
{
    protected $absenModel;
 	protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->absenModel = new M_belajar();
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
        $hehe['love'] = $this->M_belajar->rombel();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Rombel.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/rombel/rombel', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->rombeldelete();
		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted rombel.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/rombel/deleted', $hehe);
        echo view('olimpiade/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1) {

            $where = ['rombel.id_rombel' => $id];
            $hehe['love'] = $this->absenModel->jrombel($where);
            $hehe['sekolah'] = $this->M_belajar->sekolah();
            $hehe['kelas'] = $this->M_belajar->kelas();

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->rombel();
            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Edit Rombel.');
            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/rombel/editrombel', $hehe);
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
            'id_sekolah' => $request->getPost('sekolah'),
            'id_kelas' => $request->getPost('id_kelas'),
            'nama_rombel' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_rombel' => $id];
        $this->M_belajar->edit('rombel', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data rombel ' . $dataAlumni['nama_rombel'] . ' dengan ID: ' . $id);

        return redirect()->to('olimpiade/rombel');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeleterombel($id_alumni);
        log_activity(session()->get('id'), "Menghapus data rombel dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Rombel berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Rombel tidak ditemukan');
        }

        return redirect()->to('olimpiade/rombel/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restorerombel($id_alumni);
        log_activity(session()->get('id'), "Merestore data rombel dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Rombel berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Rombel tidak ditemukan');
        }

        return redirect()->to('olimpiade/rombel');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->rombel();
            $hehe['sekolah'] = $this->M_belajar->sekolah();
            $hehe['kelas'] = $this->M_belajar->kelas();

            if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Rombel.');
            $headerData = array_merge($apel, $hee);
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/rombel/inputrombel', $hehe);
            echo view('olimpiade/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'id_sekolah' => $this->request->getPost('sekolah'),
            'id_kelas' => $this->request->getPost('kelas'),
            'nama_rombel' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('rombel', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan rombel: {$userData['nama_rombel']}");

        return redirect()->to(base_url('olimpiade/rombel'));
    }
}