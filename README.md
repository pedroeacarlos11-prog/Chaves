
# 🔑 Sistema de Controle de Chaves

<p align="center">
  Sistema para gerenciamento de funcionários, chaves, empréstimos e devoluções.
</p>

---

## 📌 Sobre o projeto

O Sistema de Controle de Chaves é uma aplicação web desenvolvida utilizando Laravel, com o objetivo de facilitar e organizar o gerenciamento de chaves dentro de uma instituição.

O projeto surgiu da necessidade de melhorar o controle de retirada e devolução de chaves, substituindo processos manuais por uma solução digital mais organizada, prática e eficiente.

Por meio do sistema, os responsáveis podem cadastrar funcionários, registrar chaves, realizar empréstimos, acompanhar devoluções e consultar as movimentações realizadas.

Além da aplicação web, o projeto também conta com uma API REST, permitindo a comunicação com outras aplicações e possibilitando a integração com um aplicativo mobile.

A ideia é centralizar as informações em um único sistema, facilitando o acompanhamento das chaves e permitindo identificar quem está responsável por cada empréstimo.

## 🎯 Objetivos do projeto

O principal objetivo é desenvolver uma ferramenta que facilite o controle e o gerenciamento das chaves, tornando o processo de retirada e devolução mais organizado.

Entre os objetivos específicos estão:

- Digitalizar o processo de controle de chaves.
- Facilitar o cadastro e gerenciamento de funcionários.
- Manter o registro das chaves existentes.
- Controlar a disponibilidade das chaves.
- Registrar os empréstimos realizados.
- Identificar os funcionários responsáveis pelas retiradas.
- Acompanhar datas e horários de retirada e devolução.
- Manter um histórico das movimentações.
- Facilitar a consulta das informações.
- Disponibilizar uma API REST para integração com outras aplicações.

## ⚙️ Funcionalidades do sistema

O sistema possui diferentes funcionalidades que trabalham em conjunto para facilitar o gerenciamento das informações.

### 👥 Gerenciamento de funcionários

Permite realizar o controle dos funcionários cadastrados no sistema.

- Cadastro de funcionários.
- Consulta dos funcionários registrados.
- Pesquisa de funcionários.
- Edição de informações.
- Exclusão de registros, respeitando os relacionamentos existentes.

### 🔑 Gerenciamento de chaves

Responsável pelo cadastro e acompanhamento das chaves disponíveis na instituição.

- Cadastro de novas chaves.
- Consulta das chaves cadastradas.
- Identificação da situação de cada chave.
- Filtro por disponibilidade.
- Edição das informações.
- Exclusão de chaves sem empréstimos vinculados.

### 📋 Gerenciamento de empréstimos

Permite registrar e acompanhar a retirada e devolução das chaves.

- Cadastro de novos empréstimos.
- Seleção do funcionário responsável.
- Seleção da chave desejada.
- Registro da data e horário da retirada.
- Acompanhamento da situação do empréstimo.
- Registro da data e horário da devolução.
- Atualização da disponibilidade da chave após a devolução.
- Consulta dos empréstimos cadastrados.

### 📅 Agenda de retiradas

Disponibiliza uma área para acompanhar as retiradas registradas no sistema.

- Listagem das retiradas.
- Organização por data.
- Consulta das informações dos empréstimos.
- Acompanhamento das movimentações registradas.

### 📊 Painel inicial

Apresenta um resumo das informações armazenadas no banco de dados, facilitando a visualização e o acompanhamento dos registros.

### 🔐 Autenticação e segurança

O sistema possui autenticação para controlar o acesso às funcionalidades.

- Login de usuários.
- Cadastro de contas.
- Controle de sessões.
- Autenticação de requisições da API.
- Utilização de tokens Bearer.
- Controle de acesso aos dados associados à conta autenticada.

## 🚀 Tecnologias utilizadas

Durante o desenvolvimento foram utilizadas diferentes tecnologias para construir a aplicação, organizar as informações e realizar a comunicação entre o sistema e o banco de dados.

| Tecnologia | Utilização |
|---|---|
| PHP 8.4 | Linguagem principal do backend. |
| Laravel 13 | Framework utilizado no desenvolvimento. |
| MySQL | Banco de dados da aplicação. |
| Bootstrap 5.3 | Construção e estilização das interfaces. |
| Bootstrap Icons | Ícones utilizados nas telas. |
| JavaScript | Funcionalidades e interações da interface. |
| Vite | Compilação e gerenciamento dos assets. |
| Laravel Sanctum | Autenticação da API por tokens. |
| PHPUnit | Execução dos testes automatizados. |
| Thunder Client | Testes e validação das requisições HTTP. |

## 📱 Interface do sistema

A interface foi desenvolvida utilizando Bootstrap 5, buscando manter uma aparência organizada, intuitiva e de fácil utilização.

O sistema possui telas específicas para cada funcionalidade, permitindo que os usuários encontrem as informações de maneira simples.

Principais áreas:

- Tela de login.
- Tela de cadastro de usuários.
- Painel inicial.
- Tela de funcionários.
- Tela de chaves.
- Tela de empréstimos.
- Tela de agenda.

A interface também foi desenvolvida considerando diferentes tamanhos de tela, permitindo sua utilização em dispositivos menores.

## 🗄️ Banco de dados

O projeto utiliza MySQL para armazenar as informações necessárias ao funcionamento do sistema.

Entre os principais dados armazenados estão:

- Usuários.
- Funcionários.
- Chaves.
- Empréstimos.
- Logs de empréstimos.
- Retiradas.
- Tokens de autenticação.

O banco de dados é responsável por manter os registros e seus relacionamentos, permitindo que as informações sejam consultadas e atualizadas conforme as operações realizadas.

### ⚠️ Atenção à configuração dos bancos

O ambiente atual possui dois bancos de dados:

- `chaves_laravel`: utilizado para usuários web, funcionários, chaves e empréstimos.
- `laravel`: utilizado para contas da API, tokens e retiradas.

Existem dados distintos nas duas tabelas `usuario`.

As migrations atuais de `token_usuario` e `retiradas` aparecem pendentes no banco `chaves_laravel`, embora essas tabelas já existam no banco `laravel`.

Por esse motivo, não execute `php artisan migrate` no ambiente atual antes de planejar a consolidação dos dados e revisar a configuração das conexões.

Consulte o estado das migrations e faça uma cópia de segurança antes de realizar alterações:

```bash
php artisan migrate:status
```

## 📋 Requisitos para instalação

Para executar o projeto, é necessário possuir:

- PHP 8.3 ou superior.
- Composer.
- MySQL 8 ou compatível.
- Node.js.
- npm.
- Extensões PHP exigidas pelo Laravel e pelo driver MySQL.
- Laravel Herd (para utilizar o endereço local configurado).

## ⚙️ Instalação e configuração

Siga os passos abaixo para preparar o ambiente de desenvolvimento.

### 1. Clonar o repositório

```bash
git clone LINK_DO_REPOSITORIO
```

### 2. Acessar a pasta do projeto

```bash
cd NOME_DA_PASTA
```

### 3. Instalar as dependências do PHP

```bash
composer install
```

### 4. Criar o arquivo de configuração

No Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Em ambientes Linux ou macOS:

```bash
cp .env.example .env
```

### 5. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 6. Instalar as dependências do JavaScript

```bash
npm install
```

### 7. Compilar os arquivos do projeto

```bash
npm run build
```

### 8. Configurar o banco de dados

Configure as credenciais do MySQL no arquivo `.env`.

Para uma instalação nova, as configurações `DB_CONNECTION_LARAVEL` e `DB_DATABASE_LARAVEL` devem apontar para o mesmo banco definido por `DB_CONNECTION` e `DB_DATABASE`.

O modelo de `.env.example` utiliza `chaves_laravel` nas duas conexões.

Crie o banco de dados:

```sql
CREATE DATABASE chaves_laravel
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Em uma instalação nova e devidamente configurada, aplique as migrations:

```bash
php artisan migrate
```

**Importante:** essa etapa não deve ser executada diretamente no ambiente atual sem antes resolver a configuração dos dois bancos descrita anteriormente.

### 9. Executar o projeto

Utilizando Laravel Herd, o projeto fica disponível em:

```text
http://chaves.test
```

Não é necessário executar `php artisan serve` quando o Herd já está servindo o projeto.

Para acompanhar alterações nos arquivos da interface durante o desenvolvimento:

```bash
npm run dev
```

## 🔐 Autenticação

O projeto possui dois fluxos de autenticação: um para a interface web e outro para a API REST.

### Autenticação web

A aplicação web utiliza autenticação por sessão.

Principais rotas:

- `/login` — acesso ao sistema.
- `/cadastro` — cadastro de usuários.

### Autenticação da API

A API utiliza contas do model `Usuario` e autenticação por tokens.

Para realizar o login, envie uma requisição:

```http
POST /api/v1/login
Accept: application/json
Content-Type: application/json
```

Exemplo de dados enviados:

```json
{
  "email": "conta-da-api@example.test",
  "senha": "sua-senha",
  "device_name": "Thunder Client"
}
```

Após a autenticação, a API retorna informações como:

- `access_token`
- `token_type`
- `expires_at`

O token deve ser enviado nas próximas requisições utilizando o cabeçalho:

```http
Authorization: Bearer <access_token>
```

Para encerrar a autenticação e revogar o token atual:

```http
POST /api/v1/logout
```

## 🔌 API REST v1

O projeto disponibiliza uma API REST desenvolvida em Laravel, permitindo realizar operações de consulta, cadastro, atualização e exclusão de registros.

A API utiliza os métodos HTTP:

- GET: consultar informações.
- POST: cadastrar novos registros.
- PUT: atualizar um recurso completo.
- PATCH: atualizar parcialmente um recurso.
- DELETE: excluir registros.

Todos os recursos abaixo exigem autenticação Bearer, exceto o endpoint de login.

### Endpoints disponíveis

| Recurso | Listar | Consultar |
|---|---|---|
| Funcionários | `GET /api/v1/funcionarios` | `GET /api/v1/funcionarios/{id}` |
| Chaves | `GET /api/v1/chaves` | `GET /api/v1/chaves/{id}` |
| Empréstimos | `GET /api/v1/emprestimos` | `GET /api/v1/emprestimos/{id}` |
| Usuários | `GET /api/v1/usuarios` | `GET /api/v1/usuarios/{id}` |
| Retiradas | `GET /api/v1/retiradas` | `GET /api/v1/retiradas/{id}` |
| Tokens | `GET /api/v1/tokens-usuario` | `GET /api/v1/tokens-usuario/{id}` |
| Logs | `GET /api/v1/logs-emprestimos` | `GET /api/v1/logs-emprestimos/{id}` |

### Operações de cadastro, atualização e exclusão

| Recurso | Criar | Atualizar | Excluir |
|---|---|---|---|
| Funcionários | `POST /api/v1/funcionarios` | `PUT/PATCH /api/v1/funcionarios/{id}` | `DELETE /api/v1/funcionarios/{id}` |
| Chaves | `POST /api/v1/chaves` | `PUT/PATCH /api/v1/chaves/{id}` | `DELETE /api/v1/chaves/{id}` |
| Empréstimos | `POST /api/v1/emprestimos` | `PUT/PATCH /api/v1/emprestimos/{id}` | `DELETE /api/v1/emprestimos/{id}` |
| Usuários | `POST /api/v1/usuarios` | `PUT/PATCH /api/v1/usuarios/{id}` | `DELETE /api/v1/usuarios/{id}` |
| Retiradas | `POST /api/v1/retiradas` | `PUT/PATCH /api/v1/retiradas/{id}` | `DELETE /api/v1/retiradas/{id}` |
| Tokens | `POST /api/v1/tokens-usuario` | `PUT/PATCH /api/v1/tokens-usuario/{id}` | `DELETE /api/v1/tokens-usuario/{id}` |
| Logs | `POST /api/v1/logs-emprestimos` | `PUT/PATCH /api/v1/logs-emprestimos/{id}` | `DELETE /api/v1/logs-emprestimos/{id}` |

### Rotas complementares

Também estão disponíveis:

```http
GET /api/v1/ver_usuario?id={id}
```

Para compatibilidade com a tela antiga.

Cada recurso também possui uma rota de listagem simples:

```text
GET /api/v1/{recurso}/simples
```

Essas rotas retornam informações essenciais para seletores e telas compactas.

A listagem simples de usuários retorna somente ID, nome e e-mail. A listagem de tokens não apresenta o valor do token.

Retiradas e tokens são limitados à conta autenticada.

### Rotas de compatibilidade

O projeto também mantém rotas com nomes baseados no padrão dos controllers:

```http
POST /api/v1/salvar_usuario
GET /api/v1/listar_usuarios
GET /api/v1/listar_usuarios_simples
PUT /api/v1/alterar_usuario
DELETE /api/v1/deletar_usuario
```

O mesmo padrão está disponível para funcionários, chaves, empréstimos, logs, retiradas e tokens.

Nas rotas de alteração e exclusão desse padrão, o ID é recebido no corpo JSON.

Todas essas rotas exigem autenticação Bearer.

## 📦 Exemplos de requisições da API

### Cadastrar funcionário

```http
POST /api/v1/funcionarios
Accept: application/json
Content-Type: application/json
Authorization: Bearer <access_token>
```

Corpo da requisição:

```json
{
  "nome": "Funcionário de teste",
  "email": "funcionario@example.test",
  "cargo": "Técnico"
}
```

### Cadastrar empréstimo

```http
POST /api/v1/emprestimos
Accept: application/json
Content-Type: application/json
Authorization: Bearer <access_token>
```

Corpo da requisição:

```json
{
  "funcionario_id": 1,
  "chave_id": 1,
  "data_retirada": "2026-10-19",
  "hora_retirada": "08:30"
}
```

A chave precisa estar disponível para que o empréstimo seja realizado.

### Registrar devolução

Uma devolução atualiza o empréstimo com as informações correspondentes:

```json
{
  "status": "Devolvido",
  "data_devolucao": "2026-10-19",
  "hora_devolucao": "17:00"
}
```

Após a devolução, a chave volta para a situação `Disponível` dentro da mesma transação.

## 📡 Códigos de resposta HTTP

A API utiliza códigos HTTP para informar o resultado de cada operação.

| Código | Significado |
|---|---|
| 200 | Consulta ou atualização concluída. |
| 201 | Registro criado com sucesso. |
| 204 | Exclusão concluída, sem conteúdo na resposta. |
| 401 | Token ausente ou inválido. |
| 404 | Registro inexistente ou fora do escopo da conta. |
| 409 | Conflito ou operação bloqueada por relacionamento. |
| 422 | Dados enviados não passaram pela validação. |
| 500 | Erro inesperado no servidor. |

### Exemplo de resposta de validação

Quando os dados enviados não atendem às regras de validação, a API retorna o código `422`.

Exemplo:

```json
{
  "message": "The nome field is required.",
  "errors": {
    "nome": [
      "The nome field is required."
    ]
  }
}
```

## 🌐 Interface web e rotas

A aplicação possui páginas específicas para cada funcionalidade.

| Rota | Descrição |
|---|---|
| `/` | Painel inicial com resumo das informações. |
| `/agenda` | Lista das retiradas registradas. |
| `/emprestimos` | Gerenciamento dos empréstimos. |
| `/funcionarios` | Cadastro e gerenciamento de funcionários. |
| `/chaves` | Cadastro e gerenciamento das chaves. |
| `/login` | Tela de autenticação. |
| `/cadastro` | Cadastro de usuários web. |

Os formulários utilizam validações do Laravel e apresentam mensagens de sucesso ou erro para orientar o usuário.

O sistema também possui confirmação antes da exclusão de registros.

Funcionários e chaves vinculados a empréstimos não podem ser removidos. Empréstimos que possuem logs também não podem ser excluídos.

## 🧪 Testes

O projeto possui testes automatizados utilizando PHPUnit, permitindo verificar o funcionamento das funcionalidades e identificar possíveis problemas durante o desenvolvimento.

Para executar a suíte de testes, utilize:

```bash
php artisan test --compact
```

Os testes utilizam SQLite em memória, conforme configurado no arquivo `phpunit.xml`.

Dessa forma, os testes não escrevem nos bancos MySQL locais utilizados pela aplicação.

## 📬 Testes da API com Thunder Client

Para realizar testes das requisições HTTP, foi utilizada a extensão Thunder Client, integrada ao Visual Studio Code.

A coleção de testes está organizada nos seguintes arquivos:

```text
thunder-tests/
├── collections/
│   └── tc_col_chaves_api.json
│
└── environments/
    └── chaves.env.example
```

O arquivo de ambiente deve ser copiado para:

```text
chaves.local.env
```

Esse arquivo está incluído no `.gitignore`, evitando o envio de credenciais locais ao GitHub.

### Configuração do ambiente

1. Ative o armazenamento de coleções no workspace do Thunder Client.
2. Carregue a pasta `thunder-tests`.
3. Crie um ambiente na extensão.
4. Vincule o ambiente ao arquivo local.
5. Configure as credenciais e os IDs necessários.

### Antes de executar os testes

1. Preencha `loginEmail` e `loginSenha` com uma conta existente da API.
2. Execute a requisição `Login`.
3. Copie o `access_token` retornado para a variável `token`.
4. Cadastre um funcionário e uma chave para teste.
5. Copie os IDs retornados para `funcionarioId` e `chaveId`.
6. Atualize as demais variáveis de ID conforme os registros criados.
7. Execute as requisições de consulta, alteração e exclusão.

**Importante:** a conta utilizada para autenticação da API é independente da conta utilizada no login web no ambiente atual.

A coleção está preparada para os testes, mas depende de uma conta da API disponível no banco local.

Documentação oficial:

- [Thunder Client - Environments](https://docs.thunderclient.com/features/environments)
- [Thunder Client - Import Collections](https://docs.thunderclient.com/features/import)

## 📁 Organização do projeto

O projeto segue a estrutura de uma aplicação Laravel, separando os arquivos responsáveis pelas rotas, controllers, models, views e demais recursos.

```text
chaves/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   └── Models/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── tests/
│
├── thunder-tests/
│   ├── collections/
│   └── environments/
│
├── .env.example
├── package.json
├── composer.json
├── phpunit.xml
└── README.md
```

## 🔗 Links e materiais do projeto

Nesta seção estão reunidos os principais materiais utilizados durante o planejamento, a prototipação, o desenvolvimento e os testes do Sistema de Controle de Chaves.

### 📋 Trello — Organização das atividades

O Trello foi utilizado para organizar e acompanhar as tarefas durante o desenvolvimento do projeto.

Nele, as atividades são divididas em etapas, permitindo visualizar o que precisa ser feito, o que está em andamento e o que já foi concluído. Dessa forma, a equipe consegue acompanhar o progresso e manter uma melhor organização do trabalho.

**Link de acesso:**

https://trello.com/invite/b/6ab10f647ee7307fa1aced6f/ATTI7474f59f52abd80fb3a9cf0050164959BEF6F843/senai

### 🎨 Figma — Prototipação das telas

O Figma foi utilizado para desenvolver os protótipos das páginas do sistema.

Por meio dele, foi possível planejar a aparência das telas, organizar os elementos visuais e definir como seria a navegação antes da implementação no código.

**Link de acesso:**

https://www.figma.com/design/S6JvF5JIOZMcHAVKQQ1Ibf/Sem-t%C3%ADtulo?node-id=0-1&t=vHuln4OtiVLypydL-1

### 📬 Postman — Documentação e testes da API

O Postman foi utilizado como ferramenta de apoio para testar, organizar e documentar as requisições da API.

Com ele, é possível enviar requisições HTTP, verificar as respostas do servidor e testar as operações disponíveis no sistema, como cadastro, consulta, alteração e exclusão de informações.

As documentações permitem consultar os endpoints disponíveis, os parâmetros necessários e os exemplos de utilização da API.

**Documentação 1:**

https://documenter.getpostman.com/view/58957370/2sBYHUReuB

**Documentação 2:**

https://documenter.getpostman.com/view/58957574/2sBYHXSeiq

### 💻 GitHub — Repositório do projeto

O GitHub é utilizado para armazenar o código-fonte do sistema e acompanhar as alterações realizadas durante o desenvolvimento.

**Link do repositório:**

LINK_DO_REPOSITORIO

## 🔒 Segurança e boas práticas

Durante o desenvolvimento, foram utilizadas práticas para melhorar a organização e a segurança da aplicação.

- Validação dos dados recebidos.
- Autenticação por sessão na interface web.
- Autenticação Bearer na API.
- Proteção dos endpoints autenticados.
- Separação das contas web e API no ambiente atual.
- Armazenamento seguro de senhas com os recursos do Laravel.
- Controle de acesso aos registros associados à conta autenticada.
- Proteção de informações sensíveis dos tokens.
- Utilização de variáveis de ambiente para configurações.
- Arquivos locais com credenciais mantidos fora do Git.

## 👨‍💻 Desenvolvedores

Projeto desenvolvido por:

- Pedro Edilberto Alavarces Carlos
- Nome do integrante 2
- Nome do integrante 3

## 📚 Aprendizados durante o desenvolvimento

O desenvolvimento do Sistema de Controle de Chaves proporcionou a oportunidade de trabalhar com diferentes tecnologias e colocar em prática conhecimentos adquiridos na área de desenvolvimento de sistemas.

Durante a construção do projeto, foram trabalhados conceitos como:

- Desenvolvimento de aplicações web com Laravel.
- Criação e manutenção de bancos de dados MySQL.
- Relacionamento entre tabelas.
- Desenvolvimento de operações CRUD.
- Criação e consumo de APIs REST.
- Autenticação e gerenciamento de tokens.
- Utilização de middlewares.
- Validação de formulários.
- Testes de requisições HTTP.
- Organização e documentação de projetos no GitHub.

Além da parte técnica, o projeto também contribuiu para o desenvolvimento da capacidade de resolver problemas, organizar tarefas e trabalhar em equipe.

## 🏁 Considerações finais

O Sistema de Controle de Chaves foi desenvolvido com o propósito de tornar o gerenciamento de chaves mais simples, organizado e eficiente.

Através da aplicação, é possível centralizar informações de funcionários, chaves e empréstimos, facilitando o acompanhamento das retiradas e devoluções e permitindo identificar os responsáveis por cada movimentação.

O desenvolvimento também possibilitou aprofundar conhecimentos em Laravel, PHP, MySQL, APIs REST e integração entre diferentes aplicações.

Mais do que desenvolver um sistema funcional, o projeto representa a aplicação prática dos conhecimentos adquiridos durante o curso, demonstrando como a tecnologia pode ajudar a solucionar problemas presentes no dia a dia de uma instituição.

---

**Projeto desenvolvido para fins educacionais.**
