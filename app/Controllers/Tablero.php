<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Tablero extends BaseController
{
    public function index()
    {
        $data['titulo'] = "Tablero de control";
        echo view('tablero',$data);
    }
}
