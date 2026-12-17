<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste par jour</title>
</head>
<body>
<p><a href="/">&larr; Retour au formulaire</a></p>
    <h1>Liste par Jour des tracteurs et du chauffeur correspondant</h1>
    <form method="GET" action="/liste">
        <label>Date :
            <input type="text" name="date" value="<?= htmlspecialchars($date) ?>">
        </label>
        <input type="submit" value="Filtrer">
        <a href="/liste">Tout afficher</a>
    </form>
    <br><br>
    <table border="1" cellpadding="10">
    <tr><th>DATE </th><th>ID TRACTEUR </th><th>NOM TRACTEUR </th><th>ID CHAUFFEUR</th><th>NOM CHAUFFEUR</th><th>HECTARES TRAVAILLEES</th><th>MONTANT GESOIL (AR)</th></tr>
    <?php foreach ($tableliste as $l) { ?>
        <tr>
        <td><?= htmlspecialchars($l['jour']) ?></td>
        <td><?= htmlspecialchars($l['id_tracteur']) ?></td>
        <td><?= htmlspecialchars($l['nom_tracteur']) ?></td>
        <td><?= htmlspecialchars($l['id_chauffeur']) ?></td>
        <td><?= htmlspecialchars($l['nom_chauffeur']) ?></td>
        <td><?= htmlspecialchars($l['hectares_travaillees']) ?></td>
        <td><?= htmlspecialchars($l['gasoilMontant']) ?></td>
        </tr>
    <?php } ?>
    </table>
</body>
</html>