<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table      = 'siswa';
    protected $primaryKey = 'id_siswa';

    protected $allowedFields = [
        'id_user',
        'nis',
        'kelas',
        'created_at',
        'updated_at',
        'deleted_at',
        'status_delete'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
}
