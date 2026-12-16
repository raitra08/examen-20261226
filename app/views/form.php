<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une intervention</title>
</head>
<body>

<h2>Ajouter une intervention</h2>

<form action="/intervention" method="POST">

    <p>Tracteur :</p>
    <select name="id_tracteur" required>
        <option value="">Choisir un tracteur</option>
        <?php foreach ($tracteurs as $t) { ?>
            <option value="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['nom']) ?>
            </option>
        <?php } ?>
    </select>

    <p>Chauffeur :</p>
    <select name="id_chauffeur" required>
        <option value="">Choisir un chauffeur</option>
        <?php foreach ($chauffeurs as $c) { ?>
            <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['nom']) ?>
            </option>
        <?php } ?>
    </select>

    <p>Parcelle :</p>
    <select name="id_parcelle" required>
        <option value="">Choisir une parcelle</option>
        <?php foreach ($parcelles as $p) { ?>
            <option value="<?= $p['id'] ?>">
                <?= htmlspecialchars($p['parcelle']) ?>
            </option>
        <?php } ?>
    </select>

    <p>Date de début :</p>
    <input type="datetime-local" name="dateDebut" required>

    <p>Date de fin :</p>
    <input type="datetime-local" name="dateFin" required>

    <p>Recette :</p>
    <input type="number" name="recette" step="0.01" min="0" required>

    <p>Gasoil :</p>
    <input type="number" name="gasoil" step="0.01" min="0" required>

    <br><br>
    <button type="submit">Enregistrer</button>

</form>

</body>
</html>
