<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class Observacion
{
    private PDO $db;


    public function __construct()
    {
        $this->db =
            Database::connect();
    }

    public function crear(
        int $informeId,
        int $revisorId,
        string $observacion
    ): bool {

        if (
            $informeId <= 0
            ||
            $revisorId <= 0
            ||
            trim($observacion) === ''
        ) {
            return false;
        }


        $sql = "
            INSERT INTO observaciones
            (
                informe_id,
                revisor_id,
                observacion,
                fecha
            )
            VALUES
            (
                ?,
                ?,
                ?,
                NOW()
            )
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        return $stmt->execute([
            $informeId,
            $revisorId,
            $observacion
        ]);
    }

    public function obtenerPorInforme(
        int $informeId
    ): array {

        $sql = "
            SELECT

                o.id,

                o.informe_id,

                o.revisor_id,

                o.observacion,

                o.fecha,

                u.usuario AS revisor

            FROM observaciones o

            LEFT JOIN usuarios u
                ON u.id = o.revisor_id

            WHERE o.informe_id = ?

            ORDER BY
                o.fecha DESC,
                o.id DESC
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute([
            $informeId
        ]);


        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function ultima(
        int $informeId
    ): ?array {

        $sql = "
            SELECT

                o.id,

                o.informe_id,

                o.revisor_id,

                o.observacion,

                o.fecha,

                u.usuario AS revisor

            FROM observaciones o

            LEFT JOIN usuarios u
                ON u.id = o.revisor_id

            WHERE o.informe_id = ?

            ORDER BY
                o.fecha DESC,
                o.id DESC

            LIMIT 1
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute([
            $informeId
        ]);


        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        return $resultado ?: null;
    }
}