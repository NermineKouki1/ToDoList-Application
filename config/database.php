<?php
declare(strict_types=1);

/**
 * Fournit une connexion PDO unique à la base de données de l'application.
 */
final class Database
{
    private static ?PDO $connection = null;

    /**
     * Empêche l'instanciation directe de cette classe utilitaire.
     */
    private function __construct()
    {
    }

    /**
     * Retourne la connexion PDO partagée à la base todolist.
     *
     * @throws RuntimeException Si la connexion à la base de données échoue.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $host = getenv('DB_HOST') ?: 'localhost';
            $database = getenv('DB_NAME') ?: 'todolist';
            $username = getenv('DB_USER') ?: 'root';
            $password = getenv('DB_PASSWORD');
            $password = $password === false ? '' : $password;
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $database);

            try {
                self::$connection = new PDO($dsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $exception) {
                error_log('Connexion à la base de données impossible : ' . $exception->getMessage());
                throw new RuntimeException('La connexion à la base de données a échoué.', 0, $exception);
            }
        }

        return self::$connection;
    }
}
