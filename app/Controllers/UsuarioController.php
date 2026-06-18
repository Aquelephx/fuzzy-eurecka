<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UsuarioModel;
use App\Models\TipoUsuarioModel;
class UsuarioController extends BaseController
{
    private $usuarioModel;
    private $tipousuarioModel;
    public function __construct(){
        $this->usuarioModel = new UsuarioModel();
        $this->tipousuarioModel = new TipoUsuarioModel();
    }
    public function index()
    {
        $usuario = $this->listar();
        $tipousuario = $this->tipousuarioModel->findAll();         
         echo view(
            'usuario/index',
            [
            'usuario' => $usuario,
            'tipousuario' => $tipousuario
            ]
            );
    }
    public function listar(){
        return $this->usuarioModel->findAll();
    }
    public function salvar(){
        $usuario = $this->request->getPost();
        $this->usuarioModel->save($usuario);
        return redirect()->to('usuarioController/index');
    }
    public function editar($cpf)
{
    $usuario = $this->usuarioModel->find($cpf);

    $tipousuario = $this->tipousuarioModel->findAll();

    echo view(
        'usuario/edit',
        [
            'usuario' => $usuario,
            'tipousuario' => $tipousuario
        ]
    );
}
    public function atualizar()
{
    $dados = $this->request->getPost();

    $this->usuarioModel->save($dados);

    return redirect()->to('UsuarioController/index');
}
}
