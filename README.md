# ⚖️ Processo Judicial — Backend API

Backend do sistema de cadastro e gerenciamento de processos judiciais.

**Stack:** PHP 8.4 + Laravel 13 + MySQL 8 + Docker

---

## 📋 Sobre

API REST desenvolvida em Laravel 13 responsável por toda a lógica de negócio, validações e comunicação com o banco de dados.

**Repositório do Frontend:** [processo-judicial-front](https://github.com/Rodrigo-junqueiraa/processo-judicial-front)

---

## ✅ Funcionalidades

- CRUD completo de processos judiciais
- CRUD de andamentos vinculados a cada processo
- Regra de negócio: mensagem diferenciada para processos de MG
- Validação de todos os campos obrigatórios
- Exclusão em cascata — andamentos removidos junto com o processo
- Testes unitários dos models

---

## 🌐 Rotas da API

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/api/processos` | Listar todos os processos |
| POST | `/api/processos` | Cadastrar novo processo |
| GET | `/api/processos/{id}` | Buscar processo por ID |
| PUT | `/api/processos/{id}` | Atualizar processo |
| DELETE | `/api/processos/{id}` | Excluir processo |
| GET | `/api/processos/{id}/andamentos` | Listar andamentos |
| POST | `/api/processos/{id}/andamentos` | Cadastrar andamento |
| PUT | `/api/processos/{id}/andamentos/{andId}` | Atualizar andamento |
| DELETE | `/api/processos/{id}/andamentos/{andId}` | Excluir andamento |

---

## ⚙️ Regras de Negócio

- Cadastrar processo com **UF = MG** → *"Processo de MG criado com sucesso"*
- Cadastrar processo com **outra UF** → *"Processo fora de MG criado com sucesso"*
- Excluir processo → **andamentos excluídos automaticamente**

---

## 🖥️ Como rodar — Opção 1: Local (Laragon)

### Pré-requisitos
- PHP 8.4+
- Composer
- MySQL

### Passo a passo

```bash
# Instalar dependências
composer install

# Copiar e configurar o .env
cp .env.example .env
php artisan key:generate
```

Edite o `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=processos_judiciais
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Criar o banco e rodar migrations
php artisan migrate

# Iniciar o servidor
php artisan serve
# Disponível em http://localhost:8000
```

---

## 🐳 Como rodar — Opção 2: Docker

### Pré-requisitos
- Docker Desktop instalado e rodando

```bash
# Subir todos os containers (backend + frontend + banco)
docker compose up -d --build

# Rodar as migrations
docker exec processos_api php artisan migrate --force
```

**Frontend disponível em:** http://localhost:5173
**API disponível em:** http://localhost:8000

### Comandos úteis

```bash
# Ver status dos containers
docker compose ps

# Ver logs
docker compose logs api

# Parar containers
docker compose down

# Parar e apagar dados do banco
docker compose down -v
```

---

## 🧪 Testes

```bash
php artisan test
```

---

## 📁 Estrutura

```
processo-judicial-api/
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── ProcessoController.php
│   │   └── AndamentoController.php
│   └── Models/
│       ├── Processo.php
│       └── Andamento.php
├── database/migrations/
├── routes/api.php
├── config/cors.php
├── tests/Unit/
│   ├── ProcessoTest.php
│   └── AndamentoTest.php
├── Dockerfile
└── docker-compose.yml
```

---

## 👤 Autor

**Rodrigo Junqueira**
GitHub: [@Rodrigo-junqueiraa](https://github.com/Rodrigo-junqueiraa)
