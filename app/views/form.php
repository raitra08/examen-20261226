<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une intervention</title>
</head>
<body>

<h2>Ajouter une intervention</h2>

<form action="/intervention" method="POST">

    <p>Tracteur :
    <select name="id_tracteur" required>
        <option value="">Choisir un tracteur</option>
        <?php foreach ($tracteurs as $t) { ?>
            <option value="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['nom']) ?>
            </option>
        <?php } ?>
    </select>
    </p>

    <p>Chauffeur :
    <select name="id_chauffeur" required>
        <option value="">Choisir un chauffeur</option>
        <?php foreach ($chauffeurs as $c) { ?>
            <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['nom']) ?>
            </option>
        <?php } ?>
    </select>
    </p>

    <p>Parcelle :
    <select name="id_parcelle" required>
        <option value="">Choisir une parcelle</option>
        <?php foreach ($parcelles as $p) { ?>
            <option value="<?= $p['id'] ?>">
                <?= htmlspecialchars($p['parcelle']) ?>
            </option>
        <?php } ?>
    </select>
    </p>

    <p>Date de début :
    <input type="text" value="2026-12-14 08:00" name="dateDebut" required>
    </p>

    <p>Date de fin :
    <input type="text" value="2026-12-14 08:00" name="dateFin" required>
    </p>

    <p>Recette :
    <input type="number" name="recette" min="0" required>
    </p>

    <p>Gasoil :
    <input type="number" name="gasoil" min="0" required>
    </p>

    <input type="submit" value="ENregistrer">

</form>
<p><a href="/liste/2026-12-14">Liste par jour</a></p>
<p><a href="/salaire">Salaire journaliere des chauffeurs</a></p>
</body>
</html>
