<?php
// index.php : front controller (point d'entrée unique)
require_once __DIR__ . '/controllers/LivreController.php'; // charge le Contrôleur (qui charge le Modèle)

// Table de routage (liste blanche) : action => méthode HTTP attendue
$routes = [
    'liste'       => 'GET',
    'formulaire'  => 'GET',
    'enregistrer' => 'POST',
    'supprimer'   => 'POST',
];

$action  = $_GET['action'] ?? 'liste';   // action demandée, 'liste' par défaut
$methode = $_SERVER['REQUEST_METHOD'];   // méthode HTTP réelle : GET ou POST

if (!array_key_exists($action, $routes)) { // action inconnue (ex. redirect) => refusée
    http_response_code(404);               // code HTTP « introuvable »
    exit('Page introuvable');
}

if ($routes[$action] !== $methode) { // bonne action, mauvaise méthode (ex. supprimer en GET)
    http_response_code(405);         // code HTTP « méthode non autorisée »
    exit('Méthode non autorisée');
}

try {
    $controleur = new LivreController(); // crée le Contrôleur
    $controleur->$action();              // appel dynamique : ex. $controleur->liste()
} catch (PDOException $e) {              // erreur de base de données
    http_response_code(500);             // code HTTP « erreur serveur »
    exit('Erreur de base de données : ' . htmlspecialchars($e->getMessage())); // utile en TP seulement
}
