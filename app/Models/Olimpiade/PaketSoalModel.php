<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class PaketSoalModel extends Model
{
    protected $table = 'paket_soal';
    protected $primaryKey = 'id_paket';
    protected $allowedFields = ['nama_paket', 'kelas', 'jumlah_soal', 'deskripsi', 'dibuat_oleh', 'created_at', 'updated_at', 'deleted_at'];
    protected $useTimestamps = false;

   public function nih()
    {
        return $this->db->table('paket_soal')
            ->select('paket_soal.*, user.username, kelas.tingkat, COUNT(paket_soal_detail.id_soal) as jumlah_soal')
            ->join('user', 'paket_soal.dibuat_oleh = user.id_user')
            ->join('kelas', 'paket_soal.kelas = kelas.id_kelas')
            ->join('paket_soal_detail', 'paket_soal_detail.id_paket = paket_soal.id_paket', 'left')
            ->where('paket_soal.status_delete', 0)
            ->groupBy('paket_soal.id_paket')
            ->get()
            ->getResult();
    }

    
}
