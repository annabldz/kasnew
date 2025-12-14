<?php namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use App\Models\Alumni\JurusanModel;
use App\Models\Alumni\RombelModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Down extends BaseController
{
    protected $db;
    protected $jurusanModel;
    protected $rombelModel;
    protected $session;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->jurusanModel = new JurusanModel();
        $this->rombelModel = new RombelModel();
        $this->session = session();
    }

    public function download_template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header kolom
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Alumni');
        $sheet->setCellValue('C1', 'NIS');
        $sheet->setCellValue('D1', 'Jurusan');
        $sheet->setCellValue('E1', 'Tahun Lulus');
        $sheet->setCellValue('F1', 'Tempat Lahir');
        $sheet->setCellValue('G1', 'Tanggal Lahir');
        $sheet->setCellValue('H1', 'Alamat');
        $sheet->setCellValue('I1', 'No HP');
        $sheet->setCellValue('J1', 'Username');
        $sheet->setCellValue('K1', 'Password');
        $sheet->setCellValue('L1', 'Email');
        $sheet->setCellValue('M1', 'Foto');
        $sheet->setCellValue('N1', 'Rombel');

        // Dropdown Jurusan
        $jurusanList = $this->jurusanModel->findAll();
        $jurusanNames = array_column($jurusanList, 'nama_jurusan');

        for ($row = 2; $row <= 100; $row++) {
            $validation = $sheet->getCell('D' . $row)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Input tidak valid');
            $validation->setError('Harap pilih jurusan dari daftar dropdown');
            $validation->setPromptTitle('Pilih jurusan');
            $validation->setPrompt('Pilih jurusan dari dropdown');
            $validation->setFormula1('"' . implode(',', $jurusanNames) . '"');
        }

        // Dropdown Rombel
        $rombelList = $this->rombelModel->getAllWithRelations();
        $rombelLabels = array_column($rombelList, 'label');

        for ($row = 2; $row <= 100; $row++) {
            $validation = $sheet->getCell('N' . $row)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Input tidak valid');
            $validation->setError('Harap pilih rombel dari daftar dropdown');
            $validation->setPromptTitle('Pilih rombel');
            $validation->setPrompt('Pilih rombel dari dropdown');
            $validation->setFormula1('"' . implode(',', $rombelLabels) . '"');
        }

        // Unduh file
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="template_alumni.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function upload_excel()
    {
        $file = $this->request->getFile('excel_file');

        if (!$file->isValid()) {
            $this->session->setFlashdata('error', 'File tidak valid');
            return redirect()->to('/import');
        }

        $reader = new Xlsx();
        $spreadsheet = $reader->load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Mapping jurusan dan rombel
        $jurusanList = $this->jurusanModel->findAll();
        $jurusanMap = array_column($jurusanList, 'id_jurusan', 'nama_jurusan');

        $rombelList = $this->rombelModel->getAllWithRelations();
        $rombelMap = [];
        foreach ($rombelList as $r) {
            $rombelMap[$r['label']] = $r['id_rombel'];
        }

        $dataToInsert = [];
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];

            if (empty($row[1]) || empty($row[2]) || empty($row[3]) || empty($row[13])) continue;

            $id_jurusan = $jurusanMap[$row[3]] ?? null;
            $id_rombel = $rombelMap[$row[13]] ?? null;

            if (!$id_jurusan || !$id_rombel) continue;

            // Insert user
            $user_data = [
                'username' => $row[9],
                'password' => password_hash($row[10], PASSWORD_DEFAULT),
                'email' => $row[11],
                'foto' => $row[12],
                'level' => 'alumni',
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $this->db->table('user')->insert($user_data);
            $id_user = $this->db->insertID();

            // Insert alumni
            $alumni_data = [
                'id_user' => $id_user,
                'nama_alumni' => $row[1],
                'nis' => $row[2],
                'id_jurusan' => $id_jurusan,
                'tahun_lulusan' => $row[4],
                'tempat_lahir' => $row[5],
                'tanggal_lahir' => $row[6],
                'alamat' => $row[7],
                'no_hp' => $row[8],
                'id_rombel' => $id_rombel,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $this->session->get('id'),
            ];

            $this->db->table('alumni')->insert($alumni_data);
        }

        $this->session->setFlashdata('success', 'Data alumni berhasil diimpor!');
        return redirect()->to('/alumni/alumni');
    }
}
