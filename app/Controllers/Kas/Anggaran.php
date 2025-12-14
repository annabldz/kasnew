<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;

class Anggaran extends BaseController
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
        $hehe['love'] = $this->M_belajar->anggaran();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Anggaran.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/anggaran/anggaran', $hehe);
        echo view('kas/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->anggarandelete();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted anggaran.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/anggaran/deleted', $hehe);
        echo view('kas/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {
            $where = ['anggaran.id_anggaran' => $id];
            $hehe['love'] = $this->M_belajar->janggaran($where);
            $hehe['kategori'] = $this->M_belajar->kategori();
            $hehe['ibadah'] = $this->M_belajar->ibadah();
            $hehe['kota'] = $this->M_belajar->kota();
            $hehe['cabang'] = $this->M_belajar->cabang();
            
            $apel['mey'] = $this->M_belajar->settings();
            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Edit Anggaran.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/anggaran/editanggaran', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $jumlah = str_replace('.', '', $this->request->getPost('jumlah'));
        $rawJumlah = $this->request->getPost('jumlah');
        $cleanJumlah = preg_replace('/[^\d]/', '', $rawJumlah);
        $dataAlumni = [
            'id_kategori' => $request->getPost('id_kategori'),
            'id_kota' => $request->getPost('kota'),
            'id_cabang' => $request->getPost('cabang'),
            'id_rumah' => $request->getPost('ibadah'),
            'periode' => $request->getPost('periode'),
            'jenis' => $request->getPost('jenis'),
            'keterangan' => $request->getPost('keterangan'),
            'total_anggaran' => (int)$cleanJumlah,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_anggaran' => $id];
        $this->M_belajar->edit('anggaran', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data anggaran ' . $dataAlumni['keterangan'] . ' dengan ID: ' . $id);

        return redirect()->to('kas/anggaran');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDeleteanggaran($id_alumni);
        log_activity(session()->get('id'), "Menghapus data anggaran dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Anggaran berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'Anggaran tidak ditemukan');
        }

        return redirect()->to('kas/anggaran/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restoreanggaran($id_alumni);
        log_activity(session()->get('id'), "Merestore data anggaran dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'Anggaran berhasil direstore');
        } else {
            session()->setFlashdata('error', 'Anggaran tidak ditemukan');
        }

        return redirect()->to('kas/anggaran');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->anggaran();
            $hehe['kategori'] = $this->M_belajar->kategori();
            $hehe['ibadah'] = $this->M_belajar->ibadah();
            $hehe['kota'] = $this->M_belajar->kota();
            $hehe['cabang'] = $this->M_belajar->cabang();

            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input Anggaran.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/anggaran/inputanggaran', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

        $userData = [
            'id_kota' => $this->request->getPost('kota'),
            'id_cabang' => $this->request->getPost('cabang'),
            'id_rumah' => $this->request->getPost('ibadah'),
            'id_kategori' => $this->request->getPost('kategori'),
            'periode' => $this->request->getPost('periode'),
            'jenis' => $this->request->getPost('jenis'),
            'keterangan' => $this->request->getPost('keterangan'),
            'total_anggaran' => $this->request->getPost('jumlah'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('anggaran', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan anggaran: {$userData['keterangan']}");

        return redirect()->to(base_url('kas/anggaran'));
    }

    public function getKotaByRumah($id_rumah)
{
    $data = $this->db->table('cabang')
        ->distinct()
        ->select('kota.id_kota, kota.nama_kota')
        ->join('kota', 'cabang.id_kota = kota.id_kota')
        ->where('cabang.id_rumah', $id_rumah)
        ->get()
        ->getResultArray();

    return $this->response->setJSON($data);
}

public function getCabangByKota($id_kota, $id_rumah)
{
    $data = $this->db->table('cabang')
        ->where('id_kota', $id_kota)
        ->where('id_rumah', $id_rumah)
        ->get()
        ->getResultArray();

    return $this->response->setJSON($data);
}

public function getKategoriByRumah($id_rumah)
{
    $data = $this->db->table('kategori')
        ->where('id_rumah', $id_rumah)
        ->get()
        ->getResultArray();

    return $this->response->setJSON($data);
}

public function getKotaByRumah2($id_rumah) { 
    $data = $this->db->table('cabang') ->distinct() 
    ->select('kota.id_kota, kota.nama_kota') 
    ->join('kota', 'cabang.id_kota = kota.id_kota') 
    ->where('cabang.id_rumah', $id_rumah) 
    ->get() 
    ->getResult(); 
    
    echo json_encode($data); 
} 

public function getCabangByKota2($id_kota, $id_rumah) { 
    $data = $this->db->table('cabang') 
    ->where('id_kota', $id_kota) 
    ->where('id_rumah', $id_rumah) 
    ->get() 
    ->getResult(); 
    
    echo json_encode($data); 
} 

public function getKategoriByRumah2($id_rumah) { 
    $data = $this->db->table('kategori') 
    ->where('id_rumah', $id_rumah) 
    ->get() 
    ->getResult(); 
    
    echo json_encode($data); 
}

}