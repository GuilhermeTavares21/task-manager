# 📋 Task Manager API

API REST desenvolvida em Laravel para gerenciamento de tarefas internas, com autenticação via Laravel Sanctum, testes unitários e documentação completa.

## 🚀 Características

- ✅ API RESTful completa
- ✅ Autenticação com Laravel Sanctum (Bearer Token)
- ✅ Validação de dados com Form Requests
- ✅ API Resources para formatação consistente de respostas
- ✅ Paginação nas listagens
- ✅ Testes unitários e de integração
- ✅ Tratamento de erros robusto
- ✅ Documentação com Postman Collection
- ✅ Docker Compose para ambiente de desenvolvimento
- ✅ **Configuração automática** - Tudo é configurado automaticamente ao iniciar os containers
- ✅ **Tradução completa em Português** - Todas as mensagens de validação e resposta em PT-BR

## 📋 Requisitos

- Docker e Docker Compose
- Git

## 🛠️ Instalação

### Instalação Automática (Recomendado)

A configuração é **totalmente automática**! Basta seguir estes passos:

#### 1. Clone o repositório

```bash
git clone <url-do-repositorio>
cd task-manager
```

#### 2. Inicie os containers Docker

```bash
docker-compose up -d --build
```

**Pronto!** 🎉 A aplicação será configurada automaticamente:
- ✅ Dependências do Composer instaladas
- ✅ Arquivo `.env` criado a partir do `.env.example`
- ✅ Chave da aplicação gerada
- ✅ Migrations executadas
- ✅ Cache otimizado

A API estará disponível em: **http://localhost:8000**

> **Nota**: Na primeira execução, aguarde alguns segundos enquanto o Docker:
> - Constrói as imagens
> - Aguarda o banco de dados estar pronto
> - Executa todas as configurações automaticamente

#### 3. (Opcional) Execute os testes

```bash
docker-compose exec app php artisan test
```

### Verificação

Após iniciar os containers, você pode verificar se tudo está funcionando:

```bash
# Ver logs do container
docker-compose logs -f app

# Verificar status dos containers
docker-compose ps

# Testar a API
curl http://localhost:8000/api/tasks
```

### Troubleshooting

Se algo não funcionar como esperado:

1. **Verifique os logs:**
   ```bash
   docker-compose logs app
   ```

2. **Reconstrua os containers:**
   ```bash
   docker-compose down
   docker-compose up -d --build
   ```

3. **Execute comandos manualmente (se necessário):**
   ```bash
   # Entrar no container
   docker-compose exec app bash
   
   # Executar comandos artisan
   docker-compose exec app php artisan {comando}
   ```

## 🔐 Autenticação

A API utiliza **Laravel Sanctum** para autenticação via Bearer Token.

### Fluxo de Autenticação

1. **Registrar um novo usuário** ou **Fazer login**
2. Copiar o `access_token` retornado na resposta
3. Incluir o token no header `Authorization: Bearer {token}` em todas as requisições protegidas

### Endpoints de Autenticação

#### Registrar Usuário
```http
POST /api/register
Content-Type: application/json

{
    "name": "João Silva",
    "email": "joao@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Resposta (201):**
```json
{
    "message": "Usuário criado com sucesso",
    "user": {
        "id": 1,
        "name": "João Silva",
        "email": "joao@example.com"
    },
    "access_token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "token_type": "Bearer"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "joao@example.com",
    "password": "password123"
}
```

**Resposta (200):**
```json
{
    "message": "Login realizado com sucesso",
    "user": {
        "id": 1,
        "name": "João Silva",
        "email": "joao@example.com"
    },
    "access_token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "token_type": "Bearer"
}
```

#### Obter Usuário Autenticado
```http
GET /api/user
Authorization: Bearer {token}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

## 📡 Endpoints da API

### Base URL
```
http://localhost:8000/api
```

### Tasks

#### Listar Tarefas
```http
GET /api/tasks?per_page=15
Authorization: Bearer {token}
```

**Parâmetros de Query:**
- `per_page` (opcional): Número de itens por página (padrão: 15)

**Resposta (200):**
```json
{
    "data": [
        {
            "id": 1,
            "title": "Code review dos estagiários",
            "description": "Revisar Pull Requests dos estagiários antes de aprovar o merge para a próxima release",
            "completed": false,
            "created_at": "2025-12-01 10:00:00",
            "updated_at": "2025-12-01 10:00:00"
        }
    ],
    "links": {
        "first": "http://localhost:8000/api/tasks?page=1",
        "last": "http://localhost:8000/api/tasks?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "per_page": 15,
        "total": 1,
        "last_page": 1
    }
}
```

#### Criar Tarefa
```http
POST /api/tasks
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Code review dos estagiários",
    "description": "Revisar Pull Requests dos estagiários antes de aprovar o merge para a próxima release"
}
```

**Resposta (201):**
```json
{
    "data": {
        "id": 1,
        "title": "Code review dos estagiários",
        "description": "Revisar Pull Requests dos estagiários antes de aprovar o merge para a próxima release",
        "completed": false,
        "created_at": "2025-12-01 10:00:00",
        "updated_at": "2025-12-01 10:00:00"
    }
}
```

#### Atualizar Tarefa
```http
PUT /api/tasks/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Code review dos estagiários - Atualizado",
    "description": "Descrição atualizada",
    "completed": true
}
```

**Resposta (200):**
```json
{
    "data": {
        "id": 1,
        "title": "Code review dos estagiários - Atualizado",
        "description": "Descrição atualizada",
        "completed": true,
        "created_at": "2025-12-01 10:00:00",
        "updated_at": "2025-12-01 11:00:00"
    }
}
```

## 📊 Estrutura da Entidade Task

```json
{
    "id": 1,
    "title": "Code review dos estagiários",
    "description": "Revisar Pull Requests dos estagiários antes de aprovar o merge para a próxima release",
    "completed": false,
    "created_at": "2025-12-01 10:00:00",
    "updated_at": "2025-12-01 10:00:00"
}
```

### Campos

- `id` (integer): ID único da tarefa
- `title` (string, obrigatório): Título da tarefa (máx. 255 caracteres)
- `description` (string, obrigatório): Descrição da tarefa
- `completed` (boolean): Status de conclusão (padrão: false)
- `created_at` (datetime): Data de criação
- `updated_at` (datetime): Data da última atualização

## 🧪 Testes

A API possui uma suíte completa de testes unitários e de integração.

### Executar todos os testes

```bash
docker-compose exec app php artisan test
```

### Executar testes específicos

```bash
# Testes de autenticação
docker-compose exec app php artisan test --filter AuthTest

# Testes de tasks
docker-compose exec app php artisan test --filter TaskControllerTest
```

### Cobertura de Testes

- ✅ Registro de usuário
- ✅ Login e logout
- ✅ Validações de autenticação
- ✅ Listagem de tarefas
- ✅ Criação de tarefas
- ✅ Atualização de tarefas
- ✅ Validações de dados
- ✅ Paginação
- ✅ Proteção de rotas

## 📦 Postman Collection

Uma collection completa do Postman está disponível no arquivo `Task-Manager-API.postman_collection.json`.

### Como usar

1. Abra o Postman
2. Clique em **Import**
3. Selecione o arquivo `Task-Manager-API.postman_collection.json`
4. Configure a variável `base_url` (padrão: `http://localhost:8000`)
5. Execute primeiro as requisições de autenticação (Register ou Login)
6. O token será automaticamente salvo na variável `access_token`
7. Todas as requisições protegidas usarão automaticamente o token

### Variáveis da Collection

- `base_url`: URL base da API (padrão: `http://localhost:8000`)
- `access_token`: Token de autenticação (preenchido automaticamente após login/register)
- `task_id`: ID da tarefa para testes (atualizado automaticamente após criar uma tarefa)

## 🏗️ Arquitetura e Melhorias Implementadas

### 1. API Resources
- **TaskResource**: Formatação consistente das respostas da API
- Separação entre modelo de dados e apresentação

### 2. Form Requests
- **StoreTaskRequest**: Validação para criação de tarefas
- **UpdateTaskRequest**: Validação para atualização de tarefas
- Separação de responsabilidades de validação

### 3. Autenticação Sanctum
- Autenticação via Bearer Token
- Rotas protegidas com middleware `auth:sanctum`
- Gerenciamento de tokens (criação e revogação)

### 4. Paginação
- Listagem de tarefas com paginação
- Parâmetro `per_page` configurável
- Metadados de paginação nas respostas

### 5. Tratamento de Erros
- Try/catch em todos os métodos
- Logging de erros
- Respostas de erro padronizadas
- Mensagens de erro adequadas ao contexto

### 6. Route Model Binding
- Uso de `Task $task` em vez de `string $id`
- Código mais limpo e tipado
- Validação automática de existência

### 7. Testes
- Testes de feature completos
- Testes de autenticação
- Testes de validação
- Testes de paginação

### 8. Tradução em Português
- Todas as mensagens de validação traduzidas para PT-BR
- Mensagens de erro personalizadas
- Atributos traduzidos (nome, e-mail, título, descrição, etc.)
- Locale padrão configurado para `pt_BR`

## 🌐 Tradução

A API está totalmente traduzida para **Português Brasileiro (pt_BR)**. Todas as mensagens de validação, erros e respostas estão em português.

### Mensagens Traduzidas

- ✅ Mensagens de validação (required, email, max, min, etc.)
- ✅ Mensagens de autenticação
- ✅ Mensagens de paginação
- ✅ Atributos personalizados (nome, e-mail, título, descrição)
- ✅ Mensagens customizadas nos FormRequests

### Exemplo de Resposta de Validação

```json
{
    "message": "Dados de validação inválidos",
    "errors": {
        "title": [
            "O campo título é obrigatório."
        ],
        "description": [
            "O campo descrição é obrigatório."
        ]
    }
}
```

### Alterar Idioma

Para alterar o idioma, edite o arquivo `.env`:

```env
APP_LOCALE=pt_BR  # ou 'en' para inglês
```

## 💡 Melhorias Futuras

Consulte o arquivo [`MELHORIAS_SUGERIDAS.md`](MELHORIAS_SUGERIDAS.md) para uma lista completa de melhorias sugeridas, incluindo:

- Soft Deletes
- Filtros e Busca
- Relacionamento Usuário-Tarefa
- Rate Limiting
- Documentação Swagger/OpenAPI
- E muito mais!

## 🔧 Comandos Úteis

### Docker

```bash
# Iniciar containers
docker-compose up -d

# Parar containers
docker-compose down

# Ver logs
docker-compose logs -f app

# Executar comandos no container
docker-compose exec app php artisan {comando}
```

### Laravel

```bash
# Executar migrations
docker-compose exec app php artisan migrate

# Rollback migrations
docker-compose exec app php artisan migrate:rollback

# Criar migration
docker-compose exec app php artisan make:migration nome_da_migration

# Criar model
docker-compose exec app php artisan make:model NomeModel -m

# Limpar cache
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
```

## 📝 Estrutura do Projeto

```
task-manager/
├── docker/
│   ├── nginx/
│   │   └── nginx.conf
│   └── php/
│       └── Dockerfile
├── src/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   └── Api/
│   │   │   │       ├── AuthController.php
│   │   │   │       └── TaskController.php
│   │   │   ├── Requests/
│   │   │   │   ├── StoreTaskRequest.php
│   │   │   │   └── UpdateTaskRequest.php
│   │   │   └── Resources/
│   │   │       └── TaskResource.php
│   │   └── Models/
│   │       ├── Task.php
│   │       └── User.php
│   ├── database/
│   │   └── migrations/
│   ├── routes/
│   │   └── api.php
│   └── tests/
│       └── Feature/
│           ├── AuthTest.php
│           └── TaskControllerTest.php
├── docker-compose.yml
├── Task-Manager-API.postman_collection.json
└── README.md
```

**Nota**: Certifique-se de que os containers Docker estão rodando antes de fazer requisições à API. A API estará disponível em `http://localhost:8000`.
