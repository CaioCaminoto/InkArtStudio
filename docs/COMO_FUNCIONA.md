# Como o InkArt Studio funciona (guia para estudar e apresentar)

## 1. O que é o Laravel, em uma frase

No MVC artesanal da semana 12 a gente escrevia tudo na mão: o roteador, o autoload, a conexão PDO, a sessão e o CSRF.
O Laravel é um **framework**: ele já traz tudo isso pronto e testado. A gente só escreve a parte que é do nosso negócio (clientes, catálogo, agenda).

## 2. MVC: quem faz o quê

| Letra | Quem é | O que faz no InkArt Studio | Pasta |
|---|---|---|---|
| **M**odel | Classe que representa uma tabela | `Cliente`, `Item`, `Agendamento` sabem seus campos (`$fillable`) e relacionamentos | `app/Models/` |
| **V**iew | A tela (HTML com Blade) | Listas, formulários, painel | `resources/views/` |
| **C**ontroller | O "gerente" | Recebe o pedido, chama o Model e escolhe a View | `app/Http/Controllers/` |

Além do MVC, o projeto usa mais quatro peças:
- **Rotas** (`routes/`): o "mapa" que diz qual URL chama qual Controller.
- **Form Requests** (`app/Http/Requests/`): o "porteiro" que valida os dados antes de chegarem ao Controller.
- **Service** (`app/Services/`): onde mora a regra de negócio mais pesada, a agenda. Assim a tela e a API usam a mesma regra (DRY).
- **Resources** (`app/Http/Resources/`): transformam o Model no JSON da API.

## 3. Mapa das pastas (o que importa)

```
inkart-studio/
├── app/
│   ├── Exceptions/AgendamentoException.php   ← erro de regra de negócio (semana 11)
│   ├── Http/
│   │   ├── Controllers/                      ← C do MVC (telas)
│   │   │   ├── AuthController.php            ← login/logout da recepção
│   │   │   ├── PainelController.php
│   │   │   ├── ClienteController.php         ← pilar 1
│   │   │   ├── ItemController.php            ← pilar 2 (catálogo)
│   │   │   ├── AgendamentoController.php     ← pilar 3
│   │   │   └── Api/                          ← os mesmos pilares, respondendo em JSON
│   │   ├── Requests/                         ← validação + mensagens em português
│   │   └── Resources/                        ← formato do JSON da API
│   ├── Models/                               ← M do MVC
│   ├── Rules/CpfRule.php                     ← regra própria: confere o CPF
│   └── Services/AgendamentoService.php       ← regras da agenda (conflito, total, estoque)
├── config/inkart.php                         ← lê o usuário admin do .env
├── database/
│   ├── migrations/                           ← criam as tabelas (o "versionamento" do banco)
│   ├── factories/ClienteFactory.php          ← gera clientes falsos com o Faker
│   └── seeders/                              ← enchem o banco com os dados de teste
├── docs/                                     ← este guia + a coleção do Postman
├── resources/views/                          ← V do MVC (Blade)
│   ├── layouts/app.blade.php                 ← layout mestre (topo, menu, rodapé)
│   ├── components/                           ← peças reutilizáveis (<x-alert>, <x-campo>...)
│   ├── partials/_paginacao.blade.php
│   ├── clientes/ catalogo/ agendamentos/ painel/ auth/
├── routes/
│   ├── web.php                               ← rotas das telas
│   └── api.php                               ← rotas da API (/api/...)
├── .env                                      ← senhas e banco (NUNCA vai para o Git)
└── .env.example                              ← modelo do .env, sem segredos
```

## 4. O caminho de uma requisição (exemplo: agendar uma sessão)

1. **Tela:** a recepção preenche o formulário em `resources/views/agendamentos/create.blade.php` e clica em "Agendar". O `@csrf` manda junto o token de segurança.
2. **Rota:** em `routes/web.php`, `Route::resource('agendamentos', ...)` diz que `POST /agendamentos` chama o método `store` do `AgendamentoController`. O middleware `auth` barra quem não fez login.
3. **Validação:** antes de entrar no `store`, o Laravel roda o `StoreAgendamentoRequest`. Se a data já passou, ele volta para o formulário com a mensagem "Não é possível agendar em data ou horário que já passou". O Controller nem chega a rodar.
4. **Controller:** o `store` recebe os dados já validados e chama `$this->service->criar(...)`. O Controller é magro: só coordena.
5. **Service:** o `AgendamentoService`:
   - confere se tem pelo menos uma sessão e se tem estoque;
   - calcula o término (início + duração);
   - confere se o horário bate com outro agendamento;
   - calcula o total e o sinal;
   - grava tudo numa **transação**: ou grava tudo, ou não grava nada.

   Se alguma regra falhar, ele lança uma `AgendamentoException`.
6. **Model:** `Agendamento::create(...)` faz o INSERT. `->itens()->attach(...)` grava na tabela pivô.
7. **Resposta:** o Controller redireciona para a tela do agendamento com a mensagem "Sessão agendada!", que o layout mostra com o `<x-alert>`.

Na API é o mesmo caminho. Só muda o passo 7: em vez de uma tela, volta um JSON com status 201, montado pelo `AgendamentoResource`.

## 5. Onde mexer quando quiser mudar algo

| Quero mudar... | Arquivo |
|---|---|
| A cor, o menu ou o rodapé de todas as telas | `resources/views/layouts/app.blade.php` |
| Uma tela específica | `resources/views/<pasta>/<tela>.blade.php` |
| Uma mensagem de erro de validação | `app/Http/Requests/<Nome>Request.php`, método `messages()` |
| A idade mínima ou o formato do telefone | `app/Http/Requests/ClienteRequest.php`, método `rules()` |
| O percentual do sinal (30%) | `app/Services/AgendamentoService.php`, constante `PERCENTUAL_SINAL` |
| Os itens do catálogo inicial | `database/seeders/CatalogoSeeder.php` |
| Uma URL nova | `routes/web.php` ou `routes/api.php` |

## 6. Comandos do Artisan usados no projeto

| Comando | Para quê |
|---|---|
| `composer create-project laravel/laravel inkart-studio` | Criou o projeto |
| `php artisan install:api` | Instalou o Sanctum e criou o `routes/api.php` |
| `php artisan make:model`, `make:controller --resource`, `make:request`, `make:resource`, `make:seeder`, `make:factory` | Criam os arquivos de cada camada |
| `php artisan migrate:fresh --seed` | Apaga tudo, recria as tabelas e popula o banco |
| `php artisan route:list --except-vendor` | Mostra todas as rotas |
| `php artisan serve` | Sobe o servidor em http://127.0.0.1:8000 |
| `php artisan tinker` | Console para testar o Eloquent na hora |

## 7. Roteiro sugerido para a apresentação (cerca de 7 min)

1. **O problema (30 s):** o estúdio controlava tudo no caderno; precisa cumprir a regra dos 18 anos, cuidar das alergias e evitar agenda dupla.
2. **Estrutura de pastas (1 min 30):** abrir o projeto e mostrar o MVC com a seção 3 deste guia: `routes` (o mapa), `Controllers` (o gerente), `Models` (as tabelas), `views` (as telas), `Requests` (o porteiro), `Service` (as regras da agenda).
3. **Banco (1 min):** mostrar o diagrama do README e rodar `php artisan migrate:fresh --seed` ao vivo.
4. **Demonstração Web (2 min):**
   - tentar cadastrar um menor de 18 (bloqueado);
   - agendar uma sessão e mostrar o total e o sinal calculados;
   - tentar agendar no mesmo horário (bloqueado);
   - cancelar e mostrar o estoque voltando.
5. **API no Postman (1 min 30):**
   - login → token;
   - GET sem token → 401;
   - POST de agendamento → 201;
   - conflito → 422.
6. **Onde eu modifiquei (30 s):** apontar no código onde fica cada regra, usando a tabela de regras do README.

### Perguntas que o professor pode fazer

- **Por que o Form Request e não validar no Controller?** Para o Controller ficar magro e a validação ser reaproveitada: o mesmo `ClienteRequest` serve para a tela e para a API.
- **O que é o N+1?** Buscar a lista e depois fazer uma consulta para cada linha. Com `with('cliente')`, o Laravel busca todos os clientes de uma vez: 3 consultas em vez de 22.
- **Por que guardar o `preco_unitario` na pivô?** Se o preço do catálogo mudar amanhã, o valor de um agendamento antigo não pode mudar.
- **Por que transação no agendamento?** Gravamos o agendamento, os itens e a baixa do estoque. Se algo falhar no meio, nada fica pela metade.
- **Como funciona o Sanctum?** No login, o `createToken()` gera um token que fica salvo (com hash) na tabela `personal_access_tokens`. O middleware `auth:sanctum` confere esse token em cada requisição.
- **Como evita SQL Injection?** O Eloquent sempre usa parâmetros (prepared statements, da semana 9). A gente nunca concatena SQL.
