# SER — Documentação

Este diretório centraliza **especificações**, **prompts**, **how-tos** e **ADRs**.

## Sumário
- [Playbook](./playbook.md)
- [RBAC + ABAC](./rbac-abac.md)
- [Padrões de API](./api-guidelines.md)
- [Modelo de Dados](./data-model.md)
- **Prompts**: [/docs/prompts](./prompts)
- **How-tos**: [/docs/howtos](./howtos)
- **Specs**: [/docs/specs](./specs)
- **Decisions (ADR)**: [/docs/decisions](./decisions)

## Bloco de contexto (cole no topo de novas conversas)
```
[CONTEXTO FIXO — SER]
- Stack: PHP 8.3 + MySQL/MariaDB, MVC simples, RBAC+ABAC (Guard::can + ActorContext).
- Estado: Auth MVP aplicado; SQL 04_auth_mvp rodado.
- Padrões: PSR-12, SQL idempotente; regras em Policies/Services; nada em Views.
- Prompts base: /docs/prompts/*
- Objetivo desta conversa: <preencher>
```
