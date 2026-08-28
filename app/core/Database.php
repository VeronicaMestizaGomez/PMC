<?php

declare(strict_types=1);

namespace app\core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    private function __construct()
    {
    }

    public static function connect(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        self::loadEnv();

        $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '';
        $port = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: '3306';
        $name = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: '';
        $user = $_ENV['DB_USER'] ?? getenv('DB_USER') ?: '';
        $pass = $_ENV['DB_PASS'] ?? getenv('DB_PASS');

        if ($host === '') {
            throw new RuntimeException(
                'Configuración de base de datos incompleta: DB_HOST.'
            );
        }

        if ($name === '') {
            throw new RuntimeException(
                'Configuración de base de datos incompleta: DB_NAME.'
            );
        }

        if ($user === '') {
            throw new RuntimeException(
                'Configuración de base de datos incompleta: DB_USER.'
            );
        }

        if ($pass === false || $pass === null) {
            $pass = '';
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $host,
            $port,
            $name
        );

        try {

            self::$connection = new PDO(
                $dsn,
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    PDO::ATTR_DEFAULT_FETCH_MODE =>
                        PDO::FETCH_ASSOC,

                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

        } catch (PDOException $e) {

            throw new RuntimeException(
                'No se pudo conectar con la base de datos: '
                . $e->getMessage()
            );
        }

        return self::$connection;
    }

    private static function loadEnv(): void
    {
        static $loaded = false;

        if ($loaded) {
            return;
        }

        $envPath = dirname(__DIR__, 2) . '/.env';

        if (!is_file($envPath)) {
            throw new RuntimeException(
                'No se encontró el archivo .env en: ' . $envPath
            );
        }

        $lines = file(
            $envPath,
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (!str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode(
                '=',
                $line,
                2
            );

            $key = trim($key);
            $value = trim($value);

            if (
                strlen($value) >= 2
                &&
                (
                    (
                        $value[0] === '"'
                        &&
                        $value[strlen($value) - 1] === '"'
                    )
                    ||
                    (
                        $value[0] === "'"
                        &&
                        $value[strlen($value) - 1] === "'"
                    )
                )
            ) {

                $value = substr(
                    $value,
                    1,
                    -1
                );

            }

            $_ENV[$key] = $value;


            putenv($key . '=' . $value);
        }

        $loaded = true;
    }
}