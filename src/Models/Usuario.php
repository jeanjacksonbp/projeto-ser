<?php

namespace App\Models;

class Usuario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listar() {
        $stmt = $this->pdo->query("SELECT * FROM usuarios ORDER BY nome");
        return $stmt->fetchAll();
    }

    public function cadastrar($dados) {
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nome, email, senha, perfil_id, id_empresa, ativo) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $dados['nome'],
            $dados['email'],
            $dados['senha'],
            $dados['perfil_id'],
            $dados['id_empresa'],
            $dados['ativo']
        ]);
    }

    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function editar($id, $dados) {
        if (empty($dados['senha'])) {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, perfil_id = ?, id_empresa = ?, ativo = ? WHERE id = ?");
            return $stmt->execute([
                $dados['nome'],
                $dados['email'],
                $dados['perfil_id'],
                $dados['id_empresa'],
                $dados['ativo'],
                $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ?, perfil_id = ?, id_empresa = ?, ativo = ? WHERE id = ?");
            return $stmt->execute([
                $dados['nome'],
                $dados['email'],
                password_hash($dados['senha'], PASSWORD_DEFAULT),
                $dados['perfil_id'],
                $dados['id_empresa'],
                $dados['ativo'],
                $id
            ]);
        }
    }

    public function autenticar($email, $senha) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND ativo = 1");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        return false;
    }

    public function contarAtivos() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM usuarios WHERE ativo = 1");
        return $stmt->fetchColumn();
    }
}