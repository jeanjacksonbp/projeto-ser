# Playbook

## Princípios
- **PR-driven**: tudo entra em `main` via PR pequeno + CI.
- **Autorização**: RBAC+ABAC (roles + escopos); regras em Policies e Services.
- **SQL**: idempotente, versionado em `database/sql/`.

## Fluxo
1) Especificar em `/docs/specs`
2) Branch `feature/<slug>`
3) Implementar no VS Code (Copilot) + `composer lint` (quando houver)
4) PR com “Como validar”
5) CI verde → Review → Merge → Delete branch
