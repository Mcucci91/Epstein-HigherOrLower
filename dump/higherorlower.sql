-- Creazione database (se non esiste)
CREATE DATABASE IF NOT EXISTS `higherorlower`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `higherorlower`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Tabella: personaggi
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `personaggi` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `numero` int(11) NOT NULL,
  `descrizione` text DEFAULT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `cognome` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Inserimento dati (ID 1 - 70)
-- --------------------------------------------------------

INSERT INTO `personaggi` (`ID`, `numero`, `descrizione`, `nome`, `cognome`) VALUES
(1, 520900, 'Finanziere statunitense noto per la sua influenza in ambienti economici e mondani, figura controversa per le sue attività e relazioni ad alto profilo.', 'Jeffrey', 'Epstein'),
(2, 165000, 'Assistente amministrativa e collaboratrice di lunga data, conosciuta per il ruolo organizzativo nelle attività professionali di Epstein.', 'Lesley', 'Groff'),
(3, 53500, 'Economista britannico riconosciuto per contributi teorici fondamentali alla macroeconomia e allo sviluppo del pensiero economico moderno.', 'Richard', 'Kahn'),
(4, 38000, 'Imprenditore e figura politica statunitense, noto per la sua forte presenza mediatica e per aver ricoperto ruoli istituzionali di massimo livello.', 'Donald', 'Trump'),
(5, 18500, 'Avvocato statunitense con esperienza in ambito societario e fiduciario, coinvolto nella gestione legale delle attività di Epstein.', 'Darren', 'Indyke'),
(6, 17000, 'Socialite e figura pubblica, conosciuta per il suo ruolo nelle reti sociali e professionali legate a Epstein.', 'Ghislaine', 'Maxwell'),
(7, 14590, 'Medico e consulente scientifico attivo in ambito biotecnologico, noto per il suo contributo alla ricerca applicata.', 'Boris', 'Nikolic'),
(8, 8500, 'Imprenditore e investitore, noto per aver co-fondato una delle principali società di gestione patrimoniale internazionali.', 'Leon', 'Black'),
(9, 8200, 'Accademico e dirigente nel settore tecnologico, noto per il suo contributo allo sviluppo di iniziative di ricerca avanzata.', 'Joi', 'Ito'),
(10, 7900, 'Dirigente bancario britannico, riconosciuto per la sua carriera ai vertici di importanti istituzioni finanziarie.', 'Jes', 'Staley'),
(11, 7500, 'Regista, sceneggiatore e attore, noto per una lunga carriera nel cinema e nel teatro.', 'Woody', 'Allen'),
(12, 5800, 'Economista statunitense, noto per il suo ruolo accademico e per aver ricoperto posizioni di rilievo in ambito governativo.', 'Larry', 'Summers'),
(13, 5700, 'Politico britannico con una lunga carriera istituzionale e un ruolo significativo nella vita pubblica del Regno Unito.', 'Peter', 'Mandelson'),
(14, 5100, 'Agente di modelle e figura dell’industria della moda, noto per la gestione di agenzie internazionali.', 'Jean-Luc', 'Brunel'),
(15, 4500, 'Dirigente bancaria francese, attiva in ambito finanziario e filantropico.', 'Ariane', 'de Rothschild'),
(16, 4100, 'Figura politica israeliana, noto per aver ricoperto ruoli istituzionali di primo piano.', 'Ehud', 'Barak'),
(17, 4100, 'Accademico attivo nella ricerca interdisciplinare tra biologia e matematica, noto per contributi teorici innovativi.', 'Martin', 'Nowak'),
(18, 4080, 'Ricercatore nel campo dell’intelligenza artificiale e delle scienze cognitive, noto per il suo lavoro teorico e divulgativo.', 'Joscha', 'Bach'),
(19, 3800, 'Linguista e filosofo, riconosciuto per i contributi fondamentali allo studio del linguaggio e del pensiero.', 'Noam', 'Chomsky'),
(20, 2700, 'Imprenditore e investitore tecnologico, noto per aver co-fondato una delle principali piattaforme professionali online.', 'Reid', 'Hoffman'),
(21, 2640, 'Imprenditore e filantropo, noto per aver co-fondato una delle più influenti aziende tecnologiche globali.', 'Bill', 'Gates'),
(22, 2550, 'Agente letterario e promotore culturale, noto per aver fondato una piattaforma dedicata alla divulgazione scientifica.', 'John', 'Brockman'),
(23, 2550, 'Membro della famiglia reale britannica, noto per il suo ruolo pubblico e istituzionale.', 'Andrew', 'Prince'),
(24, 2540, 'Imprenditore nel settore immobiliare, attivo in progetti commerciali e residenziali.', 'Andrew', 'Farkas'),
(25, 2300, 'Imprenditore e investitore, noto per il suo ruolo nella nascita di importanti aziende tecnologiche.', 'Peter', 'Thiel'),
(26, 2250, 'Genetista e accademico, attivo nella ricerca biologica e nelle scienze della vita.', 'George', 'Church'),
(27, 2000, 'Avvocato e giurista statunitense, noto per la sua attività accademica e legale.', 'Alan', 'Dershowitz'),
(28, 1900, 'Stratega politico e commentatore, noto per la sua influenza nel dibattito pubblico.', 'Steve', 'Bannon'),
(29, 1700, 'Banchiere svizzero appartenente a una storica famiglia attiva nel settore finanziario.', 'Edmond', 'de Rothschild'),
(30, 1680, 'Editore e imprenditore, attivo nel settore dei media e dell’immobiliare.', 'Mortimer', 'Zuckerman'),
(31, 1600, 'Figura politica statunitense, noto per aver ricoperto ruoli istituzionali di massimo livello.', 'Bill', 'Clinton'),
(32, 1420, 'Illusionista e performer, noto per spettacoli di magia e intrattenimento.', 'David', 'Blaine'),
(33, 1270, 'Professore di ingegneria meccanica, attivo nella ricerca scientifica e tecnologica.', 'Seth', 'Lloyd'),
(34, 1150, 'Giurista ed ex giudice federale, noto per la sua attività accademica e istituzionale.', 'Paul', 'Cassell'),
(35, 1120, 'Imprenditore nel settore tecnologico e aerospaziale, noto per la guida di aziende innovative.', 'Elon', 'Musk'),
(36, 1000, 'Termine utilizzato come riferimento interno o in codice, privo di un’identità personale associata.', '', 'Pizza'),
(37, 1000, 'Interior designer attiva nel settore dell’arredamento e della progettazione di interni.', 'Linda', 'Pinto'),
(38, 980, 'Neuroscienziato attivo nella ricerca sulle interfacce neurali e sulle tecnologie avanzate.', 'Ed', 'Boyden'),
(39, 930, 'Ex dipendente di Epstein, noto per il suo ruolo amministrativo e logistico.', 'Alfredo', 'Rodriguez'),
(40, 880, 'Figura politica statunitense, noto per aver ricoperto incarichi istituzionali di rilievo.', 'Bill', 'Richardson'),
(41, 850, 'Pioniere dell’intelligenza artificiale e ricercatore nel campo delle scienze cognitive.', 'Marvin', 'Minsky'),
(42, 800, 'Imprenditore statunitense, noto per aver fondato un importante gruppo nel settore retail.', 'Leslie', 'Wexner'),
(43, 770, 'Figura politica statunitense, noto per il suo ruolo istituzionale e pubblico.', 'Barack', 'Obama'),
(44, 750, 'Gestore di hedge fund e investitore, attivo nel settore finanziario internazionale.', 'Glenn', 'Dubin'),
(45, 500, 'Ex produttore cinematografico, figura controversa nel mondo dello spettacolo.', 'Harvey', 'Weinstein'),
(46, 450, 'Illusionista e performer noto per spettacoli di magia e intrattenimento.', 'David', 'Copperfield'),
(47, 430, 'Dirigente bancaria statunitense, attiva nella gestione patrimoniale e finanziaria.', 'Mary', 'Erdoes'),
(48, 410, 'Ex maggiordomo di Epstein, coinvolto nella gestione domestica e logistica.', 'Juan', 'Alessi'),
(49, 380, 'Psicologo e neuroscienziato, noto per la ricerca sul funzionamento della mente.', 'Stephen', 'Kosslyn'),
(50, 380, 'Figura politica statunitense, noto per il suo ruolo istituzionale.', 'Joe', 'Biden'),
(51, 380, 'Figura politica russa, noto per aver ricoperto ruoli di massimo livello istituzionale.', 'Vladimir', 'Putin'),
(52, 380, 'Dirigente d’azienda attivo nel settore logistico e portuale.', 'Sultan Ahmed', 'bin Sulayem'),
(53, 360, 'Figura politica e diplomatica statunitense, attiva nelle relazioni internazionali.', 'John', 'Kerry'),
(54, 330, 'Imprenditore e informatico, noto per aver co-fondato una delle principali aziende tecnologiche.', 'Larry', 'Page'),
(55, 330, 'Figura politica statunitense, noto per una lunga carriera istituzionale.', 'George', 'Mitchell'),
(56, 310, 'Avvocato britannico attivo in ambito legale e consulenziale.', 'Miles', 'Alexander'),
(57, 300, 'Figura politica statunitense, noto per aver ricoperto ruoli istituzionali di alto livello.', 'Al', 'Gore'),
(58, 300, 'Imprenditore e informatico, noto per aver co-fondato una delle principali aziende tecnologiche.', 'Sergey', 'Brin'),
(59, 290, 'Imprenditore e dirigente tecnologico, noto per la guida di una delle principali piattaforme social.', 'Mark', 'Zuckerberg'),
(60, 290, 'Psicologo cognitivo e autore, noto per le sue opere divulgative.', 'Steven', 'Pinker'),
(61, 290, 'Dirigente bancario statunitense, noto per la guida di una delle principali istituzioni finanziarie.', 'Jamie', 'Dimon'),
(62, 280, 'Figura politica britannica, noto per aver ricoperto ruoli istituzionali di alto livello.', 'Tony', 'Blair'),
(63, 280, 'Supermodella di fama internazionale, attiva anche in iniziative culturali e sociali.', 'Naomi', 'Campbell'),
(64, 260, 'Fisico teorico e cosmologo, noto per i contributi alla divulgazione scientifica.', 'Stephen', 'Hawking'),
(65, 240, 'Attore statunitense, noto per una lunga carriera nel cinema e nel teatro.', 'Kevin', 'Spacey'),
(66, 210, 'Cantante e performer, noto per la sua influenza nella musica pop e nella cultura contemporanea.', 'Michael', 'Jackson'),
(67, 210, 'Ex leader iracheno, responsabile di violenze e gravi violazioni dei diritti umani.', 'Saddam', 'Hussein'),
(68, 210, 'Imprenditore e fondatore di una delle principali aziende tecnologiche globali.', 'Jeff', 'Bezos'),
(69, 200, 'Fondatore di un’organizzazione estremista responsabile di atti terroristici e gravi violenze.', 'Osama', 'bin Laden'),
(70, 190, 'Neuroscienziato attivo nella ricerca sulle reti neurali e sulla biologia computazionale.', 'Sebastian', 'Seung');
(71, 180, 'Attore e comico statunitense, noto per la sua attività nel cinema e nello spettacolo.', 'Chris', 'Tucker'),
(72, 180, 'Figura politica iraniana, noto per il suo ruolo religioso e istituzionale.', 'Ali', 'Khamenei'),
(73, 180, 'Imprenditore e investitore statunitense, noto per la sua influenza nel settore finanziario.', 'Warren', 'Buffett'),
(74, 160, 'Membro della famiglia reale britannica, nota per il suo ruolo pubblico e istituzionale.', 'Sarah', 'Ferguson'),
(75, 160, 'Medico e figura pubblica, nota anche per attività nel mondo della moda e della comunicazione.', 'Eva', 'Andersson-Dubin'),
(76, 160, 'Figura politica cinese, noto per il suo ruolo istituzionale di massimo livello.', 'Xi', 'Jinping'),
(77, 150, 'Figura politica statunitense, attiva nel dibattito pubblico e nella vita parlamentare.', 'Marco', 'Rubio'),
(78, 150, 'Figura politica statunitense, nota per la sua attività legislativa.', 'Ted', 'Cruz'),
(79, 145, 'Figura politica statunitense, attiva nella vita istituzionale e parlamentare.', 'Nancy', 'Pelosi'),
(80, 145, 'Fisico teorico noto per contributi fondamentali alla scienza moderna e alla comprensione dell’universo.', 'Albert', 'Einstein'),
(81, 140, 'Finanziere e filantropo, noto per il sostegno a iniziative sociali, culturali e accademiche.', 'George', 'Soros'),
(82, 130, 'Diplomatico e politologo, noto per il suo ruolo nelle relazioni internazionali e nella consulenza geopolitica.', 'Henry', 'Kissinger'),
(83, 120, 'Figura politica statunitense, noto per aver ricoperto ruoli istituzionali di rilievo.', 'Andrew', 'Cuomo'),
(84, 120, 'Figura storica della monarchia britannica, nota per il suo ruolo simbolico e istituzionale.', 'Queen', 'Elizabeth'),
(85, 120, 'Figura politica statunitense, attiva nella vita parlamentare.', 'Mitch', 'McConnell'),
(86, 120, 'Imprenditore e filantropo statunitense, attivo in iniziative industriali e sociali.', 'David', 'Koch'),
(87, 110, 'Figura politica norvegese, noto per aver ricoperto ruoli istituzionali di rilievo.', 'Thorbjørn', 'Jagland'),
(88, 110, 'Rapper e produttore musicale, noto per la sua influenza nella cultura pop e nella moda.', 'Kanye', 'West'),
(89, 110, 'Figura politica britannica, noto per il suo ruolo istituzionale e la sua presenza nel dibattito pubblico.', 'Boris', 'Johnson'),
(90, 110, 'Criminale messicano noto per attività legate al narcotraffico e alla violenza organizzata.', 'El', 'Chapo'),
(91, 100, 'Figura politica saudita, noto per il suo ruolo istituzionale e decisionale.', 'Mohammed', 'bin Salman'),
(92, 100, 'Finanziere statunitense noto per uno schema fraudolento di ampia portata.', 'Bernie', 'Madoff'),
(93, 100, 'Figura politica statunitense, attiva nella vita istituzionale.', 'Ron', 'DeSantis'),
(94, 90, 'Figura politica statunitense, nota per il suo ruolo istituzionale.', 'Kamala', 'Harris'),
(95, 80, 'Assistente di Epstein, coinvolta in attività amministrative e organizzative.', 'Sarah', 'Kellen'),
(96, 80, 'Cantante e frontman di una storica band rock, noto per la sua influenza musicale.', 'Mick', 'Jagger'),
(97, 80, 'Figura politica italiana, attiva nel dibattito pubblico.', 'Matteo', 'Salvini'),
(98, 80, 'Figura politica nordcoreana, nota per il suo ruolo istituzionale.', 'Kim', 'Jong-un'),
(99, 75, 'Imprenditore cinese, noto per aver fondato una delle principali piattaforme di commercio elettronico.', 'Jack', 'Ma'),
(100, 75, 'Ex tecnico informatico e attivista, noto per la divulgazione di informazioni riservate.', 'Edward', 'Snowden'),
(101, 70, 'Fondatore di una piattaforma dedicata alla pubblicazione di documenti riservati, figura controversa nel dibattito sulla trasparenza.', 'Julian', 'Assange'),
(102, 70, 'Figura politica cubana, responsabile di un regime autoritario e di diffuse violazioni dei diritti umani.', 'Fidel', 'Castro'),
(103, 70, 'Figura politica statunitense, attiva nella vita parlamentare.', 'Chuck', 'Schumer'),
(104, 70, 'Attrice statunitense, nota per ruoli in film di successo e per la sua presenza mediatica.', 'Cameron', 'Diaz'),
(105, 60, 'Attore statunitense, noto per una carriera ricca di ruoli iconici nel cinema.', 'Leonardo', 'DiCaprio'),
(106, 60, 'Supermodella e personaggio televisivo, nota per la sua lunga carriera nella moda.', 'Heidi', 'Klum'),
(107, 60, 'Attore statunitense, noto per interpretazioni in film di grande successo.', 'Johnny', 'Depp'),
(108, 55, 'Figura politica francese, noto per il suo ruolo istituzionale.', 'Emmanuel', 'Macron'),
(109, 50, 'Figura politica francese, attiva nel dibattito pubblico.', 'Marine', 'Le Pen'),
(110, 50, 'Cantante R&B statunitense, noto per la sua carriera musicale.', 'R.', 'Kelly'),
(111, 50, 'Attrice e icona culturale, nota per la sua influenza nel cinema e nella moda.', 'Marilyn', 'Monroe'),
(112, 45, 'Dittatore nazista, responsabile di genocidi, violenze estreme e crimini contro l’umanità.', 'Adolf', 'Hitler'),
(113, 45, 'Figura politica statunitense, attiva nella vita parlamentare.', 'Alexandria', 'Ocasio-Cortez'),
(114, 40, 'Figura politica italiana, noto per una lunga carriera istituzionale e imprenditoriale.', 'Silvio', 'Berlusconi'),
(115, 40, 'Figura politica britannica, noto per il suo ruolo istituzionale.', 'Rishi', 'Sunak'),
(116, 40, 'Dirigente tecnologico, noto per la guida di una delle principali aziende globali.', 'Sundar', 'Pichai'),
(117, 40, 'Attore statunitense, noto per ruoli iconici nel cinema d’azione e d’avventura.', 'Tom', 'Cruise'),
(118, 40, 'Conduttore televisivo e commentatore politico, noto per la sua presenza mediatica.', 'Tucker', 'Carlson'),
(119, 35, 'Attrice di fama internazionale, nota per interpretazioni in film premiati.', 'Cate', 'Blanchett'),
(120, 32, 'Attore statunitense, noto per una lunga carriera nel cinema.', 'Bruce', 'Willis'),
(121, 30, 'Figura politica turca, noto per il suo ruolo istituzionale.', 'Recep Tayyip', 'Erdoğan'),
(122, 30, 'Figura politica brasiliana, noto per il suo ruolo istituzionale.', 'Jair', 'Bolsonaro'),
(123, 25, 'Membro della famiglia reale norvegese, nota per il suo ruolo pubblico.', 'Mette-Marit', ''),
(124, 25, 'Imprenditrice e fondatrice di una società biotecnologica, figura controversa nel mondo scientifico.', 'Elizabeth', 'Holmes'),
(125, 24, 'Cantautrice e figura della scena rock, nota per la sua personalità artistica.', 'Courtney', 'Love'),
(126, 22, 'Figura politica statunitense, attiva nella vita istituzionale.', 'George J.', 'Mitchell'),
(127, 22, 'Cantante statunitense, nota per una lunga carriera nella musica pop e soul.', 'Diana', 'Ross'),
(128, 22, 'Leader sovietico responsabile di repressioni, violenze e gravi violazioni dei diritti umani.', 'Joseph', 'Stalin'),
(129, 20, 'Figura politica venezuelana, noto per il suo ruolo istituzionale.', 'Nicolás', 'Maduro'),
(130, 20, 'Attore statunitense, noto per ruoli in film di grande successo.', 'Will', 'Smith'),
(131, 9, 'Dittatore fascista italiano, responsabile di violenze, repressioni e crimini contro la popolazione.', 'Benito', 'Mussolini'),
(132, 7, 'Calciatore portoghese, noto per una carriera ai massimi livelli del calcio internazionale.', 'Cristiano', 'Ronaldo'),
(133, 3, 'Figura politica italiana, nota per il suo ruolo istituzionale.', 'Giorgia', 'Meloni'),
(134, 2, 'Calciatore argentino, considerato uno dei migliori giocatori della storia del calcio.', 'Lionel', 'Messi'),
(135, 1, 'Attore e regista italiano, noto per interpretazioni iconiche e per la sua attività artistica.', 'Roberto', 'Benigni');

-- --------------------------------------------------------
-- Tabella: utenti
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `utenti` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `record` int(11) DEFAULT 0,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
