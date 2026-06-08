<?php
/**
 * Database configuration and connection.
 *
 * This file gives us ONE place to open a PDO connection to MySQL.
 * We use a very small "singleton": the connection is created only once
 * and re-used everywhere (repositories call Database::getConnection()).
 *
 * Credentials can be overridden with environment variables so the same
 * code works on your machine and on a server. If no env var is set we
 * fall back to simple local defaults.
 */

class Database
{
    // We keep the open connection here so we don't reconnect every time.
    private static ?PDO $connection = null;

    /**
     * Return the shared PDO connection (creates it on first call).
     */
    public static function getConnection(): PDO
    {
        // If we already connected before, just return the same connection.
        if (self::$connection !== null) {
            return self::$connection;
        }

        // Read settings from environment variables, or use local defaults.
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('DB_NAME') ?: 'pharmafefo';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';

        // DSN = the connection string PDO needs.
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

        // PDO options: throw exceptions on error and return associative arrays.
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Try to connect. If it fails we stop with a clear message.
        try {
            self::$connection = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // In a real app you would log this instead of printing it.
            die('Database connection failed: ' . $e->getMessage());
        }

        return self::$connection;
    }
}
