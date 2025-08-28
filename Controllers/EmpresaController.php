<?php
require_once __DIR__ . '/../Models/Empresa.php';

class EmpresaController {
    private $empresa;

    public function __construct($pdo) {
        $this->empresa = new Empresa($pdo);
    }

    public function listar() {
        $busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

        if ($busca !== '') {
            // Busca por nome ou CNPJ
            $empresas = $this->empresa->buscarPorNomeOuCnpj($busca);
        } else {
            $empresas = $this->empresa->listar();
        }

        include __DIR__ . '/../Views/empresas/listar.php';
    }

    public function cadastrar() {
        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome']);
            $cnpj = trim($_POST['cnpj']);
            $status = isset($_POST['status']) ? 1 : 0;

            if (empty($nome)) {
                $erro = 'O nome é obrigatório!';
            } else {
                $this->empresa->inserir($nome, $cnpj, $status);
                header('Location: index.php?url=empresas');
                exit;
            }
        }
        include __DIR__ . '/../Views/empresas/cadastrar.php';
    }

    public function editar() {
        $erro = '';
        $id = $_GET['id'] ?? null;
        if (!$id) die('ID inválido!');

        $empresa = $this->empresa->buscar($id);
        if (!$empresa) die('Empresa não encontrada!');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome']);
            $cnpj = trim($_POST['cnpj']);
            $status = isset($_POST['status']) ? 1 : 0;

            if (empty($nome)) {
                $erro = 'O nome é obrigatório!';
            } else {
                $this->empresa->atualizar($id, $nome, $cnpj, $status);
                header('Location: index.php?url=empresas');
                exit;
            }
        }
        include __DIR__ . '/../Views/empresas/editar.php';
    }
}