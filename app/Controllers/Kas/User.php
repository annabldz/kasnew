<?php

namespace App\Controllers\Kas;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;

class User extends BaseController
{

 	protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Kas\M_belajar(); 
        $this->db = \Config\Database::connect();
		helper(['url', 'logkas']);
    }

    public function index () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->user();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data User.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/user/user', $hehe);
        echo view('kas/admin/footer');
    }}

    public function deleted () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->userdelete();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data deleted user.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/user/deleted', $hehe);
        echo view('kas/admin/footer');
    }}

    public function edit($id)
    {

        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {

            $where = ['user.id_user' => $id];
            $hehe['love'] = $this->M_belajar->jwhere1('user', 'level', 'user.level=level.id_level', $where);

            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->level();
            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/user/edituser', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $password = $request->getPost('password');

        $dataAlumni = [
            'nama' => $request->getPost('nama'),
            'username' => $request->getPost('username'),
            'level' => $request->getPost('level'),
            'kas' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $whereAlumni = ['id_user' => $id];
        $this->M_belajar->edit('user', $dataAlumni, $whereAlumni);

        log_activity(session()->get('id'), 'Mengedit data user ' . $dataAlumni['nama'] . ' dengan ID: ' . $id);

        return redirect()->to('kas/user');
    }

    public function soft($id_alumni)
    {
        $result = $this->M_belajar->softDelete($id_alumni);
        log_activity(session()->get('id'), "Menghapus data user dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'User berhasil dihapus (soft delete)');
        } else {
            session()->setFlashdata('error', 'User tidak ditemukan');
        }

        return redirect()->to('kas/user/deleted');
    }

    public function restore($id_alumni)
    {
        $result = $this->M_belajar->restore($id_alumni);
        log_activity(session()->get('id'), "Merestore data user dengan ID: " . $id_alumni);

        if ($result) {
            session()->setFlashdata('success', 'User berhasil direstore');
        } else {
            session()->setFlashdata('error', 'User tidak ditemukan');
        }

        return redirect()->to('kas/user');
    }

	public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
        if ($level === '5' || $level === '6' || $level === '7') {
            $apel['mey'] = $this->M_belajar->settings();
            $hehe['level'] = $this->M_belajar->level();

            if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }

            log_activity($id_user, 'Mengakses halaman Input User.');
            $headerData = array_merge($apel, $hee);
            echo view('kas/admin/header', $headerData);
            echo view('kas/user/inputuser', $hehe);
            echo view('kas/admin/footer');
        }
    }

    public function inputsave()
    {
        $session = session();

         $croppedImage = $this->request->getPost('cropped_image');

        if ($croppedImage) {

            $newFileName = time() . "_cropped.jpg";

            $croppedImage = str_replace('data:image/jpeg;base64,', '', $croppedImage);
            $croppedImage = base64_decode($croppedImage);

            file_put_contents('assets_olimpiade/img/' . $newFileName, $croppedImage);

        } else {

            $file = $this->request->getFile('file');
            $newFileName = time() . "_" . $file->getName();
            $file->move('assets_olimpiade/img', $newFileName);
        }


        $password = md5($this->request->getPost('password'));

        $userData = [
            'foto' => $newFileName,
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => $password,
            'level' => $this->request->getPost('level'),
            'kas' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $success = $this->M_belajar->input('user', $userData);
        $id_user = $this->db->insertID();
        log_activity($session->get('id'), "Menambahkan user: {$userData['nama']} dengan ID user: {$id_user}");

        return redirect()->to(base_url('kas/user'));
    }

    public function log () {

		$level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		if ($level === '5' || $level === '6' || $level === '7') {
		$apel['mey'] = $this->M_belajar->settings();
        $hehe['love'] = $this->M_belajar->log();
		if ($level === '5' || $level === '6' || $level === '7') {
                $where = ['user.id_user' => $id_user];
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		log_activity($id_user, 'Mengakses data Log Activity.');
		$headerData = array_merge($apel, $hee);
        echo view('kas/admin/header', $headerData);
        echo view('kas/user/log', $hehe);
        echo view('kas/admin/footer');
    }}

    public function reset_password($id)
    {
        $userModel = new \App\Models\Olimpiade\UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan.');
            return redirect()->to('kas/user');
        }

        $username = $user['username'];
        $newPassword = MD5($username);

        $userModel->update($id, ['password' => $newPassword]);

        session()->setFlashdata('success', 'Password berhasil direset ke username.');
        return redirect()->to('kas/user');
    }

}