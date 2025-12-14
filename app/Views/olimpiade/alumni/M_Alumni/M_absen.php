<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class M_absen extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function tampil($table, $by)
    {
        return $this->db->table($table)->orderBy($by, 'DESC')->get()->getResult();
    }

    public function settings()
    {
        return $this->db->table('setting')->orderBy('id', 'ASC')->get()->getRow();
    }

    public function tampiluser($table, $by)
    {
        return $this->db->table($table)->where('user.status_delete', 0)->orderBy($by, 'ASC')->get()->getResult();
    }

    public function hei($table, $by, $where)
    {
        return $this->db->table($table)->where($where)->orderBy($by, 'ASC')->get()->getResult();
    }

    public function join($table, $table2, $on)
    {
        return $this->db->table($table)->join($table2, $on)->orderBy('created_at', 'DESC')->get()->getResult();
    }

    public function join2($table, $table2, $table3, $on, $on2)
    {
        return $this->db->table($table)->join($table2, $on)->join($table3, $on2)->get()->getResult();
    }

    public function jwhere($table, $table2, $on, $where)
    {
        return $this->db->table($table)->join($table2, $on)->where($where)->get()->getResult();
    }

    public function jwhere1($table, $table2, $on, $where)
    {
        return $this->db->table($table)->join($table2, $on)->where($where)->get()->getRow();
    }

    public function joinw($table, $table2, $on, $w)
    {
        return $this->db->table($table)->join($table2, $on)->where($w)->get()->getRow();
    }

    public function create($data)
    {
        return $this->db->table($this->table)->insert($data);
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
        return $this->db->table($table)->where($where)->get()->getRowArray();
    }

    public function edit($table, $data, $condition = [])
    {
        return $this->db->table($table)->where($condition)->update($data);
    }

    public function alumni()
    {
        return $this->db->table('siswa')->join('user', 'siswa.user = user.id_user')->join('jurusan', 'siswa.jurusan=jurusan.id_jurusan')->where('siswa.tahun_lulusan IS NOT NULL')->where('siswa.status_delete', 0)->get()->getResult();
    }

    public function inputalumni($table1, $table2, $on)
    {
        return $this->db->table($table1)->join($table2, $on)->orderBy("$table1.created_at", 'DESC')->get()->getResult();
    }

    public function getDistinctTahunLulusan()
    {
        return $this->db->table('siswa')->select('tahun_lulusan')->distinct()->orderBy('tahun_lulusan', 'ASC')->get()->getResult();
    }

    public function getAlumniByTahun($tahun)
    {
        $builder = $this->db->table('siswa')
            ->select('user.foto, siswa.nama_siswa, siswa.nis, user.email, jurusan.nama_jurusan, siswa.tahun_lulusan, siswa.tempat_lahir, siswa.tanggal_lahir, siswa.alamat, siswa.no_hp')
            ->join('user', 'siswa.user = user.id_user')
            ->join('jurusan', 'siswa.jurusan = jurusan.id_jurusan');

        if ($tahun) {
            $builder->where('siswa.tahun_lulusan', $tahun);
        }

        return $builder->orderBy('siswa.jurusan', 'DESC')->orderBy('siswa.nama_siswa', 'ASC')->get()->getResult();
    }

    public function getBackground()
    {
        return $this->db->table('background')->get()->getRow();
    }

    public function updateBackground($image_path)
    {
        return $this->db->table('background')->update(['image_path' => $image_path]);
    }

    public function join_where($table1, $table2, $on, $where)
    {
        return $this->db->table($table1)->join($table2, $on)->where($where)->get()->getResult();
    }

    public function activity()
    {
        return $this->db->table('log')->join('user', 'log.id_user = user.id_user')->get()->getResult();
    }
}
  