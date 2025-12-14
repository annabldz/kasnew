<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\M_user;
use App\Models\M_log;
use App\Models\M_absen;

class Login extends BaseController
{
    protected $session;
    protected $request;
    protected $M_user;
    protected $M_log;
    protected $M_absen;

    public function __construct()
    {
        $this->session = session();
        $this->request = \Config\Services::request();
        $this->M_user = new M_user();
        $this->M_log = new M_log();
        $this->M_absen = new M_absen();
    }

    public function index()
    {
        $angka1 = rand(1, 10);
        $angka2 = rand(1, 10);
        $soal = "$angka1 + $angka2";
        $this->session->set('captcha_jawaban', $angka1 + $angka2);

        $data['soal_captcha'] = $soal;
        $data['mey'] = $this->M_absen->settings();

        return view('login', $data);
    }

    public function aksi_login()
    {
        $isOnline = $this->request->getPost('is_online');

        if ($isOnline == "1") {
            $recaptcha_secret = "6Le4jzorAAAAABINUW_WN3qZGtk0PArTumN15xnh";
            $recaptcha_response = $this->request->getPost('g-recaptcha-response');

            $verify_url = "https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response";
            $response = file_get_contents($verify_url);
            $response_keys = json_decode($response, true);

            if (!$response_keys["success"]) {
                return redirect()->to('/login')->with('error', 'reCAPTCHA gagal. Coba lagi.');
            }
        } else {
            $jawabanUser = $this->request->getPost('captcha_jawaban');
            $jawabanBenar = $this->session->get('captcha_jawaban');

            if ((int)$jawabanUser !== (int)$jawabanBenar) {
                return redirect()->to('/login')->with('error', 'Jawaban captcha salah!');
            }
        }

        $username = $this->request->getPost('user');
        $password = $this->request->getPost('pass');

        if (empty($username) || empty($password)) {
            return redirect()->to('/login')->with('error', 'Username dan password wajib diisi!');
        }

        $cek = $this->M_user->get_user_by_username($username);

        if (!$cek || !password_verify($password, $cek['password'])) {
            return redirect()->to('/login')->with('error', 'Username atau password salah!');
        }

        $this->session->set([
            'id'         => $cek['id_user'],
            'u'          => $cek['username'],
            'level'      => $cek['level'],
            'user_email' => $cek['email'],
            'id_group'   => $cek['id_group']
        ]);

        log_message('info', 'User login: ' . $cek['username']);

        $pernah_login = $this->M_log->has_login_activity($cek['id_user']);

        if (!$pernah_login) {
            log_activity($cek['id_user'], 'Berhasil Login Pertama');
            return redirect()->to('/profile/first_login');
        }

        log_activity($cek['id_user'], 'User Berhasil Login');
        return redirect()->to('/dashboard');
    }

    public function lupa_password()
    {
        $data['mey'] = $this->M_absen->settings();
        return view('forgot_password', $data);
    }

    public function kirim_reset_password()
    {
        $username = $this->request->getPost('username');
        $user = $this->M_user->get_user_by_username($username);

        if (!$user) {
            return redirect()->to('/login/lupa_password')->with('error', 'Username tidak ditemukan.');
        }

        $email = $user['email'];
        $data['masked_email'] = $this->maskEmail($email);

        $token = bin2hex(random_bytes(16));
        $expired = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->M_user->update_token($user['id_user'], $token, $expired);
        $this->kirimEmailReset($email, $token);

        $data['mey'] = $this->M_absen->settings();

        return view('forgot_confirmation', $data);
    }

    public function reset_password($token)
    {
        $user = $this->M_user->get_by_token($token);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Token tidak valid.');
        }

        $data['token'] = $token;
        $data['mey'] = $this->M_absen->settings();

        return view('reset_password', $data);
    }

    public function simpan_password_baru()
    {
        $token = $this->request->getPost('token');
        $user = $this->M_user->get_by_token($token);

        if ($user) {
            $password = $this->request->getPost('password');
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $update = $this->M_user->update_password($user->id_user, $hashed_password);

            if ($update) {
                return redirect()->to('/login')->with('success', 'Password berhasil diperbarui.');
            } else {
                return redirect()->to("/login/reset_password/$token")->with('error', 'Gagal memperbarui password.');
            }
        } else {
            show_error('Token tidak valid atau sudah kedaluwarsa.');
        }
    }

    public function logout()
    {
        log_message('info', 'User logout: ' . $this->session->get('id'));
        $this->session->destroy();
        return redirect()->to('/login');
    }

    private function maskEmail($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return 'email tidak valid';

        list($user, $domain) = explode('@', $email);
        $userMasked = substr($user, 0, 1) . str_repeat('*', max(strlen($user) - 2, 1)) . substr($user, -1);

        return $userMasked . '@' . $domain;
    }

    private function kirimEmailReset($email, $token)
    {
        $emailService = \Config\Services::email();

        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => 'ssl://smtp.gmail.com',
            'SMTPPort' => 465,
            'SMTPUser' => 'yippiebluu@gmail.com',
            'SMTPPass' => 'apjt bgef hwsu wtex',
            'mailType' => 'html',
            'charset'  => 'utf-8',
            'newline'  => "\r\n"
        ];

        $emailService->initialize($config);

        $emailService->setFrom('yippiebluu@gmail.com', 'Aplikasi Manajemen Alumni');
        $emailService->setTo($email);
        $emailService->setSubject('Reset Password');

        $resetLink = base_url('login/reset_password/' . $token);

        $message = "
            <h3>Reset Password</h3>
            <p>Klik link berikut untuk reset password Anda:</p>
            <p><a href='{$resetLink}'>{$resetLink}</a></p>
        ";

        $emailService->setMessage($message);

        if ($emailService->send()) {
            return true;
        } else {
            log_message('error', $emailService->printDebugger(['headers']));
            return false;
        }
    }
}
