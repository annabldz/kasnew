<?php namespace App\Models\Alumni;

use CodeIgniter\Model;

class RombelModel extends Model
{
    protected $table = 'rombel';
    protected $primaryKey = 'id_rombel';
    protected $allowedFields = ['kelas', 'jurusan', 'jenjang', 'nama_r'];

    public function getAllWithRelations()
    {
        return $this->select('rombel.id_rombel, CONCAT(kelas.nama_kelas, " ", jurusan.jurusan_detail, " ", rombel.nama_r) as label')
                    ->join('kelas', 'kelas.id_kelas = rombel.kelas')
                    ->join('jurusan', 'jurusan.id_jurusan = rombel.jurusan')
                    ->join('jenjang', 'jenjang.id_jenjang = rombel.jenjang')
                    ->whereIn('kelas.nama_kelas', [9, 12])

                    ->findAll();
    }
}
