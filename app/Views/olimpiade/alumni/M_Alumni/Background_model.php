<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class Background_model extends Model
{
    public function getAllBackground()
    {
        return $this->db->get('background')->result();
    }
}
?>