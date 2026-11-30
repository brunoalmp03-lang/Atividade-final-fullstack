# Planejamento

## 1. Interpreta??o do problema

Construir um MVP Full Stack de gerenciamento de chamados de suporte t?cnico com autentica??o, autoriza??o por perfil e controles de seguran?a obrigat?rios. O sistema deve impedir que usu?rios contornem regras pela interface ou por manipula??o de URL/requisi??o.

## 2. Escopo do MVP

### Inclu?do (obrigat?rio)
- Cadastro p?blico de funcion?rio (RF01).
- Login/logout e sess?o (RF02).
- CRUD/fluxo de chamados conforme perfil (RF03/RF04).
- Painel com indicadores din?micos (RF05).
- Seguran?a RS01-RS10.
- Modelagem MySQL `users 1:N tickets`.
- Scripts de cria??o e inicializa??o.
- Documenta??o e evid?ncias de testes.

### Inclu?do (desafios adicionais)
- Bloqueio tempor?rio por tentativas inv?lidas de login.
- Auditoria de a??es.
- Expira??o de sess?o por inatividade.
- Pesquisa/filtro de chamados.
- Pagina??o.

### Fora do escopo
- Integra??o com e-mail/SSO.
- Upload de anexos.
- API p?blica.
- Deploy produ??o.

## 3. Backlog t?cnico priorizado

| Prioridade | Item | Depend?ncia | Crit?rio de aceita??o |
|---|---|---|---|
| P1 | Estrutura do projeto e config | - | App PHP roda com bootstrap comum e config local |
| P1 | Modelagem SQL + seed | config | Tabelas criadas; admin/2 funcion?rios/chamados fict?cios inseridos |
| P1 | Autentica??o (cadastro/login/logout) | SQL | Cadastro cria funcion?rio; login cria sess?o; logout encerra |
| P1 | Autoriza??o/perfis | auth | Funcion?rio e admin t?m acessos distintos no back-end |
| P1 | Chamados CRUD + fluxo | auth | RF03/RF04 cumpridos; edi??o/exclus?o restrita por status/dono |
| P1 | Painel din?mico | tickets | Contadores por permiss?o calculados no banco |
| P1 | Seguran?a RS01-RS10 | todas | Hash, CSRF, PDO, XSS escape, IDOR, sess?o segura, valida??o server-side |
| P2 | Auditoria/tentativas/expira??o | auth/SQL | Logs gravados; lockout; timeout de inatividade |
| P2 | Busca/filtro/pagina??o | listagem | Filtros e pagina??o funcionam sem quebrar permiss?es |
| P2 | Testes/documenta??o | app pronta | TESTES/SEGURANCA/README/VALIDACAO/PROMPTS coerentes |

## 4. Arquitetura

Arquitetura simples em camadas, adequada a PHP puro:

- **public/**: pontos de entrada HTTP (controllers finos/pages). Recebem request, validam CSRF, chamam suporte/DB, renderizam view.
- **src/bootstrap.php**: carrega config, sess?o, conex?o, helpers e seguran?a.
- **src/Support/**: regras transversais (auth, csrf, valida??o, auditoria, helpers).
- **src/Database/connection.php**: PDO ?nico com exce??es e prepared statements.
- **src/Views/**: templates com escape de sa?da por `e()`.
- **database/**: schema e seed.

Decis?o: n?o usar framework para manter transpar?ncia e atender ao contexto da atividade, reduzindo complexidade em 2h.

## 5. Modelagem de dados

- `users (1) -> (N) tickets` por `tickets.user_id`.
- `users.perfil` ENUM `funcionario|admin` com default `funcionario`.
- `tickets.status` ENUM `pendente|em_atendimento|resolvido`, default `pendente`.
- `tickets.categoria/prioridade` ENUMs conforme RF03.
- Tabelas adicionais para desafios: `login_attempts` (lockout) e `audit_logs` (auditoria).
- Integridade: PKs, FK `tickets.user_id -> users.id`, UNIQUE em `users.email`, campos NOT NULL, timestamps.

## 6. Decis?es t?cnicas

- **PDO + prepared statements**: mitiga SQL Injection e padroniza acesso.
- **password_hash/password_verify**: armazenamento seguro de senha.
- **CSRF token por sess?o**: valida??o em POST de muta??o.
- **Sess?o com cookie HttpOnly/SameSite=Lax e regenera??o no login**: reduz fixa??o/roubo por JS.
- **Autoriza??o no servidor**: toda rota/a??o verifica login, perfil e propriedade.
- **Bootstrap 5**: UI responsiva e acess?vel com rapidez.
- **Impeccable (dire??o visual)**: interface limpa, operacional, com hierarquia clara e sem decora??o excessiva; prioriza legibilidade e confian?a.

## 7. Crit?rios de aceita??o gerais

- Usu?rio n?o autenticado n?o acessa p?ginas privadas.
- Funcion?rio n?o acessa a??es administrativas nem dados de terceiros.
- Admin altera status/responde e v? todos os chamados.
- Inputs maliciosos n?o executam SQL/JS.
- Scripts SQL reproduzem ambiente local.
- Documenta??o reflete o comportamento real.
