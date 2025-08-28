# Estrutura das Tabelas do Banco: `jjbp_ser_gad`

## Colunas

### Tabela: `empresas`
| Campo | Tipo | NULL | Chave | Padrão | Extra |
|-------|------|------|-------|--------|-------|
| id | int(11) | NO | PRI |  | auto_increment |
| nome | varchar(150) | NO |  |  |  |
| cnpj | varchar(20) | YES |  |  |  |
| status | tinyint(4) | YES |  | 1 |  |
| criada_em | datetime | YES |  | CURRENT_TIMESTAMP |  |

### Tabela: `etapas_implantacao`
| Campo | Tipo | NULL | Chave | Padrão | Extra |
|-------|------|------|-------|--------|-------|
| id | int(11) | NO | PRI |  | auto_increment |
| id_empresa | int(11) | NO | MUL |  |  |
| titulo | varchar(150) | NO |  |  |  |
| descricao | text | YES |  |  |  |
| ordem | int(11) | YES |  | 0 |  |
| status | tinyint(4) | YES |  | 0 |  |
| criada_em | datetime | YES |  | CURRENT_TIMESTAMP |  |

### Tabela: `indicadores`
| Campo | Tipo | NULL | Chave | Padrão | Extra |
|-------|------|------|-------|--------|-------|
| id | int(11) | NO | PRI |  | auto_increment |
| id_empresa | int(11) | NO | MUL |  |  |
| nome | varchar(100) | NO |  |  |  |
| valor_atual | decimal(10,2) | YES |  |  |  |
| meta | decimal(10,2) | YES |  |  |  |
| unidade | varchar(20) | YES |  |  |  |
| atualizado_em | datetime | YES |  | CURRENT_TIMESTAMP | on update CURRENT_TIMESTAMP |

### Tabela: `relatorios`
| Campo | Tipo | NULL | Chave | Padrão | Extra |
|-------|------|------|-------|--------|-------|
| id | int(11) | NO | PRI |  | auto_increment |
| id_empresa | int(11) | NO | MUL |  |  |
| titulo | varchar(150) | NO |  |  |  |
| arquivo_path | varchar(255) | NO |  |  |  |
| enviado_por | int(11) | YES | MUL |  |  |
| enviado_em | datetime | YES |  | CURRENT_TIMESTAMP |  |

### Tabela: `usuarios`
| Campo | Tipo | NULL | Chave | Padrão | Extra |
|-------|------|------|-------|--------|-------|
| id | int(11) | NO | PRI |  | auto_increment |
| id_empresa | int(11) | NO | MUL |  |  |
| nome | varchar(100) | NO |  |  |  |
| email | varchar(100) | NO | UNI |  |  |
| senha | varchar(255) | NO |  |  |  |
| perfil | enum('admin','gerente','usuario') | YES |  | usuario |  |
| status | tinyint(4) | YES |  | 1 |  |
| criado_em | datetime | YES |  | CURRENT_TIMESTAMP |  |

## Relacionamentos (Chaves Estrangeiras)

| Tabela | Campo | Relaciona com | Campo Referenciado | Restrição |
|--------|-------|---------------|--------------------|-----------|
| etapas_implantacao | id_empresa | empresas | id | etapas_implantacao_ibfk_1 |
| indicadores | id_empresa | empresas | id | indicadores_ibfk_1 |
| relatorios | id_empresa | empresas | id | relatorios_ibfk_1 |
| relatorios | enviado_por | usuarios | id | relatorios_ibfk_2 |
| usuarios | id_empresa | empresas | id | usuarios_ibfk_1 |

