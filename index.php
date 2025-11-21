<?php
// index.php

require 'Modele.php';

try {
    // Récupération de l'action demandée
    $action = $_GET['action'] ?? 'accueil';
    
    if ($action === 'accueil') {
        // Affichage de la liste des livres
        $livres = getLivres();
        require 'vueLivres.php';
        
    } elseif ($action === 'detail' && isset($_GET['id'])) {
        // Affichage d'un livre spécifique
        $livre = getLivre($_GET['id']);
        if ($livre) {
            require 'vueLivre.php';
        } else {
            throw new Exception("Livre introuvable");
        }
        
    } else {
        throw new Exception("Action non reconnue");
    }
    
} catch (Exception $e) {
    $messageErreur = $e->getMessage();
    require 'vueErreur.php';
}