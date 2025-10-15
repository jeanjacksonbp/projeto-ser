<?php
namespace App\Controllers;

use App\Models\Usuario;
use App\Models\Empresa;

class UsuarioController {
    private $usuario;
    private $empresas;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->usuario = new Usuario($pdo);
        $empresaModel = new Empresa($pdo);
        $this->empresas = $empresaModel->listarOrdenadoPorNome();
    }

    public function listar() {
        $usuarios = $this->usuario->listar();
        
        // Array de perfis
        $perfis = [
            1 => 'Superadmin',
            2 => 'Administrador',
            3 => 'Usuário'
        ];

        // Array de empresas (id => nome)
        $empresasArray = [];
        foreach ($this->empresas as $empresa) {
            $empresasArray[$empresa['id']] = $empresa['nome'];
        }

        include __DIR__ . '/../../resources/views/usuarios/listar.php';
    }

    public function cadastrar() {
        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'nome' => $_POST['nome'],
                'email' => $_POST['email'],
                'senha' => password_hash($_POST['senha'], PASSWORD_DEFAULT),
                'perfil_id' => $_POST['perfil_id'],
                'id_empresa' => $_POST['id_empresa'],
                'ativo' => isset($_POST['ativo']) ? 1 : 0
            ];

            if ($_POST['senha'] !== $_POST['confirmar_senha']) {
                $erro = "As senhas não conferem!";
            }

            if (empty($erro)) {
                if ($this->usuario->cadastrar($dados)) {
                    header('Location: index.php?url=usuarios');
                    exit;
                } else {
                    $erro = "Erro ao cadastrar usuário!";
                }
            }
        }
        
        $empresaModel = new Empresa($this->pdo);
        $empresas = $empresaModel->listarAtivas();
        include __DIR__ . '/../../resources/views/usuarios/cadastrar.php';
    }

    public function editar() {
        $erro = '';
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?url=usuarios');
            exit;
        }
        $usuario = $this->usuario->buscarPorId($id);
        if (!$usuario) {
            header('Location: index.php?url=usuarios');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'nome' => $_POST['nome'],
                'email' => $_POST['email'],
                'senha' => $_POST['senha'],
                'perfil_id' => $_POST['perfil_id'],
                'id_empresa' => $_POST['id_empresa'],
                'ativo' => isset($_POST['ativo']) ? 1 : 0
            ];
            
            if (!empty($_POST['senha'])) {
                if ($_POST['senha'] !== $_POST['confirmar_senha']) {
                    $erro = "As senhas não conferem!";
                }
            }
            
            if (empty($erro)) {
                if ($this->usuario->editar($id, $dados)) {
                    header('Location: index.php?url=usuarios');
                    exit;
                } else {
                    $erro = "Erro ao editar usuário!";
                }
            }
        }
        $empresas = $this->empresas;
        include __DIR__ . '/../../resources/views/usuarios/editar.php';
    }
}