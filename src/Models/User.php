<?php
namespace App\Models;

use PDO;

class User
{
    public static function findByEmail(PDO $pdo, string $email): ?array {
        $st = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $st->execute([$email]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function roles(PDO $pdo, int $userId): array {
        $sql = "SELECT r.slug
                FROM roles r
                JOIN user_roles ur ON ur.role_id = r.id
                WHERE ur.user_id = ?";
        $st = $pdo->prepare($sql);
        $st->execute([$userId]);
        return array_column($st->fetchAll(), 'slug');
    }

    public static function create(PDO $pdo, string $name, string $email, string $password, array $roleSlugs=['user']): int {
        $pdo->beginTransaction();
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (name,email,password_hash,status) VALUES (?,?,?, 'active')")
                ->execute([$name,$email,$hash]);
            $userId = (int)$pdo->lastInsertId();

            if ($roleSlugs) {
                $in = implode(',', array_fill(0, count($roleSlugs), '?'));
                $st = $pdo->prepare("SELECT id, slug FROM roles WHERE slug IN ($in)");
                $st->execute($roleSlugs);
                $roles = $st->fetchAll();
                $ins = $pdo->prepare("INSERT IGNORE INTO user_roles (user_id, role_id) VALUES (?,?)");
                foreach ($roles as $r) $ins->execute([$userId, $r['id']]);
            }

            $pdo->commit();
            return $userId;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
