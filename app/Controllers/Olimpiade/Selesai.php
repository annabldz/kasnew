<?php

namespace App\Controllers\Olimpiade;
use App\Models\Olimpiade\M_belajar;

class Selesai extends BaseController
{
	public function __construct()
      {
        $this->session = \Config\Services::session();
        $this->M_belajar = new \App\Models\Olimpiade\M_belajar(); 
		    helper(['url', 'log']);
      }

    public function index(){
		return view('olimpiade/selesai');
	}
}