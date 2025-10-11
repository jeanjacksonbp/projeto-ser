-- 01_schema_up_mariadb.sql
SET NAMES utf8mb4;

-- 1) Páginas: chave lógica de permissão
SET @col_exists := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='paginas' AND COLUMN_NAME='chave_perm'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE paginas ADD COLUMN chave_perm VARCHAR(100) NULL AFTER rota, ADD INDEX idx_paginas_chave_perm (chave_perm)',
  'SELECT "paginas.chave_perm já existe"'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2) user_roles
CREATE TABLE IF NOT EXISTS user_roles (
  user_id INT(11) NOT NULL,
  role_id INT(11) NOT NULL,
  expires_at DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, role_id),
  CONSTRAINT fk_user_roles_user FOREIGN KEY (user_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_user_roles_role FOREIGN KEY (role_id) REFERENCES perfis(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) role_scopes
CREATE TABLE IF NOT EXISTS role_scopes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT(11) NOT NULL,
  role_id INT(11) NOT NULL,
  type ENUM('org','committee','kpi','unit','resource') NOT NULL,
  ref_id BIGINT UNSIGNED NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_role_scopes_user FOREIGN KEY (user_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_role_scopes_role FOREIGN KEY (role_id) REFERENCES perfis(id) ON DELETE CASCADE,
  INDEX idx_scope (user_id, role_id, type, ref_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) audit_logs (compat: LONGTEXT)
CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT(11) NULL,
  acao VARCHAR(100) NOT NULL,
  alvo_tipo VARCHAR(50) NULL,
  alvo_id BIGINT UNSIGNED NULL,
  payload_json LONGTEXT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_user_acao (user_id, acao, criado_em),
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) acoes
CREATE TABLE IF NOT EXISTS acoes (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  chave VARCHAR(100) NOT NULL UNIQUE,
  descricao VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6) permissoes_acoes
CREATE TABLE IF NOT EXISTS permissoes_acoes (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  perfil_id INT(11) NOT NULL,
  acao_id INT(11) NOT NULL,
  id_empresa INT(11) NULL,
  permitido TINYINT(1) DEFAULT 1,
  CONSTRAINT fk_permacoes_perfil FOREIGN KEY (perfil_id) REFERENCES perfis(id) ON DELETE CASCADE,
  CONSTRAINT fk_permacoes_acao FOREIGN KEY (acao_id) REFERENCES acoes(id) ON DELETE CASCADE,
  CONSTRAINT fk_permacoes_empresa FOREIGN KEY (id_empresa) REFERENCES empresas(id) ON DELETE CASCADE,
  UNIQUE KEY uk_perfil_acao_empresa (perfil_id, acao_id, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7) índices idempotentes
SET @idx_exist := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='usuarios' AND INDEX_NAME='idx_usuarios_empresa'
);
SET @sql := IF(@idx_exist = 0,
  'ALTER TABLE usuarios ADD INDEX idx_usuarios_empresa (id_empresa)',
  'SELECT "idx_usuarios_empresa já existe"'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @idx_exist := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='permissoes' AND INDEX_NAME='idx_perm_empresa'
);
SET @sql := IF(@idx_exist = 0,
  'ALTER TABLE permissoes ADD INDEX idx_perm_empresa (id_empresa)',
  'SELECT "idx_perm_empresa já existe"'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @idx_exist := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='relatorios' AND INDEX_NAME='idx_relatorios_empresa'
);
SET @sql := IF(@idx_exist = 0,
  'ALTER TABLE relatorios ADD INDEX idx_relatorios_empresa (id_empresa)',
  'SELECT "idx_relatorios_empresa já existe"'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
