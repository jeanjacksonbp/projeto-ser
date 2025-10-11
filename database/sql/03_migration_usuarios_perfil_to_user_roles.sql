-- 03_migration_usuarios_perfil_to_user_roles.sql
SET NAMES utf8mb4;

INSERT IGNORE INTO user_roles (user_id, role_id, expires_at, created_at)
SELECT u.id AS user_id, u.perfil_id AS role_id, NULL, NOW()
FROM usuarios u
WHERE u.perfil_id IS NOT NULL;
