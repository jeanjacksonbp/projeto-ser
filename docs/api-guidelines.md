# API Guidelines

- Controllers finos; validação + chamada de Service; retorno claro.
- Services contêm regra de negócio e transações.
- Repositories centralizam acesso a dados (PDO prepared).
- DTOs para entradas/saídas previsíveis.
- Autorização sempre: `Guard::can('acao')` + Policy/ABAC.
