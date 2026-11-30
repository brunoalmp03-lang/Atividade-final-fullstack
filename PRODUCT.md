# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

PHP 8 + MySQL/MariaDB + Bootstrap 5 (XAMPP local). Escolha confirmada pelo usuário para atender ao enunciado da AF.

## Users

- **Funcionário (usuário primário interno):** colaborador da empresa que precisa registrar e acompanhar problemas técnicos no dia a dia. Em situação de trabalho, quer abrir um chamado rapidamente, saber seu status e consultar respostas.
- **Administrador de suporte técnico:** responsável por triagem e atendimento. Precisa ver todos os chamados, identificar autores, mudar status, responder e remover chamados quando necessário.

## Product Purpose

Sistema interno de gerenciamento de chamados de suporte técnico (MVP). Substitui solicitações por mensagens, centralizando abertura, acompanhamento e resolução. Sucesso significa: usuários autenticados conseguem executar apenas ações permitidas ao seu perfil, com dados protegidos e fluxo de atendimento rastreável.

## Positioning

MVP interno focado em operação segura: controle de acesso no back-end, trilha clara de status e permissões por perfil, em vez de apenas uma interface de CRUD.

## Operating Context

Uso interno em rede/ambiente corporativo, acessado via navegador. Fluxo principal: funcionário abre chamado; admin acompanha fila, coloca em atendimento, responde e resolve. Ambiente de desenvolvimento/execução local: XAMPP (Apache/PHP + MySQL/MariaDB).

## Capabilities and Constraints

- Cadastro público cria apenas perfil funcionário; e-mail único; senha com confirmação.
- Login/logout com sessão autenticada e redirecionamento por perfil.
- Chamados: título, descrição, categoria (hardware, software, rede, outros), prioridade (baixa, média, alta), status, resposta do admin, data abertura, responsável.
- Fluxo: Pendente -> Em atendimento -> Resolvido. Apenas admin altera status. Funcionário edita/exclui apenas chamados próprios pendentes.
- Painel com indicadores dinâmicos por permissão.
- Segurança obrigatória RS01-RS10 conforme AF.pdf.
- Banco relacional MySQL com `users (1:N) tickets`, scripts de criação e inicialização com dados fictícios (Roberto admin; Carlos e Mariana funcionários).
- Entregáveis: código, SQL, README, PLANEJAMENTO, SEGURANCA, TESTES, PROMPTS, histórico Git. Documentação deve refletir implementação/testes reais. Sem credenciais reais/arquivos sensíveis no repositório.
- Prazo/referência: atividade de 2 horas; MVP funcional priorizado sobre sofisticação visual.

## Brand Commitments

- Nome exibido: **Sistema de Chamados**.
- Interface com **Bootstrap 5** e qualidade visual orientada por **Impeccable**.
- Tom claro, profissional e operacional.

## Evidence on Hand

- Requisitos: `C:\Users\Aluno\Downloads\AF.pdf` (fornecido pelo usuário).
- Dados fictícios exigidos pelo checklist: Carlos (funcionário), Mariana (funcionário), Roberto (administrador).
- Ausências: não há logo, identidade visual corporativa, depoimentos, métricas reais ou integração externa; não inventar.

## Product Principles

1. **Segurança antes de conveniência**: toda permissão é validada no servidor; a UI não é fronteira de segurança.
2. **Rastreabilidade clara**: status, autor, datas e resposta tornam o atendimento compreensível.
3. **MVP completo e verificável**: funcionalidades obrigatórias funcionando e testadas superam acabamento visual supérfluo.
4. **Simplicidade operacional**: fluxos curtos e visíveis para funcionário e administrador.
5. **Transparência técnica**: decisões, riscos e testes documentados fielmente.

## Accessibility & Inclusion

- Interface web responsiva com Bootstrap 5, HTML semântico, labels de formulário, foco visível, contraste adequado e mensagens de erro compreensíveis em português.
- Não há requisito formal WCAG especificado no PDF; adotar boas práticas básicas de acessibilidade.
