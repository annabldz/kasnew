<?php

namespace App\Models\Olimpiade;
use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    protected $allowedFields = ['nama_kelas', 'id_sekolah'];

    public function getBySekolah($id_sekolah)
    {
        return $this->where('id_sekolah', $id_sekolah)->findAll();
    }
}
