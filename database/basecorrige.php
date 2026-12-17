<?php
//  Exécuter dans le terminal avec : php database/cooperativeAgricole.php
$pdo = new PDO('sqlite:' . __DIR__ . '/cooperativeAgricole.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// -- Activer le contrôle des clés étrangères dans SQLite
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec('DROP TABLE IF EXISTS INTERVENTION');
$pdo->exec('DROP TABLE IF EXISTS PANNE');
$pdo->exec('DROP TABLE IF EXISTS PARAMETRE_SALAIRE');
$pdo->exec('DROP TABLE IF EXISTS AFFECTATION');
$pdo->exec('DROP TABLE IF EXISTS PARCELLE');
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

$pdo->exec('CREATE TABLE PARAMETRE_SALAIRE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    dateDebut TEXT NOT NULL,
    dateFin TEXT,
    versementMinimum REAL,
    tauxSuperieur REAL,
    tauxInferieur REAL,
    FOREIGN KEY (id_tracteur) REFERENCES TRACTEUR(id)
)');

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
    ['Ranaivo'],
    ['Andry']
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
    [4, 4, '2026-12-17']
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO PANNE (id_tracteur, dateDebut, dateFin) VALUES (?,?,?)');
foreach ([
    [1, '2026-12-14', '2026-12-14'],
    [2, '2026-12-15', '2026-12-15'],
    [3, '2026-12-15', '2026-12-15'],
    [4, '2026-12-16', '2026-12-16'],
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO INTERVENTION
(id_affectation, id_parcelle, dateDebut, dateFin, recette, gasoil)
VALUES (?,?,?,?,?,?)');

foreach ([
    [1, 1, '2026-12-14 08:00', '2026-12-14 12:00', 150000, 30000],
    [1, 2, '2026-12-14 13:00', '2026-12-14 16:00', 100000, 20000],
    [2, 1, '2026-12-15 08:00', '2026-12-15 12:00', 120000, 25000],
    [3, 2, '2026-12-16 08:00', '2026-12-16 11:00', 90000, 15000],
    [4, 1, '2026-12-17 08:00', '2026-12-17 11:00', 30000, 5000]
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('INSERT INTO PARAMETRE_SALAIRE
(id_tracteur, dateDebut, dateFin, versementMinimum, tauxSuperieur, tauxInferieur)
VALUES (?,?,?,?,?,?)');

foreach ([
    [1, '2026-12-01', '2026-12-31', 50000, 20, 6],
    [2, '2026-12-01', '2026-12-31', 50000, 20, 6],
    [3, '2026-12-01', '2026-12-31', 50000, 20, 6],
    [4, '2026-12-01', '2026-12-31', 50000, 20, 6],

    [1, '2027-01-01', NULL, 50000, 25, 8],
    [2, '2027-01-01', NULL, 50000, 25, 8],
    [3, '2027-01-01', NULL, 50000, 25, 8],
    [4, '2027-01-01', NULL, 50000, 25, 8]
] as $row) {
    $st->execute($row);
}

echo "Base créée avec succès !\n\n";

// --- VÉRIFICATION ---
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

echo "--- benefice par tracteur ---\n";
$stmt = $pdo->query("
    SELECT a.id_tracteur,
       MAX((i.recette - i.gasoil))as benefice
    FROM affectation a 
    JOIN intervention i ON a.id = i.id_affectation 
    GROUP BY a.id_tracteur
");

$res = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($res);

echo "--- benefice par jour ---\n";
$stmt = $pdo->query("
    SELECT DATE(dateDebut) as date,
       MAX((i.recette - i.gasoil))as beneficeDuJour
    FROM INTERVENTION i
    GROUP BY date
    ORDER BY date
");

$res2 = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($res2);

echo "--- tracteur disponible le 15-12-2026 ---\n";
$stmt = $pdo->query("
    SELECT t.id,
       t.nom 
    FROM tracteur t
    WHERE NOT EXISTS (
        SELECT 1
        FROM panne p
        WHERE p.id_tracteur = t.id
        AND '2026-12-15' BETWEEN p.dateDebut AND p.dateFin
    )
");

$res3 = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($res3);

echo "--- salaire chauffeur ---\n";
$stmt = $pdo->query("
   SELECT
    a.id_chauffeur,
    c.nom,
    a.dateAffectation AS jour,
    SUM(i.recette) AS versementTotal,

    CASE
        WHEN SUM(i.recette) >= p.versementMinimum
        THEN p.tauxSuperieur
        ELSE p.tauxInferieur
    END AS taux,

    SUM(i.recette) *
    CASE
        WHEN SUM(i.recette) >= p.versementMinimum
        THEN p.tauxSuperieur
        ELSE p.tauxInferieur
    END / 100 AS salaire

    FROM affectation a
    JOIN intervention i ON a.id = i.id_affectation
    JOIN chauffeur c ON c.id = a.id_chauffeur
    JOIN parametre_salaire p
    ON a.id_tracteur = p.id_tracteur
    AND a.dateAffectation >= p.dateDebut
    AND (
        p.dateFin IS NULL
        OR a.dateAffectation <= p.dateFin
    )
    GROUP BY a.id_chauffeur, c.nom, a.dateAffectation, p.versementMinimum, p.tauxInferieur, p.tauxSuperieur
");

$res4 = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($res4);

//  commentaire kely