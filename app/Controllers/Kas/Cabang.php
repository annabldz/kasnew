<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;

class Cabang extends BaseController
{
    protected $absenModel;
 	protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->absenModel = new M_belajar();
        $this->M_belajar = new \App\Models\Kas\M_belajar(); 
        $this->db = \Config\Database::connect();
		helper(['url', 'log']);
    }

    public function index () { 

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->cabang();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Cabang.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/cabang/cabang', $hehe);
        echo view('kas/admin/footer');
    }}

    public function deleted () {
		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log();
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->cabangdelete();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted cabang rumah ibadah.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/cabang/deleted', $hehe);
        echo view('kas/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {
            $where = ['cabang.id_cabang' => $id];
            $hehe['love'] = $this->M_belajar->jcabang($where);
            $hehe['ibadah'] = $this->M_belajar->ibadah();
            $hehe['kota'] = $this->M_belajar->kota();

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->ibadah();
            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Edit Cabang Rumah Ibadah.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/cabang/editcabang', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $jumlah = str_replace('.', '', $this->request->getPost('jumlah'));

        $dataAlumni = [
            'id_rumah' => $request->getPost('id_rumah'),
            'id_kota' => $request->getPost('id_kota'),
            'nama_cabang' => $request->getPost('nama'),
            'alamat' => $request->getPost('alamat'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_cabang' => $id];
        $this->M_belajar->edit('cabang', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data cabang rumah ibadah ' . $dataAlumni['nama_cabang'] . ' dengan ID: ' . $id);

        return redirect()->to('kas/cabang');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeletecabang($id_alumni);
        log_activity(session()->get('id'), "Menghapus data cabang rumah ibadah dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Cabang Rumah Ibadah berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Data Cabang Rumah Ibadah tidak ditemukan');
        }

        return redirect()->to('kas/cabang/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restorecabang($id_alumni);
        log_activity(session()->get('id'), "Merestore data cabang rumah ibadah dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Data Cabang Rumah Ibadah berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Data Cabang Rumah Ibadah tidak ditemukan');
        }

        return redirect()->to('kas/cabang');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->cabang();
            $hehe['ibadah'] = $this->M_belajar->ibadah();
            $hehe['kota'] = $this->M_belajar->kota();

            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Data Cabang Rumah Ibadah.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/cabang/inputcabang', $hehe);
            echo view('kas/admin/footer');
        }
    }
 
    public function inputsave()
    {
        $session = session();

        $userData = [
            'id_rumah' => $this->request->getPost('rumah'),
            'id_kota' => $this->request->getPost('kota'),
            'nama_cabang' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('cabang', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan cabang: {$userData['nama_cabang']}");

        return redirect()->to(base_url('kas/cabang'));
    }
}