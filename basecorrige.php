<?php
//  Exécuter dans le terminal avec : php database/cooperativeAgricole.php
$pdo = new PDO('sqlite:' . __DIR__ . '/cooperativeAgricole.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// -- Activer le contrôle des clés étrangères dans SQLite
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec('DROP TABLE IF EXISTS INTERVENTION');
$pdo->exec('DROP TABLE IF EXISTS AFFECTATION');
$pdo->exec('DROP TABLE IF EXISTS PANNE');
$pdo->exec('DROP TABLE IF EXISTS parcelle');
$pdo->exec('DROP TABLE IF EXISTS CHAUFFEUR');
$pdo->exec('DROP TABLE IF EXISTS TRACTEUR');

$pdo->exec('CREATE TABLE CHAUFFEUR(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT
)');

$pdo->exec('CREATE TABLE TRACTEUR(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT
)');

$pdo->exec('CREATE TABLE PARCELLE(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    parcelle TEXT,
    surface REAL
)');

$pdo->exec('CREATE TABLE AFFECTATION(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    id_chauffeur INTEGER,
    dateAffectation DATE,
    FOREIGN KEY (id_tracteur) REFERENCES TRACTEUR(id),
    FOREIGN KEY (id_chauffeur) REFERENCES CHAUFFEUR(id)
)');

$pdo->exec('CREATE TABLE INTERVENTION(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_affectation INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    dateDebut TEXT NOT NULL,
    dateFin TEXT NOT NULL,
    recette REAL,
    gasoil REAL,

    FOREIGN KEY (id_affectation) REFERENCES AFFECTATION(id),
    FOREIGN KEY (id_parcelle) REFERENCES PARCELLE(id)
)');

$pdo->exec('CREATE TABLE PANNE(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    dateDebut TEXT,
    dateFin TEXT,
    FOREIGN KEY (id_tracteur) REFERENCES TRACTEUR(id)
)');

// $pdo->exec('CREATE TABLE PARAMETRE_SALAIRE(
//     id INTEGER PRIMARY KEY AUTOINCREMENT,
//     pourcentageInferieur REAL,
//     pourcentageSuperieur REAL,
//     versement_min REAL,
//     dateDebut TEXT,
//     dateFin TEXT
// )');

// $pdo->exec('CREATE TABLE SALAIRE(
//     id INTEGER PRIMARY KEY AUTOINCREMENT,
//     id_chauffeur INTEGER,
//     dateSalaire TEXT,
//     versement REAL,
//     pourcentageApplique REAL,
//     salaire REAL,
//     FOREIGN KEY (id_chauffeur) REFERENCES CHAUFFEUR(id)
// )');

$st = $pdo->prepare('INSERT INTO CHAUFFEUR (nom) VALUES (?)');
foreach ([
    ['Rakoto'],
    ['Rabe'],
    ['Ranaivo']
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO TRACTEUR (nom) VALUES (?)');
foreach ([
    ['Trac1'],
    ['Trac2'],
    ['Trac3'],
    ['Trac4']
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO PARCELLE (parcelle, surface) VALUES (?,?)');
foreach ([
    ['Antanety', 12],
    ['Vinaninkarena', 7]
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO AFFECTATION (id_tracteur, id_chauffeur, dateAffectation) VALUES (?,?,?)');
foreach ([
    [1, 2, '2026-12-14'],
    [2, 1, '2026-12-15'],
    [3, 3, '2026-12-16'],
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO PANNE (id_tracteur, dateDebut, dateFin) VALUES (?,?,?)');
foreach ([
    [1, '2026-12-03', '2026-12-14'],
    [1, '2026-12-30', '2026-12-15'],
    [3, '2026-12-30', '2026-12-15'],
    [2, '2026-12-30', '2026-12-16']
] as $row) { $st->execute($row); }
$st = $pdo->prepare('INSERT INTO INTERVENTION
(id_affectation, id_parcelle, dateDebut, dateFin, recette, gasoil)
VALUES (?,?,?,?,?,?)');

foreach ([
    [1, 1, '2026-12-14 08:00', '2026-12-14 12:00', 150000, 30000],
    [1, 2, '2026-12-14 13:00', '2026-12-14 16:00', 100000, 20000],
    [2, 1, '2026-12-15 08:00', '2026-12-15 12:00', 120000, 25000],
    [3, 2, '2026-12-16 08:00', '2026-12-16 11:00', 90000, 15000]
] as $row) {
    $st->execute($row);
}

// $st = $pdo->prepare('INSERT INTO PARAMETRE_SALAIRE (pourcentageInferieur, pourcentageSuperieur, versement_min, dateDebut, dateFin) VALUES (?,?,?,?,?)');
// foreach ([
//     [8, 25, 50000, '2026-11-01', '2026-11-30'],
//     [10, 30, 60000, '2026-12-01', NULL]
// ] as $row) { $st->execute($row); }

echo "Base créée avec succès !\n\n";

// --- VÉRIFICATION DIRECTE EN PHP ---
echo "--- liste tracteur ---\n";
$stmt = $pdo->query("
    SELECT a.id_tracteur, 
    a.id_chauffeur, 
    SUM(p.surface) as hectares_travaillees, 
    SUM(recette) as recetteMontant,
    SUM(gasoil) as gasoilMontant
    FROM affectation a 
    JOIN intervention i ON a.id = i.id_affectation
    JOIN parcelle p ON p.id = i.id_parcelle 
    GROUP BY i.id_affectation
");

$resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($resultats);

// $stat = $pdo->query("
//     SELECT 
//         TOURNEE.dateDebut AS dateDebutTournee,
//         TOURNEE.dateFin AS dateFinTournee,
//         TOURNEE.recette,
//         TOURNEE.carburant,
//         TOURNEE.id_affectation,
//         MOTO.id,
//         MOTO.immatriculation,
//         LIVREUR.id,
//         LIVREUR.nom,
//         DISTANCE.kilometresEffectues
//     FROM TOURNEE
//     JOIN DISTANCE 
//         ON TOURNEE.id_distance = DISTANCE.id
//     JOIN AFFECTATION
//         ON TOURNEE.id_affectation = AFFECTATION.id
//     JOIN MOTO 
//             ON AFFECTATION.id_moto = MOTO.id
//     JOIN LIVREUR
//         ON AFFECTATION.id_livreur = LIVREUR.id
// ");

// $res = $stat->fetchAll(PDO::FETCH_ASSOC);
// print_r($res);