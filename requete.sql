-- 1. Liste par jour des tracteurs et du chauffeur correspondant, avec les colonnes :
--     a. hectares travaillés
--     b. montant recette
--     c. montant gasoil
SELECT a.id_tracteur, 
       a.id_chauffeur, 
       SUM(p.surface) as hectares_travaillees, 
       SUM(recette) as recetteMontant,
       SUM(gasoil) as gasoilMontant
FROM affectation a 
JOIN intervention i ON a.id = i.id_affectation
JOIN parcelle p ON p.id = i.id_parcelle 
GROUP BY i.id_affectation;

-- 2. Total du montant bénéfice par tracteur (bénéfice = recette – gasoil)
SELECT a.id_tracteur,
       MAX((i.recette - i.gasoil))as benefice
FROM affectation a 
JOIN intervention i ON a.id = i.id_affectation 
GROUP BY a.id_tracteur

-- 3. Total du montant bénéfice par jour
SELECT DATE(dateDebut) as date,
       MAX((i.recette - i.gasoil))as beneficeDuJour
FROM intervention
GROUP BY date
ORDER BY date


-- On souhaite noter les périodes où un tracteur était en panne (date de début, date de fin).
--     1. Afficher les tracteurs disponibles à une date donnée
SELECT t.id,
       t.nom 
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.id_tracteur = t.id
    AND '2026-12-14' BETWEEN p.dateDebut AND p.dateFin
);

-- On souhaite gérer le salaire du chauffeur.
-- On doit saisir le montant de la recette minimum par tracteur. La recette journalière d'un chauffeur correspond au total des recettes du tracteur pour la journée.
-- Le chauffeur gagne 20 % de la recette journalière si celle-ci est supérieure ou égale à la recette minimum, et 6 % si elle est inférieure.
--     1. Afficher le salaire journalier de chaque chauffeur
-- Les pourcentages de calcul du salaire (6 %, 20 %) peuvent être modifiés. Vérifier que les anciens salaires restent corrects après une modification.

SELECT
    a.id_chauffeur,
    c.nom,
    a.dateAffectation AS jour,
    SUM(i.recette) AS versementTotal,

    CASE
        WHEN SUM(versementTotal) >= MIN(i.recette)
        THEN 20
        ELSE 6
    END AS taux,

    ((SUM(versementTotal) * taux ) / 100)as salaire

FROM affectation a
JOIN intervention i ON a.id = i.id_affectation
JOIN chauffeur c ON c.id = a.id_affectation