<?php ob_start(); ?>
    <p><a href="/">&larr; Retour à la liste</a></p>
    <form action="../../../verification" method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <p>Nom: <input type="text" name="nom" id="nom"></p>
        <p>Prenom: <input type="text" name="prenom" id="prenom"></p>
        <p>E-mail: <input type="text" name="email" id="email"></p>
        <p>Promotion: <input type="text" name="promo" id="promo"></p>
        <input type="submit" value="modifier">    
    </form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
