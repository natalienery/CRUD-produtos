CRUD de Produtos com Laravel - Documentação

1. INSTRUÇÕES DE INSTALAÇÃO

1.1 Pré-requisitos
- PHP 8.0 ou superior instalado
- Composer instalado
- Servidor MySQL

1.2 Configuração Inicial

1. Clone o repositório:
   git clone [URL_DO_REPOSITORIO] crud-produtos
   cd crud-produtos

2. Instale as dependências PHP:
   composer install

3. Configure o ambiente:
   cp .env.example .env
   Edite o arquivo .env com suas credenciais de banco de dados:

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nome_do_banco
   DB_USERNAME=usuario
   DB_PASSWORD=senha

4. Gere a chave da aplicação:
   php artisan key:generate

5. Execute as migrações do banco de dados:
   php artisan migrate

   O que faz:

Executa todas as migrations (migrações) pendentes

Cria as tabelas no banco de dados conforme definido nos arquivos de migration


2. EXECUTANDO O SISTEMA

Para iniciar o servidor de desenvolvimento:
php artisan serve

Acesse a aplicação no navegador:
http://localhost:8000/produtos

3. ESTRUTURA DO PROJETO

Principais arquivos e diretórios:

app/
├── Models/
│   └── Produto.php
├── Http/
│   └── Controllers/
│       └── ProdutoController.php

database/
├── migrations/
│   └── 2025_08_09_184020_create_produtos_table.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   └── produtos/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php

routes/
└── web.php

4. FUNCIONALIDADES PRINCIPAIS

- Cadastro de novos produtos
- Listagem completa de produtos
- Edição de produtos existentes
- Exclusão de produtos
- Validação de formulários

5. ROTAS DISPONÍVEIS

Método  Caminho               Descrição
GET     /produtos             Lista todos os produtos
GET     /produtos/create      Exibe formulário de cadastro
POST    /produtos             Processa novo cadastro
GET     /produtos/{id}/edit   Exibe formulário de edição
PUT     /produtos/{id}        Processa atualização
DELETE  /produtos/{id}        Remove um produto

6. SOLUÇÃO DE PROBLEMAS

Problema: Rotas não reconhecidas
Solução:
1. Limpe o cache: php artisan route:clear
2. Verifique as rotas: php artisan route:list

7. TECNOLOGIAS UTILIZADAS

- Framework Laravel 9+
- Banco de dados MySQL
- Bootstrap 5 (para interface opcional)

8. PERSONALIZAÇÃO

Para adicionar Bootstrap ao projeto:
1. composer require laravel/ui
2. php artisan ui bootstrap
3. npm install && npm run dev
