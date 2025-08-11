CRUD de Produtos com Laravel - Documentação

CRUD de Produtos - Documentação
1. Instalação
Pré-requisitos:

PHP 8.0 ou superior
Composer
Servidor MySQL


Configuração Inicial
Clone o repositório:

bash
git clone https://github.com/natalienery/CRUD-produtos

cd crud-produtos

Instale as dependências:
composer install

Configure o ambiente:
cp .env.example .env

Edite o arquivo .env com suas credenciais de banco de dados:

ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=produtos
DB_USERNAME=root
DB_PASSWORD=root

Gere a chave da aplicação:
php artisan key

2. Configuração do Banco de Dados
Crie o banco de dados no MySQL:

sql
CREATE DATABASE produtos;

Execute as migrações:
php artisan migrate

3. Executando o Sistema
Inicie o servidor de desenvolvimento:
php artisan serve


Acesse a aplicação no navegador:
http://localhost:8000/produtos

4. Estrutura do Projeto
text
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
5. Funcionalidades Principais

Cadastro de novos produtos

Listagem completa de produtos

Edição de produtos existentes

Exclusão de produtos

Validação de formulários

6. Rotas Disponíveis
Método	Caminho	Descrição
GET	/produtos	Lista todos os produtos
GET	/produtos/create	Formulário de cadastro
POST	/produtos	Processa novo cadastro
GET	/produtos/{id}/edit	Formulário de edição
PUT	/produtos/{id}	Processa atualização
DELETE	/produtos/{id}	Remove um produto

7. Consultando o Banco de Dados
Para verificar os dados inseridos:

Via terminal MySQL:
mysql -u root -p
USE produtos;
SELECT * FROM produtos;




