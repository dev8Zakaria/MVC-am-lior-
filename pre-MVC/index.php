<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma Bibliothèque</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .livre { border: 1px solid #ccc; padding: 15px; margin: 10px 0; }
        .disponible { color: green; }
        .indisponible { color: red; }
    </style>
</head>
<body>
    <h1>Catalogue de la Bibliothèque</h1>
    
    <?php
    // Connexion à la base de données
    $bdd = new PDO('mysql:host=localhost;dbname=bibliotheque;charset=utf8', 
                   'root', '');
    
    // Récupération des livres
    $requete = $bdd->query('SELECT id, titre, auteur, annee, disponible 
                            FROM livres ORDER BY titre');
    
    // Affichage des livres
    foreach ($requete as $livre): ?>
        <div class="livre">
            <h2><?= $livre['titre'] ?></h2>
            <p><strong>Auteur :</strong> <?= $livre['auteur'] ?></p>
            <p><strong>Année :</strong> <?= $livre['annee'] ?></p>
            <p class="<?= $livre['disponible'] ? 'disponible' : 'indisponible' ?>">
                <?= $livre['disponible'] ? 'Disponible' : 'Emprunté' ?>
            </p>
        </div>
    <?php endforeach; ?>
    
    <footer>
        <p>Bibliothèque Municipale - 2025</p>
    </footer>
</body>
</html>