1. Em que ficheiro estão as rotas da aplicação web?
routes/web.php

2. Em que pasta estão as views? Como se chama a view da página de boas-vindas?
resources/views
welcome.blade.php

3. Em que ficheiro está o nome da base de dados? Porque é que esse ficheiro não vai para o GitHub?
.env
O .env nunca vai para o GitHub: já está no .gitignore. Tem a APP_KEY e as credenciais da base de dados.



B2. Sem e(), /ola/<h1>Ana mostra «Ana» como título: o navegador interpreta o HTML. Um atacante pode enviar uma ligação com JavaScript (XSS). Com e() aparece o texto <h1>Ana.

B5.	/dobro/abc devolve 404: a restrição whereNumber faz com que a rota não corresponda.


# Ver rotas activas
php artisan route:list --except-vendor


## PL02

### Parte D: casos limite
- /eventos/3 → 200 (o evento existe e a view eventos.show é devolvida)
- /eventos/99 → 404 (o id é numérico, mas nenhum evento tem esse id, por isso a rota faz abort(404))
- /eventos/abc → 404 (não chega a entrar na função: whereNumber('id') só aceita dígitos, por isso o Laravel considera que a rota não corresponde ao endereço)

### Parte E: filtro por tipo
- /eventos?tipo=xpto → aparece a mensagem do @empty ("Não há eventos para mostrar.")
- /eventos?tipo=<h1>x → o <h1> aparece como texto no código-fonte, porque o {{ }} escapa o HTML.
- Diferença: o parâmetro de rota ({id}) faz parte do caminho e é obrigatório; a query string (?tipo=) vem depois do ? e é opcional, lida com request().

### Desafio: /eventos/proximos
Sem whereNumber('id') e escrita antes de /eventos/proximos, a rota /eventos/{id} apanhava o pedido, com $id = "proximos". Como a função declara int $id, daria erro em vez de mostrar os próximos eventos. As rotas são avaliadas pela ordem em que estão escritas e ganha a primeira que corresponde.

# Notas PL03

## Desafio
A rota /eventos/tipo/{tipo} não entra em conflito com /eventos/{id} porque tem um segmento a mais (/eventos/tipo/workshop tem 3 segmentos, /eventos/{id} só 2), por isso nunca correspondem ao mesmo endereço. Além disso, {id} tem whereNumber('id'), por isso só aceita números.


# PL04

## E1: {{ }} com título malicioso
Na listagem vejo o texto `<script>alert("XSS")</script>Hackathon ISLA 24h` escrito
literalmente, sem nenhum alerta. No código-fonte aparece
`&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;Hackathon ISLA 24h`. O `{{ }}`
passa o valor por `htmlspecialchars`, que converte `<`, `>` e `"` em entidades HTML.
O browser mostra-as como texto e não as interpreta como código.

## E2: {!! !!} sem protecção
Na página inicial aparece a janela `alert("XSS")` e o título do cartão fica só
"Hackathon ISLA 24h". O `{!! !!}` escreve o HTML sem escapar, por isso o browser
executa o `<script>`. Num site real, um atacante podia roubar a sessão ou redireccionar
o utilizador. Por isso `{!! !!}` nunca leva dados vindos de utilizadores.

## Desafio: @push/@stack vs @section/@yield
`@section`/`@yield` define um sítio único no layout que cada página preenche com o seu
conteúdo; se duas definições usarem o mesmo nome, só uma fica. Uso para o título e
o conteúdo principal. `@push`/`@stack` acrescenta: várias views ou componentes podem
empilhar conteúdo no mesmo `@stack` sem se substituírem. Uso para CSS ou JS que só
algumas páginas precisam, como as cores das etiquetas só na página inicial.




# PL05

## A3: erro das sessões
Primeira linha do erro: SQLSTATE[HY000] [1049] Unknown database 'isla_eventos' (Connection: mysql, Host: 127.0.0.1, Port: 3308, Database: isla_eventos, SQL: select * from `sessions` where `id` = ... limit 1)
O Laravel procura a tabela `sessions` porque o SESSION_DRIVER do .env é `database`, ou seja,
guarda as sessões numa tabela da base de dados, mesmo que eu nunca a tenha criado.

## A4: tabelas do Laravel
O `db:show` deu erro porque o `performance_schema` não existe no MySQL do XAMPP. Contei as
tabelas no phpMyAdmin: depois do `migrate` são 10 (cache, cache_locks, eventos, failed_jobs,
job_batches, jobs, migrations, password_reset_tokens, sessions, users).

## B2: tipos MySQL
`titulo` ficou varchar(150), `data` ficou date e `vagas` ficou smallint unsigned.
`vagas` é unsigned porque um número de vagas nunca pode ser negativo, e assim o mesmo
espaço guarda valores de 0 a 65535.

## B3: status e rollback
No `migrate:status` a migration create_eventos_table ficou no lote 1.
Depois do `rollback` a tabela `eventos` desapareceu do phpMyAdmin, porque foi chamado o
método `down()` da migration, que apaga a tabela. O `migrate` voltou a criá-la com o `up()`.

## C2: ids
Ficaram os ids 1 a 5, pela ordem do seeder (1 Workshop de Laravel, 2 Palestra: Carreiras em
Cibersegurança, 3 Hackathon ISLA 24h, 4 Git e GitHub para iniciantes, 5 Conversa com antigos
alunos DWDM).

## C3: migrate:fresh --seed
Por ordem: apaga todas as tabelas da base de dados, corre todas as migrations do zero para as
criar outra vez, e depois corre o DatabaseSeeder, que chama o EventoSeeder e volta a inserir
os eventos. Nunca o correria num servidor com inscrições reais porque apaga todos os dados,
incluindo essas inscrições.

## D3: erro do stdClass
Primeira linha do erro: Cannot use object of type stdClass as array
O Query Builder devolve objectos (stdClass), e as views liam arrays com `$evento['campo']`,
por isso é preciso `$evento->campo`.

## D4: códigos HTTP
/ → 200; /eventos → 200; /eventos?tipo=workshop → 200;
/eventos?tipo=xpto → 200 (com alerta); /eventos/2 → 200 (esgotado);
/eventos/99 → 404; /eventos/tipo/xpto → 404.

## D5: injecção
Com `/eventos?tipo=' OR '1'='1` aparecem 0 eventos (aparece o alerta de que não há eventos). O SQL gerado é
`select * from `eventos` where `tipo` = ?`. O `?` é um marcador: o valor vai separado da
consulta e a base de dados trata-o sempre como texto, nunca como SQL, por isso a
injecção não funciona.


## PL06

### A2 — Nome da tabela e plural
Se o modelo se chamasse `Local`, o Laravel procuraria por defeito a tabela `locals` (plural em inglês). Como a tabela se chama `locais`, seria preciso indicar o nome explicitamente com `#[Table('locais')]` por cima da classe do modelo.

### B3 — Ordem dos seeders
O `TipoSeeder` tem de correr antes do `EventoSeeder` porque os eventos têm uma coluna `tipo_id` com chave estrangeira a apontar para `tipos.id`. Se o `EventoSeeder` corresse primeiro, os tipos ainda não existiam na base de dados.

### C2 — Consultas (N+1 vs `with()`)
- Sem `with('tipo')`: faz 1 consulta para buscar os eventos + 1 consulta por cada evento para buscar o respetivo tipo (com 1000 eventos seriam **1001 consultas**).
- Com `with('tipo')`: faz **2 consultas** (1 para os eventos e 1 para os tipos com `whereIn`), mesmo que haja 1000 eventos.

## PL07

### A3: @csrf
O `_token` é um valor secreto, guardado na sessão, que o `@csrf` envia num campo escondido do
formulário. O servidor compara os dois. Impede o ataque CSRF (Cross-Site Request Forgery): outro
site faz o meu browser enviar um pedido a esta aplicação sem eu querer.
Um pedido sem token que não venha da própria aplicação é recusado com 419 (Page Expired).
No Laravel 13, o middleware deixa primeiro passar os pedidos que o browser marca como
`Sec-Fetch-Site: same-origin`, por isso no browser o formulário sem `@csrf` pode continuar a
funcionar. O pedido feito com o curl, sem esse cabeçalho nem token, serve para ver o 419.

### B2/B3: casos (mensagens do validate no controller)
- Título vazio: "The titulo field is required."
- Vagas `abc`: "The vagas field must be an integer."
- Vagas `0`: "The vagas field must be at least 1."
- Data de ontem: "The data field must be a date after or equal to today."

As mensagens estão em inglês porque o `APP_LOCALE` do `.env` é `en`.

### B4: o campo inscritos
Com `$dados`, o evento fica com 0 inscritos. Com `$request->all()`, fica com 999.
O `#[Fillable]` só diz que colunas podem ser preenchidas em massa, e `inscritos` está lá
(o seeder precisa). O `$dados` só tem os campos com regras de validação, e `inscritos` não tem
nenhuma, por isso nunca chega ao `create`.

### D2: after_or_equal:today ao editar
Ao guardar um evento passado sem mudar nada, aparece o erro na data e não grava.
A regra faz sentido ao criar, mas não ao editar: impede corrigir o título ou o local de um
evento que já aconteceu. Ao editar, devia aceitar a data que o evento já tinha e só validar
datas novas.

### E: porque é que apagar não é uma ligação
Uma ligação faz um pedido GET, que não deve alterar dados. O browser pode carregar a ligação antes
do clique, um motor de busca pode segui-la e, se for partilhada, quem a abrir apaga o evento.
Com um formulário, o pedido é DELETE (via `@method`) e leva o `@csrf`.