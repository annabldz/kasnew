<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class RombelModel extends Model
{
    protected $table            = 'rombel';
    protected $primaryKey       = 'id_rombel';
    protected $allowedFields    = [
        'id_kelas',
        'id_sekolah',
        'nama_rombel',
        'status_delete',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
    protected $useSoftDeletes   = true;
}
