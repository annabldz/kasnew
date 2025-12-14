<?php
namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class PaketSoalDetailModel extends Model
{
    protected $table = 'paket_soal_detail';
    protected $primaryKey = 'id_detail';
    protected $allowedFields = [
        'id_paket', 'id_soal', 'status_delete', 'created_at', 'updated_at', 'deleted_at'
    ];

    public function nih(){
		return $this->db->table('paket_soal_detail')
                    ->select('paket_soal.*, user.username, kelas.tingkat')
                    ->join('user', 'paket_soal.dibuat_oleh=user.id_user')
                    ->join('kelas', 'paket_soal.kelas=kelas.id_kelas')
					->get()
					->getResult();
	}

    public function getSoalByToken($id_token)
    {
        return $this->db->table('paket_soal_detail d')
            ->select('s.id_soal, s.pertanyaan, s.opsi_a, s.opsi_b, s.opsi_c, s.opsi_d')
            ->join('token_ujian t', 'd.id_paket = t.id_paket')
            ->join('soal s', 's.id_soal = d.id_soal')
            ->where('t.id_token', $id_token)
            ->where('d.status_delete', 0)
            ->get()
            ->getResultArray();
    }
}
