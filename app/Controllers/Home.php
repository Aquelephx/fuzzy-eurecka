<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class HomeController extends BaseController
{
    public function index()
    {
        $lista = array('Autor','Editora','Genero','Obra','tipo_usuario','Usuario');
        echo view('_menu/index',['lista'=>$lista]);
    }
}