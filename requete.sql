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