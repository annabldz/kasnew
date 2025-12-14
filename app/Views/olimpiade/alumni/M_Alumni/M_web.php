<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_web extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Ambil semua data setting
    public function get_setting()
    {
        return $this->db->get('setting')->row();
    }

    // Update setting
    public function update_setting($data)
    {
        $this->db->update('setting', $data);
    }
}
