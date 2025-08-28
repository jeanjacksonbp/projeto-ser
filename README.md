# Projeto SER – Sistema de Engajamento e Resultados

Este projeto é uma plataforma web do tipo SaaS (Software as a Service) que apoia a implantação da metodologia de **Gestão Participativa de Alto Desempenho**. O sistema serve como ferramenta prática para empresas que desejam adotar um modelo moderno de governança, planejamento estratégico colaborativo e gestão por resultados.

## 🎯 Objetivos do Sistema
- Oferecer um **roteiro guiado de implantação**, com etapas baseadas na metodologia descrita no livro Projeto SER.
- Apoiar **equipes multidisciplinares** com ferramentas para análise, planejamento, execução e controle.
- Fornecer **KPIs e acompanhamento em tempo real** por dashboards interativos.
- Controlar **níveis de acesso** de forma segura e escalável.

---

## 🧱 Arquitetura do Projeto

### 🔐 Multiusuário e Multinível
O sistema suporta estrutura SaaS com:
- **SuperAdministrador** (Administrador geral do sistema)
  - **Empresas** (clientes)
    - **Administradores** (gerenciam a empresa e usuários internos)
      - **Gerentes** (acompanham progresso de áreas/setores)
        - **Usuários finais** (executam etapas e interagem com o sistema)

Cada empresa tem seus dados **isolados** dos demais clientes, garantindo segurança e confidencialidade.

### 📦 Tecnologias Utilizadas
- PHP 8.x (estrutura MVC simplificada)
- HTML/CSS com Bootstrap 5
- MySQL (com estrutura multitenancy via ID de empresa)
- Git/GitHub para versionamento
- Hospedagem inicial em HostGator
- Ambiente local via XAMPP

---

## 📌 Roteiro de Implantação no Sistema
1. Avaliação Econômico-Financeira (DRE visível/oculto)
2. Análise de Competitividade (Matriz de Percepção de Mercado)
3. Diagnóstico de Potencial Interno e Externo
4. Planejamento Estratégico Colaborativo
5. Execução com Metas, Indicadores e Rotina de Gestão
6. Programas de Qualidade, Vendas, Produção e Endomarketing

---

## 🚧 Em Desenvolvimento
- 🔄 Sistema de login por perfil (Admin / Gerente / Usuário)
- 📊 Painéis com indicadores por etapa
- 📋 Checklists interativos por módulo
- 🔒 Confinamento de dados por empresa
- 🗂️ Upload de documentos e relatórios de progresso

---

## ⚙️ Instalação Local
1. Clone o repositório:
```bash
git clone https://github.com/jeanjacksonbp/projeto-ser.git
```
2. Coloque em `C:/xampp/htdocs/ser`
3. Crie o banco de dados MySQL (estrutura será adicionada)
4. Acesse via navegador: [http://localhost/ser](http://localhost/ser)

---

## 👥 Colaboração
Este projeto está em coautoria com **Reiner** (consultor estratégico). O código está sob desenvolvimento por **Jackson Ballock**.

Para sugestões ou dúvidas, utilize o sistema de _issues_ ou branches.

---

## 📄 Licença
Este repositório é privado e de uso exclusivo dos autores e da equipe autorizada.
