<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste par jour</title>
</head>
<body>
<p><a href="/">&larr; Retour à la liste</a></p>
    <h1>Liste par Jour des interventions le : <?=$date?></h1>
    <table border="1" cellpadding="10">
    <tr><th>ID</th><th>ID AFFECTATION</th><th>DATE DEBUT</th><th>DATE FIN</th><th>MONTANT RECETTE (AR)</th><th>MONTANT GESOIL (AR)</th></tr>
    <?php foreach ($intervention as $i) { ?>
        <tr>
        <td><?= $i['id'] ?></td>
        <td><?= htmlspecialchars($i['id_affectation']) ?></td>
        <td><?= htmlspecialchars($i['dateDebut']) ?></td>
        <td><?= htmlspecialchars($i['dateFin']) ?></td>
        <td><?= htmlspecialchars($i['recette']) ?></td>
        <td><?= htmlspecialchars($i['gasoil']) ?></td>
        </tr>
    <?php } ?>
    </table>
</body>
</html>