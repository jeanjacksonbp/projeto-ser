<?php
namespace App\Models;

use PDO;

class Empresa
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Método estático para compatibilidade
    public static function all(PDO $pdo): array {
        $st = $pdo->query("SELECT * FROM empresas ORDER BY id DESC");
        return $st->fetchAll();
    }

    // Métodos de instância existentes (mantidos por compatibilidade)
    public function listar(): array {
        $stmt = $this->pdo->query("SELECT * FROM empresas ORDER BY nome");
        return $stmt->fetchAll();
    }

    public function listarOrdenadoPorNome(): array {
        $stmt = $this->pdo->query("SELECT * FROM empresas ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function listarAtivas(): array {
        $stmt = $this->pdo->query("SELECT id, nome FROM empresas WHERE status = 1 ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function contar(): int {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM empresas");
        return (int) $stmt->fetchColumn();
    }

    public function buscarPorId(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM empresas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function cadastrar(array $dados): bool {
        $stmt = $this->pdo->prepare("INSERT INTO empresas (nome, cnpj, status) VALUES (?, ?, ?)");
        return $stmt->execute([
            $dados['nome'],
            $dados['cnpj'] ?? null,
            $dados['status'] ?? 1
        ]);
    }

    public function editar(int $id, array $dados): bool {
        $stmt = $this->pdo->prepare("UPDATE empresas SET nome = ?, cnpj = ?, status = ? WHERE id = ?");
        return $stmt->execute([
            $dados['nome'],
            $dados['cnpj'] ?? null,
            $dados['status'] ?? 1,
            $id
        ]);
    }
}