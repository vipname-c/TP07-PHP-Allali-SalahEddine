<?php
// config/Database.php : connexion PDO centralisée (écrite une seule fois)
class Database // classe utilitaire qui fournit la connexion
{
    private const HOST = 'localhost';   // serveur MySQL
    private const DB   = 'biblio_mvc';  // nom de la base créée à l'étape 2
    private const USER = 'root';        // utilisateur par défaut de XAMPP
    private const PASS = '';            // mot de passe vide par défaut sous XAMPP

    private static ?PDO $pdo = null;    // connexion unique partagée (null = pas encore créée)

    public static function getConnection(): PDO // static : appelable via Database::getConnection()
    {
        if (self::$pdo === null) { // on ne se connecte qu'au premier appel (singleton)
            // DSN = chaîne décrivant le serveur, la base et l'encodage
            $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DB . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, self::USER, self::PASS, [ // création de la connexion
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,            // erreur SQL => exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en tableaux associatifs
            ]);
        }
        return self::$pdo; // on renvoie toujours la même connexion
    }
}
