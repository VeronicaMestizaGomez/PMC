<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class Informe
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    private function tiposPermitidos(): array
    {
        return [
            'DIAGNOSTICO',
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];
    }

    private function tiposEtapa(): array
    {
        return [
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];
    }

    private function estadosEditables(): array
    {
        return [
            'NO_INICIADO',
            'BORRADOR'
        ];
    }

    private function estadosCongelados(): array
    {
        return [
            'ENVIADO',
            'OBSERVADO'
        ];
    }

    public function preguntasPorTipo(
        string $tipo
    ): array {

        $tipo = strtoupper(trim($tipo));

        if (
            !in_array(
                $tipo,
                $this->tiposPermitidos(),
                true
            )
        ) {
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
            AND activo = 1

            ORDER BY
                orden ASC,
                id ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $tipo
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function opcionesPregunta(
        int $preguntaId
    ): array {

        if ($preguntaId <= 0) {
            return [];
        }

        $sql = "
            SELECT
                id,
                pregunta_id,
                opcion,
                orden

            FROM pregunta_opciones

            WHERE pregunta_id = ?

            ORDER BY
                orden ASC,
                id ASC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $preguntaId
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function periodoActivo(
        string $tipo
    ): ?array {

        $tipo = strtoupper(trim($tipo));

        if (
            !in_array(
                $tipo,
                $this->tiposEtapa(),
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

            AND fecha_inicio IS NOT NULL
            AND fecha_fin IS NOT NULL

            AND CURDATE()
                BETWEEN fecha_inicio
                AND fecha_fin

            ORDER BY
                anio DESC,
                id DESC

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $tipo
        ]);

        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        return $resultado ?: null;
    }

    public function buscarPeriodoPorId(
        int $periodoId
    ): ?array {

        if ($periodoId <= 0) {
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

            WHERE id = ?

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $periodoId
        ]);

        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        return $resultado ?: null;
    }

    public function periodoEstaActivo(
        int $periodoId,
        string $tipo
    ): bool {

        $tipo = strtoupper(trim($tipo));

        if (
            $periodoId <= 0
            ||
            !in_array(
                $tipo,
                $this->tiposEtapa(),
                true
            )
        ) {
            return false;
        }

        $sql = "
            SELECT id

            FROM periodos

            WHERE id = ?
            AND tipo = ?
            AND estado = 'ABIERTO'

            AND fecha_inicio IS NOT NULL
            AND fecha_fin IS NOT NULL

            AND CURDATE()
                BETWEEN fecha_inicio
                AND fecha_fin

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $periodoId,
            $tipo
        ]);

        return (bool)
            $stmt->fetchColumn();
    }

    public function obtenerDiagnostico(
        int $escuelaId
    ): ?array {

        $sql = "
            SELECT
                i.id,
                i.escuela_id,
                i.periodo_id,
                i.fecha,
                i.fecha_envio,
                i.fecha_revision,
                i.estado,
                i.tipo

            FROM informes i

            WHERE i.escuela_id = ?
            AND i.tipo = 'DIAGNOSTICO'

            ORDER BY i.id DESC

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $escuelaId
        ]);

        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        return $resultado ?: null;
    }

    public function crearDiagnostico(
        int $escuelaId
    ): int {

        if ($escuelaId <= 0) {
            return 0;
        }

        $sqlExiste = "
            SELECT id

            FROM informes

            WHERE escuela_id = ?
            AND tipo = 'DIAGNOSTICO'

            ORDER BY id ASC

            LIMIT 1
        ";

        $stmtExiste =
            $this->db->prepare(
                $sqlExiste
            );

        $stmtExiste->execute([
            $escuelaId
        ]);

        $existente =
            $stmtExiste->fetchColumn();

        if ($existente !== false) {
            return (int) $existente;
        }

        $sql = "
            INSERT INTO informes
            (
                escuela_id,
                periodo_id,
                fecha,
                estado,
                tipo
            )

            VALUES
            (
                ?,
                NULL,
                NOW(),
                'NO_INICIADO',
                'DIAGNOSTICO'
            )
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $escuelaId
        ]);

        return (int)
            $this->db->lastInsertId();
    }

    public function buscarInformePorPeriodo(
        int $escuelaId,
        int $periodoId,
        string $tipo
    ): ?array {

        $tipo = strtoupper(trim($tipo));

        if (
            $escuelaId <= 0
            ||
            $periodoId <= 0
            ||
            !in_array(
                $tipo,
                $this->tiposEtapa(),
                true
            )
        ) {
            return null;
        }

        $sql = "
            SELECT
                id,
                escuela_id,
                periodo_id,
                revisor_id,
                fecha,
                fecha_envio,
                fecha_revision,
                estado,
                tipo

            FROM informes

            WHERE escuela_id = ?
            AND periodo_id = ?
            AND tipo = ?

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $escuelaId,
            $periodoId,
            $tipo
        ]);

        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        return $resultado ?: null;
    }

    public function crearInforme(
        int $escuelaId,
        int $periodoId,
        string $tipo
    ): int {

        $tipo = strtoupper(trim($tipo));

        if (
            $escuelaId <= 0
            ||
            $periodoId <= 0
            ||
            !in_array(
                $tipo,
                $this->tiposEtapa(),
                true
            )
        ) {
            return 0;
        }

        $periodo =
            $this->buscarPeriodoPorId(
                $periodoId
            );

        if (!$periodo) {
            return 0;
        }

        if (
            strtoupper(
                (string) $periodo['tipo']
            ) !== $tipo
        ) {
            return 0;
        }

        $existente =
            $this->buscarInformePorPeriodo(
                $escuelaId,
                $periodoId,
                $tipo
            );

        if ($existente) {
            return (int)
                $existente['id'];
        }

        if (
            !$this->periodoEstaActivo(
                $periodoId,
                $tipo
            )
        ) {
            return 0;
        }

        $sql = "
            INSERT INTO informes
            (
                escuela_id,
                periodo_id,
                fecha,
                estado,
                tipo
            )

            VALUES
            (
                ?,
                ?,
                NOW(),
                'NO_INICIADO',
                ?
            )
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $escuelaId,
            $periodoId,
            $tipo
        ]);

        return (int)
            $this->db->lastInsertId();
    }

    public function obtenerInformeBasico(
        int $informeId
    ): ?array {

        if ($informeId <= 0) {
            return null;
        }

        $sql = "
            SELECT
                id,
                escuela_id,
                periodo_id,
                revisor_id,
                fecha,
                fecha_envio,
                fecha_revision,
                estado,
                tipo

            FROM informes

            WHERE id = ?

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

    public function obtenerInformeEscuela(
        int $informeId,
        int $escuelaId
    ): ?array {

        if (
            $informeId <= 0
            ||
            $escuelaId <= 0
        ) {
            return null;
        }

        $sql = "
            SELECT

                i.id,
                i.escuela_id,
                i.periodo_id,
                i.revisor_id,

                i.fecha,
                i.fecha_envio,
                i.fecha_revision,

                i.estado,
                i.tipo,

                e.cct,
                e.nombre AS escuela,
                e.entidad,
                e.municipio,
                e.nivel,

                p.anio,
                p.tipo AS tipo_periodo,
                p.fecha_inicio,
                p.fecha_fin,
                p.estado AS estado_periodo

            FROM informes i

            INNER JOIN escuelas e
                ON e.id = i.escuela_id

            LEFT JOIN periodos p
                ON p.id = i.periodo_id

            WHERE i.id = ?
            AND i.escuela_id = ?

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $informeId,
            $escuelaId
        ]);

        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        return $resultado ?: null;
    }

    public function puedeModificar(
        int $informeId
    ): bool {

        $informe =
            $this->obtenerInformeBasico(
                $informeId
            );

        if (!$informe) {
            return false;
        }

        $estado =
            strtoupper(
                trim(
                    (string) $informe['estado']
                )
            );

        $tipo =
            strtoupper(
                trim(
                    (string) $informe['tipo']
                )
            );

        if (
            in_array(
                $estado,
                $this->estadosCongelados(),
                true
            )
        ) {
            return false;
        }

        if ($tipo === 'DIAGNOSTICO') {

            return in_array(
                $estado,
                [
                    'NO_INICIADO',
                    'BORRADOR'
                ],
                true
            );
        }

        if (
            !in_array(
                $estado,
                $this->estadosEditables(),
                true
            )
        ) {
            return false;
        }

        return $this->periodoEstaActivo(
            (int) $informe['periodo_id'],
            $tipo
        );
    }

    public function puedeEditar(
        int $informeId
    ): bool {

        return $this->puedeModificar(
            $informeId
        );
    }

    public function perteneceAEscuela(
        int $informeId,
        int $escuelaId
    ): bool {

        $sql = "
            SELECT id

            FROM informes

            WHERE id = ?
            AND escuela_id = ?

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $informeId,
            $escuelaId
        ]);

        return (bool)
            $stmt->fetchColumn();
    }

    public function marcarBorrador(
        int $informeId,
        int $escuelaId
    ): bool {

        $informe =
            $this->obtenerInformeBasico(
                $informeId
            );

        if (!$informe) {
            return false;
        }

        if (
            (int) $informe['escuela_id']
            !== $escuelaId
        ) {
            return false;
        }

        $estado =
            strtoupper(
                trim(
                    (string) $informe['estado']
                )
            );

        if (
            in_array(
                $estado,
                $this->estadosCongelados(),
                true
            )
        ) {
            return false;
        }

        if (
            !$this->puedeModificar(
                $informeId
            )
        ) {
            return false;
        }

        if ($estado === 'BORRADOR') {
            return true;
        }

        $sql = "
            UPDATE informes

            SET estado = 'BORRADOR'

            WHERE id = ?
            AND escuela_id = ?
            AND estado = 'NO_INICIADO'
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $informeId,
            $escuelaId
        ]);

        return $stmt->rowCount() === 1;
    }

    public function marcarComoBorrador(
        int $informeId,
        int $escuelaId
    ): bool {

        return $this->marcarBorrador(
            $informeId,
            $escuelaId
        );
    }

    public function guardarRespuesta(
        int $informeId,
        int $preguntaId,
        string $respuesta
    ): bool {

        if (
            $informeId <= 0
            ||
            $preguntaId <= 0
        ) {
            return false;
        }

        $informe =
            $this->obtenerInformeBasico(
                $informeId
            );

        if (!$informe) {
            return false;
        }

        if (
            !$this->puedeModificar(
                $informeId
            )
        ) {
            return false;
        }

        $sqlPregunta = "
            SELECT id

            FROM preguntas

            WHERE id = ?
            AND tipo = ?
            AND activo = 1

            LIMIT 1
        ";

        $stmtPregunta =
            $this->db->prepare(
                $sqlPregunta
            );

        $stmtPregunta->execute([
            $preguntaId,
            $informe['tipo']
        ]);

        if (
            !$stmtPregunta->fetchColumn()
        ) {
            return false;
        }

        $sqlExiste = "
            SELECT id

            FROM respuestas

            WHERE informe_id = ?
            AND pregunta_id = ?

            LIMIT 1
        ";

        $stmtExiste =
            $this->db->prepare(
                $sqlExiste
            );

        $stmtExiste->execute([
            $informeId,
            $preguntaId
        ]);

        $existente =
            $stmtExiste->fetchColumn();

        if ($existente !== false) {

            $sql = "
                UPDATE respuestas

                SET respuesta = ?

                WHERE id = ?
            ";

            $stmt =
                $this->db->prepare(
                    $sql
                );

            return $stmt->execute([
                $respuesta,
                $existente
            ]);
        }

        $sql = "
            INSERT INTO respuestas
            (
                informe_id,
                pregunta_id,
                respuesta
            )

            VALUES
            (
                ?,
                ?,
                ?
            )
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        return $stmt->execute([
            $informeId,
            $preguntaId,
            $respuesta
        ]);
    }

    public function obtenerRespuestas(
        int $informeId
    ): array {

        if ($informeId <= 0) {
            return [];
        }

        $sql = "
            SELECT

                r.id,
                r.informe_id,
                r.pregunta_id,
                r.respuesta,

                p.pregunta,
                p.tipo,
                p.tipo_respuesta,
                p.obligatoria,
                p.orden

            FROM respuestas r

            INNER JOIN preguntas p
                ON p.id = r.pregunta_id

            WHERE r.informe_id = ?

            ORDER BY
                p.orden ASC,
                p.id ASC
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

    public function informeCompleto(
        int $informeId
    ): bool {

        $informe =
            $this->obtenerInformeBasico(
                $informeId
            );

        if (!$informe) {
            return false;
        }

        $sql = "
            SELECT COUNT(*)

            FROM preguntas

            WHERE tipo = ?
            AND activo = 1
            AND obligatoria = 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $informe['tipo']
        ]);

        $total =
            (int) $stmt->fetchColumn();

        if ($total <= 0) {
            return true;
        }

        $sql = "
            SELECT COUNT(DISTINCT r.pregunta_id)

            FROM respuestas r

            INNER JOIN preguntas p
                ON p.id = r.pregunta_id

            WHERE r.informe_id = ?

            AND p.tipo = ?
            AND p.activo = 1
            AND p.obligatoria = 1

            AND TRIM(
                COALESCE(
                    r.respuesta,
                    ''
                )
            ) <> ''
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $informeId,
            $informe['tipo']
        ]);

        $contestadas =
            (int) $stmt->fetchColumn();

        return $contestadas === $total;
    }

    public function enviarInforme(
        int $informeId,
        int $escuelaId
    ): bool {

        $informe =
            $this->obtenerInformeBasico(
                $informeId
            );

        if (!$informe) {
            return false;
        }

        if (
            (int) $informe['escuela_id']
            !== $escuelaId
        ) {
            return false;
        }

        if (
            in_array(
                strtoupper(
                    (string) $informe['estado']
                ),
                $this->estadosCongelados(),
                true
            )
        ) {
            return false;
        }

        if (
            !$this->puedeModificar(
                $informeId
            )
        ) {
            return false;
        }

        if (
            !$this->informeCompleto(
                $informeId
            )
        ) {
            return false;
        }

        $sql = "
            UPDATE informes

            SET
                estado = 'ENVIADO',
                fecha_envio = NOW()

            WHERE id = ?
            AND escuela_id = ?

            AND estado IN (
                'NO_INICIADO',
                'BORRADOR'
            )
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $informeId,
            $escuelaId
        ]);

        return $stmt->rowCount() === 1;
    }

    public function historialEscuela(
    int $escuelaId,
    ?string $tipo = null,
    ?string $estado = null,
    ?int $anio = null
): array {

    if ($escuelaId <= 0) {
        return [];
    }

    $sql = "
        SELECT

            i.id,
            i.escuela_id,
            i.periodo_id,

            i.fecha,
            i.fecha_envio,
            i.fecha_revision,

            i.estado,
            i.tipo,

            p.anio,
            p.fecha_inicio,
            p.fecha_fin,
            p.estado AS periodo_estado

        FROM informes i

        LEFT JOIN periodos p
            ON p.id = i.periodo_id

        WHERE i.escuela_id = ?

    ";

    $params = [
        $escuelaId
    ];

    if (
        $tipo !== null
        &&
        $tipo !== ''
    ) {

        $sql .= "
            AND i.tipo = ?
        ";

        $params[] = $tipo;
    }

    if (
        $estado !== null
        &&
        $estado !== ''
    ) {

        $sql .= "
            AND i.estado = ?
        ";

        $params[] = $estado;
    }


    if (
        $anio !== null
        &&
        $anio > 0
    ) {

        $sql .= "
            AND p.anio = ?
        ";

        $params[] = $anio;
    }

    $sql .= "
        ORDER BY

            CASE
                WHEN i.tipo = 'DIAGNOSTICO'
                THEN 0
                WHEN i.tipo = 'ELABORACION'
                THEN 1
                WHEN i.tipo = 'PARCIAL'
                THEN 2
                WHEN i.tipo = 'FINAL'
                THEN 3
                ELSE 4
            END,

            COALESCE(p.anio, 0) DESC,

            i.id DESC
    ";

    $stmt =
        $this->db->prepare(
            $sql
        );

    $stmt->execute(
        $params
    );

    return $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );
}

public function aniosHistorialEscuela(
    int $escuelaId
): array {

    if ($escuelaId <= 0) {
        return [];
    }

    $sql = "
        SELECT DISTINCT
            p.anio

        FROM informes i

        INNER JOIN periodos p
            ON p.id = i.periodo_id

        WHERE i.escuela_id = ?
        AND p.anio IS NOT NULL

        ORDER BY
            p.anio DESC
    ";

    $stmt =
        $this->db->prepare(
            $sql
        );

    $stmt->execute([
        $escuelaId
    ]);

    return $stmt->fetchAll(
        PDO::FETCH_COLUMN
    );
}

    public function obtenerEstado(
        int $informeId
    ): ?string {

        if ($informeId <= 0) {
            return null;
        }

        $sql = "
            SELECT estado

            FROM informes

            WHERE id = ?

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
            $stmt->fetchColumn();

        return $resultado !== false
            ? (string) $resultado
            : null;
    }

    public function estaCongelado(
        int $informeId
    ): bool {

        return in_array(
            $this->obtenerEstado(
                $informeId
            ),
            $this->estadosCongelados(),
            true
        );
    }

    public function existeInforme(
        int $escuelaId,
        int $periodoId,
        string $tipo
    ): bool {

        return $this->buscarInformePorPeriodo(
            $escuelaId,
            $periodoId,
            $tipo
        ) !== null;
    }

    public function diagnosticoCompletado(
        int $escuelaId
    ): bool {

        $sql = "
            SELECT id

            FROM informes

            WHERE escuela_id = ?
            AND tipo = 'DIAGNOSTICO'

            AND estado IN (
                'ENVIADO',
                'OBSERVADO'
            )

            LIMIT 1
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $escuelaId
        ]);

        return (bool)
            $stmt->fetchColumn();
    }

    public function informesEscuela(
        int $escuelaId
    ): array {

        $sql = "
            SELECT

                i.id,
                i.escuela_id,
                i.periodo_id,

                i.fecha,
                i.fecha_envio,
                i.fecha_revision,

                i.estado,
                i.tipo,

                p.anio,
                p.fecha_inicio,
                p.fecha_fin,
                p.estado AS periodo_estado

            FROM informes i

            LEFT JOIN periodos p
                ON p.id = i.periodo_id

            WHERE i.escuela_id = ?

            ORDER BY

                CASE
                    WHEN i.tipo = 'DIAGNOSTICO'
                    THEN 0
                    ELSE 1
                END,

                COALESCE(p.anio, 0) DESC,

                i.id DESC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $escuelaId
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function obtenerInforme(
        int $informeId
    ): ?array {

        if ($informeId <= 0) {
            return null;
        }

        $sql = "
            SELECT

                i.id,
                i.escuela_id,
                i.periodo_id,
                i.revisor_id,

                i.fecha,
                i.fecha_envio,
                i.fecha_revision,

                i.estado,
                i.tipo,

                e.cct,
                e.nombre AS escuela,
                e.entidad,
                e.municipio,
                e.nivel,

                p.anio,
                p.fecha_inicio,
                p.fecha_fin

            FROM informes i

            INNER JOIN escuelas e
                ON e.id = i.escuela_id

            LEFT JOIN periodos p
                ON p.id = i.periodo_id

            WHERE i.id = ?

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

    public function informesParaRevision(): array
    {
        $sql = "
            SELECT

                i.id,
                i.escuela_id,
                i.periodo_id,
                i.revisor_id,

                i.fecha,
                i.fecha_envio,
                i.fecha_revision,

                i.estado,
                i.tipo,

                e.cct,
                e.nombre AS escuela,
                e.entidad,
                e.municipio,
                e.nivel,

                u.usuario AS revisor,

                p.anio,
                p.fecha_inicio,
                p.fecha_fin

            FROM informes i

            INNER JOIN escuelas e
                ON e.id = i.escuela_id

            LEFT JOIN usuarios u
                ON u.id = i.revisor_id
                AND u.rol = 'REVISOR'

            LEFT JOIN periodos p
                ON p.id = i.periodo_id

            WHERE i.estado IN (
                'ENVIADO',
                'OBSERVADO'
            )

            ORDER BY

                CASE
                    WHEN i.estado = 'ENVIADO'
                    THEN 0
                    ELSE 1
                END,

                i.fecha_envio DESC,
                i.id DESC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function marcarComoRevisado(
        int $informeId,
        int $revisorId
    ): bool {

        if (
            $informeId <= 0
            ||
            $revisorId <= 0
        ) {
            return false;
        }

        $sql = "
            UPDATE informes

            SET
                estado = 'OBSERVADO',
                revisor_id = ?,
                fecha_revision = NOW()

            WHERE id = ?
            AND estado = 'ENVIADO'
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute([
            $revisorId,
            $informeId
        ]);

        return $stmt->rowCount() === 1;
    }

    public function historialAdmin(
        ?string $buscar = null,
        ?int $revisorId = null,
        ?string $estado = null,
        ?string $tipo = null
    ): array {

        $sql = "
            SELECT

                i.id AS informe_id,

                i.escuela_id,
                i.periodo_id,
                i.revisor_id,

                i.fecha,
                i.fecha_envio,
                i.fecha_revision,

                i.estado,
                i.tipo,

                e.cct,
                e.nombre AS escuela,
                e.entidad,
                e.municipio,
                e.nivel,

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

            LEFT JOIN usuarios u
                ON u.id = i.revisor_id
                AND u.rol = 'REVISOR'

            LEFT JOIN periodos p
                ON p.id = i.periodo_id

            WHERE 1 = 1
        ";

        $params = [];

        if (
            $buscar !== null
            &&
            trim($buscar) !== ''
        ) {

            $sql .= "
                AND (
                    e.cct LIKE ?
                    OR e.nombre LIKE ?
                    OR e.entidad LIKE ?
                    OR e.municipio LIKE ?
                    OR u.usuario LIKE ?
                )
            ";

            $texto =
                '%' .
                trim($buscar) .
                '%';

            $params[] = $texto;
            $params[] = $texto;
            $params[] = $texto;
            $params[] = $texto;
            $params[] = $texto;
        }

        if (
            $revisorId !== null
            &&
            $revisorId > 0
        ) {

            $sql .= "
                AND i.revisor_id = ?
            ";

            $params[] =
                $revisorId;
        }

        if (
            $estado !== null
            &&
            $estado !== ''
        ) {

            $sql .= "
                AND i.estado = ?
            ";

            $params[] =
                $estado;
        }

        if (
            $tipo !== null
            &&
            $tipo !== ''
        ) {

            $sql .= "
                AND i.tipo = ?
            ";

            $params[] =
                $tipo;
        }

        $sql .= "
            ORDER BY

                i.fecha_revision DESC,
                i.fecha_envio DESC,
                i.id DESC
        ";

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute(
            $params
        );

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}