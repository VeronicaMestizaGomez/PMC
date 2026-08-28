<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class User
{
    private PDO $db;


    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function findByUsuario(
        string $usuario
    ): ?array {

        $sql = "
            SELECT *
            FROM usuarios
            WHERE usuario = ?
            AND activo = 1
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $usuario
        ]);

        $resultado = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $resultado ?: null;
    }


    public function findEscuelaByCCT(
        string $cct
    ): ?array {

        $sql = "
            SELECT

                u.*,

                e.id AS escuela_id,
                e.cct,
                e.nombre,
                e.entidad

            FROM usuarios u

            INNER JOIN escuelas e
                ON e.usuario_id = u.id

            WHERE e.cct = ?

            AND u.activo = 1

            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $cct
        ]);

        $resultado = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $resultado ?: null;
    }


    public function actualizarLogin(
        int $id
    ): bool {

        $sql = "
            UPDATE usuarios
            SET ultimo_login = NOW()
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $id
        ]);
    }


    public function obtenerRevisores(): array
    {
        $sql = "
            SELECT
                id,
                usuario,
                rol,
                activo,
                ultimo_login,
                created_at
            FROM usuarios
            WHERE rol = 'REVISOR'
            ORDER BY usuario ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function buscarRevisorPorId(
        int $id
    ): ?array {

        $sql = "
            SELECT
                id,
                usuario,
                rol,
                activo,
                ultimo_login,
                created_at
            FROM usuarios
            WHERE id = ?
            AND rol = 'REVISOR'
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $id
        ]);

        $resultado = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $resultado ?: null;
    }


    public function existeUsuario(
        string $usuario
    ): bool {

        $sql = "
            SELECT COUNT(*)
            FROM usuarios
            WHERE usuario = ?
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $usuario
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function crearRevisor(
        string $usuario,
        string $password
    ): bool {

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "
            INSERT INTO usuarios
            (
                usuario,
                password,
                rol,
                activo
            )
            VALUES
            (
                ?,
                ?,
                'REVISOR',
                1
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $usuario,
            $passwordHash
        ]);
    }

    public function cambiarEstadoRevisor(
        int $id
    ): bool {

        $sql = "
            UPDATE usuarios
            SET activo =
                CASE
                    WHEN activo = 1 THEN 0
                    ELSE 1
                END
            WHERE id = ?
            AND rol = 'REVISOR'
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $id
        ]);
    }

    public function cambiarPassword(
        int $id,
        string $password
    ): bool {

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "
            UPDATE usuarios
            SET password = ?
            WHERE id = ?
            AND rol = 'REVISOR'
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $passwordHash,
            $id
        ]);
    }

    public function historialRevisiones(
        ?int $revisorId = null
    ): array {

        $sql = "
            SELECT

                i.id AS informe_id,

                i.escuela_id,

                i.revisor_id,

                i.tipo,

                i.estado,

                i.fecha,

                i.fecha_envio,

                i.fecha_revision,

                e.cct,

                e.nombre AS escuela,

                e.entidad,

                e.municipio,

                u.usuario AS revisor,

                p.anio,

                p.tipo AS tipo_periodo,

                (
                    SELECT COUNT(*)
                    FROM observaciones o
                    WHERE o.informe_id = i.id
                ) AS cantidad_observaciones

            FROM informes i

            INNER JOIN escuelas e
                ON e.id = i.escuela_id

            INNER JOIN usuarios u
                ON u.id = i.revisor_id
                AND u.rol = 'REVISOR'

            LEFT JOIN periodos p
                ON p.id = i.periodo_id

            WHERE i.revisor_id IS NOT NULL
        ";

        $params = [];


        if (
            $revisorId !== null
            &&
            $revisorId > 0
        ) {

            $sql .= "
                AND i.revisor_id = ?
            ";

            $params[] = $revisorId;
        }


        $sql .= "
            ORDER BY
                i.fecha_revision DESC,
                i.id DESC
        ";


        $stmt = $this->db->prepare($sql);

        $stmt->execute(
            $params
        );

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


public function crearUsuarioEscuela(
    string $usuario,
    string $password
): int {

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    $sql = "
        INSERT INTO usuarios
        (
            usuario,
            password,
            rol,
            activo
        )
        VALUES
        (
            ?,
            ?,
            'ESCUELA',
            1
        )
    ";


    $stmt = $this->db->prepare(
        $sql
    );


    $stmt->execute([
        $usuario,
        $passwordHash
    ]);


    return (int)
        $this->db->lastInsertId();
}


    public function historialDeRevisor(
        int $revisorId
    ): array {

        return $this->historialRevisiones(
            $revisorId
        );
    }


    public function contarRevisiones(
        int $revisorId
    ): int {

        $sql = "
            SELECT COUNT(*)
            FROM informes
            WHERE revisor_id = ?
            AND fecha_revision IS NOT NULL
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $revisorId
        ]);

        return (int)$stmt->fetchColumn();
    }

    public function contarRevisionesTotales(): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM informes
            WHERE revisor_id IS NOT NULL
            AND fecha_revision IS NOT NULL
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }
}