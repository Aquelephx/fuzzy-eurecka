<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * Helpers globais
     */
    protected $helpers = ['url', 'form'];

    /**
     * Menu global
     */
    protected $lista = [
        'Autor',
        'Editora',
        'Genero',
        'Obra',
        'TipoUsuario',
        'Usuario'
    ];

    /**
     * Inicialização
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
    }
}