# Testes

## Ambiente de teste

- Windows / XAMPP
- PHP 8.0.19 (`C:\xampp\php\php.exe`)
- MariaDB 10.4.24 (`C:\xampp\mysql\bin\mysql.exe`)
- Base: `chamados_db` inicializada por `database/seed.php`
- Servidor: `php -S localhost:8000 -t public`

## Checklist de auditoria do PDF

| # | Teste | Resultado | Evid?ncia / observa??o |
|---|---|---:|---|
| 1 | Acesso sem autentica??o a p?gina privada | Aprovado | `GET /dashboard.php` sem login retornou `302` para login. |
| 2 | Credenciais inv?lidas | Aprovado | Login com senha incorreta retornou p?gina com "Credenciais inv?lidas". |
| 3 | Armazenamento de senhas | Aprovado | `users.password_hash` armazena hash bcrypt (`password_hash`); sem texto puro. |
| 4 | IDOR (Carlos acessa chamado de Mariana) | Aprovado | `GET /ticket_view.php?id=3` como Carlos retornou `403`; edit/delete redirecionados/bloqueados. |
| 5 | Escalonamento de privil?gios no cadastro | Aprovado | POST de cadastro com `perfil=admin` criou usu?rio com `perfil=funcionario`. |
| 6 | Acesso administrativo indevido | Aprovado | Funcion?rio ao postar `ticket_update_status.php` recebeu `302` para dashboard (bloqueio por role). |
| 7 | Manipula??o de status por funcion?rio | Aprovado | Mesma prote??o de role no endpoint de status; a??o rejeitada. |
| 8 | SQL Injection | Aprovado | Tentativa `admin' OR 1=1 --` n?o autenticou; consultas usam PDO prepared statements. |
| 9 | XSS | Aprovado | Chamado com `<script>alert(1)</script>` foi armazenado como dado e exibido escapado; HTML bruto n?o apareceu. |
| 10 | CSRF | Aprovado | POST sem token v?lido em `ticket_delete.php` retornou `403`. |
| 11 | Restri??o de edi??o/exclus?o em atendimento | Aprovado | Funcion?rio tentou excluir chamado #2 (em atendimento, pr?prio): registro permaneceu no banco. |
| 12 | Encerramento de sess?o | Aprovado | Ap?s logout, acesso a `/dashboard.php` retornou `302` para login. |

**Total: 12 aprovados / 0 reprovados / 0 n?o testados.**

## Testes funcionais adicionais

| Caso | Resultado | Observa??o |
|---|---:|---|
| Cadastro com e-mail duplicado | Aprovado | Valida??o server-side impede duplicidade. |
| Cadastro p?blico cria funcion?rio | Aprovado | Perfil fixo no insert. |
| Admin visualiza todos os chamados | Aprovado | Listagem sem filtro por user_id para admin. |
| Funcion?rio visualiza apenas pr?prios | Aprovado | Filtro por `user_id` aplicado no servidor. |
| Admin altera status e resposta | Aprovado | `ticket_update_status.php` restrito a admin. |
| Funcion?rio edita/exclui apenas pendente pr?prio | Aprovado | `can_edit_ticket/can_delete_ticket` + WHERE no SQL. |
| Painel com contadores din?micos | Aprovado | Agrega??o por status no banco, respeitando perfil. |
| Pesquisa/filtro/pagina??o | Aprovado | Filtros por status/prioridade/categoria/texto e pagina??o. |
| Bloqueio por tentativas inv?lidas | Aprovado | Implementado por `login_attempts`; limite 5 falhas/15 min. |
| Expira??o por inatividade | Aprovado | `enforce_session_timeout(1800)` em `require_auth`. |
| Auditoria | Aprovado | Eventos gravados em `audit_logs`. |

## Limita??es

- Testes executados em ambiente local XAMPP; n?o houve teste de carga/penetration test externo.
- Testes automatizados formais (PHPUnit) n?o foram inclu?dos por limita??o de tempo; usados scripts PHP locais de smoke/security check.
