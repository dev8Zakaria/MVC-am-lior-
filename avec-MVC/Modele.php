<?php
// Modele.php

function getLivres() {
    $bdd = new PDO('mysql:host=localhost;dbname=bibliotheque;charset=utf8', 
                   'root', '');
    $livres = $bdd->query('SELECT id, titre, auteur, annee, disponible 
                           FROM livres ORDER BY titre');
    return $livres;
}

function getLivre($id) {
    $bdd = new PDO('mysql:host=localhost;dbname=bibliotheque;charset=utf8', 
                   'root', '');
    $requete = $bdd->prepare('SELECT id, titre, auteur, annee, disponible 
                              FROM livres WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch();
}