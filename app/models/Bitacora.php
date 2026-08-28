<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class Bitacora
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function registrar(
        ?int $usuarioId,
        string $accion
    ): bool {
        $sql = "
            INSERT INTO bitacora
            (
                usuario_id,
                accion,
                fecha,
                ip
            )
            VALUES
            (
                ?,
                ?,
                NOW(),
                ?
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $usuarioId,
            $accion,
            $this->obtenerIp()
        ]);
    }

    private function obtenerIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}