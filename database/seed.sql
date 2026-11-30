-- seed.sql (senha fictícias: Roberto Admin@123, Carlos/Mariana Func@123)
USE chamados_db;
INSERT INTO users (nome,email,password_hash,perfil) VALUES
('Roberto Admin','roberto@empresa.local','$2y$10$oMzhWZ7kZuJNo/aZnwm8HuwZoUDVZJI6x0C903.nH./g1Sy047R.a','admin'),
('Carlos Silva','carlos@empresa.local','$2y$10$ZjydUEtYvGg.tv0mEHCdEuxoJxZJMBM8XDHdQS5acwd9C1oRTwQ5G','funcionario'),
('Mariana Souza','mariana@empresa.local','$2y$10$ZjydUEtYvGg.tv0mEHCdEuxoJxZJMBM8XDHdQS5acwd9C1oRTwQ5G','funcionario');

INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade,status,resposta,created_at,updated_at) VALUES
(2,'Impressora indisponível','Impressora do setor financeiro não imprime desde ontem.','hardware','alta','pendente',NULL,'2026-11-20 09:10:00','2026-11-20 09:10:00'),
(2,'Computador lento','Estação demora para iniciar e abrir aplicativos.','hardware','media','em_atendimento','Estamos verificando uso de disco e memória.','2026-11-21 14:30:00','2026-11-21 14:30:00'),
(3,'Falha de conexão','Quedas intermitentes de rede no notebook.','rede','media','em_atendimento','Equipe de rede coletou logs para análise.','2026-11-22 08:45:00','2026-11-22 08:45:00'),
(3,'Instalação de software','Solicito instalação do editor de planilhas atualizado.','software','baixa','resolvido','Software instalado e validado com a usuária.','2026-11-23 11:00:00','2026-11-23 11:00:00'),
(2,'Erro no sistema interno','Mensagem de erro ao salvar relatório.','software','alta','pendente',NULL,'2026-11-24 16:20:00','2026-11-24 16:20:00');
