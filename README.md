# SER — Gestão Participativa / Empresas de Alto Desempenho (SaaS)

> Plataforma para implantar **Gestão Participativa** e **Empresas de Alto Desempenho** em organizações (~50–1000 colaboradores), unindo **comitês**, **atas**, **planos de ação**, **KPIs** e **parecer da diretoria** em um único fluxo auditável.

## 🎯 Objetivos
- Transformar o método **GP/HPA** em um **SaaS operacional** (processo + dados + governança).
- Viabilizar **transparência** e **responsabilização**: decisões → planos de ação → indicadores → revisão.
- Oferecer **arquitetura escalável** (multi-empresa) com **autorização robusta** (RBAC + ABAC).

## 🧩 Principais Módulos (MVP)
1. **Comitês & Reuniões**: cadastro, agenda (RRULE), quórum, pauta.
2. **Atas**: rascunho → publicação → **parecer da Diretoria** (Aprovada / Com notas / Reprovada).
3. **Planos de Ação**: tarefas com responsável, prazo, status, histórico e notificações.
4. **KPIs**: catálogo, metas, periodicidade e leituras (séries temporais).
5. **OKR/Metas**: objetivos, resultados-chave e ligações a KPIs/Comitês.
6. **Transparência & Comunicação**: mural, pareceres, relatórios exportáveis.
7. **Auditoria**: trilha de eventos críticos (publicar ata, parecer, leituras, etc.).

## 🏗️ Arquitetura
- **PHP 8.3+**, **MySQL/MariaDB**, **Composer**.
- **MVC + Services + Repositories + DTOs + Policies**.
- **RBAC + ABAC**: papéis **e** escopos por recurso (org/committee/kpi/unit/resource).
- **Multitenancy** simples por `id_empresa`.

### Tabelas de Acesso (novas)
- `user_roles (user_id, role_id, expires_at)` — *multi-papéis por usuário*.
- `role_scopes (user_id, role_id, type, ref_id)` — *escopos*: `org|committee|kpi|unit|resource`.
- `acoes (chave, descricao)` e `permissoes_acoes (perfil_id, acao_id, id_empresa, permitido)` — *permissões de domínio*.
- `audit_logs` — trilha de auditoria.
- `paginas.chave_perm` — mapeia UI ↔ ação lógica.

> Observação: a tabela **`perfis`** (papéis) e **`permissoes`** (perfil↔página) **são mantidas** para navegabilidade/menus. A autorização de **domínio** usa `permissoes_acoes` + **Policies** (RBAC+ABAC).

## 📁 Estrutura de Pastas (atual)
```
admin/
config/
core/          # (Policies, Middlewares, Services, Repositories, DTOs, Helpers)
Controllers/
Models/
Views/
database/
  sql/         # (scripts .sql: schema & seeds)
docs/
public/
index.php
```
> Durante a evolução, padronizaremos **autoload PSR-4** via Composer apontando para `core/` e/ou `app/`.

## ⚙️ Requisitos
- PHP 8.3+
- MySQL 8.x (ou MariaDB 10.x)
- Composer

## 🚀 Setup Rápido
1. **Clone o repositório**
2. Crie `.env` a partir de `.env.example` (nunca versionar segredos):
   ```env
   APP_ENV=local
   APP_DEBUG=true
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jjbp_ser_gad
   DB_USERNAME=seu_usuario
   DB_PASSWORD=changeme
   ```
3. **Banco de dados**
   - Importe `database/sql/01_schema_up_mysql8.sql` **ou** `01_schema_up_mariadb.sql` (conforme sua versão).
   - Importe `database/sql/02_seed_data.sql`.
   - Importe `database/sql/03_migration_usuarios_perfil_to_user_roles.sql`.
4. **Composer**
   ```bash
   composer install
   composer dump-autoload
   ```
5. **Rodar** (exemplo)
   ```bash
   php -S 127.0.0.1:8080 -t public
   ```

## 🔐 Autorização (RBAC + ABAC)
- **Papéis** (tabela `perfis`): `Admin`, `Compliance`, `Diretoria`, `CoordComite`, `Membro`, `OwnerKPI`, `GestorArea`, `Auditor`, `Convidado`.
- **Escopos** (`role_scopes`): refinam acesso por recurso (ex.: `committee:1`, `kpi:10`).
- **Ações de domínio** (`acoes`): `minutes.view`, `minutes.update`, `minutes.publish`, `board.feedback`, `actionplan.manage`, `kpi.read`, `kpi.write_reading`, `okr.manage`.
- **UI ↔ ação**: `paginas.chave_perm` mapeia páginas às ações (menu condicionado por `permissoes`).

### Exemplos de concessão
```sql
-- dar papel a usuário (sem expiração)
INSERT INTO user_roles (user_id, role_id)
SELECT 4, p.id FROM perfis p WHERE p.nome = 'CoordComite';

-- escopo: usuário 4 coordena comitê 1
INSERT INTO role_scopes (user_id, role_id, type, ref_id)
SELECT 4, p.id, 'committee', 1 FROM perfis p WHERE p.nome='CoordComite';

-- Owner de KPI 10
INSERT INTO role_scopes (user_id, role_id, type, ref_id)
SELECT 5, p.id, 'kpi', 10 FROM perfis p WHERE p.nome='OwnerKPI';
```

### Regras (Policies) — exemplos
- **Publicar ata** (`minutes.publish`): papel ∈ {`CoordComite`,`Admin`} **e** escopo `committee:{id}` **e** `status='DRAFT'`.
- **Parecer da Diretoria** (`board.feedback`): papel == `Diretoria` **e** `status='PUBLISHED'`.
- **Escrever leitura KPI** (`kpi.write_reading`): papel ∈ {`OwnerKPI`,`Admin`} **e** escopo `kpi:{id}`.

## 🧪 Testes (sugestão)
- PHPUnit para **Policies** e **Services** críticos.
- Smoke tests em Controllers sensíveis (atas, parecer, leituras KPI).

## 🤖 DevEx & Padrões
- **PSR-12**, tipagem estrita, prepared statements/Query Builder.
- Whitelists para filtros/ordenação; rate-limit em endpoints públicos.
- Migrations reversíveis; mensagens de erro claras e auditáveis.

## 🔄 CI (GitHub Actions) — exemplo mínimo
Crie `.github/workflows/ci.yml` para subir MySQL em container, importar `schema.sql`, rodar lints/testes.

## 🗺️ Roadmap (curto prazo)
- [ ] Autoload PSR-4 e organização `core/` (Policies/Middlewares/Services/Repositories).
- [ ] Middlewares: `ScopeMiddleware` preenche `ActorContext` por request.
- [ ] Policies: Minutes/ActionPlan/KPI/OKR (RBAC+ABAC).
- [ ] Mapeamento `paginas.chave_perm` para as rotas existentes.
- [ ] Auditoria dos eventos críticos.
- [ ] Exemplos de telas: Ata (leitura da anterior, pauta, decisões), Plano de Ação, Dashboard KPIs.


## 📜 Licença
A definir.
