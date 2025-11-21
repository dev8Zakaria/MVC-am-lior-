<?php $titre = "Erreur"; ?>

<?php ob_start(); ?>
<div class="erreur">
    <h2>Une erreur s'est produite</h2>
    <p><?= htmlspecialchars($messageErreur) ?></p>
    <a href="index.php">Retour à l'accueil</a>
</div>
<?php $contenu = ob_get_clean(); ?>

<?php require 'gabarit.php'; ?>