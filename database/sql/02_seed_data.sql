-- 02_seed_data.sql
SET NAMES utf8mb4;

-- Perfis (papéis)
INSERT INTO perfis (nome)
SELECT 'Admin' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'Admin');
INSERT INTO perfis (nome)
SELECT 'Compliance' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'Compliance');
INSERT INTO perfis (nome)
SELECT 'Diretoria' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'Diretoria');
INSERT INTO perfis (nome)
SELECT 'CoordComite' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'CoordComite');
INSERT INTO perfis (nome)
SELECT 'Membro' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'Membro');
INSERT INTO perfis (nome)
SELECT 'OwnerKPI' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'OwnerKPI');
INSERT INTO perfis (nome)
SELECT 'GestorArea' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'GestorArea');
INSERT INTO perfis (nome)
SELECT 'Auditor' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'Auditor');
INSERT INTO perfis (nome)
SELECT 'Convidado' WHERE NOT EXISTS (SELECT 1 FROM perfis WHERE nome = 'Convidado');

-- Ações de domínio
INSERT INTO acoes (chave, descricao) SELECT 'minutes.view', 'Ver atas' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='minutes.view');
INSERT INTO acoes (chave, descricao) SELECT 'minutes.update', 'Editar atas (rascunho)' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='minutes.update');
INSERT INTO acoes (chave, descricao) SELECT 'minutes.publish', 'Publicar atas' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='minutes.publish');
INSERT INTO acoes (chave, descricao) SELECT 'board.feedback', 'Registrar parecer da diretoria' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='board.feedback');
INSERT INTO acoes (chave, descricao) SELECT 'actionplan.manage', 'Criar/editar plano de ação' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='actionplan.manage');
INSERT INTO acoes (chave, descricao) SELECT 'kpi.read', 'Ler KPI' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='kpi.read');
INSERT INTO acoes (chave, descricao) SELECT 'kpi.write_reading', 'Inserir leitura de KPI' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='kpi.write_reading');
INSERT INTO acoes (chave, descricao) SELECT 'okr.manage', 'Gerir OKRs' WHERE NOT EXISTS (SELECT 1 FROM acoes WHERE chave='okr.manage');

-- Permissões por papel (organizacional - id_empresa NULL)
INSERT INTO permissoes_acoes (perfil_id, acao_id, id_empresa, permitido)
SELECT p.id, a.id, NULL, 1
FROM perfis p, acoes a
WHERE p.nome IN ('Admin','Compliance','Diretoria','CoordComite','OwnerKPI','GestorArea','Auditor','Membro')
  AND a.chave IN ('minutes.view','kpi.read')
  AND NOT EXISTS (
    SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id = p.id AND pa.acao_id = a.id AND pa.id_empresa IS NULL
);

-- minutes.update / minutes.publish -> CoordComite/Admin
INSERT INTO permissoes_acoes (perfil_id, acao_id, id_empresa, permitido)
SELECT p.id, a.id, NULL, 1
FROM perfis p JOIN acoes a ON a.chave IN ('minutes.update','minutes.publish')
WHERE p.nome IN ('Admin','CoordComite')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id = p.id AND pa.acao_id = a.id AND pa.id_empresa IS NULL);

-- board.feedback -> Diretoria
INSERT INTO permissoes_acoes (perfil_id, acao_id, id_empresa, permitido)
SELECT p.id, a.id, NULL, 1
FROM perfis p JOIN acoes a ON a.chave = 'board.feedback'
WHERE p.nome IN ('Diretoria')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id = p.id AND pa.acao_id = a.id AND pa.id_empresa IS NULL);

-- actionplan.manage -> Admin/CoordComite
INSERT INTO permissoes_acoes (perfil_id, acao_id, id_empresa, permitido)
SELECT p.id, a.id, NULL, 1
FROM perfis p JOIN acoes a ON a.chave = 'actionplan.manage'
WHERE p.nome IN ('Admin','CoordComite')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id = p.id AND pa.acao_id = a.id AND pa.id_empresa IS NULL);

-- kpi.write_reading -> OwnerKPI/Admin
INSERT INTO permissoes_acoes (perfil_id, acao_id, id_empresa, permitido)
SELECT p.id, a.id, NULL, 1
FROM perfis p JOIN acoes a ON a.chave = 'kpi.write_reading'
WHERE p.nome IN ('Admin','OwnerKPI')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id = p.id AND pa.acao_id = a.id AND pa.id_empresa IS NULL);

-- okr.manage -> GestorArea/Admin
INSERT INTO permissoes_acoes (perfil_id, acao_id, id_empresa, permitido)
SELECT p.id, a.id, NULL, 1
FROM perfis p JOIN acoes a ON a.chave = 'okr.manage'
WHERE p.nome IN ('Admin','GestorArea')
  AND NOT EXISTS (SELECT 1 FROM permissoes_acoes pa WHERE pa.perfil_id = p.id AND pa.acao_id = a.id AND pa.id_empresa IS NULL);
