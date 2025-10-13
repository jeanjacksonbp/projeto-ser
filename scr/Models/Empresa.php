<?php
class Empresa {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listar() {
        $stmt = $this->pdo->query("SELECT * FROM empresas ORDER BY nome");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM empresas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function inserir($nome, $cnpj, $status) {
        $stmt = $this->pdo->prepare("INSERT INTO empresas (nome, cnpj, status, criada_em) VALUES (?, ?, ?, NOW())");
        return $stmt->execute([$nome, $cnpj, $status]);
    }

    public function atualizar($id, $nome, $cnpj, $status) {
        $stmt = $this->pdo->prepare("UPDATE empresas SET nome=?, cnpj=?, status=? WHERE id=?");
        return $stmt->execute([$nome, $cnpj, $status, $id]);
    }

    public function buscarPorNomeOuCnpj($busca) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM empresas WHERE nome LIKE ? OR cnpj LIKE ? ORDER BY nome"
        );
        $like = '%' . $busca . '%';
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarOrdenadoPorNome() {
        $stmt = $this->pdo->query("SELECT id, nome FROM empresas ORDER BY nome ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM empresas WHERE status = 1");
        return $stmt->fetchColumn();
    }

    public function listarAtivas() {
        $stmt = $this->pdo->query("SELECT id, nome FROM empresas WHERE status = 1 ORDER BY nome ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}