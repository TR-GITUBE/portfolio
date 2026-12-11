<?php

namespace App\Core;

use PDO;
use Exception;

class DbConnect
{
    protected $connection;
    protected $request;

    const SERVER = 'localhost';
    const USER = 'root';
    const PASSWORD = '';
    const BASE = 'coursportfolio';

    public function __construct()
    {
        // Paramètres de connexion : on lit les variables d'environnement si elles
        // sont définies (nécessaire en conteneur Docker : le serveur MySQL s'appelle
        // "db", pas "localhost" — voir docker-compose.yml), sinon on garde les
        // constantes par défaut (usage local, hors Docker).
        $server   = getenv('DB_HOST') ?: self::SERVER;
        $user     = getenv('DB_USER') ?: self::USER;
        $password = getenv('DB_PASSWORD') ?: self::PASSWORD;
        $base     = getenv('DB_NAME') ?: self::BASE;

        try {
            $this->connection = new PDO('mysql:host=' . $server . ';dbname=' . $base, $user, $password);

            // Activation des erreurs PDO
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Les retours de requête seront en Tableau objet par défaut
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            // Encodage des caractères spéciaux en "utf8"
            $this->connection->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND, "SET NAMES utf8");
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
}
