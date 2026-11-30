# Valida??o individual da aprendizagem

## 1. Qual ? a diferen?a entre autentica??o e autoriza??o?
Autentica??o confirma quem o usu?rio ? (login com e-mail/senha e cria??o de sess?o). Autoriza??o define o que esse usu?rio autenticado pode fazer, conforme seu perfil e propriedade dos dados.

## 2. Por que as senhas n?o devem ser armazenadas em texto puro?
Porque um vazamento do banco exporia credenciais imediatamente. Com hash seguro (`password_hash`), o banco guarda apenas um valor derivado dif?cil de reverter, reduzindo impacto de vazamento.

## 3. Qual ? a diferen?a entre hashing e criptografia?
Hashing ? unidirecional: transforma dados em um resumo para verifica??o (n?o deve ser revertido). Criptografia ? bidirecional: permite cifrar e decifrar com chave. Senhas devem usar hashing, n?o criptografia revers?vel.

## 4. Como o sistema identifica o usu?rio autenticado?
Ap?s login v?lido, o sistema regenera o ID da sess?o e grava dados m?nimos do usu?rio em `$_SESSION['user']`. Nas requisi??es seguintes, `require_auth()` verifica essa sess?o.

## 5. Em qual arquivo ? realizada a verifica??o das permiss?es?
Principalmente em `src/Support/auth.php` (`require_auth`, `require_role`) e `src/Support/tickets.php` (`can_edit_ticket`, `can_delete_ticket`), al?m de checagens espec?ficas nos handlers em `public/`.

## 6. Por que ocultar um bot?o n?o impede uma opera??o indevida?
Porque o usu?rio pode chamar a URL/endpoint diretamente ou manipular requisi??es. A regra real deve estar no back-end, que valida sess?o, perfil, CSRF e propriedade antes de executar.

## 7. O que acontece se um funcion?rio alterar o ID de um chamado na URL?
O back-end verifica se o chamado pertence ao usu?rio. Se n?o pertencer, retorna 403/nega acesso (`ticket_view.php`, `ticket_edit.php`) ou bloqueia a opera??o.

## 8. Como prepared statements ajudam a prevenir SQL Injection?
Eles separam SQL de dados: a consulta ? preparada com placeholders e os valores s?o enviados como par?metros. Assim, entrada do usu?rio n?o ? interpretada como c?digo SQL.

## 9. Qual ? a finalidade de um token CSRF?
Garantir que uma requisi??o que altera estado foi enviada intencionalmente pela sess?o autenticada do usu?rio, e n?o por um site malicioso que o navegador disparou automaticamente.

## 10. Como sua aplica??o impede que um funcion?rio se torne administrador?
O cadastro p?blico n?o aceita perfil vindo do formul?rio: o INSERT usa perfil fixo `funcionario`. O administrador ? criado apenas pelo script de inicializa??o.

## 11. Por que a valida??o de formul?rios no front-end n?o ? suficiente?
Porque pode ser desativada ou burlada por requisi??es manuais. O servidor deve validar formato, tamanho, enums e regras de neg?cio antes de persistir.

## 12. Como voc? garante que o logout encerra a sess?o?
`logout_user()` limpa `$_SESSION`, remove o cookie de sess?o e chama `session_destroy()`. Depois do logout, p?ginas privadas exigem nova autentica??o.

## 13. Qual vulnerabilidade a IA identificou durante a auditoria?
Durante a implementa??o, a revis?o indicou risco de IDOR se a consulta de visualiza??o/edi??o n?o verificasse dono e status. Foi corrigido com checagens de propriedade/perfil e WHERE restritivo nas opera??es.

## 14. Qual decis?o sugerida pela IA voc? precisou revisar ou modificar?
A IA sugeriu inicialmente um fluxo com menos tabelas; revisei para incluir `login_attempts` e `audit_logs`, atendendo desafios adicionais e melhorando rastreabilidade/seguran?a.

## 15. Como voc? demonstraria que o controle de acesso funciona corretamente?
Com testes de sess?o/perfil: usu?rio sem login recebe redirect; Carlos n?o acessa chamado da Mariana (403); funcion?rio n?o altera status (bloqueado); admin consegue alterar status/responder; a??es sem CSRF s?o rejeitadas. Evid?ncias est?o em `TESTES.md`.
