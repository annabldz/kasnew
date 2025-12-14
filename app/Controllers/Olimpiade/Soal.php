<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\M_belajar;
use App\Models\Olimpiade\M_log;

class Soal extends BaseController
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
        $hehe['love'] = $this->M_belajar->level();

        $mapel = $this->db->query("
        SELECT 
            m.id_mapel, m.nama_mapel,
            COUNT(s.id_soal) as jumlah_soal
        FROM mapel m
        LEFT JOIN soal s ON m.id_mapel = s.id_mapel AND s.deleted_at IS NULL
        WHERE m.deleted_at IS NULL
        GROUP BY m.id_mapel, m.nama_mapel
        ")->getResult();

		if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Bank Soal.');
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/soal/soal', ['mapel' => $mapel]);
        echo view('olimpiade/admin/footer');
    }}

    public function detail($id_mapel)
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->level();

        $db = \Config\Database::connect();

        // Ambil tingkat unik
        $tingkatList = $db->table('kelas')
            ->select('kelas.tingkat')
            ->join('soal', 'soal.kelas=kelas.id_kelas')
            ->where('soal.id_mapel', $id_mapel)
            ->groupBy('kelas.tingkat')
            ->get()
            ->getResult();

        // Ambil kesulitan unik
        $kesulitanList = $db->table('soal')
            ->select('kesulitan')
            ->where('id_mapel', $id_mapel)
            ->groupBy('kesulitan')
            ->get()
            ->getResult();

        $data['tingkatList'] = $tingkatList;
        $data['kesulitanList'] = $kesulitanList;

        $mapel = $db->table('mapel')
            ->where('id_mapel', $id_mapel)
            ->where('deleted_at', null)
            ->get()
            ->getRow();

        $soalBuilder = $db->table('soal')
            ->join('kelas', 'kelas.id_kelas = soal.kelas')
            ->where('soal.id_mapel', $id_mapel)
            ->where('soal.deleted_at', null);

        // Tambahkan filter jika ada
        if (!empty($_GET['tingkat'])) {
            $soalBuilder->where('kelas.tingkat', $_GET['tingkat']);
        }   

        if (!empty($_GET['kesulitan'])) {
            $soalBuilder->where('soal.kesulitan', $_GET['kesulitan']);
        }

        $soal = $soalBuilder->get()->getResult();

        $kelas = $db->table('kelas')
        ->select('kelas.tingkat')
        ->join('soal', 'soal.kelas = kelas.id_kelas')
        ->where('soal.id_mapel', $id_mapel)
        ->where('kelas.deleted_at', null)
        ->get()
        ->getResult();
        if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Detail Soal.');

        $data = [
            'mapel' => $mapel,
            'soal' => $soal,
            'kelas' => $kelas,
            'tingkatList' => $tingkatList,
            'kesulitanList' => $kesulitanList
        ];
		$headerData = array_merge($apel, $hee);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/soal/detail', $data);
        echo view('olimpiade/admin/footer');
    }}

    public function input($id_mapel)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level == 1 || $level == 2) {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->level();
        $hehe['kelas'] = $this->M_belajar->kelas();
        $db = \Config\Database::connect();
        $mapel = $db->table('mapel')
            ->where('id_mapel', $id_mapel)
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        
         if ($level === '1' || $level === '2' || $level === '3') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses halaman Input Soal.');
		$headerData = array_merge($apel, $hee);
        $xixi = array_merge( ['mapel' => $mapel], $hehe);
        echo view('olimpiade/admin/header', $headerData);
        echo view('olimpiade/soal/inputsoal', $xixi);
        echo view('olimpiade/admin/footer');
    }}
 
    public function inputsave($id_mapel)
    {
        $db = \Config\Database::connect();
        $soal = $this->request->getPost();

        $data = [
            'id_mapel'      => $id_mapel,
            'pertanyaan'    => $soal['pertanyaan'],
            'gambar'        => null, 
            'opsi_a'        => $soal['opsi_a'],
            'opsi_b'        => $soal['opsi_b'],
            'opsi_c'        => $soal['opsi_c'],
            'opsi_d'        => $soal['opsi_d'],
            'jawaban_benar' => $soal['jawaban_benar'],
            'kelas'         => $soal['kelas'],
            'kesulitan'       => $soal['tingkat'],
            'dibuat_oleh'   => session()->get('id'), 
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        $db->table('soal')->insert($data);

        return redirect()->to(base_url('olimpiade/soal/detail/' . $id_mapel));
    }

}