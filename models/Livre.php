<?php
// models/Livre.php : le Modèle, seul fichier qui parle à la base. Jamais de HTML.
require_once __DIR__ . '/../config/Database.php'; // __DIR__ = dossier de ce fichier => chemin toujours correct

class Livre
{
    private PDO $pdo; // la connexion utilisée par toutes les méthodes

    public function __construct() // appelé automatiquement par "new Livre()"
    {
        $this->pdo = Database::getConnection(); // on récupère la connexion partagée
    }

    /** Retourne tous les livres, du plus récent au plus ancien */
    public function getAll(): array
    {
        $sql = 'SELECT id, titre, auteur, annee FROM livre ORDER BY id DESC'; // plus grand id en premier
        return $this->pdo->query($sql)->fetchAll(); // query() suffit : aucune donnée utilisateur dans la requête
    }

    /** Retourne un livre ou null s'il n'existe pas */
    public function getById(int $id): ?array // ?array = tableau ou null
    {
        $stmt = $this->pdo->prepare('SELECT * FROM livre WHERE id = :id'); // :id = marqueur nommé
        $stmt->execute(['id' => $id]);  // la valeur est envoyée séparément (anti injection SQL)
        $livre = $stmt->fetch();        // une ligne, ou false si rien trouvé
        return $livre ?: null;          // false devient null (plus lisible pour le Contrôleur)
    }

    /** Insère un livre et retourne son nouvel identifiant */
    public function create(string $titre, string $auteur, ?int $annee): int
    {
        $stmt = $this->pdo->prepare( // requête préparée avec 3 marqueurs
            'INSERT INTO livre (titre, auteur, annee) VALUES (:titre, :auteur, :annee)'
        );
        $stmt->execute([        // on associe chaque marqueur à sa valeur
            'titre'  => $titre,
            'auteur' => $auteur,
            'annee'  => $annee, // null accepté : la colonne annee est NULL
        ]);
        return (int) $this->pdo->lastInsertId(); // id généré par AUTO_INCREMENT, converti en entier
    }

    /** Supprime un livre ; retourne true si une ligne a été supprimée */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM livre WHERE id = :id'); // suppression ciblée
        $stmt->execute(['id' => $id]);   // exécution avec la valeur de :id
        return $stmt->rowCount() > 0;    // true si au moins une ligne supprimée
    }
}
