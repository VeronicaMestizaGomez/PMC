<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class Periodo
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function todos(): array
    {
        $sql = "
            SELECT
                id,
                anio,
                tipo,
                fecha_inicio,
                fecha_fin,
                estado
            FROM periodos
            ORDER BY
                anio DESC,
                FIELD(
                    tipo,
                    'ELABORACION',
                    'PARCIAL',
                    'FINAL'
                )
        ";


        $stmt =
            $this->db->query($sql);


        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function buscarPorId(
        int $id
    ): ?array {

        $sql = "
            SELECT
                id,
                anio,
                tipo,
                fecha_inicio,
                fecha_fin,
                estado
            FROM periodos
            WHERE id = ?
            LIMIT 1
        ";


        $stmt =
            $this->db->prepare($sql);


        $stmt->execute([
            $id
        ]);


        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        return $resultado ?: null;
    }

    public function periodoAbierto(
        string $tipo
    ): ?array {

        $tipo =
            strtoupper(
                trim($tipo)
            );


        if (
            !in_array(
                $tipo,
                [
                    'ELABORACION',
                    'PARCIAL',
                    'FINAL'
                ],
                true
            )
        ) {
            return null;
        }


        $sql = "
            SELECT
                id,
                anio,
                tipo,
                fecha_inicio,
                fecha_fin,
                estado
            FROM periodos
            WHERE tipo = ?
            AND estado = 'ABIERTO'
            AND CURDATE() >= fecha_inicio
            AND CURDATE() <= fecha_fin
            ORDER BY
                anio DESC,
                id DESC
            LIMIT 1
        ";


        $stmt =
            $this->db->prepare($sql);


        $stmt->execute([
            $tipo
        ]);


        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        return $resultado ?: null;
    }

    public function crear(
        int $anio,
        string $tipo,
        string $fechaInicio,
        string $fechaFin
    ): int {

        $tipo =
            strtoupper(
                trim($tipo)
            );


        $sql = "
            INSERT INTO periodos
            (
                anio,
                tipo,
                fecha_inicio,
                fecha_fin,
                estado
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                'CERRADO'
            )
        ";


        $stmt =
            $this->db->prepare($sql);


        $stmt->execute([
            $anio,
            $tipo,
            $fechaInicio,
            $fechaFin
        ]);


        return (int)
            $this->db->lastInsertId();
    }

    public function cambiarEstado(
        int $id,
        string $estado
    ): bool {

        $estado =
            strtoupper(
                trim($estado)
            );


        if (
            !in_array(
                $estado,
                [
                    'ABIERTO',
                    'CERRADO'
                ],
                true
            )
        ) {
            return false;
        }


        $sql = "
            UPDATE periodos
            SET estado = ?
            WHERE id = ?
        ";


        $stmt =
            $this->db->prepare($sql);


        return $stmt->execute([
            $estado,
            $id
        ]);
    }

    public function cerrarOtros(
        int $id,
        int $anio,
        string $tipo
    ): bool {

        $sql = "
            UPDATE periodos
            SET estado = 'CERRADO'
            WHERE id <> ?
            AND anio = ?
            AND tipo = ?
            AND estado = 'ABIERTO'
        ";


        $stmt =
            $this->db->prepare($sql);


        return $stmt->execute([
            $id,
            $anio,
            $tipo
        ]);
    }

    public function eliminar(
        int $id
    ): bool {

        $sql = "
            DELETE FROM periodos
            WHERE id = ?
        ";


        $stmt =
            $this->db->prepare($sql);


        return $stmt->execute([
            $id
        ]);
    }
}
