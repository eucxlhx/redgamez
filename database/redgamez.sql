SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS redgamez CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE redgamez;

DELIMITER //
DROP PROCEDURE IF EXISTS rg_instalacao_inicial//
CREATE PROCEDURE rg_instalacao_inicial()
instalar: BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
    IF NOT EXISTS (SELECT 1 FROM information_schema.tables WHERE table_schema='redgamez') THEN
CREATE TABLE usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL,
    tipo       ENUM('admin','gerente') NOT NULL DEFAULT 'gerente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE clientes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    telefone   VARCHAR(20)  NOT NULL,
    senha      VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categorias (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(50) NOT NULL UNIQUE,
    descricao VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE games (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    titulo       VARCHAR(100) NOT NULL,
    descricao    TEXT,
    plataforma   ENUM('PC','PS5','Xbox','Switch','Mobile') NOT NULL DEFAULT 'PC',
    preco        DECIMAL(10,2) NOT NULL,
    estoque      INT NOT NULL DEFAULT 0,
    imagem       VARCHAR(255),
    codigo       VARCHAR(30) UNIQUE,
    idade        VARCHAR(24) NOT NULL DEFAULT 'Não informada',
    idiomas      VARCHAR(120) NOT NULL DEFAULT 'Inglês',
    etiquetas    VARCHAR(160) NOT NULL DEFAULT '',
    trailer      VARCHAR(255) NOT NULL DEFAULT '',
    criador      VARCHAR(100) NOT NULL DEFAULT '',
    gameplay     VARCHAR(255) NOT NULL DEFAULT '',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_games_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

CREATE TABLE pedidos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id      INT NOT NULL,
    status          ENUM('pendente','pago','enviado','entregue','cancelado') NOT NULL DEFAULT 'pendente',
    forma_pagamento ENUM('pix','cartao','boleto') NOT NULL DEFAULT 'pix',
    bruto           DECIMAL(10,2) NOT NULL DEFAULT 0,
    promocao        DECIMAL(10,2) NOT NULL DEFAULT 0,
    cupom           DECIMAL(10,2) NOT NULL DEFAULT 0,
    percentual      TINYINT NOT NULL DEFAULT 0,
    total           DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedidos_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

CREATE TABLE itens_pedido (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id      INT NOT NULL,
    game_id        INT NOT NULL,
    quantidade     INT NOT NULL,
    promocao       DECIMAL(10,2) NOT NULL DEFAULT 0,
    cupom          DECIMAL(10,2) NOT NULL DEFAULT 0,
    campanha       VARCHAR(80) NOT NULL DEFAULT '',
    preco_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_itens_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    CONSTRAINT fk_itens_game   FOREIGN KEY (game_id)   REFERENCES games(id)
) ENGINE=InnoDB;

CREATE TABLE tentativas_login (
    email         VARCHAR(150) PRIMARY KEY,
    tentativas    INT NOT NULL DEFAULT 0,
    bloqueado_ate DATETIME NULL
) ENGINE=InnoDB;

INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Admin',        'admin@gamestock.com',   '$2y$10$yjrgoDHKwnKjjYh4Ig65tO1xrVryleCFGW9VcUleHz7JK6X0kc9qG', 'admin'),
('Evandro',      'evandro@gmail.com',     '$2y$10$yjrgoDHKwnKjjYh4Ig65tO1xrVryleCFGW9VcUleHz7JK6X0kc9qG', 'admin'),
('Camila Rocha', 'gerente@gamestock.com', '$2y$10$WktHSIzFPzwodOm1PhsyJ.dwdjM0rUVYfRmWOCur2fY.ndI2qUG.q', 'gerente');

INSERT INTO clientes (nome, email, telefone, senha) VALUES
('Evandro',   'evandro@gmail.com',    '(31) 99812-4455', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G'),
('Larissa Gomes',   'larissa@gmail.com',  '(31) 98741-2210', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G'),
('Rafael Nunes',    'rafael@hotmail.com', '(11) 97455-0318', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G'),
('Bianca Teixeira', 'bianca@gmail.com',   '(21) 99120-7764', '$2y$10$2pXY03MCxitVKhPNB/8QdO6xmGRRAF/GFUdlKy7SykhiLC//.2k0G');

INSERT INTO categorias (nome, descricao) VALUES
('Ação',     'Jogos de combate e muita adrenalina'),
('Aventura', 'Exploração e história'),
('RPG',      'Evolução de personagem, missões e escolhas'),
('Sandbox',  'Mundo aberto para construir e criar'),
('Esportes', 'Futebol, basquete e outros esportes'),
('Corrida',  'Carros e velocidade'),
('Terror',   'Suspense e sobrevivência');

CREATE TABLE favoritos (
    cliente_id INT NOT NULL,
    game_id INT NOT NULL,
    preco_inicial DECIMAL(10,2) NOT NULL,
    PRIMARY KEY(cliente_id, game_id),
    FOREIGN KEY(cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY(game_id) REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE giros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    semana DATE NOT NULL,
    percentual TINYINT UNSIGNED NOT NULL,
    usado_em DATETIME NULL,
    UNIQUE(cliente_id, semana),
    FOREIGN KEY(cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE avaliacoes (
    cliente_id INT NOT NULL,
    game_id INT NOT NULL,
    nota TINYINT UNSIGNED NOT NULL,
    comentario VARCHAR(700) NOT NULL,
    demonstracao TINYINT NOT NULL DEFAULT 0,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(cliente_id, game_id),
    FOREIGN KEY(cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY(game_id) REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categorias(nome) VALUES ('Simulação'),('Puzzle'),('Estratégia');
INSERT INTO games(codigo,titulo,categoria_id,plataforma,preco,estoque,descricao,imagem,idade,idiomas,etiquetas,trailer,criador,gameplay) VALUES
('zelda', 'The Legend of Zelda: Breath of the Wild', '2', 'Switch', '299.99', '9', 'Em Hyrule, cada montanha pode esconder um santuário. Use vento, fogo e magnetismo para inventar o seu caminho.', 'zelda.jpg', '10', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=1rPxiXXxftE', 'Lives do alanzoka', 'https://www.youtube.com/watch?v=_Vy7JvRJ_QU'),
('gow', 'God of War', '1', 'PC', '249.99', '14', 'Kratos e Atreus atravessam os reinos nórdicos para cumprir a última promessa feita à família.', 'gow.jpg', '18', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=K0u_kAWLJOA', 'theRadBrad', 'https://www.youtube.com/watch?v=33-qfXB9NdE'),
('minecraft', 'Minecraft', '4', 'PC', '129.99', '19', 'Construa abrigos bloco a bloco, cultive o que precisa e explore cavernas por conta própria ou com amigos.', 'minecraft.jpg', '14', 'Inglês, Espanhol, Francês, Português', '', 'https://www.youtube.com/watch?v=MmB9b5njVbA', 'Jazzghost', 'https://www.youtube.com/watch?v=KFcSMGCB8Lk'),
('rdr2', 'Red Dead Redemption 2', '2', 'PC', '199.99', '8', 'Acompanhe Arthur Morgan e seu bando enquanto o Velho Oeste cede espaço a um mundo que já não os aceita.', 'rdr2.jpg', '18', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=g-WKpapqVU8', 'theRadBrad', 'https://www.youtube.com/watch?v=GU5vd5Z28UQ'),
('fc25', 'EA SPORTS FC 25', '5', 'PS5', '299.99', '23', 'Monte seu elenco, dispute partidas de futebol e experimente equipes menores no modo Rush.', 'fc25.jpg', 'Livre', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=oJnlaTpbYE8', 'BFordLancer', 'https://www.youtube.com/watch?v=nxgYbuZiEi8'),
('cyberpunk', 'Cyberpunk 2077', '3', 'PC', '149.99', '11', 'Em Night City, uma mercenária ou um mercenário divide a própria mente com uma lenda do rock. Escolha alianças e como enfrentar cada missão.', 'cyberpunk.jpg', '18', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=UnA7tepsc7s', 'Lives do alanzoka', 'https://www.youtube.com/watch?v=bOIAQ4ereJY'),
('elden', 'Elden Ring', '3', 'PS5', '249.99', '16', 'Percorra as Terras Intermédias, experimente combinações de armas e enfrente semideuses em combates exigentes.', 'elden.jpg', '16', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=lNmVhady58w', 'theRadBrad', 'https://www.youtube.com/watch?v=TouU2G9p7vU'),
('gtav', 'Grand Theft Auto V', '1', 'PC', '99.99', '27', 'Planeje golpes com Michael, Franklin e Trevor em Los Santos. Edição Enhanced para PC.', 'gtav.jpg', '18', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=hvoD7ehZPcM', 'BRKsEDU', 'https://www.youtube.com/watch?v=I6-Ar6J_5bg'),
('forza', 'Forza Horizon 5', '6', 'Xbox', '249.90', '6', 'Dispute provas em estradas, dunas e selvas mexicanas no festival Horizon.', 'forza.jpg', 'Livre', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=U3mEOHvSUyw', 'theRadBrad', 'https://www.youtube.com/watch?v=_KtVsiuNY3I'),
('re4', 'Resident Evil 4', '7', 'PC', '89.90', '8', 'No remake de 2023, Leon atravessa um vilarejo hostil para resgatar Ashley. Munição e espaço na maleta exigem planejamento.', 're4.jpg', '18', 'Inglês, Português, Espanhol, Francês', 'Sobrevivência, Ação', 'https://www.youtube.com/watch?v=eR1jueJOXPo', 'Lives do alanzoka', 'https://www.youtube.com/watch?v=dM295KWloeE'),
('hollow', 'Hollow Knight', '2', 'PC', '46.99', '12', 'Desça até Hallownest e descubra novas rotas à medida que domina movimentos e duelos.', 'hollow.jpg', '6', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=Y2amTl5lBYM', 'Cellbit Lives', 'https://www.youtube.com/watch?v=XpqJmbzRs-k'),
('gt7', 'Gran Turismo 7', '6', 'PS5', '299.90', '0', 'Ajuste carros de estrada e competição, conquiste licenças e aperfeiçoe suas voltas na pista.', 'gt7.jpg', 'Livre', 'Inglês, Espanhol, Francês, Português', '', 'https://www.youtube.com/watch?v=oz-O74SmTSQ', 'theRadBrad', 'https://www.youtube.com/watch?v=awcGsNZyOxA'),
('gtaiv', 'Grand Theft Auto IV', '1', 'PC', '79.90', '18', 'Niko Bellic chega a Liberty City em busca de um novo começo. The Complete Edition inclui as duas expansões narrativas.', 'gtaiv.jpg', '18', 'Inglês, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=M80K51DosFo', 'GameRiot', 'https://www.youtube.com/watch?v=3tXkTlPpr5k'),
('lego', 'LEGO Batman: The Videogame', '2', 'PC', '39.90', '15', 'Quebre e reconstrua Gotham em peças LEGO. Batman e Robin combinam trajes e habilidades para resolver desafios em dupla.', 'lego.jpg', '10', 'Inglês, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=Gt_uAXRdzRw', 'packattack04082', 'https://www.youtube.com/watch?v=5NUwi3MSfk0'),
('sims', 'The Sims 4', '8', 'PC', '0', '40', 'Desenhe casas, crie famílias e acompanhe as histórias que nascem de pequenas escolhas do cotidiano. Jogo base gratuito.', 'sims.jpg', '12', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=DL2hlOIf-PM', 'lilsimsie', 'https://www.youtube.com/watch?v=e03vIZds37Q'),
('blue', 'Blue Prince', '9', 'PC', '79.90', '12', 'Escolha os cômodos da mansão de Mount Holly e junte pistas de diferentes dias para encontrar o misterioso quarto 46.', 'blue.jpg', 'Livre', 'Inglês', '', 'https://www.youtube.com/watch?v=iXGTLeogFNM', 'Northernlion', 'https://www.youtube.com/watch?v=-vEjIwS8IQg'),
('silent', 'Silent Hill 2', '7', 'PC', '189.90', '9', 'No remake de 2024, James segue uma carta até uma cidade coberta de névoa, onde cada encontro distorce suas lembranças.', 'silent.jpg', '18', 'Inglês, Português, Espanhol, Francês', 'Terror psicológico, Sobrevivência', 'https://www.youtube.com/watch?v=0JHD_vb4jxE', 'alanzoka', 'https://www.youtube.com/watch?v=D9sxTGlG7hc'),
('alan', 'Alan Wake 2', '7', 'PS5', '179.90', '8', 'Alterne entre a investigação de Saga Anderson e as tentativas de Alan de reescrever sua fuga do Lugar Obscuro.', 'alan.jpg', '18', 'Inglês, Espanhol, Francês, Português', 'Terror psicológico, Investigação', 'https://www.youtube.com/watch?v=MEWgOlTIW4Y', 'theRadBrad', 'https://www.youtube.com/watch?v=A7lPTn_lSTk'),
('alien', 'Alien: Isolation', '7', 'PC', '49.90', '10', 'Amanda Ripley investiga a estação Sevastopol. Ruídos e esconderijos fazem a diferença quando o xenomorfo está por perto.', 'alien.jpg', '18', 'Inglês, Português, Espanhol, Francês', 'Perseguição, Sobrevivência', 'https://www.youtube.com/watch?v=w_eJd42AxM4', 'Markiplier', 'https://www.youtube.com/watch?v=AGR764RSZG8'),
('soma', 'SOMA', '7', 'PC', '38.90', '14', 'Explore uma instalação submersa onde as máquinas fazem perguntas difíceis sobre identidade e consciência.', 'soma.jpg', '16', 'Inglês, Português, Espanhol, Francês', 'Terror psicológico, Ficção científica', 'https://www.youtube.com/watch?v=cO8PLDh8UbE', 'Markiplier', 'https://www.youtube.com/watch?v=yETFY9VqLbY'),
('outlast', 'Outlast', '7', 'PC', '29.90', '16', 'Entre em Mount Massive com uma câmera de visão noturna. Administrar as baterias e saber quando fugir são essenciais.', 'outlast.jpg', '18', 'Inglês, Português, Espanhol, Francês', 'Perseguição, Câmera noturna', 'https://www.youtube.com/watch?v=UUTON8f-YKg', 'alanzoka', 'https://www.youtube.com/watch?v=VekQDLRYiFA'),
('phasmo', 'Phasmophobia', '7', 'PC', '59.90', '20', 'Leve sensores para uma investigação paranormal e cruze as evidências com sua equipe para identificar o fantasma.', 'phasmo.jpg', '12', 'Inglês, Português, Espanhol, Francês', 'Cooperativo, Investigação', 'https://www.youtube.com/watch?v=j80BIkpWr_0', 'Lives do alanzoka', 'https://www.youtube.com/watch?v=Ec5S1OnJW9Q'),
('little', 'Little Nightmares', '7', 'PC', '45.90', '13', 'Ajude Six a atravessar A Bocarra usando o cenário para resolver enigmas e escapar de criaturas gigantescas.', 'little.jpg', '14', 'Inglês, Português, Espanhol, Francês', 'Perseguição, Puzzles', 'https://www.youtube.com/watch?v=Cwocr9ZOzec', 'theRadBrad', 'https://www.youtube.com/watch?v=Bb38cdTnQSw'),
('amnesia', 'Amnesia: The Bunker', '7', 'PC', '69.90', '9', 'Em um bunker da Primeira Guerra, procure combustível para o gerador enquanto uma criatura rastreia seus passos.', 'amnesia.jpg', '16', 'Inglês, Português, Espanhol, Francês', 'Sobrevivência, Perseguição', 'https://www.youtube.com/watch?v=qDYgPMxkLzo', 'Markiplier', 'https://www.youtube.com/watch?v=1U_WL74lV_s'),
('deadspace', 'Dead Space', '7', 'PC', '159.90', '7', 'No remake de 2023, Isaac Clarke usa ferramentas de engenharia para sobreviver a bordo da USG Ishimura.', 'deadspace.jpg', '18', 'Inglês, Português, Espanhol, Francês', 'Sobrevivência, Ficção científica', 'https://www.youtube.com/watch?v=ctQl9wa3ydE', 'theRadBrad', 'https://www.youtube.com/watch?v=fC3xEE2TqbQ'),
('portal', 'Portal 2', '9', 'PC', '32.90', '16', 'Conecte superfícies com portais e use impulso, lasers e géis. A campanha cooperativa tem câmaras próprias.', 'portal.jpg', '12', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=tax4e4hBBZc', 'Coisa de Nerd', 'https://www.youtube.com/watch?v=Cyy5dXdZScA'),
('stardew', 'Stardew Valley', '8', 'PC', '24.90', '28', 'Transforme uma fazenda herdada em casa, conheça os moradores e escolha o ritmo das suas colheitas.', 'stardew.jpg', '12', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=ot7uXNQskhs', 'Gab Smolders', 'https://www.youtube.com/watch?v=CiohAepJp1I'),
('hades', 'Hades', '1', 'PC', '64.90', '17', 'Zagreu combina dádivas dos deuses e novas armas a cada tentativa de escapar do submundo.', 'hades.jpg', '14', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=Bz8l935Bv0Y', 'Haelian', 'https://www.youtube.com/watch?v=rTOpomrF8JA'),
('ittakes', 'It Takes Two', '2', 'PC', '99.90', '12', 'Dois jogadores controlam Cody e May em uma aventura cooperativa em que os desafios mudam a cada capítulo.', 'ittakes.jpg', '12', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=ohClxMmNLQQ', 'Lives do alanzoka', 'https://www.youtube.com/watch?v=MfSjpfFquA0'),
('outer', 'Outer Wilds', '2', 'PC', '69.90', '11', 'Investigue ruínas e fenômenos de um sistema solar preso em um ciclo. Conhecimento é a ferramenta para avançar.', 'outer.jpg', '10', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=ZKJUMMCJvGM', 'Felps LIVE', 'https://www.youtube.com/watch?v=dfafVWclgQM'),
('balatro', 'Balatro', '10', 'Mobile', '49.90', '14', 'Combine mãos de pôquer e efeitos de curingas para alcançar pontuações cada vez maiores.', 'balatro.jpg', 'Livre', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=VUyP21iQ_-g', 'Northernlion', 'https://www.youtube.com/watch?v=UrWpD2fZgHo'),
('clair', 'Clair Obscur: Expedition 33', '3', 'PC', '169.90', '8', 'A Expedição 33 parte para deter a Artífice. Combine decisões por turno com esquivas e aparos em tempo real.', 'clair.jpg', '16', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=wWGIakhqr5g', 'alanzoka', 'https://www.youtube.com/watch?v=uV7RIUswiss'),
('hades2', 'Hades II', '1', 'PC', '99.90', '12', 'Melínoe combina feitiçaria e armas noturnas em sua jornada contra Cronos.', 'hades2.jpg', '14', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=U8lJRcUeEMs', 'Haelian', 'https://www.youtube.com/watch?v=VV8HVXJU0vo'),
('bg3', 'Baldur''s Gate 3', '3', 'PC', '199.90', '13', 'Reúna um grupo, role os dados e escolha como lidar com um parasita que ameaça transformar os personagens.', 'bg3.jpg', '16', 'Inglês, Português, Espanhol, Francês', '', 'https://www.youtube.com/watch?v=XuCfkgaaa08', 'CohhCarnage', 'https://www.youtube.com/watch?v=w9XuRZzKiwM');

INSERT INTO pedidos (cliente_id, status, forma_pagamento, total, bruto, created_at) VALUES
(1, 'entregue',  'pix',    229.98, 229.98, '2026-06-14 10:22:00'),
(2, 'entregue',  'cartao', 249.99, 249.99, '2026-07-03 19:40:00'),
(3, 'entregue',  'cartao', 599.98, 599.98, '2026-08-21 15:05:00'),
(1, 'enviado',   'pix',    346.98, 346.98, '2026-09-09 11:47:00'),
(4, 'pago',      'boleto', 399.98, 399.98, '2026-10-15 08:30:00'),
(2, 'cancelado', 'pix',    199.99, 199.99, '2026-10-28 21:12:00'),
(3, 'pendente',  'pix',    249.90, 249.90, '2026-11-12 16:55:00'),
(4, 'pago',      'cartao', 449.97, 449.97, '2026-11-18 13:20:00');

INSERT INTO itens_pedido (pedido_id, game_id, quantidade, preco_unitario) VALUES
(1, 8,  1,  99.99),
(1, 3,  1, 129.99),
(2, 7,  1, 249.99),
(3, 5,  2, 299.99),
(4, 1,  1, 299.99),
(4, 11, 1,  46.99),
(5, 2,  1, 249.99),
(5, 6,  1, 149.99),
(6, 4,  1, 199.99),
(7, 9,  1, 249.90),
(8, 7,  1, 249.99),
(8, 8,  2,  99.99);

INSERT INTO avaliacoes(cliente_id,game_id,nota,comentario,demonstracao) VALUES
(1,3,5,'Gostei de construir uma base e explorar as cavernas com calma.',1),
(2,7,4,'Aprender o tempo dos aparos foi a melhor parte dos duelos.',1);

    ELSEIF (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema='redgamez' AND table_name IN ('usuarios','clientes','games','pedidos','itens_pedido','favoritos','giros','avaliacoes')) <> 8
        OR NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema='redgamez' AND table_name='games' AND column_name='codigo') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Estrutura incompatível com a instalação RedGamez.';
    END IF;

    CREATE TABLE IF NOT EXISTS comentarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        game_id INT NOT NULL,
        cliente_id INT NULL,
        amostra VARCHAR(50) UNIQUE,
        apelido VARCHAR(60) NULL,
        texto VARCHAR(700) NOT NULL,
        atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE (game_id, cliente_id),
        FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE,
        FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    START TRANSACTION;
    IF EXISTS (SELECT 1 FROM clientes WHERE id=1 AND nome='Evandro' AND email='pedro@gmail.com') THEN
        IF EXISTS (SELECT 1 FROM clientes WHERE id<>1 AND email='evandro@gmail.com') THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='O novo e-mail já pertence a outro cliente. Revise o cadastro antes de atualizar.';
        END IF;
        UPDATE clientes SET email='evandro@gmail.com' WHERE id=1;
    END IF;

    INSERT INTO comentarios(game_id, amostra, apelido, texto)
    SELECT g.id, amostra.chave, amostra.apelido, amostra.texto
    FROM (

        SELECT 'zelda' AS codigo, 'zelda-1' AS chave, 'Lia Nunes' AS apelido, 'Entrei num santuário para fazer só um puzzle e saí com vontade de testar a mesma ideia do lado de fora.' AS texto
        UNION ALL
        SELECT 'zelda' AS codigo, 'zelda-2' AS chave, 'Tom Viana' AS apelido, 'O melhor pra mim foi desligar os marcadores e escolher uma montanha no horizonte.' AS texto
        UNION ALL
        SELECT 'gow' AS codigo, 'gow-1' AS chave, 'Nina Alves' AS apelido, 'Achei que ia jogar pelo machado, mas acabei diminuindo o passo para ouvir as conversas no barco.' AS texto
        UNION ALL
        SELECT 'gow' AS codigo, 'gow-2' AS chave, 'Ravi Dias' AS apelido, 'Voltar a uma área antiga com uma habilidade nova me fez reparar em detalhes que tinham passado batido.' AS texto
        UNION ALL
        SELECT 'minecraft' AS codigo, 'minecraft-1' AS chave, 'Lu Salles' AS apelido, 'O primeiro andar da minha casa ficou torto. Gostei tanto que fiz o resto da vila daquele jeito.' AS texto
        UNION ALL
        SELECT 'minecraft' AS codigo, 'minecraft-2' AS chave, 'Lia Nunes' AS apelido, 'Em dupla, a gente sempre divide as tarefas: eu procuro minério e meu amigo aparece com mais três galinhas.' AS texto
        UNION ALL
        SELECT 'rdr2' AS codigo, 'rdr2-1' AS chave, 'Ana Vale' AS apelido, 'Às vezes eu voltava ao acampamento só para ver quem estava conversando perto da fogueira.' AS texto
        UNION ALL
        SELECT 'rdr2' AS codigo, 'rdr2-2' AS chave, 'Nina Alves' AS apelido, 'O começo é lento para o meu gosto, mas atravessar o mapa a cavalo ouvindo a chuva acabou sendo minha parte favorita.' AS texto
        UNION ALL
        SELECT 'fc25' AS codigo, 'fc25-1' AS chave, 'Caio Reis' AS apelido, 'Fui testar o Rush sem conhecer ninguém e gostei de como cada passe faz diferença no campo menor.' AS texto
        UNION ALL
        SELECT 'fc25' AS codigo, 'fc25-2' AS chave, 'Lu Salles' AS apelido, 'Prefiro montar um elenco modesto no modo carreira. Ganhar de um time grande assim é outra história.' AS texto
        UNION ALL
        SELECT 'cyberpunk' AS codigo, 'cyberpunk-1' AS chave, 'Davi Melo' AS apelido, 'A melhor missão da minha noite foi uma secundária que aceitei no caminho de volta. Night City me distrai fácil.' AS texto
        UNION ALL
        SELECT 'cyberpunk' AS codigo, 'cyberpunk-2' AS chave, 'Ana Vale' AS apelido, 'Troquei o tiroteio por invasões rápidas e comecei a procurar câmeras antes de entrar em qualquer sala.' AS texto
        UNION ALL
        SELECT 'elden' AS codigo, 'elden-1' AS chave, 'Bia Ramos' AS apelido, 'Depois de insistir demais num chefe, fui explorar e achei uma arma que mudou meu jeito de jogar.' AS texto
        UNION ALL
        SELECT 'elden' AS codigo, 'elden-2' AS chave, 'Caio Reis' AS apelido, 'Marcar no mapa onde achei uma porta fechada me salvou de ficar rodando em círculos.' AS texto
        UNION ALL
        SELECT 'gtav' AS codigo, 'gtav-1' AS chave, 'Leo Moura' AS apelido, 'A troca de personagem no meio dos golpes ainda é a parte que mais gosto de jogar.' AS texto
        UNION ALL
        SELECT 'gtav' AS codigo, 'gtav-2' AS chave, 'Davi Melo' AS apelido, 'Vim pela campanha e fiquei dando voltas em Los Santos só para ouvir o rádio.' AS texto
        UNION ALL
        SELECT 'forza' AS codigo, 'forza-1' AS chave, 'Iara Luz' AS apelido, 'Passei mais tempo acertando a cor do carro do que escolhendo a prova. No fim, até as fotos ficaram boas.' AS texto
        UNION ALL
        SELECT 'forza' AS codigo, 'forza-2' AS chave, 'Bia Ramos' AS apelido, 'Gosto de alternar entre asfalto e terra. É a forma mais rápida de sentir a diferença entre os carros.' AS texto
        UNION ALL
        SELECT 're4' AS codigo, 're4-1' AS chave, 'Tom Viana' AS apelido, 'Achei que organizar a maleta ia ser chato. Quando consegui encaixar a espingarda, virou um jogo à parte.' AS texto
        UNION ALL
        SELECT 're4' AS codigo, 're4-2' AS chave, 'Leo Moura' AS apelido, 'O primeiro confronto na vila me ensinou a procurar uma saída antes de gastar toda a munição.' AS texto
        UNION ALL
        SELECT 'hollow' AS codigo, 'hollow-1' AS chave, 'Ravi Dias' AS apelido, 'Voltei a uma área antiga com um movimento novo e finalmente entendi para que servia aquele corredor.' AS texto
        UNION ALL
        SELECT 'hollow' AS codigo, 'hollow-2' AS chave, 'Iara Luz' AS apelido, 'O som do cartógrafo foi o maior alívio da minha primeira exploração.' AS texto
        UNION ALL
        SELECT 'gt7' AS codigo, 'gt7-1' AS chave, 'Lia Nunes' AS apelido, 'O teste de licença me fez perceber quanto tempo eu perdia freando tarde.' AS texto
        UNION ALL
        SELECT 'gt7' AS codigo, 'gt7-2' AS chave, 'Tom Viana' AS apelido, 'No começo eu só queria colecionar carros. Agora repito a mesma pista tentando melhorar uma curva.' AS texto
        UNION ALL
        SELECT 'gtaiv' AS codigo, 'gtaiv-1' AS chave, 'Nina Alves' AS apelido, 'Liberty City ficou na memória pelas conversas do Niko no carro, até nos trajetos curtos.' AS texto
        UNION ALL
        SELECT 'gtaiv' AS codigo, 'gtaiv-2' AS chave, 'Ravi Dias' AS apelido, 'Os carros pesados me pegaram de surpresa. Depois de algumas missões, comecei a gostar dessa direção.' AS texto
        UNION ALL
        SELECT 'lego' AS codigo, 'lego-1' AS chave, 'Lu Salles' AS apelido, 'Jogar em dupla e descobrir qual traje resolve cada obstáculo foi mais divertido do que tentar pegar todas as peças.' AS texto
        UNION ALL
        SELECT 'lego' AS codigo, 'lego-2' AS chave, 'Lia Nunes' AS apelido, 'Gostei de voltar às fases com personagens diferentes para abrir os caminhos que tinham ficado para trás.' AS texto
        UNION ALL
        SELECT 'sims' AS codigo, 'sims-1' AS chave, 'Ana Vale' AS apelido, 'Montei uma cozinha linda e esqueci a porta. Meus Sims fizeram questão de me avisar.' AS texto
        UNION ALL
        SELECT 'sims' AS codigo, 'sims-2' AS chave, 'Nina Alves' AS apelido, 'Entrei para construir uma casa pequena e acabei inventando a história inteira da família.' AS texto
        UNION ALL
        SELECT 'blue' AS codigo, 'blue-1' AS chave, 'Caio Reis' AS apelido, 'No terceiro dia peguei papel e caneta. Uma pista de outro cômodo finalmente fez sentido.' AS texto
        UNION ALL
        SELECT 'blue' AS codigo, 'blue-2' AS chave, 'Lu Salles' AS apelido, 'Escolher uma sala sem saber se vou conseguir voltar nela é o que me faz querer tentar só mais um dia.' AS texto
        UNION ALL
        SELECT 'silent' AS codigo, 'silent-1' AS chave, 'Davi Melo' AS apelido, 'O rádio começou a chiar e eu já estava andando mais devagar, antes de ver qualquer coisa.' AS texto
        UNION ALL
        SELECT 'silent' AS codigo, 'silent-2' AS chave, 'Ana Vale' AS apelido, 'Os enigmas dos apartamentos foram meu ponto favorito. A névoa muda até a sensação de voltar pelo mesmo caminho.' AS texto
        UNION ALL
        SELECT 'alan' AS codigo, 'alan-1' AS chave, 'Bia Ramos' AS apelido, 'Achei muito bom parar no quadro da Saga para reorganizar pistas antes de voltar à investigação.' AS texto
        UNION ALL
        SELECT 'alan' AS codigo, 'alan-2' AS chave, 'Caio Reis' AS apelido, 'Quando a narrativa muda de personagem, eu sempre quero descobrir como os dois lados vão se encontrar.' AS texto
        UNION ALL
        SELECT 'alien' AS codigo, 'alien-1' AS chave, 'Leo Moura' AS apelido, 'Passei um tempão dentro de um armário e acabei percebendo que o som ajudava mais do que o mapa.' AS texto
        UNION ALL
        SELECT 'alien' AS codigo, 'alien-2' AS chave, 'Davi Melo' AS apelido, 'Gostei de como uma distração pode abrir caminho. Correr sem pensar quase nunca deu certo comigo.' AS texto
        UNION ALL
        SELECT 'soma' AS codigo, 'soma-1' AS chave, 'Iara Luz' AS apelido, 'Terminei uma conversa e fiquei parada no corredor pensando no que tinha acabado de ouvir.' AS texto
        UNION ALL
        SELECT 'soma' AS codigo, 'soma-2' AS chave, 'Bia Ramos' AS apelido, 'O fundo do mar já me deixava desconfortável. O silêncio entre as salas fez o resto.' AS texto
        UNION ALL
        SELECT 'outlast' AS codigo, 'outlast-1' AS chave, 'Tom Viana' AS apelido, 'A minha bateria acabou na pior hora possível. Depois disso comecei a usar a câmera com bem mais cuidado.' AS texto
        UNION ALL
        SELECT 'outlast' AS codigo, 'outlast-2' AS chave, 'Leo Moura' AS apelido, 'Aprender onde me esconder foi tão importante quanto descobrir por onde seguir.' AS texto
        UNION ALL
        SELECT 'phasmo' AS codigo, 'phasmo-1' AS chave, 'Ravi Dias' AS apelido, 'Minha dupla jurou que tinha ouvido a porta e eu estava em outro andar. Comparar as pistas virou a melhor parte.' AS texto
        UNION ALL
        SELECT 'phasmo' AS codigo, 'phasmo-2' AS chave, 'Iara Luz' AS apelido, 'Gosto de montar o equipamento com calma. É quando o rádio fica em silêncio que começo a ficar nervosa.' AS texto
        UNION ALL
        SELECT 'little' AS codigo, 'little-1' AS chave, 'Lia Nunes' AS apelido, 'O tamanho dos móveis já conta uma história. Achei incrível como uma cozinha comum pode parecer tão ameaçadora.' AS texto
        UNION ALL
        SELECT 'little' AS codigo, 'little-2' AS chave, 'Tom Viana' AS apelido, 'Voltei para observar o cenário depois de fugir. Durante a perseguição eu mal tinha visto os detalhes.' AS texto
        UNION ALL
        SELECT 'amnesia' AS codigo, 'amnesia-1' AS chave, 'Nina Alves' AS apelido, 'Ouvir o gerador desligar no meio da exploração me fez repensar cada ida ao depósito.' AS texto
        UNION ALL
        SELECT 'amnesia' AS codigo, 'amnesia-2' AS chave, 'Ravi Dias' AS apelido, 'Achei boa a liberdade para resolver um obstáculo. Minha solução quase sempre fazia barulho demais.' AS texto
        UNION ALL
        SELECT 'deadspace' AS codigo, 'deadspace-1' AS chave, 'Lu Salles' AS apelido, 'Comecei a mirar nos braços das criaturas e o combate mudou completamente para mim.' AS texto
        UNION ALL
        SELECT 'deadspace' AS codigo, 'deadspace-2' AS chave, 'Lia Nunes' AS apelido, 'O barulho da nave me fez conferir corredores vazios várias vezes. Joguei de fone e valeu a pena.' AS texto
        UNION ALL
        SELECT 'portal' AS codigo, 'portal-1' AS chave, 'Ana Vale' AS apelido, 'Resolvi uma câmara por acidente e tive que repetir para entender por que os portais tinham funcionado.' AS texto
        UNION ALL
        SELECT 'portal' AS codigo, 'portal-2' AS chave, 'Nina Alves' AS apelido, 'O cooperativo rendeu nossas melhores discussões sobre quem devia apertar o botão primeiro.' AS texto
        UNION ALL
        SELECT 'stardew' AS codigo, 'stardew-1' AS chave, 'Caio Reis' AS apelido, 'Eu ia só regar a plantação e terminei a tarde pescando. Gosto de poder mudar de plano assim.' AS texto
        UNION ALL
        SELECT 'stardew' AS codigo, 'stardew-2' AS chave, 'Lu Salles' AS apelido, 'No primeiro verão eu quis plantar de tudo. No seguinte deixei espaço para caminhar olhando a fazenda.' AS texto
        UNION ALL
        SELECT 'hades' AS codigo, 'hades-1' AS chave, 'Davi Melo' AS apelido, 'Perder uma tentativa ficou mais fácil quando descobri que sempre havia uma conversa nova em casa.' AS texto
        UNION ALL
        SELECT 'hades' AS codigo, 'hades-2' AS chave, 'Ana Vale' AS apelido, 'Uma dádiva que escolhi sem muita fé acabou combinando perfeitamente com a arma daquela corrida.' AS texto
        UNION ALL
        SELECT 'ittakes' AS codigo, 'ittakes-1' AS chave, 'Bia Ramos' AS apelido, 'Eu e minha dupla trocamos de função mentalmente tantas vezes que até errar o puzzle ficou engraçado.' AS texto
        UNION ALL
        SELECT 'ittakes' AS codigo, 'ittakes-2' AS chave, 'Caio Reis' AS apelido, 'Adorei que uma mecânica some antes de cansar. Cada capítulo parece ter uma ideia que é só dele.' AS texto
        UNION ALL
        SELECT 'outer' AS codigo, 'outer-1' AS chave, 'Leo Moura' AS apelido, 'Levar uma pista de um planeta para outro e perceber a conexão foi meu momento favorito.' AS texto
        UNION ALL
        SELECT 'outer' AS codigo, 'outer-2' AS chave, 'Davi Melo' AS apelido, 'Quanto menos eu consultava guias, mais vontade dava de voltar à nave e testar uma hipótese.' AS texto
        UNION ALL
        SELECT 'balatro' AS codigo, 'balatro-1' AS chave, 'Iara Luz' AS apelido, 'Comprei um curinga por impulso e passei a montar mãos que eu nem tentava antes.' AS texto
        UNION ALL
        SELECT 'balatro' AS codigo, 'balatro-2' AS chave, 'Bia Ramos' AS apelido, 'Eu anotaria a hora antes de começar. Aqui a última rodada vira facilmente mais umas cinco.' AS texto
        UNION ALL
        SELECT 'clair' AS codigo, 'clair-1' AS chave, 'Tom Viana' AS apelido, 'Eu gostava dos turnos, mas foram os aparos que me fizeram prestar atenção em cada inimigo.' AS texto
        UNION ALL
        SELECT 'clair' AS codigo, 'clair-2' AS chave, 'Leo Moura' AS apelido, 'A trilha me fez ficar alguns minutos a mais numa área mesmo depois de terminar a exploração.' AS texto
        UNION ALL
        SELECT 'hades2' AS codigo, 'hades2-1' AS chave, 'Ravi Dias' AS apelido, 'Aprender a carregar um feitiço mudou a distância que eu mantinha dos inimigos.' AS texto
        UNION ALL
        SELECT 'hades2' AS codigo, 'hades2-2' AS chave, 'Iara Luz' AS apelido, 'A melhor parte para mim é voltar de uma tentativa com uma ideia de combinação para a próxima.' AS texto
        UNION ALL
        SELECT 'bg3' AS codigo, 'bg3-1' AS chave, 'Lia Nunes' AS apelido, 'O dado falhou numa conversa e decidi continuar. A confusão que veio depois foi melhor do que meu plano.' AS texto
        UNION ALL
        SELECT 'bg3' AS codigo, 'bg3-2' AS chave, 'Tom Viana' AS apelido, 'Adorei comparar minha solução de uma missão com a de um amigo. Parecia que tínhamos jogado aventuras diferentes.' AS texto
    ) amostra JOIN games g ON g.codigo=amostra.codigo
    ON DUPLICATE KEY UPDATE comentarios.id=comentarios.id;
    COMMIT;
END//
DELIMITER ;
CALL rg_instalacao_inicial();
DROP PROCEDURE rg_instalacao_inicial;
