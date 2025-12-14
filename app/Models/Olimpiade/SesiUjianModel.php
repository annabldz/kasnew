<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class SesiUjianModel extends Model
{
    protected $table = 'sesi_ujian';
    protected $primaryKey = 'id_sesi';
    protected $allowedFields = [
        'id_user', 'id_token', 'waktu_mulai', 'waktu_selesai',
        'metode_jawaban', 'status', 'skor',
        'status_delete', 'created_at', 'updated_at', 'deleted_at'
    ];
}
