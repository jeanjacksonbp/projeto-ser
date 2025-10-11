📊 Estrutura das Tabelas do Banco: jjbp_ser_gad
📋 Colunas:
Tabela	Campo	Tipo	NULL	Chave	Padrão	Extra
empresas	id	int(11)	NO	PRI		auto_increment
empresas	nome	varchar(150)	NO			
empresas	cnpj	varchar(20)	YES			
empresas	status	tinyint(4)	YES		1	
empresas	criada_em	datetime	YES		CURRENT_TIMESTAMP	
etapas_implantacao	id	int(11)	NO	PRI		auto_increment
etapas_implantacao	id_empresa	int(11)	NO	MUL		
etapas_implantacao	titulo	varchar(150)	NO			
etapas_implantacao	descricao	text	YES			
etapas_implantacao	ordem	int(11)	YES		0	
etapas_implantacao	status	tinyint(4)	YES		0	
etapas_implantacao	criada_em	datetime	YES		CURRENT_TIMESTAMP	
indicadores	id	int(11)	NO	PRI		auto_increment
indicadores	id_empresa	int(11)	NO	MUL		
indicadores	nome	varchar(100)	NO			
indicadores	valor_atual	decimal(10,2)	YES			
indicadores	meta	decimal(10,2)	YES			
indicadores	unidade	varchar(20)	YES			
indicadores	atualizado_em	datetime	YES		CURRENT_TIMESTAMP	on update CURRENT_TIMESTAMP
paginas	id	int(11)	NO	PRI		auto_increment
paginas	nome	varchar(100)	NO			
paginas	rota	varchar(100)	NO			
perfis	id	int(11)	NO	PRI		auto_increment
perfis	nome	varchar(50)	NO			
permissoes	id	int(11)	NO	PRI		auto_increment
permissoes	perfil_id	int(11)	NO	MUL		
permissoes	pagina_id	int(11)	NO	MUL		
permissoes	pode_acessar	tinyint(1)	YES		1	
permissoes	id_empresa	int(11)	YES	MUL		
relatorios	id	int(11)	NO	PRI		auto_increment
relatorios	id_empresa	int(11)	NO	MUL		
relatorios	titulo	varchar(150)	NO			
relatorios	arquivo_path	varchar(255)	NO			
relatorios	enviado_por	int(11)	YES	MUL		
relatorios	enviado_em	datetime	YES		CURRENT_TIMESTAMP	
usuarios	id	int(11)	NO	PRI		auto_increment
usuarios	id_empresa	int(11)	NO	MUL		
usuarios	nome	varchar(100)	NO			
usuarios	email	varchar(100)	NO	UNI		
usuarios	senha	varchar(255)	NO			
usuarios	perfil_id	int(11)	NO			
usuarios	ativo	tinyint(1)	YES		1	
usuarios	status	tinyint(4)	YES		1	
usuarios	criado_em	datetime	YES		CURRENT_TIMESTAMP	
🔗 Relacionamentos (Chaves Estrangeiras):
Tabela	Campo	Relaciona com	Campo Referenciado	Restrição
etapas_implantacao	id_empresa	empresas	id	etapas_implantacao_ibfk_1
indicadores	id_empresa	empresas	id	indicadores_ibfk_1
permissoes	perfil_id	perfis	id	permissoes_ibfk_1
permissoes	pagina_id	paginas	id	permissoes_ibfk_2
permissoes	id_empresa	empresas	id	permissoes_ibfk_3
relatorios	id_empresa	empresas	id	relatorios_ibfk_1
relatorios	enviado_por	usuarios	id	relatorios_ibfk_2
usuarios	id_empresa	empresas	id	fk_usuarios_empresa
usuarios	id_empresa	empresas	id	usuarios_ibfk_1
📄 Gerar documentação Markdown