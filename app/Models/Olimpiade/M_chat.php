<?php

namespace App\Models\Olimpiade;

use CodeIgniter\Model;

class M_chat extends Model
{
    protected $table = 'chat_history_olim';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'message', 'response', 'timestamp'];
    protected $useTimestamps = false;

    public function saveMessage($userId, $message, $response)
    {
        return $this->insert([
            'user_id' => $userId,
            'message' => $message,
            'response' => $response,
            'timestamp' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getHistory($userId)
    {
        return $this->where('user_id', $userId)->orderBy('timestamp', 'ASC')->findAll();
    }
}
