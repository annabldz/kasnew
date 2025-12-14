<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_deletealumni extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function softDelete($id_alumni)
    {
        $alumni = $this->db->table('siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');

            // Update tabel user
            $this->db->table('user')
                ->where('id_user', $alumni->user)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);

            // Update tabel alumni
            return $this->db->table('siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);
        }

        return false;
    }

    public function restore($id_alumni)
    {
        $alumni = $this->db->table('siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            // Restore data user
            $this->db->table('user')
                ->where('id_user', $alumni->user)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);

            // Restore data alumni
            return $this->db->table('siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);
        }

        return false;
    }

    public function getDeletedAlumni()
    {
        return $this->db->table('siswa')
            ->select('user.foto, siswa.nama_siswa, siswa.nis, user.email, siswa.jurusan, siswa.tahun_lulusan, siswa.tempat_lahir, siswa.tanggal_lahir, siswa.alamat, siswa.no_hp, siswa.id_siswa')
            ->join('user', 'siswa.user = user.id_user')
            ->where('user.status_delete', 1)
            ->where('siswa.tahun_lulusan IS NOT NULL')
            ->get()
            ->getResult();
    }
}
