<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class ExportModel extends Model
{
    protected $db;
 protected $table = 'siswa';  // <-- Nama tabel di database
    protected $primaryKey = 'id_siswa';
    protected $allowedFields = ['nama_siswa', 'nis', 'nama_jurusan', 'foto', 'tahun_lulusan'];
    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect(); // CI4-style DB connection
    }

    public function get_alumni_by_year($tahun)
    {
        return $this->db->table('siswa')
            ->select('user.foto, siswa.nama_siswa, siswa.nis, user.email, jurusan.nama_jurusan, siswa.tahun_lulusan, siswa.tempat_lahir, siswa.tanggal_lahir, siswa.alamat, siswa.no_hp')
            ->join('user', 'siswa.user = user.id_user')
            ->join('jurusan', 'siswa.jurusan = jurusan.id_jurusan')
            ->where('siswa.tahun_lulusan', $tahun)
            ->get()
            ->getResult(); // Kembalikan dalam bentuk array of object
    }

}
