<?php

namespace App\Controllers\Olimpiade;

use App\Models\Olimpiade\SesiUjianModel;
use CodeIgniter\I18n\Time;
use App\Models\Olimpiade\M_log;
use App\Models\Olimpiade\SekolahModel;
use App\Models\Olimpiade\KelasModel;
use App\Models\Olimpiade\RombelModel;
use App\Models\Olimpiade\JawabanModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Riwayat extends BaseController
{
    protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
		helper(['url', 'log']);
    }
    public function index()
    {
        $level = $this->session->get('level');
        $id_user = session()->get('id'); 
        $logModel = new M_log(); 
        $db = \Config\Database::connect();

        $riwayat = $db->table('sesi_ujian su')
            ->select('
                su.id_sesi, 
                su.waktu_mulai, 
                su.waktu_selesai, 
                m.nama_mapel, 
                ps.nama_paket, 
                su.status,
                COUNT(j.id_soal) AS total_soal,
                SUM(j.benar) AS total_benar,
                ROUND(SUM(j.benar) / COUNT(j.id_soal) * 100, 2) AS nilai
            ')
            ->join('token_ujian tu', 'tu.id_token = su.id_token')
            ->join('paket_soal ps', 'ps.id_paket = tu.id_paket')
            ->join('paket_soal_detail psd', 'psd.id_paket = ps.id_paket')
            ->join('soal s', 's.id_soal = psd.id_soal')
            ->join('mapel m', 'm.id_mapel = s.id_mapel')
            ->join('jawaban j', 'j.id_sesi = su.id_sesi')
            ->where('su.id_user', $id_user)
            ->where('su.status', 'Selesai')
            ->where('j.status_delete', 0)
            ->groupBy('su.id_sesi')
            ->orderBy('su.waktu_mulai', 'DESC')
            ->get()
            ->getResult();

        $apel['mey'] = $this->M_belajar->settings();

		if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		
		$headerData = array_merge($apel, $hee);
		log_activity($id_user, 'Siswa mengakses riwayat ujian.');
        echo view('olimpiade/admin/header2', $headerData);
        echo view('olimpiade/siswa/riwayat', ['riwayat' => $riwayat]);
        echo view('olimpiade/admin/footer');
    }
    public function pengerjaan()
    {
        $level = $this->session->get('level');
            $id_user = session()->get('id'); 
            $logModel = new M_log(); 
        $db = \Config\Database::connect();

        $paketList = $db->table('paket_soal')
            ->select('id_paket, nama_paket')
            ->get()
            ->getResultArray();

        $selectedPaket   = $this->request->getGet('paket');
        $selectedSekolah = $this->request->getGet('sekolah');
        $selectedKelas   = $this->request->getGet('kelas');
        $selectedRombel  = $this->request->getGet('rombel');
        $sekolahList = [];
        if (!empty($selectedPaket)) {
            $sekolahList = $db->table('sekolah sek')
                ->distinct()
                ->select('sek.id_sekolah, sek.nama_sekolah')
                ->join('rombel r', 'r.id_sekolah = sek.id_sekolah')
                ->join('siswa s', 's.id_rombel = r.id_rombel')
                ->join('user u', 'u.id_user = s.id_user')
                ->join('sesi_ujian su', 'su.id_user = u.id_user')
                ->join('token_ujian tu', 'tu.id_token = su.id_token')
                ->where('tu.id_paket', $selectedPaket)
                ->get()
                ->getResultArray();
        }
        $kelasList = [];
        if (!empty($selectedSekolah)) {
            $kelasList = $db->table('kelas k')
                ->distinct()
                ->select('k.id_kelas, k.tingkat')
                ->join('rombel r', 'r.id_kelas = k.id_kelas')
                ->where('r.id_sekolah', $selectedSekolah)
                ->get()
                ->getResultArray();
        }
        $rombelList = [];
        if (!empty($selectedKelas)) {
            $rombelList = $db->table('rombel')
                ->select('id_rombel, nama_rombel')
                ->where('id_kelas', $selectedKelas)
                ->get()
                ->getResultArray();
        }

$builder = $db->table('siswa s')
    ->select('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        sek.nama_sekolah, 
        r.nama_rombel,
        ps.nama_paket,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai,
        
        COUNT(DISTINCT psd.id_soal) AS total_soal,  -- total soal di paket
        SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) AS total_benar,
        (SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) / COUNT(DISTINCT psd.id_soal) * 100) AS nilai
    ')
    ->join('user u', 'u.id_user = s.id_user')
    ->join('rombel r', 'r.id_rombel = s.id_rombel')
    ->join('kelas k', 'k.id_kelas = r.id_kelas')
    ->join('sekolah sek', 'sek.id_sekolah = r.id_sekolah')
    ->join('sesi_ujian su', 'su.id_user = u.id_user')
    ->join('token_ujian tu', 'tu.id_token = su.id_token')
    ->join('paket_soal ps', 'ps.id_paket = tu.id_paket')
    ->join('paket_soal_detail psd', 'psd.id_paket = ps.id_paket')
    ->join('soal so', 'so.id_soal = psd.id_soal')
    ->join('jawaban j', 'j.id_soal = so.id_soal AND j.id_sesi = su.id_sesi', 'left') // biar soal yg gak dijawab tetap ikut
    ->where('psd.status_delete', 0)
    ->groupBy('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        sek.nama_sekolah, 
        r.nama_rombel, 
        ps.nama_paket,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai
    ');




        $riwayat = $builder->get()->getResultArray();
        
        $apel['mey'] = $this->M_belajar->settings();

            if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
                    $where = ['user.id_user' => $id_user];
                    $hee['prof'] = $this->M_belajar->profile();
                } else {
                    $hee['prof'] = null;
                }
            
            $headerData = array_merge($apel, $hee);
            log_activity($id_user, 'Mengakses riwayat pengerjaan ujian siswa.');
            echo view('olimpiade/admin/header', $headerData);
            echo view('olimpiade/riwayat/riwayat', [
            'paketList'       => $paketList,
            'sekolahList'     => $sekolahList,
            'kelasList'       => $kelasList,
            'rombelList'      => $rombelList,
            'riwayat'         => $riwayat,
            'selectedPaket'   => $selectedPaket,
            'selectedSekolah' => $selectedSekolah,
            'selectedKelas'   => $selectedKelas,
            'selectedRombel'  => $selectedRombel,
        ]);
            echo view('olimpiade/admin/footer');
    }

    public function detail($id_sesi)
{
    $level   = $this->session->get('level');
    $id_user = session()->get('id'); 
    $logModel = new M_log(); 
    $db = \Config\Database::connect();

    // ambil info siswa + sesi
    $data['siswa'] = $db->table('sesi_ujian su')
        ->select('s.id_siswa, u.nama, r.nama_rombel, k.tingkat, sek.nama_sekolah, ps.nama_paket, su.id_sesi')
        ->join('user u', 'u.id_user = su.id_user')
        ->join('siswa s', 's.id_user = u.id_user')
        ->join('rombel r', 'r.id_rombel = s.id_rombel')
        ->join('kelas k', 'k.id_kelas = r.id_kelas')
        ->join('sekolah sek', 'sek.id_sekolah = r.id_sekolah')
        ->join('token_ujian tu', 'tu.id_token = su.id_token')
        ->join('paket_soal ps', 'ps.id_paket = tu.id_paket')
        ->where('su.id_sesi', $id_sesi)
        ->get()
        ->getRow();

    // ambil jawaban siswa di sesi tersebut
    $data['jawaban'] = $db->table('jawaban j')
        ->select('so.pertanyaan, j.jawaban, j.benar')
        ->join('soal so', 'so.id_soal = j.id_soal')
        ->where('j.id_sesi', $id_sesi)
        ->where('j.status_delete', 0)
        ->orderBy('so.id_soal', 'ASC')
        ->get()
        ->getResult();

    $apel['mey'] = $this->M_belajar->settings();

    if ($level === '1' || $level === '2' || $level === '3' || $level === '4') {
        $where = ['user.id_user' => $id_user];
        $hee['prof'] = $this->M_belajar->profile();
    } else {
        $hee['prof'] = null;
    }

    $headerData = array_merge($apel, $hee);
    log_activity($id_user, 'Mengakses detail jawaban siswa (berdasarkan sesi).');
    echo view('olimpiade/admin/header', $headerData);
    echo view('olimpiade/riwayat/detail', $data);
    echo view('olimpiade/admin/footer');
}
public function cetakpdf($id_sesi)
{
    $db = \Config\Database::connect();

   $builder = $db->table('sesi_ujian su')
    ->select('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        s.nis,
        su.status,
        r.nama_rombel,
        sek.nama_sekolah, 
        ps.nama_paket,
        m.nama_mapel,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai,
        
        COUNT(DISTINCT psd.id_soal) AS total_soal,
        SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) AS total_benar,
        (SUM(CASE WHEN j.benar = 1 THEN 1 ELSE 0 END) / COUNT(DISTINCT psd.id_soal) * 100) AS nilai
    ')
    ->join('user u', 'u.id_user = su.id_user')
    ->join('siswa s', 's.id_user = u.id_user')
    ->join('rombel r', 'r.id_rombel = s.id_rombel')
    ->join('kelas k', 'k.id_kelas = r.id_kelas')
    ->join('sekolah sek', 'sek.id_sekolah = r.id_sekolah')
    ->join('token_ujian tu', 'tu.id_token = su.id_token')
    ->join('paket_soal ps', 'ps.id_paket = tu.id_paket')
    ->join('paket_soal_detail psd', 'psd.id_paket = ps.id_paket')
    ->join('soal so', 'so.id_soal = psd.id_soal')
    ->join('mapel m', 'm.id_mapel = so.id_mapel')   // <<=== tambahin mapel
    ->join('jawaban j', 'j.id_soal = so.id_soal AND j.id_sesi = su.id_sesi', 'left')
    ->where('psd.status_delete', 0)
    ->where('su.id_sesi', $id_sesi)
    ->groupBy('
        s.id_siswa, 
        u.nama, 
        k.tingkat, 
        s.nis,
        su.status,
        r.nama_rombel,
        sek.nama_sekolah, 
        ps.nama_paket,
        m.nama_mapel,
        su.id_sesi,
        su.waktu_mulai,
        su.waktu_selesai
    ')
    ->get()
    ->getRowArray();


    // Load library Dompdf
    $options = new \Dompdf\Options();
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new \Dompdf\Dompdf($options);

    // View PDF
    $html = view('olimpiade/pdf/hasilpribadi', ['data' => $builder]);

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("hasil_ujian_{$builder['nama']}.pdf", ["Attachment" => true]);
}


public function cetakRombel($id_rombel)
{
    $db = \Config\Database::connect();

   $data = $db->table('siswa s')
    ->select('
        s.id_siswa,
        u.nama,
        k.tingkat,
        r.nama_rombel,
        s.nis,
        sek.nama_sekolah,
        ps.nama_paket,
        mapel.nama_mapel,
        su.waktu_mulai,
        su.waktu_selesai,
        COUNT(j.id_jawaban) AS total_soal,
        SUM(j.benar) AS total_benar,
        (SUM(j.benar)/COUNT(j.id_jawaban)*100) AS nilai,
        su.status
    ')
    ->join('user u', 'u.id_user = s.id_user')
    ->join('rombel r', 'r.id_rombel = s.id_rombel')
    ->join('kelas k', 'k.id_kelas = r.id_kelas')
    ->join('sekolah sek', 'sek.id_sekolah = r.id_sekolah')
    ->join('sesi_ujian su', 'su.id_user = u.id_user')
    ->join('token_ujian tu', 'tu.id_token = su.id_token')
    ->join('paket_soal ps', 'ps.id_paket = tu.id_paket')
    ->join('jawaban j', 'j.id_sesi = su.id_sesi')
    ->join('soal', 'j.id_soal = soal.id_soal')
    ->join('mapel', 'soal.id_mapel = mapel.id_mapel')
    ->where('s.id_rombel', $id_rombel)
    ->where('j.status_delete', 0)
    ->groupBy('s.id_siswa, mapel.id_mapel, su.waktu_mulai, su.waktu_selesai')
    ->get()
    ->getResultArray();


    // Load Dompdf
    $options = new \Dompdf\Options();
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new \Dompdf\Dompdf($options);

    $html = view('olimpiade/pdf/hasilrombel', ['data' => $data]);

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("hasil_rombel.pdf", ["Attachment" => true]);
}

    public function printIndividu($id_siswa)
    {
        $db = \Config\Database::connect();
        $data['detail'] = $db->table('siswa s')
            ->select('u.nama, k.tingkat, sek.nama_sekolah, r.nama_rombel, COUNT(j.id_jawaban) as total_soal, SUM(j.benar) as total_benar, (SUM(j.benar) / COUNT(j.id_jawaban) * 100) as nilai')
            ->join('user u', 'u.id_user = s.id_user')
            ->join('rombel r', 'r.id_rombel = s.id_rombel')
            ->join('kelas k', 'k.id_kelas = r.id_kelas')
            ->join('sekolah sek', 'sek.id_sekolah = r.id_sekolah')
            ->join('sesi_ujian su', 'su.id_user = u.id_user')
            ->join('jawaban j', 'j.id_sesi = su.id_sesi')
            ->where('s.id_siswa', $id_siswa)
            ->groupBy('s.id_siswa')
            ->get()->getRow();

        $html = view('olimpiade/riwayat/pdf_individu', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("riwayat_individu.pdf", ["Attachment" => false]);
    }

    public function printRombel($id_paket, $id_rombel)
    {
        $db = \Config\Database::connect();
        $data['siswa'] = $db->table('siswa s')
            ->select('u.nama, k.tingkat, sek.nama_sekolah, r.nama_rombel, COUNT(j.id_jawaban) as total_soal, SUM(j.benar) as total_benar, (SUM(j.benar) / COUNT(j.id_jawaban) * 100) as nilai')
            ->join('user u', 'u.id_user = s.id_user')
            ->join('rombel r', 'r.id_rombel = s.id_rombel')
            ->join('kelas k', 'k.id_kelas = r.id_kelas')
            ->join('sekolah sek', 'sek.id_sekolah = r.id_sekolah')
            ->join('sesi_ujian su', 'su.id_user = u.id_user')
            ->join('token_ujian tu', 'tu.id_token = su.id_token')
            ->join('paket_soal ps', 'ps.id_paket = tu.id_paket')
            ->join('jawaban j', 'j.id_sesi = su.id_sesi')
            ->where('ps.id_paket', $id_paket)
            ->where('r.id_rombel', $id_rombel)
            ->groupBy('s.id_siswa')
            ->get()->getResult();

        $html = view('olimpiade/riwayat/pdf_rombel', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("riwayat_rombel.pdf", ["Attachment" => false]);
    }
}
