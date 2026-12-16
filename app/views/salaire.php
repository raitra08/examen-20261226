<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salaire</title>
</head>
<body>
<p><a href="/">&larr; Retour au formulaire</a></p>
    <h1>Salaire Journaliere des chauffeur</h1>
    <table border="1" cellpadding="10">
    <tr><th>ID CHAUFFEUR</th><th>NOM</th><th>DATE</th><th>SALAIRE</th><th>TAUX</th></tr>
    <?php foreach ($salaires as $s) { ?>
        <tr>
        <td><?= htmlspecialchars($s['id_chauffeur']) ?></td>
        <td><?= htmlspecialchars($s['nom']) ?></td>
        <td><?= htmlspecialchars($s['jour']) ?></td>
        <td><?= htmlspecialchars($s['salaire']) ?></td>
        <td><?= htmlspecialchars($s['taux']) ?></td>
        </tr>
    <?php } ?>
    </table>

    <form action="#" method="POST">
        <p>Changer pourcentage</p>
        <p> identifiant du chauffeur:
            <input type="number">
        </p>
        <p> nouveau pourcentage du chauffeur:
            <input type="number">
        </p>
        <input type="submit" value="changer">
    </form>
</body>
</html>