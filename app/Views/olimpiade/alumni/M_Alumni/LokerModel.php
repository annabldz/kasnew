<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class LokerModel extends Model
{
    protected $table            = 'loker';
    protected $primaryKey       = 'id_loker';
    protected $allowedFields    = ['judul', 'perusahaan', 'deskripsi', 'contact', 'status', 'id_user'];
    protected $useTimestamps    = false; 

    // Opsional: untuk mengambil semua data
    public function getAll()
    {
        return $this->findAll();
    }

    // Opsional: untuk update status loker
    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }
}
