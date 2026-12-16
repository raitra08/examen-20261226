<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salaire</title>
</head>
<body>
<p><a href="/">&larr; Retour à la liste</a></p>
    <h1>Salaire Journaliere des chauffeur</h1>
    <table border="1" cellpadding="10">
    <tr><th>ID CHAUFFEUR</th><th>NOM</th><th></th><th>DATE</th><th>SALAIRE</th><th>TAUX</th></tr>
    <?php foreach ($intervention as $i) { ?>
        <tr>
        <td><?= $i['id'] ?></td>
        <td><?= htmlspecialchars($i['id_chauffeur']) ?></td>
        <td><?= htmlspecialchars($i['nom']) ?></td>
        <td><?= htmlspecialchars($i['dateAffectation']) ?></td>
        <td><?= htmlspecialchars($i['salaire']) ?></td>
        <td><?= htmlspecialchars($i['taux']) ?></td>
        </tr>
    <?php } ?>
    </table>
</body>
</html>
.id_chauffeur, c.nom, a.dateAffectation AS jour, SUM(i.recette) AS versementTotal,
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