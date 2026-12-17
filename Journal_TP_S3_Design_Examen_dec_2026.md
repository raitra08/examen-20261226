# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DS Prom 6 |
| Groupe (numéro ou nom) | 4947 - 5018|
| Lien du dépôt Git | https://github.com/raitra08/examen-20261226.git |
| SGBD choisi (MySQL ou PostgreSQL) | sqlite |
| Heure de début du TP | 9:20 |
| Heure de fin du TP | 16:30|

### Membres du binôme

| | Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|---|
| Étudiant 1 | AINA NIRINA Ny Antsa Vahina | 5018 | vahinaainanirina@gmail.com | vahinaaina-droid |
| Étudiant 2 | RAHAMISON Raitra Lahatriniavo | 4947 | rrahamison@gmail.com | raitra08 |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | E2 | 9:20 | 10:10 | oui |
| 2. Requêtes SQL : activité et bénéfices | E1 | 9:20 | 9:45 | oui |
| 3. Pannes et disponibilité | E1 | 9:45 | 10:00 | oui |
| 4. Salaire et pourcentages modifiables | E1 - E2 | 10:00 | 10:45 | partielle |
| 5. Application web (3 pages) | E1, E2 | 10:45| 16:30| partielle | 
| Bonus : interventions les plus rentables | | | | |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 10:20 | requete | "Étape 1 – Conception bbdd" |  Étape 1 – Conception et base de données |
| | | | |
| | | | |

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
 CHAUFFEUR | Stocker les informations des chauffeurs. | id, nom |
| TRACTEUR | Enregistrer les tracteurs de la coopérative. | id, nom |
| PARCELLE | Enregistrer les parcelles agricoles et leurs superficies. | id, parcelle, surface |
| AFFECTATION | Associer un tracteur à un chauffeur à une date donnée. | id, id_tracteur, id_chauffeur, dateAffectation |
| INTERVENTION | Enregistrer les travaux agricoles effectués sur une parcelle, ainsi que les recettes et les dépenses en gasoil. | id, id_affectation, id_parcelle, dateDebut, dateFin, recette, gasoil |
| PANNE | Enregistrer les périodes de panne des tracteurs. | id, id_tracteur, dateDebut, dateFin |


### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```text
CHAUFFEUR (
    id PK,
    nom
)

TRACTEUR (
    id PK,
    nom
)

PARCELLE (
    id PK,
    parcelle,
    surface
)

AFFECTATION (
    id PK,
    id_tracteur FK -> TRACTEUR(id),
    id_chauffeur FK -> CHAUFFEUR(id),
    dateAffectation
)

INTERVENTION (
    id PK,
    id_affectation FK -> AFFECTATION(id),
    id_parcelle FK -> PARCELLE(id),
    dateDebut,
    dateFin,
    recette,
    gasoil
)

PANNE (
    id PK,
    id_tracteur FK -> TRACTEUR(id),
    dateDebut,
    dateFin
)
```

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : Dans la table AFFECTATION, qui associe un chauffeur à un tracteur avec une date d'affectation (dateAffectation)
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : Dans la table PANNE, avec les colonnes dateDebut et dateFin, qui définissent la période d'indisponibilité du tracteur
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : dans le tableau parametre_salaire
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : dans le tableau parametre_salaire

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
CREATE TABLE CHAUFFEUR (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT
);

CREATE TABLE TRACTEUR (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT
);

CREATE TABLE PARCELLE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    parcelle TEXT,
    surface REAL
);

CREATE TABLE AFFECTATION (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    id_chauffeur INTEGER,
    dateAffectation DATE,
    FOREIGN KEY (id_tracteur) REFERENCES TRACTEUR(id),
    FOREIGN KEY (id_chauffeur) REFERENCES CHAUFFEUR(id)
);

CREATE TABLE INTERVENTION (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_affectation INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    dateDebut TEXT NOT NULL,
    dateFin TEXT NOT NULL,
    recette REAL,
    gasoil REAL,
    FOREIGN KEY (id_affectation) REFERENCES AFFECTATION(id),
    FOREIGN KEY (id_parcelle) REFERENCES PARCELLE(id)
);

CREATE TABLE PANNE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    dateDebut TEXT,
    dateFin TEXT,
    FOREIGN KEY (id_tracteur) REFERENCES TRACTEUR(id)
);
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.
Nombre de tracteurs : 4
Nombre de chauffeurs : 3
Nombre de parcelles : 2
Nombre d'interventions : 0 actuellement (aucune intervention n'est insérée dans le script)
Nombre d'affectations : 3
Nombre de pannes : 4
Jours couverts par les affectations : du 14 au 16 décembre 2026

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
SELECT a.id_tracteur, 
    a.id_chauffeur, 
    SUM(p.surface) as hectares_travaillees, 
    SUM(recette) as recetteMontant,
    SUM(gasoil) as gasoilMontant
    FROM affectation a 
    JOIN intervention i ON a.id = i.id_affectation
    JOIN parcelle p ON p.id = i.id_parcelle 
    GROUP BY i.id_affectation
```

Résultat obtenu (copie du tableau ou capture) :

```text
Array
(
    [0] => Array
        (
            [id_tracteur] => 1
            [id_chauffeur] => 2
            [hectares_travaillees] => 19
            [recetteMontant] => 250000
            [gasoilMontant] => 50000
        )

    [1] => Array
        (
            [id_tracteur] => 2
            [id_chauffeur] => 1
            [hectares_travaillees] => 12
            [recetteMontant] => 120000
            [gasoilMontant] => 25000
        )

    [2] => Array
        (
            [id_tracteur] => 3
            [id_chauffeur] => 3
            [hectares_travaillees] => 7
            [recetteMontant] => 90000
            [gasoilMontant] => 15000
        )

)
```

Difficultés rencontrées : trouver quel colonne grouper pour obtenir le bon resultat

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT a.id_tracteur,
       MAX((i.recette - i.gasoil))as benefice
    FROM affectation a 
    JOIN intervention i ON a.id = i.id_affectation 
    GROUP BY a.id_tracteur
```

Résultat obtenu :

```text
Array
(
    [0] => Array
        (
            [id_tracteur] => 1
            [benefice] => 120000
        )

    [1] => Array
        (
            [id_tracteur] => 2
            [benefice] => 95000
        )

    [2] => Array
        (
            [id_tracteur] => 3
            [benefice] => 75000
        )

)
```

Vérification manuelle d'au moins un total (calcul à la main) : `SELECT a.id_tracteur, MAX((i.recette - i.gasoil))as benefice FROM affectation a JOIN intervention i ON a.id = i.id_affectation WHEREa.id_tracteur =1`

### Demande 3 – Total du bénéfice par jour

```sql
SELECT DATE(dateDebut) as date,
       MAX((i.recette - i.gasoil))as beneficeDuJour
    FROM INTERVENTION i
    GROUP BY date
    ORDER BY date
```

Résultat obtenu :

```text
Array
(
    [0] => Array
        (
            [date] => 2026-12-14
            [beneficeDuJour] => 120000
        )

    [1] => Array
        (
            [date] => 2026-12-15
            [beneficeDuJour] => 95000
        )

    [2] => Array
        (
            [date] => 2026-12-16
            [beneficeDuJour] => 75000
        )

)
```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 2026-12-14 | Trac2 Trac3 Trac4 | Trac2 Trac3 Trac4 | oui |
| 2026-12-15 | Trac1 Trac2 | Trac1 Trac2 | oui |
| 2026-12-14 | Trac2 Trac3 Trac4 | Trac2 Trac3 Trac4 | oui |

```sql
SELECT t.id,
       t.nom 
    FROM tracteur t
    WHERE NOT EXISTS (
        SELECT 1
        FROM panne p
        WHERE p.id_tracteur = t.id
        AND '2026-12-15' BETWEEN p.dateDebut AND p.dateFin
    )
```
Array
(
    [0] => Array
        (
            [id] => 1
            [nom] => Trac1
        )

    [1] => Array
        (
            [id] => 4
            [nom] => Trac4
        )

)
---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql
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
    JOIN parametre_salaire p ON a.id_tracteur = p.id_tracteur
    GROUP BY a.id_chauffeur, c.nom, a.dateAffectation, p.versementMinimum, p.tauxInferieur, p.tauxSuperieur
```

Résultat obtenu :

```text
Array
(
    [0] => Array
        (
            [id_chauffeur] => 1
            [nom] => Rakoto
            [jour] => 2026-12-15
            [versementTotal] => 120000
            [taux] => 20
            [salaire] => 24000
        )

    [1] => Array
        (
            [id_chauffeur] => 2
            [nom] => Rabe
            [jour] => 2026-12-14
            [versementTotal] => 250000
            [taux] => 20
            [salaire] => 50000
        )

    [2] => Array
        (
            [id_chauffeur] => 3
            [nom] => Ranaivo
            [jour] => 2026-12-16
            [versementTotal] => 90000
            [taux] => 20
            [salaire] => 18000
        )

)
```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages :

```sql
CREATE TABLE PARAMETRE_SALAIRE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    dateDebut TEXT NOT NULL,
    dateFin TEXT,
    versementMinimum REAL,
    tauxSuperieur REAL,
    tauxInferieur REAL,
    FOREIGN KEY (id_tracteur) REFERENCES TRACTEUR(id)
)
```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| Rakoto | 2026-12-15 | 24000 | 24000| oui |
| Rabe | 2026-12-14 |50000 | 50000 | oui |
| Ranaivo | 2026-12-16 | 18000 |18000 | oui |
---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | config/routes.php |
| Contrôleurs | Controllers/InterventionController.php |
| Modèles ou accès base de données | Models/InterventionModel.php |
| Vues | views/form.php, liste.php,salaire.php |
| Configuration de la base | database/basecorrige.php |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | ```Flight::route('GET /', [InterventionController::class, 'formulaire']);```| InterventionController - formulaire()| oui | E2 |
| Liste par jour avec filtre sur la date | ```Flight::route('GET /liste', [ListeController::class, 'showliste']);``` | ListeController - showliste() | oui | E1 |
| Salaire journalier et modification des pourcentages | ````Flight::route('GET /salaire', [SalaireController::class, 'showsalaire']);```` | SalaireController - showsalaire() | oui | E1 |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

- Page de la liste par jour (demande 1) avec un filtre sur la date
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

- création intervention

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : AINA NIRINA Ny Antsa Vahina et RAHAMISON Raitra Lahatriniavo
