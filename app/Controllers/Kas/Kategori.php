<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;

class Kategori extends BaseController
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
        $hehe['love'] = $this->M_belajar->kategori();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Kategori.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/kategori/kategori', $hehe);
        echo view('kas/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->kategoridelete();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted kategori.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/kategori/deleted', $hehe);
        echo view('kas/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {

            $where = ['kategori.id_kategori' => $id];
            $hehe['love'] = $this->M_belajar->jkategori($where);
            $hehe['ibadah'] = $this->M_belajar->ibadah();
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
            echo view('kas/kategori/editkategori', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $email = $request->getPost('email');
        $password = $request->getPost('password');

        $dataAlumni = [
            'id_rumah' => $request->getPost('ibadah'),
            'nama_kategori' => $request->getPost('nama'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_kategori' => $id];
        $this->M_belajar->edit('kategori', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data kategori ' . $dataAlumni['nama_kategori'] . ' dengan ID: ' . $id);

        return redirect()->to('kas/kategori');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeleteKategori($id_alumni);
        log_activity(session()->get('id'), "Menghapus data kategori dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Kategori berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Kategori tidak ditemukan');
        }

        return redirect()->to('kas/kategori/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restoreKategori($id_alumni);
        log_activity(session()->get('id'), "Merestore data kategori dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Kategori berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Kategori tidak ditemukan');
        }

        return redirect()->to('kas/kategori');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->level();
            $hehe['ibadah'] = $this->M_belajar->ibadah();

            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Kategori.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/kategori/inputkategori', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'id_rumah' => $this->request->getPost('ibadah'),
            'nama_kategori' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('kategori', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan kategori: {$userData['nama_kategori']}");

        return redirect()->to(base_url('kas/kategori'));
    }
}