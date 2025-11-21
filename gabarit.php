<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $titre ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Bibliothèque Municipale</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="index.php?action=emprunts">Mes Emprunts</a>
        </nav>
    </header>
    
    <main>
        <?= $contenu ?> <!-- Contenu spécifique -->
    </main>
    
    <footer>
        <p>© 2025 - Bibliothèque Municipale</p>
    </footer>
</body>
</html>