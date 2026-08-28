<?php

namespace app\config;

use PDO;
use PDOException;

class Database
{

    private static ?PDO $connection = null;

    private function __construct(){}

    public static function getConnection(): PDO
    {
        if(self::$connection === null){

            $host = "127.0.0.1";
            $db   = "pmc";
            $user = "root";
            $pass = "";
            $charset = "utf8mb4";

            $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

            $options = [

                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                PDO::ATTR_EMULATE_PREPARES => false,

                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"

            ];

            try{

                self::$connection = new PDO(
                    $dsn,
                    $user,
                    $pass,
                    $options
                );

            }catch(PDOException $e){

                exit("Error de conexión con la base de datos.");

            }

        }

        return self::$connection;
    }
}