<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_absen extends Model {

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $beforeInsert = ['setCreatedBy'];
    protected $beforeUpdate = ['setUpdatedBy'];

    protected $deletedField  = 'deleted_at'; // Jika pakai soft delete
    protected $useSoftDeletes = true; // Aktifkan soft delete

    // Sebelum insert, tambahkan created_by
    protected function setCreatedBy(array $data)
    {
        $session = $this->session;
        $userID = $session->userdata('id');  // Ambil ID user dari session

        if ($userID) {
            $data['data']['created_by'] = $userID;
        }

        return $data;
    }

    protected function setUpdatedBy(array $data)
    {
        $session = $this->session;
        $userID = $session->userdata('id');  // Ambil ID user dari session

        if ($userID) {
            $data['data']['updated_by'] = $userID;
        }

        return $data;
    }

    // Fungsi untuk soft delete (update deleted_by dan deleted_at)
    protected function beforeDelete(array $data)
    {
        $session = $this->session;
        $userID = $session->userdata('id');  // Ambil ID user dari session

        if ($userID && isset($data['id'])) {
            // Jika id adalah array, update semua ID yang ada
            $this->db->where_in('id', $data['id'])->set(['deleted_by' => $userID])->update();
        }

        return $data;
    }

    // Fungsi untuk menampilkan data dengan urutan tertentu
    public function tampil($table, $by)
    {
        return $this->db->order_by($by, 'desc')
                        ->get($table)
                        ->result();
    }
    public function settings()
    {
        return $this->db->table('setting')->orderBy('id', 'asc')->get()->getRow();
    }
    public function tampiluser($table, $by)
    {
        return $this->db->order_by($by, 'asc')
                        ->where('user.status', 0) 
                        ->get($table)
                        ->result();
    }
    public function hei($table, $by, $where)
    {
        return $this->db->order_by($by, 'asc')
                        ->where($where)
                        ->get($table)
                        ->result();
    }
    public function join($table, $table2, $on)
    {
        return $this->db->join($table2, $on)
                        ->order_by('created_at', 'DESC') // Mengurutkan berdasarkan created_at
                        ->get($table)
                        ->result();
    }
    public function join2($table, $table2, $table3, $on, $on2)
    {
        return $this->db->join($table2, $on)
                        ->join($table3, $on2)
                        ->get($table)
                        ->result();
    }
    public function jwhere($table, $table2, $on, $where)
    {
        return $this->db->join($table2, $on)
                        ->where($where)
                        ->get($table)
                        ->result();
    }
    public function activity()
    {
        return $this->db->join('user', 'log.id_user = user.id_user')
                        ->get('log')
                        ->result();
    }
    public function jwhere1($table, $table2, $on, $where)
    {
        return $this->db->table($table)
                        ->join($table2, $on)
                        ->where($where)
                        ->get()
                        ->getRow();
    }
    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function input($table, $data)
    {
        return $this->db->table($table)->insert($data);
    }
    public function hapus($table, $where)
    {
        return $this->db->table($table)->where($where)->delete();
    }
    public function getWhere($table, $where)
    {
        return $this->db->table($table)->where($where)->get()->getRow();
    }
    public function getWhere2($table, $where)
    {
        return $this->db->get_where($table, $where)
                        ->row_array();
    }
    public function edit($table, $data, $condition = [])
    {
        return $this->db->table($table)->where($condition)->update($data);
    }
    public function joinw($table, $table2, $on, $w)
    {
        return $this->db->join($table2, $on)
                        ->where($w)
                        ->get($table)
                        ->row();
    }
    public function alumni() {
        $this->db->select('*');
        $this->db->from('siswa');
        $this->db->join('user', 'siswa.user = user.id_user');
        // $this->db->where('user.status', 0);
        return $this->db->get()->result();
    }
    public function inputalumni($table1, $table2, $on)
    {
        $this->db->select('*');
        $this->db->from($table1);
        $this->db->join($table2, $on);
        $this->db->order_by("$table1.created_at", "DESC"); // <- ini fix error-nya
        return $this->db->get()->result();
    }
    public function getDistinctTahunLulusan()
    {
        $this->db->select('tahun_lulusan');
        $this->db->distinct();
        $this->db->order_by('tahun_lulusan', 'ASC');
        return $this->db->get('alumni')->result();
    }

    public function getAlumniByTahun($tahun)
    {
        $this->db->select('user.foto, alumni.nama_alumni, alumni.nis, user.email, alumni.jurusan, alumni.tahun_lulusan, alumni.tempat_lahir, alumni.tanggal_lahir, alumni.alamat, alumni.no_hp');
        $this->db->from('alumni');
        $this->db->join('user', 'alumni.id_user = user.id_user');
        if ($tahun) {
            $this->db->where('alumni.tahun_lulusan', $tahun);
        }
        $this->db->order_by('alumni.jurusan', 'DESC');
        $this->db->order_by('alumni.nama_alumni', 'ASC');
        return $this->db->get()->result();
    }
    public function getBackground()
    {
        $this->db->select('*');
        $this->db->from('background');
        $query = $this->db->get();
    
        // Cek jika ada hasil dan kembalikan hasil pertama
        if ($query->num_rows() > 0) {
            return $query->row(); // Mengembalikan baris pertama jika ada
        }
    
        return null; // Jika tidak ada data, kembalikan null
    }
    
    public function updateBackground($image_path)
    {
        $this->db->update('background', ['image_path' => $image_path]); // Update gambar background di DB
    }
    public function join_where($table1, $table2, $on, $where)
    {
        $this->db->select('*');
        $this->db->from($table1);
        $this->db->join($table2, $on);
        $this->db->where($where);
        return $this->db->get()->result();
    }

}
