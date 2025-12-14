<?php

namespace App\Controllers\Kas;

use App\Models\Kas\M_chat;
use App\Models\Kas\M_belajar;
use App\Models\Kas\M_log;
use App\Libraries\OpenRouter;

class Chatbot extends BaseController
{
    protected $session;
    protected $M_belajar;

    public function __construct()
    {
        $this->baseUrl = 'https://api-inference.huggingface.co/models/';
        $this->model = 'microsoft/DialoGPT-medium';
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Kas\M_belajar(); 
		helper(['url', 'logkas']);
    }
    public function index()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('id');
		$logModel = new M_log(); 
		$jumlahLog = $logModel->where('id_user', $id_user)
                      ->where('activity', 'Berhasil login!')
                      ->countAllResults();

		$firstLogin = ($jumlahLog <= 1);

		$apel['mey'] = $this->M_belajar->settings();

		if ($level === '5' || $level === '6' || $level === '7') {
                $hee['prof'] = $this->M_belajar->profile();
            } else {
                $hee['prof'] = null;
            }
		
		$headerData = array_merge($apel, $hee);
		$hehe = array_merge($hee, ['firstLogin' => $firstLogin]);
		log_activity($id_user, 'Mengakses halaman dashboard admin.');
        echo view('kas/admin/header', $headerData);
        return view('kas/chatbot');
        echo view('kas/admin/footer');
    }

    public function sendMessage()
    {
        $message = $this->request->getPost('message');
        $userId = session()->get('user_id') ?? 1; // Default to 1 for demo

        if (!$message) {
            return $this->response->setJSON(['error' => 'Message is required']);
        }

        $chatModel = new M_chat();
        $history = $chatModel->getHistory($userId);

        $openRouter = new OpenRouter();
        $response = $openRouter->sendMessage($message, $history);

        // Save to database
        $chatModel->saveMessage($userId, $message, $response);

        return $this->response->setJSON(['response' => $response]);
    }
}
