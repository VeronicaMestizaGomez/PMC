<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class Material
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
                tipo,
                titulo,
                descripcion,
                archivo,
                imagen,
                anio,
                activo,
                created_at,
                updated_at
            FROM materiales
            ORDER BY
                anio DESC,
                id DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function activos(): array
    {
        $sql = "
            SELECT
                id,
                tipo,
                titulo,
                descripcion,
                archivo,
                imagen,
                anio,
                activo,
                created_at,
                updated_at
            FROM materiales
            WHERE activo = 1
            ORDER BY
                anio DESC,
                id DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarActivoPorId(
        int $id
    ): ?array {

        $sql = "
            SELECT
                id,
                tipo,
                titulo,
                descripcion,
                archivo,
                imagen,
                anio,
                activo,
                created_at,
                updated_at
            FROM materiales
            WHERE
                id = ?
                AND activo = 1
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $id
        ]);

        $material = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $material ?: null;
    }

    public function buscarPorId(
        int $id
    ): ?array {

        $sql = "
            SELECT
                id,
                tipo,
                titulo,
                descripcion,
                archivo,
                imagen,
                anio,
                activo,
                created_at,
                updated_at
            FROM materiales
            WHERE id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $id
        ]);

        $material = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $material ?: null;
    }

    public function crear(
        string $tipo,
        string $titulo,
        string $descripcion,
        ?string $archivo,
        ?string $imagen,
        ?int $anio
    ): int {

        $sql = "
            INSERT INTO materiales
            (
                tipo,
                titulo,
                descripcion,
                archivo,
                imagen,
                anio,
                activo
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                ?,
                ?,
                1
            )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $tipo,
            $titulo,
            $descripcion !== ''
                ? $descripcion
                : null,
            $archivo,
            $imagen,
            $anio
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function cambiarEstado(
        int $id
    ): bool {

        $sql = "
            UPDATE materiales
            SET activo =
                CASE
                    WHEN activo = 1 THEN 0
                    ELSE 1
                END
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $id
        ]);
    }

    public function eliminar(
        int $id
    ): bool {

        $sql = "
            DELETE FROM materiales
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $id
        ]);
    }
}