<?php ob_start(); ?>
    <p><a href="/">&larr; Retour à la liste</a></p>
    <form action="/" method="post">
        <p>tracteur: <input type="text" name="nom" id="nom"></p>
        <p>chauffeur: <input type="text" name="prenom" id="prenom"></p>
        <p>parcelle: <input type="text" name="email" id="email"></p>
        <p>recette: <input type="text" name="promo" id="promo"></p>
        <p>gasoil: <input type="text" name="promo" id="promo"></p>
        <input type="submit" value="inserer">    
    </form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
