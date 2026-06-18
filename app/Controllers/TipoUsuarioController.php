<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TipoUsuarioModel;
class TipoUsuarioController extends BaseController
{

    private $tipousuarioModel;
    public function __construct(){
        $this->tipousuarioModel = new TipoUsuarioModel();
    }
    public function index()
    {
        $tipos_usuario = $this->listar();
         echo view(
            'tipousuario/index',
            [
            'tipo_usuario' => $tipos_usuario
            ]
            );
    }

    public function listar(){
        return $this->tipousuarioModel->findAll();
    }

    public function salvar(){
        $tipo_usuario = $this->request->getPost();
        $this->tipousuarioModel->save($tipo_usuario);
        return redirect()->to('TipoUsuarioController/index');
    }
    public function editar($id){
        $tipo_usuario = $this->tipousuarioModel->find($id);

        echo view(
            'tipousuario/edit',
            [
                'tipo_usuario' => $tipo_usuario
            ]
        );
    }
    public function atualizar(){
        $dados = $this->request->getPost();
        $this->tipousuarioModel->save($dados);
        return redirect()->to('TipoUsuarioController/index');
    }
}
