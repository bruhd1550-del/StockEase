<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }
        $host = (string) \env('DB_HOST', '127.0.0.1');
        $port = (string) \env('DB_PORT', '3306');
        $name = (string) \env('DB_NAME', 'stockease_db');
        try {
            self::$connection = new PDO(
                "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
                (string) \env('DB_USER', 'root'),
                (string) \env('DB_PASS', ''),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $exception) {
            error_log('StockEase database connection failed: ' . $exception->getMessage());
            http_response_code(500);
            exit('Unable to connect to the database. Check your .env settings and ensure MySQL is running.');
        }
        return self::$connection;
    }
}
