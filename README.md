# Sistema de Chamados

MVP Full Stack de gerenciamento de chamados de suporte t?cnico, desenvolvido para a Atividade Final de Desenvolvimento Full Stack (2026/2). Aplica??o em **PHP 8 + MySQL/MariaDB + Bootstrap 5**, com autentica??o, autoriza??o por perfil e controles de seguran?a no back-end.

## Requisitos atendidos

- **RF01** Cadastro de funcion?rios com valida??o, e-mail ?nico e perfil p?blico fixo como `funcionario`.
- **RF02** Login/logout com sess?o, regenera??o de ID no login e redirecionamento por perfil.
- **RF03** CRUD de chamados com campos exigidos (t?tulo, descri??o, categoria, prioridade, status, resposta, datas, autor).
- **RF04** Fluxo `Pendente -> Em atendimento -> Resolvido`; apenas admin altera status; funcion?rio edita/exclui apenas pr?prios chamados pendentes.
- **RF05** Painel com indicadores din?micos calculados no banco, respeitando permiss?es.
- **RS01-RS10** Controles de seguran?a implementados (detalhes em `SEGURANCA.md`).

## Desafios adicionais implementados

- Bloqueio tempor?rio ap?s tentativas inv?lidas de login (limite por e-mail/IP em janela de 15 min).
- Registro de auditoria de a??es (`audit_logs`).
- Expira??o de sess?o por inatividade (30 minutos).
- Pesquisa e filtragem de chamados (status, prioridade, categoria, texto).
- Pagina??o da listagem.

## Stack

- PHP 8.0+ (testado em PHP 8.0.19 / XAMPP)
- MySQL/MariaDB (testado em MariaDB 10.4.24 / XAMPP)
- Bootstrap 5.3 (CDN) + Bootstrap Icons
- PDO com prepared statements

## Estrutura

```text
config/           Configura??o da aplica??o
database/         schema.sql, seed.sql, seed.php
public/           Front controller/pages acess?veis pelo navegador
src/
  bootstrap.php   Bootstrap comum
  Database/       Conex?o PDO
  Support/        Sess?o, auth, CSRF, valida??o, auditoria, helpers
  Views/          Templates PHP
docs/             (reservado)
storage/logs/     Logs locais (ignorado conte?do sens?vel)
```

## Instala??o e execu??o (XAMPP)

1. **Pr?-requisitos**: XAMPP com Apache/PHP e MySQL/MariaDB instalados.
2. **Iniciar MySQL** pelo XAMPP Control Panel (ou `C:\xampp\mysql_start.bat`).
3. **Configurar banco**: o padr?o j? est? em `config/app.php`:
   - host `127.0.0.1`, porta `3306`, banco `chamados_db`, usu?rio `root`, senha vazia.
   - Ajuste se seu ambiente for diferente. Veja `.env.example` como refer?ncia.
4. **Criar banco e dados fict?cios**:
   ```powershell
   cd "C:\Users\Aluno\Documents\Default Project"
   C:\xampp\php\php.exe database/seed.php
   ```
   Alternativa manual: importar `database/schema.sql` e depois `database/seed.sql` no phpMyAdmin/MySQL.
5. **Iniciar servidor PHP**:
   ```powershell
   cd "C:\Users\Aluno\Documents\Default Project"
   C:\xampp\php\php.exe -S localhost:8000 -t public
   ```
6. **Acessar**: http://localhost:8000

## Credenciais fict?cias (seed)

| Perfil | Nome | E-mail | Senha |
|---|---|---|---|
| Administrador | Roberto Admin | `roberto@empresa.local` | `Admin@123` |
| Funcion?rio | Carlos Silva | `carlos@empresa.local` | `Func@123` |
| Funcion?rio | Mariana Souza | `mariana@empresa.local` | `Func@123` |

> Dados apenas para ambiente local de avalia??o. N?o usar credenciais reais.

## Scripts SQL

- `database/schema.sql`: cria??o do banco/tabelas, chaves, restri??es, ?ndices.
- `database/seed.sql`: dados fict?cios iniciais (usu?rios e chamados).
- `database/seed.php`: inicializa??o segura via PHP/PDO usando `password_hash()`.

## Testes

Ver `TESTES.md` para checklist do PDF, testes adicionais e evid?ncias. A valida??o individual est? em `VALIDACAO.md`.

## Observa??es de seguran?a

- N?o commitar `.env` com credenciais reais.
- O cadastro p?blico sempre for?a perfil `funcionario`; admin ? criado pelo seed.
- Todas as permiss?es s?o verificadas no back-end.
