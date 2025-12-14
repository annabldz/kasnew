<?php

namespace App\Controllers\Alumni;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use App\Controllers\BaseController;
use App\Models\Alumni\M_absen;
use App\Models\Alumni\ExportModel;
use App\Models\Alumni\MenuModel;
 
class Export extends BaseController
{
    protected $absenModel;
    protected $exportModel;
    protected $menuModel;
    protected $session;

    public function __construct()
    {
        $this->absenModel = new M_absen();
        $this->exportModel = new ExportModel();
        $this->menuModel = new MenuModel();
        $this->session = session();
        helper(['url']);
    }

    public function index()
    {
        $id_group = $this->session->get('id_group');
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');

        if ($level == 1 || $level == 2) {
            $dataSettings['mey'] = $this->absenModel->settings();
            $tahun = $this->request->getGet('tahun') ?? date('Y');
            $tahunData = $this->exportModel->select('tahun_lulusan')->distinct()->orderBy('tahun_lulusan', 'DESC')->findAll();
        $tahunList = array_map(function($row) {
            return is_object($row) ? $row->tahun_lulusan : $row['tahun_lulusan'];
        }, $tahunData);

            $data['alumni'] = $this->exportModel->get_alumni_by_year($tahun);
            $data['tahunList'] = $tahunList;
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
            echo view('alumni/export', $data);
            echo view('alumni/footer');
        } else {
            return redirect()->to('/landing_page_erp/Home/dashboard');
        }
    }
//   public function export_to_excel()
// {
//     $tahun = $this->request->getGet('tahun') ?? date('Y');
//     $data['alumni'] = $this->exportModel->get_alumni_by_year($tahun);

//     ob_end_clean(); // Bersihkan buffer output sebelumnya
//     ob_start();

//     header("Content-Type: application/vnd.ms-excel");
//     header("Content-Disposition: attachment; filename=\"data_alumni_$tahun.xls\"");

//     echo "<h3>Laporan Data Alumni</h3>";
//     echo "<p>Tahun: $tahun</p>";
//     echo "<table border='1'>";
//     echo "<tr>
//             <th>No</th>
//             <th>Nama Alumni</th>
//             <th>NIS</th>
//             <th>Jurusan</th>
//             <th>Foto</th>
//         </tr>";

//     $no = 1;
//     foreach ($data['alumni'] as $alumni) {
//         echo "<tr>";
//         echo "<td>{$no}</td>";
//         echo "<td>{$alumni->nama_alumni}</td>";
//         echo "<td>{$alumni->nis}</td>";
//         echo "<td>{$alumni->jurusan}</td>";
//         echo "<td>";
//         if (!empty($alumni->foto)) {
//             $fotoUrl = base_url('assets_alumni/img/' . $alumni->foto);
//             // Untuk file Excel, jangan pakai <img>, karena Excel nggak load gambar dari URL
//             echo $fotoUrl;
//         } else {
//             echo "Tidak ada foto";
//         }
//         echo "</td>";
//         echo "</tr>";
//         $no++;
//     }
//     echo "</table>";

//     exit;
// }


public function export_to_excel()
{
    if (ob_get_length()) {
        ob_end_clean();
    }

    $tahun = $this->request->getGet('tahun') ?? date('Y');
    $alumniData = $this->exportModel->get_alumni_by_year($tahun);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'No');
    $sheet->setCellValue('B1', 'Nama Alumni');
    $sheet->setCellValue('C1', 'NIS');
    $sheet->setCellValue('D1', 'Jurusan');
    $sheet->setCellValue('E1', 'Foto');

    $no = 1;
    $row = 2;
    foreach ($alumniData as $alumni) {
        $sheet->setCellValue("A$row", $no++);
        $sheet->setCellValue("B$row", $alumni->nama_siswa ?? '');
        $sheet->setCellValue("C$row", $alumni->nis ?? '');
        $sheet->setCellValue("D$row", $alumni->nama_jurusan ?? '');
        $sheet->setCellValue("E$row", !empty($alumni->foto) ? $alumni->foto : 'Tidak ada foto');
        $row++;
    }

    // Output file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="data_alumni_' . $tahun . '.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');

    ob_end_flush();
    exit;
}

}