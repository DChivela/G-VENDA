<<<<<<< HEAD
# G-Venda

Sistema web básico de faturação desenvolvido em PHP, seguindo o padrão MVC. Permite gerir clientes, produtos e utilizadores, emitir vendas, controlar o stock e pré-visualizar uma fatura pronta para impressão ou PDF.

## Funcionalidades

- Autenticação com perfis `admin` e `normal`;
- CRUD de clientes, produtos e utilizadores;
- Controlo de stock e taxa de IVA por produto;
- Emissão transacional de vendas com descontos por linha;
- Numeração automática de faturas no formato `FT ANO/000001`;
- Pré-visualização, impressão e geração de PDF pelo navegador;
- Dashboard com vendas do dia e mês, clientes e alertas de stock;
- Proteção CSRF, palavras-passe com hash e consultas SQL preparadas.

## Como a aplicação está organizada

Todas as requisições entram pelo mesmo ficheiro: `public/index.php`. O router identifica a rota, chama um controller, o controller consulta ou altera os dados através de um model e, por fim, apresenta uma view dentro de um layout.

```mermaid
flowchart LR
    A["Navegador"] --> B["public/index.php"]
    B --> C["app/bootstrap.php"]
    B --> D["Core/Router.php"]
    D --> E["Controller"]
    E --> F["Model"]
    F --> G[("MySQL")]
    G --> F
    F --> E
    E --> H["View"]
    H --> I["Layout"]
    I --> A
    J["CSS e JavaScript"] --> A
```

### Exemplo: abrir a lista de clientes

1. O navegador solicita `GET /clients`. A --> B
2. `public/index.php` associa essa rota a `ClientController::index()`. B --> D
3. O `ClientController` confirma que existe uma sessão autenticada. D --> E
4. O controller chama `Client::all()`. E --> F
5. O model pesquisa os clientes no MySQL. F --> G
6. O controller envia os resultados para `Views/clients/index.php`. E --> H
7. O `Controller::render()` coloca essa view dentro de `Views/layouts/app.php`. H --> I
8. O HTML final é devolvido ao navegador. I --> A

## Estrutura de pastas e ficheiros

```text
G-VENDA/
├── app/
│   ├── bootstrap.php
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── ClientController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── SaleController.php
│   │   └── UserController.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Flash.php
│   │   ├── Model.php
│   │   └── Router.php
│   ├── Models/
│   │   ├── Client.php
│   │   ├── Product.php
│   │   ├── Sale.php
│   │   └── User.php
│   └── Views/
│       ├── auth/
│       ├── clients/
│       ├── dashboard/
│       ├── errors/
│       ├── layouts/
│       ├── products/
│       ├── sales/
│       └── users/
├── config/
│   ├── app.php
│   ├── database.example.php
│   └── database.php
├── database/
│   ├── base_dados.sql
│   └── install.php
├── public/
│   ├── .htaccess
│   ├── index.php
│   └── assets/
│       ├── css/app.css
│       └── js/app.js
├── .gitignore
└── README.md
```

### `public/` — entrada da aplicação

| Ficheiro | Responsabilidade | Liga-se a |
|---|---|---|
| `public/index.php` | É o Front Controller. Declara todas as rotas e inicia o seu processamento. | `app/bootstrap.php`, `Core/Router.php` e controllers |
| `public/.htaccess` | Envia para `index.php` os pedidos que não correspondem a ficheiros físicos. É usado pelo Apache. | `public/index.php` |
| `public/assets/css/app.css` | Define o tema visual, layouts responsivos, formulários, tabelas, dashboard e fatura. | Views e layouts através de classes CSS |
| `public/assets/js/app.js` | Controla o menu móvel, confirmações, palavra-passe e cálculos da venda em tempo real. | Elementos HTML marcados com atributos `data-*` |

O servidor web deve apontar para `public/`, nunca para a raiz inteira do projeto. Assim, os ficheiros de configuração e o código PHP interno não ficam públicos.

### `app/bootstrap.php` — preparação comum

É carregado antes do processamento das rotas e prepara tudo o que a aplicação precisa:

- Define `ROOT_PATH`;
- Regista o autoload das classes `App\...`;
- Carrega `config/app.php`;
- Configura o fuso horário e inicia a sessão;
- Disponibiliza helpers como `config()`, `url()`, `redirect()`, `csrf_field()`, `money()` e `e()`.

Por exemplo, quando um controller usa `new Client()`, o autoload converte a classe `App\Models\Client` no ficheiro `app/Models/Client.php`.

### `app/Core/` — infraestrutura MVC

| Ficheiro | Função |
|---|---|
| `Router.php` | Compara o método e URL recebidos com as rotas declaradas em `public/index.php`. Também valida o token CSRF em pedidos que alteram dados. |
| `Controller.php` | Classe base dos controllers. Renderiza views, valida campos obrigatórios e devolve erros aos formulários. |
| `Model.php` | Classe base dos models. Obtém e guarda a ligação PDO em `$this->db`. |
| `Database.php` | Lê `config/database.php` e cria uma ligação PDO única ao MySQL. |
| `Auth.php` | Autentica utilizadores, mantém a sessão, verifica os perfis e gere tokens CSRF. |
| `Flash.php` | Guarda mensagens e dados apenas para o pedido seguinte, como “Cliente criado” ou erros de validação. |

Interligação das classes base:

```text
Controller específico ──herda──> Core/Controller.php
Model específico      ──herda──> Core/Model.php ──usa──> Core/Database.php
Router.php             ──chama──> Controller específico
Auth.php               ──usa───> Models/User.php e Flash.php
```

### `app/Controllers/` — regras do pedido HTTP

Os controllers recebem os dados de `$_GET` ou `$_POST`, verificam permissões, validam a entrada, chamam models e escolhem a view ou o redirecionamento.

| Controller | Model principal | Views principais |
|---|---|---|
| `AuthController.php` | `User.php`, através de `Auth.php` | `auth/login.php` |
| `DashboardController.php` | `Sale.php` | `dashboard/index.php` |
| `ClientController.php` | `Client.php` | `clients/index.php`, `clients/form.php` |
| `ProductController.php` | `Product.php` | `products/index.php`, `products/form.php` |
| `UserController.php` | `User.php` | `users/index.php`, `users/form.php` |
| `SaleController.php` | `Sale.php`, `Client.php`, `Product.php` | `sales/index.php`, `sales/create.php`, `sales/show.php`, `sales/print.php` |

Nos CRUDs, os métodos seguem a mesma convenção:

| Método | Ação |
|---|---|
| `index()` | Lista os registos. |
| `create()` | Mostra o formulário de criação. |
| `store()` | Valida e grava um novo registo. |
| `edit($id)` | Mostra o formulário de edição. |
| `update($id)` | Valida e atualiza o registo. |
| `destroy($id)` | Elimina o registo, quando permitido. |

### `app/Models/` — dados e regras de negócio

Os models são a única camada que executa SQL durante a utilização normal da aplicação.

| Model | Tabelas utilizadas | Responsabilidade |
|---|---|---|
| `User.php` | `users` | Pesquisa, cria, atualiza e elimina utilizadores. Aplica hash às palavras-passe. |
| `Client.php` | `clients` | Gere os dados pessoais, fiscais e de contacto dos clientes. |
| `Product.php` | `products` | Gere preço, SKU, IVA, estado e stock dos produtos. |
| `Sale.php` | `sales`, `sale_items`, `clients`, `products`, `users` | Emite faturas, calcula totais, reduz stock e fornece estatísticas ao dashboard. |

Os controllers não devem conter SQL, e as views não devem consultar diretamente a base de dados. Esta separação torna mais simples alterar ou testar cada parte.

### `app/Views/` — interface HTML

As views recebem variáveis preparadas pelos controllers. Por exemplo, `ClientController::index()` envia `$clients` para `clients/index.php`.

| Pasta/ficheiro | Utilização |
|---|---|
| `layouts/app.php` | Estrutura autenticada: menu lateral, topo, alertas e conteúdo. |
| `layouts/guest.php` | Estrutura pública usada no login e em erros sem sessão. |
| `layouts/print.php` | Estrutura limpa para impressão da fatura. |
| `auth/login.php` | Formulário de autenticação. |
| `dashboard/index.php` | Indicadores e vendas recentes. |
| `clients/index.php` e `form.php` | Lista e formulário partilhado de criação/edição. |
| `products/index.php` e `form.php` | Catálogo e formulário de produtos. |
| `users/index.php` e `form.php` | Gestão da equipa, exclusiva para administradores. |
| `sales/index.php` | Histórico de documentos emitidos. |
| `sales/create.php` | Construtor da venda com linhas dinâmicas. |
| `sales/show.php` | Apresenta a fatura dentro do sistema. |
| `sales/print.php` | Apresenta a versão destinada a impressão. |
| `sales/_invoice.php` | Conteúdo comum da fatura, reutilizado por `show.php` e `print.php`. |
| `errors/403.php` e `404.php` | Acesso proibido e página inexistente. |

O método `Controller::render()` primeiro transforma a view em `$content` e depois inclui o layout selecionado. É por isso que os layouts imprimem `<?= $content ?>` no local reservado ao conteúdo da página.

### `config/` — configurações

| Ficheiro | Conteúdo |
|---|---|
| `app.php` | Nome do sistema, moeda, fuso horário e dados da empresa mostrados na fatura. |
| `database.example.php` | Modelo seguro da configuração MySQL que pode ser versionado. |
| `database.php` | Credenciais reais da máquina. É ignorado pelo Git para não expor palavras-passe. |

O `Database.php` carrega `config/database.php`. O instalador também usa esse mesmo ficheiro, garantindo que a instalação e a aplicação apontam para a mesma base de dados.

### `database/` — instalação do MySQL

| Ficheiro | Função |
|---|---|
| `base_dados.sql` | Cria a base de dados, tabelas, chaves estrangeiras e índices. |
| `install.php` | Executa o SQL e cria o primeiro administrador, caso ainda não exista. |

Relações principais entre tabelas:

```mermaid
erDiagram
    USERS ||--o{ SALES : emite
    CLIENTS ||--o{ SALES : recebe
    SALES ||--|{ SALE_ITEMS : contém
    PRODUCTS ||--o{ SALE_ITEMS : referencia
```

## Como funciona a emissão de uma venda

```mermaid
sequenceDiagram
    participant N as Navegador
    participant C as SaleController
    participant M as Sale Model
    participant DB as MySQL

    N->>C: POST /sales
    C->>C: Valida cliente e linhas
    C->>M: issue(cliente, utilizador, itens, notas)
    M->>DB: Inicia transação
    M->>DB: Bloqueia e verifica produtos/stock
    M->>M: Calcula subtotal, desconto, IVA e total
    M->>DB: Cria sale e sale_items
    M->>DB: Reduz o stock
    M->>DB: Confirma a transação
    M-->>C: ID da venda
    C-->>N: Redireciona para /sales/{id}
```

O JavaScript calcula uma previsão dos valores no navegador para dar feedback imediato. Contudo, o `Sale.php` recalcula tudo no servidor usando o preço e IVA guardados na base de dados. Assim, alterações feitas manualmente no HTML não conseguem definir o valor final da fatura.

A criação da venda ocorre dentro de uma transação. Se um produto não existir, estiver inativo ou não tiver stock suficiente, nenhuma venda é criada e nenhum stock é alterado.

## Autenticação e permissões

- Visitantes só podem abrir o login;
- Utilizadores `normal` podem consultar clientes e produtos, gerir clientes e emitir vendas;
- Utilizadores `admin` também podem gerir produtos e utilizadores, além de eliminar registos permitidos;
- Cada formulário que altera dados inclui um token CSRF;
- As palavras-passe são guardadas com `password_hash()` e verificadas com `password_verify()`.

As permissões são aplicadas nos controllers através de:

```php
Auth::requireLogin(); // qualquer utilizador autenticado
Auth::requireAdmin(); // apenas administradores
```

## Rotas principais

| Método | Rota | Controller | Resultado |
|---|---|---|---|
| `GET` | `/login` | `AuthController::showLogin` | Mostra o login. |
| `POST` | `/login` | `AuthController::login` | Autentica o utilizador. |
| `GET` | `/` | `DashboardController::index` | Mostra o dashboard. |
| `GET` | `/clients` | `ClientController::index` | Lista clientes. |
| `POST` | `/clients` | `ClientController::store` | Cria um cliente. |
| `GET` | `/products` | `ProductController::index` | Lista produtos. |
| `POST` | `/products` | `ProductController::store` | Cria um produto. |
| `GET` | `/users` | `UserController::index` | Lista utilizadores. |
| `GET` | `/sales` | `SaleController::index` | Lista vendas. |
| `GET` | `/sales/create` | `SaleController::create` | Abre o construtor de venda. |
| `POST` | `/sales` | `SaleController::store` | Emite a venda. |
| `GET` | `/sales/{id}` | `SaleController::show` | Mostra a fatura. |
| `GET` | `/sales/{id}/print` | `SaleController::print` | Mostra a versão para impressão. |

As rotas de atualização usam `PUT` e as de eliminação usam `DELETE`. Como os formulários HTML só suportam `GET` e `POST`, o helper `method_field()` envia o método desejado no campo oculto `_method`.

## Requisitos

- PHP 8.2 ou superior com a extensão `pdo_mysql`;
- MySQL 8 ou MariaDB equivalente;
- Apache com `mod_rewrite` ou o servidor embutido do PHP.

## Instalação

1. Crie a configuração local da base de dados:

```powershell
Copy-Item config/database.example.php config/database.php
```

2. Edite `config/database.php` com o host, porta, nome da base, utilizador e palavra-passe do MySQL.

3. Crie as tabelas e o administrador inicial:

```powershell
php database/install.php
```

4. Inicie o servidor:

```powershell
php -S localhost:8000 -t public public/index.php
```

5. Abra [http://localhost:8000](http://localhost:8000).

Credenciais iniciais:

- E-mail: `armando.sico@gvenda.ao`
- Palavra-passe: `Admin@123`

Altere a palavra-passe inicial após o primeiro acesso.

## Onde alterar cada funcionalidade

- Para adicionar uma rota: edite `public/index.php`;
- Para receber e validar o pedido: edite ou crie um controller em `app/Controllers/`;
- Para consultar ou alterar dados: edite ou crie um model em `app/Models/`;
- Para mudar o HTML de uma página: edite a view correspondente em `app/Views/`;
- Para mudar o menu e estrutura autenticada: edite `app/Views/layouts/app.php`;
- Para mudar a aparência: edite `public/assets/css/app.css`;
- Para mudar os cálculos visuais ou interações: edite `public/assets/js/app.js`;
- Para mudar os dados da empresa ou moeda: edite `config/app.php`;
- Para mudar tabelas e relações: edite `database/base_dados.sql` e prepare uma migração para bases já instaladas.

> A fatura gerada é uma simulação de documento comercial. Antes do uso fiscal real, adapte a numeração, os requisitos da AGT, a certificação e os dados da empresa à legislação aplicável.
=======
# G-VENDA
>>>>>>> 4a1cb44e4126d699570dc31d4a93b71e8f0faeef
