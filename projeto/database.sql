-- database: :memory:
CREATE TABLE User (
    nif NUMERIC(9),
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    nTelefone VARCHAR(13) NOT NULL,
    fotoPerfil text,
    passwd VARCHAR(255) NOT NULL, -- Ter em conta que deve ser encriptada
    tipo VARCHAR(10),
    
    CONSTRAINT Pk_User PRIMARY KEY(nif, tipo),

    CONSTRAINT ck_tipo
        CHECK (tipo = "Condutor" OR tipo = "Passageiro"),

    CONSTRAINT ck_email 
        CHECK (email LIKE '%@%'),

    CONSTRAINT ck_num_telefone
        CHECK (nTelefone LIKE '+____________')
);

CREATE TABLE Condutor (
    nifCondutor NUMERIC(9),
    matriculaCarro VARCHAR(8) UNIQUE,
    matriculaNormalizada VARCHAR(6),
    marcaCarro VARCHAR(100) NOT NULL,
    modeloCarro VARCHAR(100) NOT NULL,
    corCarro VARCHAR(20) NOT NULL,

    CONSTRAINT Pk_condutor PRIMARY KEY (nifCondutor, matriculaNormalizada),

    CONSTRAINT ck_matricula
        CHECK (matriculaCarro LIKE '__-__-__' OR matriculaCarro LIKE '__ __ __'),

    CONSTRAINT Fk_User_Condutor
        FOREIGN KEY (nifCondutor) REFERENCES User(nif) ON DELETE CASCADE
);

CREATE TABLE Viagem (
    id INT AUTO_INCREMENT,
    preco NUMERIC(10) NOT NULL,
    nifCondutor NUMERIC(9),
    -- ORIGEM --
    ruaOrigem VARCHAR(255) NOT NULL,
    localidadeOrigem VARCHAR(255) NOT NULL,
    numeroOrigem VARCHAR(5),
    -- DESTINO --
    ruaDestino VARCHAR(255) NOT NULL,
    localidadeDestino VARCHAR(255) NOT NULL,
    numeroDestino VARCHAR(5),
    -- FASE 3 --
    longitudeOrigem DECIMAL(10, 6),
    latitudeOrigem DECIMAL(10, 6),

    longitudeDestino DECIMAL(10, 6),
    latitudeDestino DECIMAL(10, 6),
    -- ----------
    
    nLugares NUMERIC(2) NOT NULL,
    dataHora datetime NOT NULL,

    CONSTRAINT Pk_Viagem PRIMARY KEY(id),

    CONSTRAINT Fk_Condutor_Viagem
        FOREIGN KEY (nifCondutor) REFERENCES User(nif)
);

CREATE TABLE Reserva (
    nifPassageiro NUMERIC(9),
    idViagem INT,
    avaliacao NUMERIC(1),
    comentario VARCHAR(1000),
    nLugares NUMERIC(2) NOT NULL,

    CONSTRAINT pk_Reserva PRIMARY KEY (nifPassageiro, idViagem),

    CONSTRAINT ck_avaliacao 
        CHECK (avaliacao BETWEEN 0 AND 5),
    
    CONSTRAINT Fk_User_Reserva
        FOREIGN KEY (nifPassageiro) REFERENCES User(nif) ON DELETE CASCADE,

    CONSTRAINT Fk_User_Viagem
        FOREIGN KEY (idViagem) REFERENCES Viagem(id) ON DELETE CASCADE   
);

CREATE TABLE Chat (
    id INT AUTO_INCREMENT,
    idViagem INT,
    nifPassageiro NUMERIC(9),
    nifCondutor NUMERIC(9),
    mensagem text NOT NULL,
    dataHora datetime NOT NULL,
    nifAutor NUMERIC(9) NOT NULL,
    vista BOOLEAN NOT NULL,

    CONSTRAINT PK_Chat PRIMARY KEY (id),

    CONSTRAINT Fk_Chat_Passageiro
        FOREIGN KEY (nifPassageiro) REFERENCES User(nif),

    CONSTRAINT Fk_Chat_Condutor
        FOREIGN KEY (nifCondutor) REFERENCES User(nif),

    CONSTRAINT Fk_Chat_Autor
        FOREIGN KEY (nifAutor) REFERENCES User(nif),
    
    CONSTRAINT Fk_Chat_Viagem
        FOREIGN KEY (idViagem) REFERENCES Viagem(id) ON DELETE CASCADE
);

CREATE TABLE Contactenos (
    id INT(9) AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    assunto VARCHAR(25) NOT NULL,
    subassunto VARCHAR(100),
    mensagem text NOT NULL,

    CONSTRAINT PK_Contactenos PRIMARY KEY (id),

    CONSTRAINT ck_Cemail 
        CHECK (email LIKE '%@%')
);

CREATE TABLE Notificacao(
    id INT AUTO_INCREMENT,
    nifPassageiro NUMERIC(9),
    nifCondutor NUMERIC(9),
    idViagem INT,
    dataHora datetime NOT NULL,
    updated BOOLEAN NOT NULL,

    CONSTRAINT PK_Notificacao PRIMARY KEY (id),

    CONSTRAINT Fk_Notificacao_Passageiro
        FOREIGN KEY (nifPassageiro) REFERENCES User(nif),

    CONSTRAINT Fk_Notificacao_Condutor
        FOREIGN KEY (nifCondutor) REFERENCES User(nif),

    CONSTRAINT Fk_Notificacao_Viagem
        FOREIGN KEY (idViagem) REFERENCES Viagem(id) ON DELETE CASCADE
);



INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo)
VALUES (123456789, "Leonor Leal", "leonorleal13@gmail.com", "+351999999999", "123456789Passageiro.jpeg", "12345678", "Passageiro"),
        (987654321, "Vasco Nunes", "assemblagem@gmail.com", "+351111111111", "987654321Passageiro.jpeg", "12345678", "Passageiro"),
        (123459876, "Sara Santos", "miau122@gmail.com", "+351222222222", "123459876Passageiro.jpeg", "12345678", "Passageiro"),
        (123456789, "Leonor Leal", "leonorleal13@gmail.com", "+351999999999", "123456789Condutor.jpeg", "12345678", "Condutor"),
        (987654321, "Vasco Nunes", "assemblagem@gmail.com", "+351111111111", "987654321Condutor.jpeg", "12345678", "Condutor"),
        (123459876, "Sara Santos", "miau122@gmail.com", "+351222222222", "123459876Condutor.jpeg", "12345678", "Condutor");

        
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000001, 'Joao Pereira', 'joao.pereira@gmail.com', '+351912345678', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000002, 'Maria Silva', 'maria.silva@hotmail.com', '+351913456789', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000003, 'Ricardo Santos', 'ricardo.santos@yahoo.com', '+351914567890', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000004, 'Ana Costa', 'ana.costa@gmail.com', '+351915678901', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000005, 'Pedro Oliveira', 'pedro.oliveira@gmail.com', '+351916789012', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000006, 'Sofia Rocha', 'sofia.rocha@hotmail.com', '+351917890123', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000007, 'Tiago Martins', 'tiago.martins@gmail.com', '+351918901234', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000008, 'Beatriz Lopes', 'beatriz.lopes@gmail.com', '+351919012345', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000009, 'Carlos Mendes', 'carlos.mendes@gmail.com', '+351920123456', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000010, 'Ines Ferreira', 'ines.ferreira@gmail.com', '+351921234567', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000011, 'Bruno Ramos', 'bruno.ramos@gmail.com', '+351922345678', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000012, 'Rita Almeida', 'rita.almeida@gmail.com', '+351923456789', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000013, 'Miguel Fonseca', 'miguel.fonseca@gmail.com', '+351924567890', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000014, 'Carla Nunes', 'carla.nunes@gmail.com', '+351925678901', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000015, 'Andre Carvalho', 'andre.carvalho@gmail.com', '+351926789012', 'default.jpg', 'pwd10000', 'Condutor');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000016, 'Luisa Teixeira', 'luisa.teixeira@gmail.com', '+351927890123', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000017, 'Diogo Moreira', 'diogo.moreira@gmail.com', '+351928901234', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000018, 'Teresa Correia', 'teresa.correia@gmail.com', '+351929012345', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000019, 'Goncalo Batista', 'goncalo.batista@gmail.com', '+351930123456', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000020, 'Patricia Pinto', 'patricia.pinto@gmail.com', '+351931234567', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000021, 'Filipe Marques', 'filipe.marques@gmail.com', '+351932345678', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000022, 'Helena Ribeiro', 'helena.ribeiro@gmail.com', '+351933456789', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000023, 'Joana Barreto', 'joana.barreto@gmail.com', '+351934567890', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000024, 'Hugo Vieira', 'hugo.vieira@gmail.com', '+351935678901', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000025, 'Catia Matos', 'catia.matos@gmail.com', '+351936789012', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000026, 'Eduardo Sousa', 'eduardo.sousa@gmail.com', '+351937890123', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000027, 'Daniela Gomes', 'daniela.gomes@gmail.com', '+351938901234', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000028, 'Marco Simoes', 'marco.simoes@gmail.com', '+351939012345', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000029, 'Liliana Faria', 'liliana.faria@gmail.com', '+351940123456', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (100000030, 'Bruna Tavares', 'bruna.tavares@gmail.com', '+351941234567', 'default.jpg', 'pwd10000', 'Passageiro');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000001, '99-84-90', '998490', 'Peugeot', '208', '#FFFFFF');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000002, '79-47-80', '794780', 'Peugeot', '208', '#FFFFFF');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000003, '82-31-58', '823158', 'Peugeot', '208', '#CC3300');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000004, '83-93-81', '839381', 'Peugeot', '208', '#CC3300');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000005, '68-95-37', '689537', 'Peugeot', '208', '#00CC00');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000006, '93-83-92', '938392', 'Peugeot', '208', '#00CC00');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000007, '37-65-22', '376522', 'Peugeot', '208', '#0066FF');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000008, '32-61-60', '326160', 'Peugeot', '208', '#000000');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000009, '68-76-59', '687659', 'Peugeot', '208', '#CD5C5C');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000010, '74-87-11', '748711', 'Peugeot', '208', '#0066FF');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000011, '42-48-34', '424834', 'Peugeot', '208', '#CD5C5C');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000012, '37-15-42', '371542', 'Peugeot', '208', '#CD5C5C');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000013, '11-16-11', '111611', 'Peugeot', '208', '#000000');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000014, '13-26-59', '132659', 'Peugeot', '208', '#FFB6C1');
INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (100000015, '60-85-87', '608587', 'Peugeot', '208', '#FFB6C1');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (1, 47.47, 100000015, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 4, '2025-06-10 09:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (2, 29.18, 100000015, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 3, '2025-06-10 10:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (3, 36.91, 100000006, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 1, '2025-06-10 11:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (4, 28.34, 100000008, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 4, '2025-06-10 12:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (5, 44.94, 100000002, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 4, '2025-06-10 13:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (6, 24.74, 100000015, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 1, '2025-06-10 14:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (7, 32.04, 100000003, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 3, '2025-06-10 15:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (8, 5.37, 100000007, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 4, '2025-06-10 16:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (9, 8.11, 100000003, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 3, '2025-06-10 17:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (10, 21.92, 100000006, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 3, '2025-06-10 18:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (11, 6.02, 100000009, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 3, '2025-06-10 19:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (12, 46.6, 100000010, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 4, '2025-06-10 20:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (13, 9.32, 100000009, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 4, '2025-06-10 21:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (14, 20.02, 100000002, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 2, '2025-06-10 22:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (15, 32.91, 100000003, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 2, '2025-06-10 23:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (16, 6.03, 100000005, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Jorge Afonso', 'Lisboa', 3, 38.179424067450284, -8.563828832564257, 38.74396207677989, -9.156202948969433, 3, '2025-06-11 00:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (17, 30.27, 100000009, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Jorge Afonso', 'Lisboa', 3, 38.179424067450284, -8.563828832564257, 38.74396207677989, -9.156202948969433, 2, '2025-06-11 01:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (18, 35.44, 100000010, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Jorge Afonso', 'Lisboa', 3, 38.179424067450284, -8.563828832564257, 38.74396207677989, -9.156202948969433, 2, '2025-06-11 02:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (19, 16.69, 100000015, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 2, '2025-06-11 03:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (20, 43.92, 100000012, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 2, '2025-06-11 04:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (21, 37.44, 100000010, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 2, '2025-06-11 05:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (22, 43.86, 100000004, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 3, '2025-06-11 06:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (23, 42.97, 100000005, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 1, '2025-06-11 07:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (24, 38.33, 100000002, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 3, '2025-06-11 08:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (25, 48.84, 100000010, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 2, '2025-06-11 09:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (26, 49.09, 100000011, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 4, '2025-06-11 10:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (27, 13.2, 100000010, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 4, '2025-06-11 11:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (28, 38.6, 100000013, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Rua Jorge Afonso', 'Lisboa', 3, 38.623579832590565, -9.085103177416636, 38.74396207677989, -9.156202948969433, 2, '2025-06-11 12:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (29, 5.14, 100000015, 'Campo Grande', 'Lisboa', NULL, 'Rua Jorge Afonso', 'Lisboa', 3, 38.756639, -9.156338, 38.74396207677989, -9.156202948969433, 3, '2025-06-11 13:00:00');


INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (31, 24.74, 100000015, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 1, '2025-05-10 14:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (32, 32.04, 100000015, 'Rua Jorge Afonso', 'Lisboa', 3, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 38.74396207677989, -9.156202948969433, 38.623579832590565, -9.085103177416636, 3, '2025-05-10 15:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (33, 5.37, 100000003, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 4, '2025-05-10 16:00:00');
INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (34, 8.11, 100000003, 'Rua Doutor Otilio Simoes Cabrita', 'Grandola', 17, 'Rua Doutor Sabino Galrao', 'Mafra', 17, 38.179424067450284, -8.563828832564257, 38.946227, -9.359452, 3, '2025-05-10 17:00:00');

INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000022, 31, 5, "A minha experiência nesta viagem foi excelente do início ao fim. O condutor foi extremamente pontual, educado e manteve sempre uma atitude profissional. O carro estava limpo, bem cuidado e confortável, o que tornou o percurso ainda mais agradável. Durante o trajeto, houve uma condução segura e tranquila, respeitando os limites de velocidade e as regras de trânsito. Além disso, o condutor mostrou-se conhecedor do percurso, evitando zonas de maior tráfego e escolhendo as melhores rotas. Senti-me sempre em boas mãos, e o ambiente foi calmo e cordial. O nível de atenção ao detalhe e o cuidado demonstrado durante toda a viagem foram notáveis. Foi, sem dúvida, uma das melhores experiências de transporte que tive recentemente, e não hesitaria em repetir ou recomendar a outras pessoas que procurem um serviço eficiente, seguro e confortável para se deslocarem.", 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000022, 32, 4, "A viagem correu muito bem e fiquei bastante satisfeito com o serviço prestado. O condutor foi simpático, educado e demonstrou profissionalismo ao longo de todo o percurso. O carro estava em boas condições, limpo e confortável, o que tornou a experiência bastante agradável. A condução foi segura e cuidadosa, e senti confiança durante todo o trajeto. Houve um pequeno atraso no início da viagem, mas foi compreensível e bem justificado pelo condutor. Além disso, o trajeto escolhido foi eficiente e evitou o trânsito sempre que possível. No geral, foi uma experiência bastante positiva, com um serviço de qualidade e atenção ao passageiro. Com apenas alguns pequenos ajustes, poderia ter sido perfeita. Recomendo este condutor e não hesitaria em voltar a viajar com ele.    ", 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000021, 33, 3, "A viagem foi razoável e cumpriu o essencial. O condutor foi educado e prestável, e o trajeto foi feito de forma segura. No entanto, houve alguns aspetos que podiam ter sido melhores. O carro, embora funcional, poderia estar mais limpo e confortável. Durante o percurso, houve alguma dificuldade em seguir o caminho mais direto, o que prolongou ligeiramente o tempo de viagem. Apesar disso, a atitude do condutor foi cordial e mostrou disponibilidade para ajudar. No geral, foi uma experiência aceitável, sem grandes problemas, mas também sem se destacar de forma especial. Com algumas melhorias, a qualidade do serviço poderá facilmente subir para outro nível.", 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000030, 34, 1, "Infelizmente, a experiência ficou bastante aquém do esperado. A viagem começou com atraso considerável e sem qualquer aviso prévio, o que causou bastante incómodo. O condutor mostrou pouca cordialidade e a comunicação foi mínima. Além disso, o veículo não estava em boas condições de limpeza nem de conforto, o que tornou o trajeto desconfortável. Durante o percurso, houve momentos de condução brusca que me deixaram inseguro. No geral, foi uma viagem muito insatisfatória e não me senti bem acolhido enquanto passageiro. Espero sinceramente que estas questões possam ser revistas para melhorar futuras experiências.", 1);



INSERT INTO Viagem (id, preco, nifCondutor, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino, nLugares, dataHora) VALUES (30, 39.55, 100000010, 'Rua Machado Dos Santos', 'Aldeia de Paio Pires', 10, 'Campo Grande', 'Lisboa', NULL , 38.623579832590565, -9.085103177416636, 38.756639, -9.156338, 4, '2025-06-11 14:00:00');
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000027, 30, 1, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000029, 4, 2, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000029, 14, 0, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000019, 9, 5, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000023, 11, 3, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000018, 20, 3, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000027, 28, 0, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000030, 22, 2, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000026, 20, 5, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000021, 20, 4, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000026, 29, 3, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000029, 27, 3, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000027, 2, 3, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000018, 24, 4, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000030, 6, 0, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000030, 16, 3, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000024, 29, 3, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000018, 29, 4, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000020, 15, 0, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000016, 7, 1, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000021, 7, 1, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000022, 26, 4, 'comentario', 2);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000017, 9, 4, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000021, 27, 1, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000019, 13, 4, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000022, 2, 1, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000025, 24, 3, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000021, 10, 2, 'comentario', 3);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000030, 25, 5, 'comentario', 1);
INSERT INTO Reserva (nifPassageiro, idViagem, avaliacao, comentario, nLugares) VALUES (100000016, 17, 1, 'comentario', 3);


INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Joao Pereira','joao.pereira@gmail.com','duvida', 'outro','Ola, gostaria de saber como alterar meu metodo de pagamento.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Maria Silva','maria.silva@hotmail.com','duvida', 'outro','Tenho uma duvida sobre a politica de cancelamento.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Ricardo Santos','ricardo.santos@yahoo.com','duvida', 'conta de utilizador','Nao consigo atualizar minha senha, pode ajudar?');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Ana Costa','ana.costa@gmail.com','duvida', 'conta de utilizador', 'Recebo erro ao criar minha conta, o que devo fazer?');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Pedro Oliveira','pedro.oliveira@gmail.com','sugestao', '', 'Seria util ter opcao de compartilhar viagem com amigos.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Sofia Rocha','sofia.rocha@hotmail.com','sugestao', '','Sugiro adicionar filtro por distancia no app.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Tiago Martins','tiago.martins@gmail.com','sugestao', '','Poderiam implementar historico de viagens?');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Beatriz Lopes','beatriz.lopes@gmail.com','sugestao', '','Seria bom ter avaliacoes de pontos de encontro.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Carlos Mendes','carlos.mendes@gmail.com','sugestao', '','Sugiro alerta de chegada por SMS.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Ines Ferreira','ines.ferreira@gmail.com','sugestao', '','Adicionar opcao de viagem noturna segura.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Bruno Ramos','bruno.ramos@gmail.com','elogio','','Adorei a interface, muito intuitiva!');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Rita Almeida','rita.almeida@gmail.com','elogio','','Excelente atendimento ao cliente, parabens!');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Miguel Fonseca','miguel.fonseca@gmail.com','elogio','','Motoristas muito educados e prestativos.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Carla Nunes','carla.nunes@gmail.com','elogio','','App super estavel, uso todos os dias sem falhas.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Andre Carvalho','andre.carvalho@gmail.com','elogio','','Experiencia de reserva foi otima!');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Luisa Teixeira','luisa.teixeira@gmail.com','reclamacao','reportar um utilizador','Motorista dirigiu de forma imprudente, por favor reveja.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Diogo Moreira','diogo.moreira@gmail.com','reclamacao','outro','O passageiro fez barulho excessivo dentro do carro.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Teresa Correia','teresa.correia@gmail.com','reclamacao','reportar um utilizador','Passageiro tentou alterar rota sem permissao.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Goncalo Batista','goncalo.batista@gmail.com','reclamacao','reportar um utilizador','Motorista cancelou viagem sem aviso.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Patricia Pinto','patricia.pinto@gmail.com','reclamacao','outro','Cobranca indevida na ultima viagem, favor verificar.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Filipe Marques','filipe.marques@gmail.com','resolucao de problemas','tecnico/ou de seguranca', 'Nao recebo codigo de verificacao por SMS.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Helena Ribeiro','helena.ribeiro@gmail.com','resolucao de problemas','outro','Meu cupom de desconto nao esta sendo aplicado.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Joana Barreto','joana.barreto@gmail.com','resolucao de problemas','reservas','Reserva nao confirma no app, aparece erro 500.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Hugo Vieira','hugo.vieira@gmail.com','resolucao de problemas','reservas','Nao consigo ver minhas reservas futuras.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Catia Matos','catia.matos@gmail.com','resolucao de problemas','outro','Nao recebi e-mail de confirmacao da conta.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Eduardo Sousa','eduardo.sousa@gmail.com','outro','','Ola, gostaria de informacoes gerais sobre o servico.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Daniela Gomes','daniela.gomes@gmail.com','outro','','Preciso de orientacao sobre como funciona o programa de fidelidade.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Marco Simoes','marco.simoes@gmail.com','outro','','Onde encontro o regulamento de uso do aplicativo?');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Liliana Faria','liliana.faria@gmail.com','outro','','Quero saber mais sobre parcerias para empresas.');
INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES ('Bruna Tavares','bruna.tavares@gmail.com','outro','','Como posso remover minha conta permanentemente?');

-- Mensagens trocadas entre o passageiro 100000027 e o condutor 100000010 na viagem 30
INSERT INTO Chat (id, idViagem, nifPassageiro, nifCondutor, mensagem, dataHora, nifAutor, vista) VALUES
(1, 30, 100000027, 100000010, 'Olá, já está a caminho?', '2025-05-31 08:45:00', 100000010, 1),
(2, 30, 100000027, 100000010, 'Estou no ponto de encontro.', '2025-05-31 08:47:00', 100000010, 1),
(3, 30, 100000027, 100000010, 'Sim, chego em 5 minutos!', '2025-05-31 08:48:00', 100000027, 0);

-- Mensagens entre o passageiro 100000029 e o condutor 100000008 na viagem 4
INSERT INTO Chat (id, idViagem, nifPassageiro, nifCondutor, mensagem, dataHora, nifAutor, vista) VALUES
(4, 4, 100000029, 100000008, 'Pode confirmar se a viagem ainda está marcada?', '2025-05-31 11:45:00', 100000008, 1),
(5, 4, 100000029, 100000008, 'Sim, está confirmada! Até já.', '2025-05-31 11:46:00', 100000029, 1);

-- Mensagens entre o passageiro 100000018 e o condutor 100000012 na viagem 20
INSERT INTO Chat (id, idViagem, nifPassageiro, nifCondutor, mensagem, dataHora, nifAutor, vista) VALUES
(6, 20, 100000018, 100000012, 'Boa tarde, estou atrasado 2 minutos.', '2025-05-31 19:55:00', 100000018, 1),
(7, 20, 100000018, 100000012, 'Sem problema, estarei à espera.', '2025-05-31 19:56:00', 100000012, 0);
