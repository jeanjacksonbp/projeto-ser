# RBAC + ABAC (visão rápida)

- **RBAC**: perfis/roles concedem **ações** (ex.: `minutes.publish`).
- **ABAC (escopos)**: restringe por recurso (ex.: `committee:{id}`, `kpi:{id}`).
- **UI vs Domínio**: `permissoes` (menus/páginas) vs `permissoes_acoes` (negócio).

Tabelas relevantes: `user_roles`, `role_scopes`, `acoes`, `permissoes_acoes`, `audit_logs` e `paginas.chave_perm`.
