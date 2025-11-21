<?php

// Fonction de connexion centralisée
function getBdd() {
    static $bdd = null;
    if ($bdd === null) {
        $bdd = new PDO('mysql:host=localhost;dbname=bibliotheque;charset=utf8',
                       'root', '',
                       [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
    return $bdd;
}

function getLivres() {
    $bdd = getBdd();
    $livres = $bdd->query('SELECT id, titre, auteur, annee, disponible 
                           FROM livres ORDER BY titre');
    return $livres;
}

function getLivre($id) {
    $bdd = getBdd();
    $requete = $bdd->prepare('SELECT id, titre, auteur, annee, disponible 
                              FROM livres WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch();
}

function emprunterLivre($id) {
    $bdd = getBdd();
    $requete = $bdd->prepare('UPDATE livres SET disponible = 0 WHERE id = ?');
    return $requete->execute([$id]);
}