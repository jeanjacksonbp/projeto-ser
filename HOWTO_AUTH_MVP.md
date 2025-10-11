# Auth MVP — Como aplicar e validar (SER)
1) Crie branch: `feature/auth-mvp` no VS Code.
2) Copie `core/*` e `database/sql/04_auth_mvp.sql` para o projeto SER.
3) Importe `04_auth_mvp.sql` no banco (idempotente).
4) Garanta que `ScopeMiddleware` roda antes dos controllers (bootstrap).
5) Em publicar ata:
   - `Guard::can('minutes.publish')`
   - Policy: `MinutesPolicy::publish($actor,$committeeId,$statusAtual)`
6) Teste com usuário que tenha `CoordComite` + escopo `committee:{id}` e status `DRAFT` → deve permitir. Sem escopo ou status != `DRAFT` → negar.
