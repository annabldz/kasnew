<?php namespace App\Models\Alumni;

use CodeIgniter\Model;

class JurusanModel extends Model
{
    protected $table = 'jurusan';     // Nama tabel jurusan di database
    protected $primaryKey = 'id_jurusan';  // Primary key tabel

    protected $allowedFields = ['nama_jurusan']; // Kolom yang boleh diisi/diupdate

    // Kalau mau, bisa tambahkan fungsi helper untuk cari jurusan berdasarkan nama
    public function getByName($nama)
    {
        return $this->where('nama_jurusan', $nama)->first();
    }
}
