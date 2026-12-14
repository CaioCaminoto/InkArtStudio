# ✒️ InkArt Studio — Sistema de Gestão do Estúdio

**Projeto Integrador Final — Programação Back-End (SENAI-SP)**
Cenário 06: Estúdio de Tatuagem e Piercing
Grupo: Caio e Camille (back-end: Caio | front-end: Camille)

Stack: PHP 8.3+ · Laravel 13 · PostgreSQL 16+ · Blade · Eloquent ORM · Laravel Sanctum

---

## 1. O problema

O InkArt Studio faz sessões longas de tatuagem e aplicação de piercing. A equipe precisava:

- atender **só maiores de 18 anos**, como manda a lei;
- registrar as **alergias** dos clientes (látex, níquel, anestésicos);
- controlar a **agenda** sem marcar duas sessões no mesmo horário;
- somar a sessão com as **joias e pomadas** vendidas junto.

O sistema tem uma **parte Web** (Blade), usada pela recepção, e uma **API REST** com login por token (Sanctum).

## 2. Regras de negócio

| # | Regra | Onde está no código |
|---|---|---|
| 1 | Cliente precisa ter **18 anos ou mais**, calculado pela data de nascimento | `app/Http/Requests/ClienteRequest.php` |
| 2 | **CPF único** e válido (confere os dígitos verificadores) | `app/Rules/CpfRule.php` + `ClienteRequest` |
| 3 | Catálogo separa **serviço** (com duração) de **produto** (com estoque) | `app/Http/Requests/ItemRequest.php` |
| 4 | Agendamento precisa de **pelo menos uma sessão** (serviço) | `app/Services/AgendamentoService.php` |
| 5 | **Horário de término** = início + soma das durações dos serviços | `AgendamentoService::duracaoTotal()` |
| 6 | **Sem sobreposição**: o estúdio tem uma agenda só; o horário cancelado volta a ficar livre | `AgendamentoService::validarConflito()` |
| 7 | **Sem data retroativa** (o início precisa ser no futuro) | `app/Http/Requests/StoreAgendamentoRequest.php` |
| 8 | **Valor total** = soma de preço × quantidade; **sinal** = 30% do total | `AgendamentoService::criar()` |
| 9 | O **preço do dia** fica guardado na tabela pivô (se o preço mudar depois, o agendamento não muda) | `agendamento_item.preco_unitario` |
| 10 | Produto vendido **baixa o estoque**; cancelar a sessão **devolve** o estoque | `vincularItens()` / `devolverEstoque()` |
| 11 | Status: PENDENTE → CONFIRMADO → CONCLUIDO, ou CANCELADO. Concluído e cancelado **não mudam mais** | `AgendamentoService::atualizar()` |
| 12 | Cliente com histórico e item já usado em agendamento **não podem ser excluídos** (o item pode ser desativado) | `ClienteController` / `ItemController` + `restrictOnDelete()` |

## 3. Como instalar e rodar

Pré-requisitos: PHP 8.3+ (com a extensão `pdo_pgsql`), Composer e PostgreSQL 16+ rodando.
No Mac, o jeito mais simples é o [Postgres.app](https://postgresapp.com): abrir e clicar em **Start**.

```bash
# 1. instalar as dependências (cria a pasta vendor/)
composer install

# 2. criar o .env a partir do exemplo e gerar a chave da aplicação
cp .env.example .env
php artisan key:generate
```

No `.env`, configure o banco e a senha do usuário da recepção:

```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inkart_studio
DB_USERNAME=postgres
DB_PASSWORD=

ADMIN_EMAIL=admin@inkart.test
ADMIN_SENHA=escolha_uma_senha
```

```bash
# 3. criar o banco no Postgres (uma vez só)
psql -U postgres -c "CREATE DATABASE inkart_studio;"

# 4. criar as tabelas e popular com dados de teste
php artisan migrate:fresh --seed

# 5. subir o servidor
php artisan serve
```

Abra **http://127.0.0.1:8000** e entre com o `ADMIN_EMAIL` e a `ADMIN_SENHA` do seu `.env`.

O seed cria:
- 1 usuário da recepção;
- 4 categorias e 15 itens no catálogo (1 deles inativo);
- 31 clientes (1 fixo, a Marina, e 30 pelo Faker);
- 10 agendamentos em vários status.

## 4. Telas (Web — Blade)

Todas as telas, menos o login, são protegidas pelo middleware `auth`.

| Tela | Rota | O que faz |
|---|---|---|
| Login | `GET /login` | Login da recepção (sessão + senha com hash bcrypt) |
| Painel | `GET /painel` | Números do estúdio e as próximas sessões |
| Clientes | `/clientes` | CRUD completo, busca por nome ou CPF, paginação, histórico do cliente |
| Catálogo | `/catalogo` | CRUD de serviços e produtos, filtros por tipo, categoria e status, ordem por preço |
| Agendamentos | `/agendamentos` | Novo agendamento, ver, alterar status, cancelar; filtro por status e dia |

Para ver todas as rotas: `php artisan route:list --except-vendor`

### Para a Camille (front-end)

As telas acima são uma **base funcionando**, com visual simples. O visual é todo seu: pode mudar ou refazer à vontade.

- **Pode mexer em tudo** dentro de `resources/views` (layout, cores, imagens, componentes) e em `public/` (CSS, JS, imagens).
- **Precisa manter**, para não quebrar o back-end:
  - o `@csrf` dentro de todo `<form>`;
  - o `name` dos campos (`nome`, `cpf`, `itens[ID]`…);
  - o `@method('PUT')` / `@method('PATCH')` dos formulários de edição;
  - o `@error` para mostrar as mensagens de validação;
  - os nomes dos arquivos (o controller chama `view('clientes.index')` → `resources/views/clientes/index.blade.php`).
- **Mostrar dados sempre com `{{ }}`**. Nunca use `{!! !!}`, porque é ele que protege contra XSS.

## 5. API REST

Todas as rotas começam com `/api` e respondem em JSON, usando **API Resources**.
Envie sempre o header `Accept: application/json`.

**1º passo:** fazer login para pegar o token.

```http
POST /api/login
{ "email": "admin@inkart.test", "password": "sua_senha" }
```

A resposta traz `{"token": "1|abc...", "tipo": "Bearer", ...}`. Nas demais rotas, mande o header:

```
Authorization: Bearer 1|abc...
```

| Método | Rota | O que faz | Status |
|---|---|---|---|
| POST | `/api/login` | Gera o Bearer Token | 200 · 401 (senha errada) · 422 |
| POST | `/api/logout` | Apaga o token atual | 204 |
| GET | `/api/clientes?busca=` | Lista clientes (paginado) | 200 · 401 |
| POST | `/api/clientes` | Cadastra cliente (mesmas regras da tela, inclusive os 18 anos) | 201 · 422 |
| GET | `/api/clientes/{id}` | Cliente com o histórico de agendamentos | 200 · 404 |
| GET | `/api/itens?tipo=&categoria_id=&ordem=desc` | Lista o catálogo ativo | 200 |
| GET | `/api/itens/{id}` | Um item do catálogo | 200 · 404 |
| GET | `/api/agendamentos?status=&data=` | Lista agendamentos | 200 |
| POST | `/api/agendamentos` | Cria agendamento | 201 · 422 (conflito, sem serviço, sem estoque, data passada) |
| GET | `/api/agendamentos/{id}` | Um agendamento com cliente e itens | 200 · 404 |
| PATCH | `/api/agendamentos/{id}/status` | Muda o status | 200 · 400 (já finalizado) · 422 |

Exemplo de corpo do `POST /api/agendamentos`. Em `itens`, a chave é o id do item e o valor é a quantidade:

```json
{
  "cliente_id": 2,
  "inicio": "2026-12-20 14:00",
  "itens": { "1": 1, "12": 2 },
  "observacoes": "Rosa fineline no antebraço"
}
```

O arquivo `docs/InkArtStudio.postman_collection.json` tem todas as requisições prontas. Importe no Postman ou no Insomnia e rode primeiro o **Login**: o token é salvo sozinho.

## 6. Banco de dados

```mermaid
erDiagram
    CLIENTES ||--o{ AGENDAMENTOS : "tem"
    AGENDAMENTOS ||--|{ AGENDAMENTO_ITEM : "contém"
    ITENS ||--o{ AGENDAMENTO_ITEM : "aparece em"
    CATEGORIAS ||--o{ ITENS : "agrupa"
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : "gera (Sanctum)"

    CLIENTES { bigint id PK
        string nome
        string cpf UK
        date data_nascimento
        string telefone
        string email UK
        text alergias }
    CATEGORIAS { bigint id PK
        string nome UK }
    ITENS { bigint id PK
        bigint categoria_id FK
        string nome
        text descricao
        string tipo
        decimal preco
        boolean ativo
        int duracao_minutos
        int estoque }
    AGENDAMENTOS { bigint id PK
        bigint cliente_id FK
        datetime inicio
        datetime fim
        string status
        decimal valor_total
        decimal valor_sinal
        text observacoes }
    AGENDAMENTO_ITEM { bigint id PK
        bigint agendamento_id FK
        bigint item_id FK
        int quantidade
        decimal preco_unitario }
```

Os relacionamentos no Eloquent:
- `Cliente hasMany Agendamento`
- `Agendamento belongsTo Cliente`
- `Agendamento belongsToMany Item`, pela pivô `agendamento_item` com `withPivot('quantidade', 'preco_unitario')`
- `Item belongsTo Categoria`

As listagens usam **Eager Loading** (`with()`) para evitar o problema N+1. Na listagem de agendamentos, são **3 consultas** com `with()` contra **22** sem ele.

## 7. Segurança (OWASP)

| Ameaça | Proteção |
|---|---|
| CSRF | `@csrf` em todos os formulários (sem o token, o Laravel responde 419) |
| XSS | Tudo é exibido com `{{ }}`, que escapa o HTML (`<script>` vira texto) |
| SQL Injection | Só Eloquent e Query Builder, que usam parâmetros (nada de SQL concatenado) |
| Senhas | Hash bcrypt (cast `hashed` no Model User) e `Auth::attempt` / `Hash::check` |
| Rotas protegidas | Middleware `auth` (web) e `auth:sanctum` (API) |
| Mass assignment | `$fillable` em todos os Models + `$request->validated()` |
| Credenciais | Ficam só no `.env` (fora do Git); o `.env.example` vai com valores de exemplo |
| Sessão | `session()->regenerate()` no login e `invalidate()` no logout |

## 8. Testes feitos

Testado no PostgreSQL 19 local, com `migrate:fresh --seed` do zero e 57 verificações automáticas (web + API), todas aprovadas:

| Área | O que foi testado |
|---|---|
| Login | Sem login vai para /login; POST sem CSRF = 419; senha errada mostra mensagem; logout |
| Clientes | Menor de 18 bloqueado; CPF inválido e repetido bloqueados; CPF e telefone salvos formatados; XSS escapado; busca por nome e CPF; paginação; cliente com histórico não exclui |
| Catálogo | Filtro por tipo; ordem por preço; preço zero e serviço sem duração bloqueados |
| Agendamento | Data passada, só produto, conflito de horário, item inativo e estoque insuficiente bloqueados; total, sinal e término calculados certo; estoque baixa e volta no cancelamento; horário cancelado fica livre; concluído não muda de status |
| API | 401 sem token; login gera token; 200/201/400/404/422 nos lugares certos; erros em pt-BR; token apagado no logout para de funcionar |

## 9. Estrutura

Veja **[docs/COMO_FUNCIONA.md](docs/COMO_FUNCIONA.md)**: o mapa das pastas e o caminho de uma requisição dentro do MVC.
