<?php $titre = "Catalogue des Livres"; ?>

<?php ob_start(); ?>
<h2>Livres Disponibles</h2>
<style>
        body { font-family: Arial; padding: 20px; }
        .livre { border: 1px solid #ccc; padding: 15px; margin: 10px 0; }
        .disponible { color: green; }
        .indisponible { color: red; }
    </style>

<?php foreach ($livres as $livre): ?>
    <div class="livre">
        <h3><?= $livre['titre'] ?></h3>
        <p><strong>Auteur :</strong> <?= $livre['auteur'] ?></p>
        <p><strong>Année :</strong> <?= $livre['annee'] ?></p>
        <p class="<?= $livre['disponible'] ? 'disponible' : 'indisponible' ?>">
            <?= $livre['disponible'] ? 'Disponible' : 'Emprunté' ?>
        </p>
    </div>
<?php endforeach; ?>
<?php $contenu = ob_get_clean(); ?>

<?php require 'gabarit.php'; ?>