<?php

namespace App\Models\Olimpiade;
use CodeIgniter\Model;

class TokenModel extends Model
{
    protected $table = 'token_ujian';
    protected $primaryKey = 'id_token';
    protected $allowedFields = [
        'id_rombel', 'kode_token', 'id_paket', 'durasi', 'aktif_dari', 'aktif_sampai',
        'metode_jawaban', 'boleh_pilih',
        'status_delete', 'created_at', 'updated_at', 'deleted_at'
    ];
}
