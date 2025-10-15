# Spec — SER Auth MVP

## Objetivo
Habilitar autorização baseada em ações (RBAC) e escopos (ABAC) para funcionalidades de atas e KPIs.

## Entregáveis (já entregues no PR #2)
- `core/Auth/ActorContext.php`, `core/Auth/Guard.php`, `core/Http/ScopeMiddleware.php`
- `core/Policies/MinutesPolicy.php`
- SQL: `database/sql/04_auth_mvp.sql`

## Como validar
- Usuário com `CoordComite` + `committee:{id}` e ata `DRAFT` → publicar permitido.
- Sem escopo ou status != `DRAFT` → negar.
