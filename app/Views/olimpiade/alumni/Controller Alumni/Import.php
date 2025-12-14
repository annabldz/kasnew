<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\RombelModel;

use App\Models\Alumni\MenuModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Config\Database;

class Import extends BaseController
{
    protected $absenModel;
    protected $menuModel;
    protected $session;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->absenModel = new M_absen();
        $this->menuModel = new MenuModel();
        $this->rombelModel = new RombelModel();
        $this->session = session();
    }

    public function index()
    {
        
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();

        $id_user = $this->session->get('id');
        $level = $this->session->get('level');

         if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }
        $id_group = $this->session->get('id_group');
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
            $merged = array_merge($dataSettings, $hee, $akses);

            echo view('alumni/header', $merged);
            echo view('alumni/import_view');
            echo view('alumni/footer');
    }
}
    public function upload_excel()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {

        $file = $this->request->getFile('excel_file');

        if (!$file->isValid()) {
            $this->session->setFlashdata('error', $file->getErrorString());
            return redirect()->to('/alumni/import');
        }

        $newName = $file->getRandomName();
        $file->move(ROOTPATH . 'public/assets_alumni/img/', $newName);
        $file_path = ROOTPATH . 'public/assets_alumni/img/' . $newName;

        $spreadsheet = IOFactory::load($file_path);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray(null, true, true, true);
        $data['sheet'] = $data;

        // Sama seperti index()
        $apel['mey'] = $this->absenModel->settings();
        $id_user = $this->session->get('id');
        $level = $this->session->get('level');

        if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }
            

        $data['group'] = $this->menuModel->getGroup($level);
        $data['menus'] = $this->menuModel->getMenusWithAccess($level);

        $akses['menus'] = $this->menuModel->getMenusByGroup($level);

            $headerData = array_merge($apel, $hee, $akses);

            echo view('alumni/header', $headerData);
            echo view('alumni/preview_alumni', $data);
            echo view('alumni/footer');
    }
}
public function save_import()
{
    $postData = $this->request->getPost('data');

    if (empty($postData)) {
        $this->session->setFlashdata('error', 'Data kosong!');
        return redirect()->to('/alumni/import');
    }

    // Buat mapping jurusan ke ID (jika belum pakai tabel jurusan)
    $jurusanMap = [
        'Akuntansi Lembaga Keuangan' => 3,
        'Rekayasa Perangkat Lunak' => 2,
        'Bisnis Daring Pemasaran' => 4, 
        'SMP Permata Harapan' => 5,
        'Tidak Mengajar' => 6
    ];

    // Ambil data rombel dari database
    $rombelList = $this->rombelModel->getAllWithRelations();
    $rombelMap = [];
    foreach ($rombelList as $r) {
        $rombelMap[trim($r['label'])] = $r['id_rombel'];
    }

    foreach ($postData as $row) {
        if (
            !isset($row['nama']) || !isset($row['nis']) ||
            !isset($row['jurusan']) || !isset($row['rombel'])
        ) {
            continue;
        }

        // Mapping jurusan
        $jurusan_nama = trim($row['jurusan']);
        $jurusan_id = $jurusanMap[$jurusan_nama] ?? null;

        // Mapping rombel
        $rombel_label = trim($row['rombel']);
        $id_rombel = $rombelMap[$rombel_label] ?? null;

        if (!$jurusan_id || !$id_rombel) {
            continue; // Lewatkan baris jika jurusan/rombel tidak dikenali
        }

        // Simpan ke tabel user
        $user_data = [
            'username' => $row['username'],
            'password' => password_hash($row['password'], PASSWORD_DEFAULT),
            'email' => $row['email'],
            'nama' => $row['nama'],
            'foto' => $row['foto'],
            'level' => '14',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('user')->insert($user_data);
        $id_user = $this->db->insertID();

        // Simpan ke tabel siswa
        $alumni_data = [
            'user' => $id_user,
            'nama_siswa' => $row['nama'],
            'nis' => $row['nis'],
            'rombel' => $id_rombel,
            'jurusan' => $jurusan_id,
            'tahun_lulusan' => $row['tahun'],
            'tempat_lahir' => $row['tempat'],
            'tanggal_lahir' => $row['tanggal'],
            'alamat' => $row['alamat'],
            'no_hp' => $row['nomor'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('siswa')->insert($alumni_data);
    }

    $this->session->setFlashdata('success', 'Data alumni berhasil diimpor!');
    return redirect()->to('/alumni/alumni');
}



    public function download_excel()
    {
        $file = ROOTPATH . 'public/assets_alumni/files/template.xlsx';

        if (!file_exists($file)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File tidak ditemukan.');
        }

        return $this->response->download($file, null);
    }

    public function import_preview()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {

        $file = $this->request->getFile('file_excel');
        if (!$file->isValid()) {
            $this->session->setFlashdata('error', 'File belum dipilih!');
            return redirect()->to('/alumni/import');
        }

        $spreadsheet = (new Xlsx())->load($file->getTempName());
        $sheetData = $spreadsheet->getActiveSheet()->toArray();

        $preview_data = [];
        for ($i = 1; $i < count($sheetData); $i++) {
            $row = $sheetData[$i];
            $preview_data[] = [
                'nama'          => $row[1],
                'nis'           => $row[2],
                'jurusan'       => $row[3],
                'tahun'         => $row[4],
                'tempat'        => $row[5],
                'tanggal'       => $row[6],
                'alamat'        => $row[7],
                'nomor'         => $row[8],
                'username'      => $row[9],
                'password'      => $row[10],
                'email'         => $row[11],
                'foto'          => $row[12],
                'rombel'        => $row[13],
            ];
        }


        $data['preview'] = $preview_data;

        $apel['mey'] = $this->absenModel->settings();


        if ($level === '14') {
                $where = ['siswa.user' => $id_user];
                $hee['prof'] = $this->absenModel->jwhere1('user', 'siswa', 'user.id_user=siswa.user', $where);
            } elseif ($level === '1' || $level === '2') {
                $hee['prof'] = $this->absenModel->getWhere('user', ['id_user' => $id_user]);
            } else {
                $hee['prof'] = null;
            }
            
            
        $data['group'] = $this->menuModel->getGroup($level);
        $data['menus'] = $this->menuModel->getMenusWithAccess($level);
        $akses['menus'] = $this->menuModel->getMenusByGroup($level);

            $headerData = array_merge($apel, $hee, $akses);

            echo view('alumni/header', $headerData);
            echo view('alumni/preview_alumni', $data);
            echo view('alumni/footer');
    }}
}
