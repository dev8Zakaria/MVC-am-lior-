<?php
// index.php - Contrôleur

// Inclusion du Modèle
require 'Modele.php';

// Récupération des données via le Modèle
$livres = getLivres();

// Préparation des données pour la Vue
$titre = "Ma Bibliothèque";

// Affichage de la Vue
require 'vueLivres.php';