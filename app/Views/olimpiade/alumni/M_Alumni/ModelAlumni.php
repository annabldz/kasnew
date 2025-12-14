<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class ModelAlumni extends Model {
    protected $table = 'siswa'; 
    public function get_by_tahun($tahun)
    {
        $this->db->where('tahun_lulusan', $tahun);
        $this->db->where('deleted_at', null); 
        return $this->db->get('siswa')->result();
    }

}
