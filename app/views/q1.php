<?php ob_start(); ?>
<h1>Liste des étudiants</h1>
<table>
<tr><th>#</th><th>id_moto</th><th>nom</th><th>dateDebutTournee</th><th>dateFinTournee</th><th>kilometresEffectues</th>
<th>recette</th><th>carburant</th><th></th>
<th></th></tr>
<?php foreach ($etudiants as $e): ?>
<tr>
  <td><?= $e['idMoto'] ?></td>
  <td><?= htmlspecialchars($e['idMoto']) ?></td>
  <td><?= htmlspecialchars($e['nom']) ?></td>
  <td><?= htmlspecialchars($e['dateDebutTournee']) ?></td>
  <td><?= htmlspecialchars($e['dateFinTournee']) ?></td>
  <td><?= htmlspecialchars($e['kilometresEffectues']) ?></td>
  <td><?= htmlspecialchars($e['recette']) ?></td>
  <td><?= htmlspecialchars($e['carburant']) ?></td>
  
  <td><a href="/etudiant/<?= $e['idMoto'] ?>">Voir liste affectation</a></td>
</tr>
<?php endforeach; ?>
</table>
<button><a href="form">Ajouter</a></button>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
