# Modelo de Dados (padrões)

- Charset/Collation: `utf8mb4` / `utf8mb4_unicode_ci`
- `created_at` e `updated_at` com `CURRENT_TIMESTAMP` e `ON UPDATE`
- Índices para FKs e colunas de busca
- Migrations **idempotentes**
