<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class Pregunta
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function todas(): array
    {
        $sql = "
            SELECT
                id,
                tipo,
                pregunta,
                tipo_respuesta,
                obligatoria,
                orden,
                activo 
            FROM preguntas
            ORDER BY
                tipo ASC,
                orden ASC,
                id ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function porTipo(string $tipo): array
    {
        $tiposPermitidos = [
            'DIAGNOSTICO',
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];

        if (!in_array($tipo, $tiposPermitidos, true)) {
            return [];
        }

        $sql = "
            SELECT
                id,
                tipo,
                pregunta,
                tipo_respuesta,
                obligatoria,
                orden,
                activo
            FROM preguntas
            WHERE tipo = ?
            ORDER BY orden ASC, id ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $tipo
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function activasPorTipo(string $tipo): array
    {
        $tiposPermitidos = [
            'DIAGNOSTICO',
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];

        if (!in_array($tipo, $tiposPermitidos, true)) {
            return [];
        }

        $sql = "
            SELECT
                id,
                tipo,
                pregunta,
                tipo_respuesta,
                obligatoria,
                orden
            FROM preguntas
            WHERE tipo = ?
            AND activo = 1
            ORDER BY orden ASC, id ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $tipo
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = "
            SELECT
                id,
                tipo,
                pregunta,
                tipo_respuesta,
                obligatoria,
                orden,
                activo
            FROM preguntas
            WHERE id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $id
        ]);

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function crear(
        string $tipo,
        string $pregunta,
        string $tipoRespuesta,
        bool $obligatoria,
        int $orden
    ): int {
        $sql = "
            INSERT INTO preguntas
            (
                tipo,
                pregunta,
                tipo_respuesta,
                obligatoria,
                orden,
                activo
            )
            VALUES
            (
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
            $pregunta,
            $tipoRespuesta,
            $obligatoria ? 1 : 0,
            $orden
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function actualizar(
        int $id,
        string $tipo,
        string $pregunta,
        string $tipoRespuesta,
        bool $obligatoria,
        int $orden
    ): bool {
        $sql = "
            UPDATE preguntas
            SET
                tipo = ?,
                pregunta = ?,
                tipo_respuesta = ?,
                obligatoria = ?,
                orden = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $tipo,
            $pregunta,
            $tipoRespuesta,
            $obligatoria ? 1 : 0,
            $orden,
            $id
        ]);
    }

    public function cambiarEstado(
        int $id,
        int $activo
    ): bool {
        $activo = $activo === 1 ? 1 : 0;

        $sql = "
            UPDATE preguntas
            SET activo = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $activo,
            $id
        ]);
    }

    public function opciones(int $preguntaId): array
    {
        $sql = "
            SELECT
                id,
                pregunta_id,
                opcion,
                orden,
                activo
            FROM pregunta_opciones
            WHERE pregunta_id = ?
            ORDER BY orden ASC, id ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $preguntaId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregarOpcion(
        int $preguntaId,
        string $opcion,
        int $orden
    ): int {
        $sql = "
            INSERT INTO pregunta_opciones
            (
                pregunta_id,
                opcion,
                orden,
                activo
            )
            VALUES
            (
                ?,
                ?,
                ?,
                1
            )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $preguntaId,
            $opcion,
            $orden
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function eliminarOpcion(int $id): bool
    {
        $sql = "
            DELETE FROM pregunta_opciones
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $id
        ]);
    }
}