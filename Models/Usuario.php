<?php
class Usuario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listar() {
        $stmt = $this->pdo->query("SELECT * FROM usuarios ORDER BY nome");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorNomeOuEmail($busca) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE nome LIKE ? OR email LIKE ? ORDER BY nome");
        $like = '%' . $busca . '%';
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($dados) {
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nome, email, senha, perfil_id, id_empresa, ativo) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $dados['nome'],
            $dados['email'],
            password_hash($dados['senha'], PASSWORD_DEFAULT),
            $dados['perfil_id'],
            $dados['id_empresa'],
            $dados['ativo'] ?? 1
        ]);
    }

    public function editar($id, $dados) {
        $sql = "UPDATE usuarios SET nome = ?, email = ?, perfil_id = ?, id_empresa = ?, ativo = ?";
        $params = [
            $dados['nome'],
            $dados['email'],
            $dados['perfil_id'],
            $dados['id_empresa'],
            $dados['ativo'] ?? 1
        ];
        if (!empty($dados['senha'])) {
            $sql .= ", senha = ?";
            $params[] = password_hash($dados['senha'], PASSWORD_DEFAULT);
        }
        $sql .= " WHERE id = ?";
        $params[] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function contarAtivos() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM usuarios WHERE ativo = 1");
        return $stmt->fetchColumn();
    }
}