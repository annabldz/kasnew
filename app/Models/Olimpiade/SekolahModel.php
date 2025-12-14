<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class SekolahModel extends Model
{
    protected $table = 'sekolah';
    protected $primaryKey = 'id_sekolah';
    protected $allowedFields = ['nama_sekolah', 'status_delete', 'created_at', 'updated_at', 'deleted_at'];

    public function getByPaketSoal($id_paket)
    {
        return $this->db->table('sekolah sek')
            ->select('sek.id_sekolah, sek.nama_sekolah')
            ->join('rombel r', 'r.id_sekolah = sek.id_sekolah')
            ->join('kelas k', 'r.id_kelas = k.id_kelas')
            ->join('siswa s', 's.id_rombel = r.id_rombel')
            ->join('user u', 'u.id_user = s.id_user')
            ->join('sesi_ujian su', 'su.id_user = u.id_user')
            ->join('token_ujian tu', 'tu.id_token = su.id_token')
            ->where('tu.id_paket', $id_paket)
            ->groupBy('sek.id_sekolah')
            ->get()->getResult();
    }
    public function getByPaketAndRombel($id_paket, $id_rombel)
{
    return $this->db->table('siswa s')
        ->select('u.nama as nama_siswa, COUNT(j.id_jawaban) AS total_soal, SUM(j.benar) AS total_benar, (SUM(j.benar) / COUNT(j.id_jawaban) * 100) AS nilai')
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
        ->where('j.status_delete', 0)
        ->groupBy('s.id_siswa, u.nama')
        ->orderBy('nilai', 'DESC')
        ->get()->getResult();
}
}
