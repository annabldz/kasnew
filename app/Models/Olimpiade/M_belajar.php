<?php

namespace App\Models\Olimpiade;
use CodeIgniter\Model;

class M_belajar extends Model
{
	public function tampil($table,$by){
		return $this->db->table($table)
						->orderby($by,'asc')
						->get()
						->getResult();
	}
	public function settings()
    {
        return $this->db->table('setting')->orderBy('id', 'ASC')->get()->getRow();
    }
	public function profile(){
		$id = session()->get('id'); 

	return $this->db->table('user')
					->join('level', 'user.level=level.id_level', 'left')
					->where('user.id_user', $id)
					->get()
					->getRow();
	}
	public function user(){
		return $this->db->table('user')
					->join('level', 'user.level=level.id_level', 'left')
					->where('user.status_delete', 0)
					->get()
					->getResult();
	}
	public function log(){
		return $this->db->table('log')
					->select('log.*, user.username')
					->join('user', 'user.id_user=log.id_user')
					->get()
					->getResult();
	}
	public function userdelete(){
		return $this->db->table('user')
					->join('level', 'user.level=level.id_level', 'left')
					->where('user.status_delete', 1)
					->get()
					->getResult();
	}
	public function siswadelete(){
		return $this->db->table('siswa')
					->join('user', 'siswa.id_user=user.id_user')
					->join('user', 'siswa.id_user=user.id_user')
					->join('rombel', 'siswa.id_rombel=rombel.id_rombel')
					->join('kelas', 'rombel.id_kelas = kelas.id_kelas')
					->join('sekolah', 'rombel.id_sekolah=sekolah.id_sekolah')
					->where('siswa.status_delete', 1)
					->get()
					->getResult();
	}
	public function getSiswaDetailById($id)
	{
		return $this->db->table('siswa')
			->select('siswa.*, user.nama, user.username, user.foto, user.id_user, rombel.nama_rombel, kelas.tingkat, sekolah.nama_sekolah, rombel.id_sekolah, kelas.id_kelas')
			->join('user', 'user.id_user = siswa.id_user')
			->join('rombel', 'rombel.id_rombel = siswa.id_rombel', 'left')
			->join('kelas', 'kelas.id_kelas = rombel.id_kelas', 'left')
			->join('sekolah', 'sekolah.id_sekolah = rombel.id_sekolah')
			->where('siswa.id_siswa', $id)
			->get()
			->getRow();
	}

	public function gurudelete(){
		return $this->db->table('guru')
					->join('user', 'guru.id_user=user.id_user')
					->join('sekolah', 'guru.sekolah=sekolah.id_sekolah')
					->where('guru.status_delete', 1)
					->get()
					->getResult();
	}
	
	public function level(){
		return $this->db->table('level')	
					->get()
					->getResult();
	}
	public function kelas(){
		return $this->db->table('kelas')	
					->WHERE('kelas.status_delete', 0)
					->get()
					->getResult();
	}
	public function kelasdelete(){
		return $this->db->table('kelas')
					->where('kelas.status_delete', 1)
					->get()
					->getResult();
	}
	public function rombel(){
		return $this->db->table('rombel')	
					->join('kelas', 'rombel.id_kelas=kelas.id_kelas')
					->join('sekolah', 'rombel.id_sekolah=sekolah.id_sekolah')
					->WHERE('rombel.status_delete', 0)
					->get()
					->getResult();
	}
	public function rombeldelete(){
		return $this->db->table('rombel')
					->join('kelas', 'rombel.id_kelas=kelas.id_kelas')
					->join('sekolah', 'rombel.id_sekolah=sekolah.id_sekolah')
					->where('rombel.status_delete', 1)
					->get()
					->getResult();
	}
	public function softDeleterombel($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('rombel')
                	->where('id_rombel', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restorerombel($id_alumni)
    {
        return $this->db->table('rombel')
               		->where('id_rombel', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function mapel(){
		return $this->db->table('mapel')	
					->WHERE('mapel.status_delete', 0)
					->get()
					->getResult();
	}
	public function mapeldelete(){
		return $this->db->table('mapel')
					->where('mapel.status_delete', 1)
					->get()
					->getResult();
	}
	public function softDeleteMapel($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('mapel')
                	->where('id_mapel', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restoreMapel($id_alumni)
    {
        return $this->db->table('mapel')
               		->where('id_mapel', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function leveldelete(){
		return $this->db->table('level')
					->where('level.status_delete', 1)
					->get()
					->getResult();
	}
	public function sekolah(){
		return $this->db->table('sekolah')	
					->where('sekolah.status_delete', 0)
					->get()
					->getResult();
	}
	public function sekolahdelete(){
		return $this->db->table('sekolah')
					->where('sekolah.status_delete', 1)
					->get()
					->getResult();
	}
	public function softDeleteLevel($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('level')
                	->where('id_level', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }
 
    public function restoreLevel($id_alumni)
    {
        return $this->db->table('level')
               		->where('id_level', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function softDeletekelas($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('kelas')
                	->where('id_kelas', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restorekelas($id_alumni)
    {
        return $this->db->table('kelas')
               		->where('id_kelas', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function softDeletesekolah($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('sekolah')
                	->where('id_sekolah', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restoresekolah($id_alumni)
    {
        return $this->db->table('sekolah')
               		->where('id_sekolah', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function softDelete($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('user')
                	->where('id_user', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }

    public function restore($id_alumni)
    {
        return $this->db->table('user')
               		->where('id_user', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function paketdelete(){
		return $this->db->table('paket_soal')
                    ->select('paket_soal.*, user.username, kelas.tingkat')
                    ->join('user', 'paket_soal.dibuat_oleh=user.id_user')
                    ->join('kelas', 'paket_soal.kelas=kelas.id_kelas')
                    ->where('paket_soal.status_delete', 1)
					->get()
					->getResult();
	}

	public function softDeletepaket($id_alumni)
    {
		$now = date('Y-m-d H:i:s');
        return $this->db->table('paket_soal')
                	->where('id_paket', $id_alumni)
                	->update([
						'status_delete'     => 1,
						'deleted_at' => $now,
                	]);
        return false;
    }
 
    public function restorepaket($id_alumni)
    {
        return $this->db->table('paket_soal')
               		->where('id_paket', $id_alumni)
                	->update([
						'status_delete'     => 0,
						'deleted_at' => null,
                	]);
        return false;
    }
	public function getRombelById($id_rombel)
{
    return $this->db->table('rombel')
        ->where('id_rombel', $id_rombel)
        ->get()
        ->getRow(); // BUKAN getResult()
}
public function getAllSekolah()
{
    return $this->db->table('sekolah')->get()->getResultArray();
}

	public function siswa(){
		return $this->db->table('siswa')
					->join('user', 'siswa.id_user=user.id_user')
					->join('rombel', 'siswa.id_rombel=rombel.id_rombel')
					->join('kelas', 'rombel.id_kelas = kelas.id_kelas')
					->join('sekolah', 'rombel.id_sekolah=sekolah.id_sekolah')
					->where('siswa.status_delete', 0)
					->get()
					->getResult();
	}
	public function guru(){
		return $this->db->table('guru')
					->join('user', 'guru.id_user=user.id_user')
					->join('sekolah', 'guru.sekolah=sekolah.id_sekolah')
					->where('guru.status_delete', 0)
					->get()
					->getResult();
	}
	public function hei($table,$by, $where){
		return $this->db->table($table)
						->orderby($by,'asc')
						->where($where)
						->get()
						->getResult();
	}
	public function join($table, $table2, $on){
		return $this->db->table($table)
						->join($table2,$on)
						->get()
						->getResult();
	}

	public function jwhere($table, $table2, $on,$where){
		return $this->db->table($table)
						->join($table2,$on)
						->where($where)
						->get()
						->getResult();
	}
	public function jwhere1($table, $table2, $on,$where){
		return $this->db->table($table)
						->join($table2,$on)
						->where($where)
						->get()
						->getRow();
	}
	public function jsiswa($table, $table2, $table3, $table4, $on, $on2, $on3, $where){
		return $this->db->table($table)
						->join($table2,$on)
						->join($table3,$on2)
						->join($table4,$on3)
						->where($where)
						->get()
						->getRow();
	}
	public function jguru($table, $table2, $table3, $on, $on2, $where){
		return $this->db->table($table)
						->join($table2,$on)
						->join($table3,$on2)
						->where($where)
						->get()
						->getRow();
	}
	public function jrombel($where){
		return $this->db->table('rombel')
						->select('rombel.*, kelas.tingkat, sekolah.nama_sekolah, rombel.id_sekolah')
						->join('kelas', 'rombel.id_kelas=kelas.id_kelas')
						->join('sekolah', 'rombel.id_sekolah=sekolah.id_sekolah')
						->where($where)
						->get()
						->getRow();
	}
	public function create($data){
		$query = $this->db->table($this->table)
						  ->insert($data);
						  return $query;
	}
	
	public function input($table, $data){
		 $this->db->table($table)
						->insert($data);
						return $this->db->insertID();
	}

	public function hapus($table, $where){
		return $this->db->table($table)
						->delete($where);
	}
	public function getWhere($table, $where){
		return $this->db->table($table)
						->getWhere($where)
						->getRow();
	}
	public function edit($table,$data,$where){
		return $this->db->table($table)
						->update($data,$where);
	}
	public function joinw($table, $table2, $on, $w){  
		return $this->db->table($table)
						->join($table2,$on)
						->where($w)
						->get()
						->getRow();
	}
	public function deletesiswa($id_alumni)
    {
        $alumni = $this->db->table('siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');

            $this->db->table('user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);

            return $this->db->table('siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);
        }

        return false;
    }

    public function restoresiswa($id_alumni)
    {
        $alumni = $this->db->table('siswa')
            ->where('id_siswa', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $this->db->table('user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);

            return $this->db->table('siswa')
                ->where('id_siswa', $id_alumni)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);
        }

        return false;
    }
	public function deleteguru($id_alumni)
    {
        $alumni = $this->db->table('guru')
            ->where('id_guru', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $now = date('Y-m-d H:i:s');
            $deleted_by = session()->get('id');

            $this->db->table('user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);

            return $this->db->table('guru')
                ->where('id_guru', $id_alumni)
                ->update([
                    'status_delete'     => 1,
                    'deleted_at' => $now,
                ]);
        }

        return false;
    }

    public function restoreguru($id_alumni)
    {
        $alumni = $this->db->table('guru')
            ->where('id_guru', $id_alumni)
            ->get()
            ->getRow();

        if ($alumni) {
            $this->db->table('user')
                ->where('id_user', $alumni->id_user)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);

            return $this->db->table('guru')
                ->where('id_guru', $id_alumni)
                ->update([
                    'status_delete'     => 0,
                    'deleted_at' => null,
                ]);
        }

        return false;
    }
}

