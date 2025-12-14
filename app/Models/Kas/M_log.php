<?php

namespace App\Models\Kas;

use CodeIgniter\Model;

class M_log extends Model
{
    protected $table            = 'log_kas';
    protected $primaryKey       = 'id_log';
    protected $allowedFields    = ['id_user', 'activity', 'ip_address', 'created_at'];
    protected $useTimestamps    = false;

    public function saveLog($data)
    {
        return $this->insert($data);
    }

    public function getLogs()
    {
        return $this->db->table($this->table)
            ->select('log_kas.*, user.username')
            ->join('user', 'user.id_user = log_kas.id_user')
            ->orderBy('log_kas.created_at', 'DESC')
            ->get()
            ->getResult();
    }

    public function getAllLogs()
    {
        $builder = $this->db->table($this->table);
        $query = $builder
            ->select('log_kas.*, user.nama as nama_user, user.username')
            ->join('user', 'user.id_user = log_kas.id_user', 'left')
            ->orderBy('log_kas.created_at', 'DESC')
            ->get();

        if ($query->getNumRows() === 0) {
            return [];
        }

        return $query->getResultArray();
    }

    public function getLogsByUser($id_user)
    {
        return $this->where('id_user', $id_user)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function hasLoginActivity($id_user)
    {
        return $this->where('id_user', $id_user)
                    ->like('activity', 'login')
                    ->countAllResults() > 0;
    }
}
