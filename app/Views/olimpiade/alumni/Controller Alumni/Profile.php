<?php

namespace App\Controllers\Alumni;

use App\Models\Alumni\M_absen;
use App\Models\Alumni\MenuModel;
use App\Models\Alumni\M_user;
use App\Controllers\BaseController;

class Profile extends BaseController
{
    protected $session;
    protected $db;
    protected $validation;

    public function __construct()
    {
        helper(['url', 'form', 'log']);
        $this->session = session();
        $this->db = \Config\Database::connect();
        $this->validation = \Config\Services::validation();

        // Load models
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
        $this->M_user = new M_user();
    }

    public function index()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $apel['mey'] = $this->absenModel->settings();

            $data = [
                'title' => 'Data Alumni',
                'anjas' => $this->absenModel->alumni(),
                'showWelcome' => false
            ];

            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);

            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

            $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $hehe = array_merge($apel, $hee, $akses);

            echo view('alumni/header', $hehe);
            echo view('alumni/profile', $data);
            echo view('alumni/footer');

            log_activity($this->session->get('id'), 'Mengakses halaman Profile');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }

    public function update_foto()
    {
        $id_user = $this->session->get('id');
        $updateUserData = [];

        $fotoFile = $this->request->getFile('foto');
        if ($fotoFile && $fotoFile->isValid() && !$fotoFile->hasMoved()) {
            $newName = $fotoFile->getRandomName();

            if ($fotoFile->move(ROOTPATH . 'public/assets_alumni/img', $newName)) {
                // Hapus foto lama jika ada
                $oldFoto = $this->db->table('user')->getWhere(['id_user' => $id_user])->getRow()->foto;
                if ($oldFoto && file_exists(ROOTPATH . 'public/assets_alumni/img/' . $oldFoto)) {
                    unlink(ROOTPATH . 'public/assets_alumni/img/' . $oldFoto);
                }
                $updateUserData['foto'] = $newName;
            } else {
                $this->session->setFlashdata('error', 'Gagal mengupload foto.');
                return redirect()->to('/alumni/profile');
            }
        }

        if (!empty($updateUserData)) {
            $this->db->table('user')->where('id_user', $id_user)->update($updateUserData);
            log_activity($id_user, 'Mengubah Foto Profil');
        } else {
            log_activity($id_user, 'Mengubah Data Profil');
        }

        $this->session->setFlashdata('success', 'Profil berhasil diperbarui.');
        return redirect()->to('/alumni/profile');
    }

    public function hapus_foto()
    {
        $id_user = $this->session->get('id');

        $user = $this->db->table('user')->select('foto')->where('id_user', $id_user)->get()->getRow();
        if ($user && $user->foto && file_exists(ROOTPATH . 'public/assets_alumni/img/' . $user->foto)) {
            unlink(ROOTPATH . 'public/assets_alumni/img/' . $user->foto);
        }

        $this->db->table('user')->where('id_user', $id_user)->update(['foto' => null]);
        log_activity($id_user, 'Menghapus Foto Profile');

        $this->session->setFlashdata('success', 'Foto profil berhasil dihapus!');
        return redirect()->to('/alumni/profile');
    }

    public function update_profile()
    {
        $id_user = $this->session->get('id');

        $statusPendidikan = $this->request->getPost('status_pendidikan');
        $tempatPendidikan = '-';
        if ($statusPendidikan == "SMA") {
            $tempatPendidikan = $this->request->getPost('tempat_sma');
        } elseif ($statusPendidikan == "SMK") {
            $tempatPendidikan = $this->request->getPost('tempat_smk');
        } elseif ($statusPendidikan == "Kuliah") {
            $tempatPendidikan = $this->request->getPost('tempat_kuliah');
        }

        $bekerja = $this->request->getPost('bekerja');
        $tempat_bekerja = $this->request->getPost('tempat_bekerja');
        $email = $this->request->getPost('email');

        $updateUserData = ['email' => $email];

        $this->db->table('user')->where('id_user', $id_user)->update($updateUserData);

        $this->db->table('alumni')->where('id_user', $id_user)->update([
            'status_pendidikan' => $statusPendidikan,
            'tempat_pendidikan' => ($statusPendidikan != 'Tidak') ? $tempatPendidikan : null,
            'bekerja' => $bekerja,
            'tempat_bekerja' => ($bekerja == 'Iya') ? $tempat_bekerja : null,
        ]);

        log_activity($id_user, 'Mengubah Data Profil');

        $this->session->setFlashdata('success', 'Profil berhasil diperbarui.');
        return redirect()->to('/alumni/profile');
    }

    public function change_password()
{
    $session = session();
    $id_user = $session->get('id'); 
    $db = \Config\Database::connect();
    $user = $db->table('user')->where('id_user', $id_user)->get()->getRow();

    $currentPassword = $this->request->getPost('password');
    $newPassword     = $this->request->getPost('newpassword');
    $renewPassword   = $this->request->getPost('renewpassword');

    // Cek apakah password di DB adalah md5 (panjang 32 karakter dan hanya hex)
    $isMd5 = strlen($user->password) === 32 && ctype_xdigit($user->password);

    $passwordValid = false;
    if ($isMd5) {
        $passwordValid = (md5($currentPassword) === $user->password);
    } else {
        $passwordValid = password_verify($currentPassword, $user->password);
    }

    if (!$passwordValid) {
        $session->setFlashdata('password_error', 'Password lama salah.');
        return redirect()->to('alumni/profile/profileadmin');
    }

    if ($newPassword !== $renewPassword) {
        $session->setFlashdata('password_error', 'Konfirmasi password tidak cocok.');
        return redirect()->to('alumni/profile/profileadmin');
    }

    // Simpan password baru dengan metode aman (bcrypt)
    $db->table('user')->where('id_user', $id_user)->update([
        'password' => password_hash($newPassword, PASSWORD_DEFAULT)
    ]);

    $session->setFlashdata('password_success', 'Password berhasil diubah.');
    return redirect()->to('alumni/profile/profileadmin');
}


    public function first_login()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

            $apel['mey'] = $this->absenModel->settings();
        $id_user = $this->session->get('id');
        $data['user'] = $this->M_user->get_user_by_id($id_user);
        $data['group'] = $this->menuModel->getGroup($level);
        $data['menus'] = $this->menuModel->getMenusWithAccess($level);

   
        if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }
            
            $akses['menus'] = $this->menuModel->getMenusByGroup($level);

            $headerData = array_merge($apel, $hee, $akses);
        log_activity($this->session->get('id'), 'Mengakses halaman First Login');

        echo view('alumni/header', $headerData);
        echo view('alumni/first_login', $data);
        echo view('alumni/footer');
    }

    public function save_first_login()
    {
        $session = session();
        $id_user = $session->get('id');

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $status_pendidikan = $this->request->getPost('status_pendidikan');
        $tempat_sma = $this->request->getPost('tempat_sma');
        $tempat_smk = $this->request->getPost('tempat_smk');
        $tempat_kuliah = $this->request->getPost('tempat_kuliah');
        $bekerja = $this->request->getPost('bekerja');
        $tempat_bekerja = $this->request->getPost('tempat_bekerja');
        $jurusan = $this->request->getPost('jurusan');

        $tempat_pendidikan = null;
        if ($status_pendidikan == 'SMA') {
            $tempat_pendidikan = $tempat_sma;
        } elseif ($status_pendidikan == 'SMK') {
            $tempat_pendidikan = $tempat_smk;
        } elseif ($status_pendidikan == 'Kuliah') {
            $tempat_pendidikan = $tempat_kuliah;
        }

        $foto = null;
        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = 'user_' . $id_user . '.' . $file->getExtension();
            $file->move('./assets_alumni/img/', $newName, true);
            $foto = $newName;
        }

        $db = \Config\Database::connect();

        // Update user table
        $update_user = [
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        if ($foto) {
            $update_user['foto'] = $foto;
        }
        $db->table('user')->where('id_user', $id_user)->update($update_user);

        // Update alumni table
        $update_alumni = [
            'jurusan' => $jurusan,
            'status_pendidikan' => $status_pendidikan,
            'tempat_pendidikan' => $tempat_pendidikan,
            'bekerja' => $bekerja,
            'tempat_bekerja' => ($bekerja == 'Iya') ? $tempat_bekerja : null,
        ];
        $db->table('alumni')->where('id_user', $id_user)->update($update_alumni);

        log_activity($id_user, 'login');

        $session->setFlashdata('success', 'Akun berhasil diatur!');
        return redirect()->to('alumni/dashboard');
    }

    	public function profileadmin()
    {
         $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $joyce = new M_absen();

            $apel = ['mey' => $joyce->settings()];
            $data['group'] = $this->menuModel->getGroup($level);
            $data['menus'] = $this->menuModel->getMenusWithAccess($level);

            if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }

        $akses['menus'] = $this->menuModel->getMenusByGroup($level);
            $headerData = array_merge($apel, $hee, $akses);

            echo view('alumni/header', $headerData);
            echo view('alumni/profileadmin', $data);
            echo view('alumni/footer');

            log_activity($id_user, 'Mengakses halaman Profile');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }

    public function updateprofileadmin()
    {
        $session = session();
        $id_user = $session->get('id');
        $email = $this->request->getPost('email');
        $username = $this->request->getPost('username');

        $updateUserData = [ 'email' => $email,
                'username' => $username];

        $db = \Config\Database::connect();
        $db->table('user')->where('id_user', $id_user)->update($updateUserData);

        if (isset($updateUserData['foto'])) {
            log_activity($id_user, 'Mengubah Foto Profil');
        } else {
            log_activity($id_user, 'Mengubah Data Profil');
        }

        $session->setFlashdata('success', 'Profil berhasil diperbarui.');
        return redirect()->to('alumni/profile/profileadmin');
    }

    public function updatefoto()
    {
        $session = session();
        $id_user = $session->get('id');
        $updateUserData = [];

        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = time() . '_' . $file->getName();
            $file->move('./assets_alumni/img/', $newName);

            $db = \Config\Database::connect();
            $oldFoto = $db->table('user')->select('foto')->where('id_user', $id_user)->get()->getRow();
            if ($oldFoto && $oldFoto->foto && file_exists(FCPATH . 'assets_alumni/img/' . $oldFoto->foto)) {
                unlink(FCPATH . 'assets_alumni/img/' . $oldFoto->foto);
            }

            $updateUserData['foto'] = $newName;

            $db->table('user')->where('id_user', $id_user)->update($updateUserData);
            log_activity($id_user, 'Mengubah Foto Profil');

            $session->setFlashdata('success', 'Profil berhasil diperbarui.');
            return redirect()->to('alumni/profile/profileadmin');
        } else {
            $session->setFlashdata('error', 'Gagal mengupload foto.');
            return redirect()->to('alumni/profile/profileadmin');
        }
    }

        public function hapusfoto()
    {
        $session = session();
        $id_user = $session->get('id');

        $db = \Config\Database::connect();
        $foto = $db->table('user')->select('foto')->where('id_user', $id_user)->get()->getRow();

        if ($foto && $foto->foto && file_exists(FCPATH . 'assets_alumni/img/' . $foto->foto)) {
            unlink(FCPATH . 'assets_alumni/img/' . $foto->foto);
        }

        $db->table('user')->where('id_user', $id_user)->update(['foto' => null]);

        log_activity($id_user, 'Menghapus Foto Profile');

        $session->setFlashdata('success', 'Foto profil berhasil dihapus!');
        return redirect()->to('alumni/profile/profileadmin');
    }

public function changepassword()
{
    $session = session();
    $id_user = $session->get('id'); 
    $db = \Config\Database::connect();
    $user = $db->table('user')->where('id_user', $id_user)->get()->getRow();

    $currentPassword = $this->request->getPost('password');
    $newPassword     = $this->request->getPost('newpassword');
    $renewPassword   = $this->request->getPost('renewpassword');

    // Cek apakah password di DB adalah md5 (panjang 32 karakter dan hanya hex)
    $isMd5 = strlen($user->password) === 32 && ctype_xdigit($user->password);

    $passwordValid = false;
    if ($isMd5) {
        $passwordValid = (md5($currentPassword) === $user->password);
    } else {
        $passwordValid = password_verify($currentPassword, $user->password);
    }

    if (!$passwordValid) {
        $session->setFlashdata('password_error', 'Password lama salah.');
        return redirect()->to('alumni/profile/profileadmin');
    }

    if ($newPassword !== $renewPassword) {
        $session->setFlashdata('password_error', 'Konfirmasi password tidak cocok.');
        return redirect()->to('alumni/profile/profileadmin');
    }

    // Simpan password baru dengan metode aman (bcrypt)
    $db->table('user')->where('id_user', $id_user)->update([
        'password' => password_hash($newPassword, PASSWORD_DEFAULT)
    ]);

    $session->setFlashdata('password_success', 'Password berhasil diubah.');
    return redirect()->to('alumni/profile/profileadmin');
}



}
