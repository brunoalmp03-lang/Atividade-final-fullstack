# Prompts utilizados

Registro dos principais prompts/solicita??es usados com IA durante o desenvolvimento. Os prompts foram adaptados ao contexto local (XAMPP/PHP 8/MariaDB) e ao andamento do projeto.

## 1. Planejamento
> "Analise os requisitos do AF.pdf. Tenho 120 minutos para desenvolver a aplica??o usando PHP e MySQL. Organize um backlog t?cnico priorizado, identifique depend?ncias, proponha arquitetura simples e crit?rios de aceita??o. N?o escreva c?digo ainda; apresente decis?es e justificativas."

**Uso:** defini??o de escopo MVP, ordem de implementa??o e arquitetura em camadas simples.

## 2. Modelagem
> "Com base nos requisitos aprovados, proponha modelagem relacional MySQL para users 1:N tickets. Justifique tipos, chaves e restri??es. Gere schema.sql e seed seguro com admin, dois funcion?rios e chamados de exemplo, usando dados fict?cios."

**Uso:** cria??o de `database/schema.sql`, `seed.sql` e `seed.php` com `password_hash`.

## 3. Implementa??o incremental
> "Implemente a pr?xima funcionalidade do backlog aprovado em PHP puro + Bootstrap 5. Respeite RS01-RS10, n?o quebre funcionalidades validadas, e explique arquivos alterados e como testar manualmente."

**Uso:** implementa??o por etapas (auth, tickets, painel, admin, filtros/pagina??o, auditoria, lockout).

## 4. Auditoria de seguran?a
> "Atue como auditor de seguran?a de aplica??o web local. Verifique autentica??o, autoriza??o, SQL Injection, XSS, CSRF, IDOR, sess?o e escalonamento de privil?gio. Identifique falhas concretas, arquivos afetados, gravidade e testes locais. N?o altere c?digo at? eu aprovar."

**Uso:** checklist de revis?o antes dos testes; corre??es aplicadas ap?s confirma??o.

## 5. Documenta??o
> "Gere README, PLANEJAMENTO, SEGURANCA, TESTES e PROMPTS refletindo exatamente o que foi implementado e testado. N?o inclua credenciais reais nem afirme testes n?o executados."

**Uso:** consolida??o dos entreg?veis documentais.

## Observa??o

A IA acelerou gera??o e revis?o, mas as decis?es finais e valida??es foram confirmadas por execu??o local e inspe??o de c?digo.
