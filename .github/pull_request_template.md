## Objetivo
Atualizar documentação e infraestrutura mínima para o novo fluxo **RBAC + ABAC** e CI.

## Mudanças
- `README.md`: nova documentação (arquitetura, setup, RBAC/ABAC, exemplos de concessão, roadmap).
- `.env.example`: variáveis de ambiente padrão (sem segredos).
- `database/sql/01_schema_up_mysql8.sql` e `01_schema_up_mariadb.sql`: criação de tabelas de acesso e índices.
- `database/sql/02_seed_data.sql`: seeds de papéis, ações e permissões iniciais.
- `database/sql/03_migration_usuarios_perfil_to_user_roles.sql`: migração do `usuarios.perfil_id` → `user_roles`.
- `.github/workflows/ci.yml`: pipeline mínimo (MySQL + lint).

## Como validar
1. Configurar `.env` local (copiar de `.env.example`).
2. Importar `database/sql/01_schema_up_<sua-versao>.sql` + `02_seed_data.sql` + `03_migration_usuarios_perfil_to_user_roles.sql`.
3. Rodar:
   ```bash
   composer install
   php -S 127.0.0.1:8080 -t public
   ```
4. Verificar permissões e escopos conforme exemplos no README.

## Observações
- `perfis`/`permissoes` (UI) são mantidas; domínio usa `permissoes_acoes` + escopos.
- Próximos PRs: `ScopeMiddleware`, `Policies` (Minutes/ActionPlan/KPI/OKR), mapeamento `paginas.chave_perm`.
