<?php
require_once __DIR__ . '/../Models/Usuario.php';
require_once __DIR__ . '/../Models/Empresa.php';

class UsuarioController {
    private $usuario;
    private $empresas;
    private $pdo; // <-- Adicione esta linha

    public function __construct($pdo) {
        $this->pdo = $pdo; // <-- Adicione esta linha
        $this->usuario = new Usuario($pdo);
        $empresaModel = new Empresa($pdo);
        $this->empresas = $empresaModel->listarOrdenadoPorNome();
    }

    public function listar() {
        
        $busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
        if ($busca !== '') {
            $usuarios = $this->usuario->buscarPorNomeOuEmail($busca);
        } else {
            $usuarios = $this->usuario->listar();
        }
        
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

        // Passe $perfis e $empresasArray para a view
        include __DIR__ . '/../Views/usuarios/listar.php';
    }

    public function cadastrar() {
        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'nome' => $_POST['nome'],
                'email' => $_POST['email'],
                'senha' => $_POST['senha'],
                'perfil_id' => $_POST['perfil_id'],
                'id_empresa' => $_POST['id_empresa'],
                'ativo' => isset($_POST['ativo']) ? 1 : 0
            ];
            if ($_POST['senha'] !== $_POST['confirmar_senha']) {
                $erro = "As senhas não conferem!";
            } elseif ($this->usuario->cadastrar($dados)) {
                header('Location: index.php?url=usuarios');
                exit;
            } else {
                $erro = "Erro ao cadastrar usuário!";
            }
        }
        $empresaModel = new Empresa($this->pdo); // <-- Corrija aqui
        $empresas = $empresaModel->listarAtivas(); // Só empresas ativas
        include __DIR__ . '/../Views/usuarios/cadastrar.php';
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
            // Validação da senha: só exige confirmação se o campo senha foi preenchido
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
        include __DIR__ . '/../Views/usuarios/editar.php';
    }
}