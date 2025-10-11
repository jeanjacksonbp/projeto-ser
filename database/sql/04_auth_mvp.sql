-- Idempotent auth MVP
SET NAMES utf8mb4;
SET @col_exists := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='paginas' AND COLUMN_NAME='chave_perm');
SET @sql := IF(@col_exists = 0,'ALTER TABLE paginas ADD COLUMN chave_perm VARCHAR(100) NULL AFTER rota, ADD INDEX idx_paginas_chave_perm (chave_perm)','SELECT "ok"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS user_roles (user_id INT NOT NULL, role_id INT NOT NULL, expires_at DATETIME NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(user_id,role_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS role_scopes (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, role_id INT NOT NULL, type ENUM('org','committee','kpi','unit','resource') NOT NULL, ref_id BIGINT UNSIGNED NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX idx_scope(user_id,role_id,type,ref_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS acoes (id INT NOT NULL AUTO_INCREMENT PRIMARY KEY, chave VARCHAR(100) NOT NULL UNIQUE, descricao VARCHAR(255) NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS permissoes_acoes (id INT NOT NULL AUTO_INCREMENT PRIMARY KEY, perfil_id INT NOT NULL, acao_id INT NOT NULL, id_empresa INT NULL, permitido TINYINT(1) DEFAULT 1, UNIQUE KEY uk_perfil_acao_empresa(perfil_id,acao_id,id_empresa)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS audit_logs (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, acao VARCHAR(100) NOT NULL, alvo_tipo VARCHAR(50) NULL, alvo_id BIGINT UNSIGNED NULL, payload_json JSON NULL, criado_em DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX idx_user_acao(user_id,acao,criado_em)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO acoes (chave, descricao) SELECT 'minutes.view','Ver atas' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='minutes.view');
INSERT INTO acoes (chave, descricao) SELECT 'minutes.update','Editar atas (rascunho)' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='minutes.update');
INSERT INTO acoes (chave, descricao) SELECT 'minutes.publish','Publicar atas' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='minutes.publish');
INSERT INTO acoes (chave, descricao) SELECT 'board.feedback','Registrar parecer da diretoria' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='board.feedback');
INSERT INTO acoes (chave, descricao) SELECT 'kpi.read','Ler KPI' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='kpi.read');
INSERT INTO acoes (chave, descricao) SELECT 'kpi.write_reading','Inserir leitura de KPI' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='kpi.write_reading');

INSERT INTO permissoes_acoes (perfil_id,acao_id,id_empresa,permitido)
SELECT p.id,a.id,NULL,1 FROM perfis p, acoes a
WHERE p.nome IN ('Admin','Compliance','Diretoria','CoordComite','OwnerKPI','GestorArea','Auditor','Membro')
  AND a.chave IN ('minutes.view','kpi.read')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id=p.id AND pa.acao_id=a.id AND pa.id_empresa IS NULL);

INSERT INTO permissoes_acoes (perfil_id,acao_id,id_empresa,permitido)
SELECT p.id,a.id,NULL,1 FROM perfis p JOIN acoes a ON a.chave IN ('minutes.update','minutes.publish')
WHERE p.nome IN ('Admin','CoordComite')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id=p.id AND pa.acao_id=a.id AND pa.id_empresa IS NULL);

INSERT INTO permissoes_acoes (perfil_id,acao_id,id_empresa,permitido)
SELECT p.id,a.id,NULL,1 FROM perfis p JOIN acoes a ON a.chave='board.feedback'
WHERE p.nome IN ('Diretoria')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id=p.id AND pa.acao_id=a.id AND pa.id_empresa IS NULL);

INSERT INTO permissoes_acoes (perfil_id,acao_id,id_empresa,permitido)
SELECT p.id,a.id,NULL,1 FROM perfis p JOIN acoes a ON a.chave='kpi.write_reading'
WHERE p.nome IN ('Admin','OwnerKPI')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id=p.id AND pa.acao_id=a.id AND pa.id_empresa IS NULL);
