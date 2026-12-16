<?php ob_start(); ?>
<p><a href="/">&larr; Retour à la liste</a></p>

<dl>
  <dt>Identifiant</dt><dd><?= $e['id_affectation'] ?></dd>
  <dt>Email</dt><dd><?= htmlspecialchars($e['nom']) ?></dd>
  <dt>Email</dt><dd><?= htmlspecialchars($e['dateDebutTournee']) ?></dd>
  <dt>Email</dt><dd><?= htmlspecialchars($e['dateFinTournee']) ?></dd>
  <dt>Email</dt><dd><?= htmlspecialchars($e['kilometresEffectues']) ?></dd>
  <dt>Email</dt><dd><?= htmlspecialchars($e['recette']) ?></dd>
  <dt>Email</dt><dd><?= htmlspecialchars($e['carburant']) ?></dd>
</dl>
<button><a href="modif/<?= $e['id_affectation'] ?>">Modifier</a></button>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
