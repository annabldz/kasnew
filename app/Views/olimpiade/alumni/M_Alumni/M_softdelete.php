<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;
use CodeIgniter\Database\ConnectionInterface;

class M_softdelete extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'id_user';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['status_delete', 'deleted_by'];

    protected $db;
    protected $builder;

    public function __construct(ConnectionInterface &$db = null)
    {
        parent::__construct($db);
        $this->db = \Config\Database::connect(); // CI4-style
    }

    public function deleteuser($id)
    {
        $userID = session()->get('id'); // CI4 session
        
        log_message('debug', "Soft delete dijalankan untuk User ID: $id oleh Admin ID: $userID");

        $user = $this->db->table('user')->where('id_user', $id)->get()->getRow();
        if (!$user) {
            log_message('error', "Soft delete gagal: User ID $id tidak ditemukan.");
            return false;
        }

        // Soft delete user (status_delete + deleted_at + deleted_by)
        $resultUser = $this->db->table('user')
            ->where('id_user', $id)
            ->update([
                'status_delete' => 1,
                'deleted_at'    => date('Y-m-d H:i:s'),
                'deleted_by'    => $userID
            ]);

        log_message('debug', "Update user status: " . json_encode($resultUser));

        // Soft delete guru (jika ada)
        $resultGuru = $this->db->table('guru')
            ->where('id_user', $id)
            ->update([
                'deleted_at' => date('Y-m-d H:i:s'),
                'deleted_by' => $userID
            ]);

        log_message('debug', "Update guru status: " . json_encode($resultGuru));

        return $resultUser && $resultGuru;
    }

    public function restoreuser($id)
    {
        log_message('debug', "Mulai restore user dengan ID: $id");

        $user = $this->db->table('user')
            ->where(['id_user' => $id, 'status_delete' => 1])
            ->get()->getRow();

        if (!$user) {
            log_message('error', "Restore gagal: User ID $id tidak ditemukan atau belum dihapus.");
            return false;
        }

        $resultUser = $this->db->table('user')
            ->where('id_user', $id)
            ->update([
                'status_delete' => 0,
                'deleted_at'    => null,
                'deleted_by'    => null
            ]);

        $resultGuru = $this->db->table('guru')
            ->where('id_user', $id)
            ->update([
                'deleted_at' => null,
                'deleted_by' => null
            ]);

        return $resultUser && $resultGuru;
    }

    public function getDeletedUser()
    {
        return $this->db->table('user')
            ->where('status_delete', 1)
            ->get()
            ->getResult(); // CI4-style replacement for ->result()
    }
}
