# Seguran?a

## Medidas implementadas (RS01-RS10)

| ID | Requisito | Implementa??o | Onde verificar |
|---|---|---|---|
| RS01 | Prote??o de senhas | `password_hash()` no cadastro/seed e `password_verify()` no login. Senhas nunca armazenadas em texto puro. | `public/register.php`, `database/seed.php`, `public/login.php` |
| RS02 | Prote??o de p?ginas privadas | `require_auth()` valida sess?o em p?ginas privadas; visitante ? redirecionado ao login. | `src/Support/auth.php`, `public/dashboard.php`, `public/tickets.php`, etc. |
| RS03 | Controle de permiss?es | `require_role('admin')` e checagens de perfil/dono antes de a??es sens?veis. | `src/Support/auth.php`, `public/ticket_update_status.php`, `src/Support/tickets.php` |
| RS04 | SQL Injection | PDO com `ATTR_EMULATE_PREPARES=false` e prepared statements em todas as consultas. | `src/Database/connection.php`, arquivos `public/*.php`, `src/Support/*.php` |
| RS05 | XSS | Escape de sa?da com `e()` (`htmlspecialchars`, ENT_QUOTES, UTF-8) nas views. | `src/Support/helpers.php`, `src/Views/**/*.php` |
| RS06 | IDOR | Consultas/a??es verificam propriedade (`user_id`) para funcion?rio; admin tem acesso global expl?cito. | `public/ticket_view.php`, `ticket_edit.php`, `ticket_delete.php` |
| RS07 | CSRF | Token por sess?o (`csrf_token/csrf_field/csrf_verify`) em todos os POSTs que alteram estado. | `src/Support/csrf.php`, forms e handlers POST |
| RS08 | Seguran?a da sess?o | `session_regenerate_id(true)` no login; cookie HttpOnly, SameSite=Lax; logout limpa sess?o e cookie; expira??o por inatividade. | `src/Support/session.php`, `src/Support/auth.php` |
| RS09 | Valida??o de dados | Valida??o server-side para cadastro, login e chamados; enums/limites verificados antes de persistir. | `src/Support/validation.php`, handlers POST |
| RS10 | Escalonamento de privil?gios | Cadastro p?blico ignora qualquer campo `perfil` externo e insere fixo `funcionario`; admin s? por seed. | `public/register.php`, `database/seed.php` |

## Desafios adicionais de seguran?a

- **Bloqueio tempor?rio de login**: ap?s 5 falhas em 15 minutos por e-mail/IP, login bloqueado temporariamente. Tabela `login_attempts`.
- **Auditoria**: a??es relevantes registradas em `audit_logs` (login/logout/falhas/cria??o/edi??o/exclus?o/atendimento).
- **Expira??o por inatividade**: sess?o expira ap?s 30 minutos sem atividade.

## Limita??es conhecidas

- Rate limit/lockout simples por banco; produ??o exigiria prote??o adicional (captcha, WAF, monitoramento).
- Sem MFA.
- Sem pol?tica de senha forte avan?ada al?m do m?nimo de 8 caracteres.
- Ambiente local XAMPP sem HTTPS por padr?o; cookie `secure` ? ativado automaticamente quando HTTPS.

## Uso de IA

A IA foi usada para acelerar planejamento, implementa??o e revis?o. As decis?es finais foram validadas por inspe??o de c?digo e testes manuais automatizados por scripts locais (`storage/test_*.php`, executados durante desenvolvimento).
