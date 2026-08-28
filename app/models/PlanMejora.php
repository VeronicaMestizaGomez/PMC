<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class PlanMejora
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    private function esEstadoRevisado(
        string $estado
    ): bool {

        return in_array(
            strtoupper(trim($estado)),
            [
                'OBSERVADO',
                'REVISADO',
                'APROBADO'
            ],
            true
        );
    }

    public function obtenerPorEscuela(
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

                p.anio AS periodo_anio,
                p.tipo AS periodo_tipo,

                p.fecha_inicio,
                p.fecha_fin,

                p.estado AS periodo_estado

            FROM informes i

            INNER JOIN periodos p
                ON p.id = i.periodo_id

            WHERE i.escuela_id = ?

            AND i.tipo IN (
                'ELABORACION',
                'PARCIAL',
                'FINAL'
            )

            ORDER BY

                p.anio DESC,

                FIELD(
                    i.tipo,
                    'ELABORACION',
                    'PARCIAL',
                    'FINAL'
                ),

                i.id DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $escuelaId
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function etapasDisponibles(
        int $escuelaId
    ): array {

        $sql = "
            SELECT

                p.id AS periodo_id,

                p.anio,
                p.tipo,

                p.fecha_inicio,
                p.fecha_fin,

                p.estado AS periodo_estado,

                i.id AS informe_id,

                i.fecha,
                i.fecha_envio,
                i.fecha_revision,

                i.estado AS informe_estado

            FROM periodos p

            LEFT JOIN informes i

                ON i.periodo_id = p.id

                AND i.escuela_id = ?

            WHERE p.tipo IN (
                'ELABORACION',
                'PARCIAL',
                'FINAL'
            )

            ORDER BY

                p.anio DESC,

                FIELD(
                    p.tipo,
                    'ELABORACION',
                    'PARCIAL',
                    'FINAL'
                )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $escuelaId
        ]);

        $etapas =
            $stmt->fetchAll(
                PDO::FETCH_ASSOC
            );


        $hoy = date('Y-m-d');


        foreach ($etapas as &$etapa) {

            $etapa['disponible'] = false;

            $etapa['estado_captura'] =
                'NO_DISPONIBLE';

            $etapa['motivo'] =
                'Etapa no disponible.';


            $etapa['estado_informe'] =
                'NO_INICIADO';

            $etapa['mensaje_informe'] =
                'La captura todavía no ha comenzado.';


            $fechaInicio =
                $etapa['fecha_inicio']
                ?? null;


            $fechaFin =
                $etapa['fecha_fin']
                ?? null;


            $estadoInforme =
                strtoupper(
                    trim(
                        (string) (
                            $etapa['informe_estado']
                            ?? ''
                        )
                    )
                );


            $estadoPeriodo =
                strtoupper(
                    trim(
                        (string) (
                            $etapa['periodo_estado']
                            ?? ''
                        )
                    )
                );

            if ($estadoInforme === 'ENVIADO') {

                $etapa['estado_informe'] =
                    'ENVIADO';

                $etapa['mensaje_informe'] =
                    'El informe fue enviado y se encuentra pendiente de revisión.';

            } elseif (
                $this->esEstadoRevisado(
                    $estadoInforme
                )
            ) {

                $etapa['estado_informe'] =
                    'REVISADO';

                $etapa['estado_captura'] =
                    'REVISADO';

                $etapa['disponible'] =
                    false;

                $etapa['motivo'] =
                    'El informe ya fue revisado. Puedes consultarlo, pero la captura está cerrada.';

                $etapa['mensaje_informe'] =
                    'El informe ya fue revisado y solamente puede consultarse.';

                continue;

            } elseif ($estadoInforme === 'EN_PROCESO') {

                $etapa['estado_informe'] =
                    'EN_PROCESO';

                $etapa['mensaje_informe'] =
                    'La captura del informe está en proceso.';

            } elseif ($estadoInforme === 'BORRADOR') {

                $etapa['estado_informe'] =
                    'BORRADOR';

                $etapa['mensaje_informe'] =
                    'El informe se encuentra en borrador.';

            } elseif (
                $estadoInforme === 'NO_INICIADO'
            ) {

                $etapa['estado_informe'] =
                    'NO_INICIADO';

                $etapa['mensaje_informe'] =
                    'La captura todavía no ha comenzado.';
            }

            if (
                $estadoInforme === 'ENVIADO'
            ) {

                $etapa['disponible'] =
                    false;

                $etapa['estado_captura'] =
                    'EN_REVISION';

                $etapa['motivo'] =
                    'El informe fue enviado y se encuentra en revisión.';

                continue;
            }

            if (
                $estadoPeriodo !== 'ABIERTO'
            ) {

                $etapa['disponible'] =
                    false;

                $etapa['estado_captura'] =
                    'CERRADO';

                $etapa['motivo'] =
                    'El periodo se encuentra cerrado.';

                continue;
            }

            if (
                empty($fechaInicio)
                ||
                empty($fechaFin)
            ) {

                $etapa['disponible'] =
                    false;

                $etapa['estado_captura'] =
                    'NO_CONFIGURADO';

                $etapa['motivo'] =
                    'El periodo aún no ha sido configurado.';

                continue;
            }

            if (
                $hoy < $fechaInicio
            ) {

                $etapa['disponible'] =
                    false;

                $etapa['estado_captura'] =
                    'PROGRAMADO';

                $etapa['motivo'] =
                    'La etapa estará disponible a partir del '
                    . self::formatearFecha(
                        $fechaInicio
                    )
                    . '.';

                continue;
            }

            if (
                $hoy > $fechaFin
            ) {

                $etapa['disponible'] =
                    false;

                $etapa['estado_captura'] =
                    'VENCIDO';

                $etapa['motivo'] =
                    'La fecha de captura terminó el '
                    . self::formatearFecha(
                        $fechaFin
                    )
                    . '.';

                continue;
            }

            $etapa['disponible'] =
                true;

            $etapa['estado_captura'] =
                'DISPONIBLE';

            $etapa['motivo'] =
                'Disponible del '
                . self::formatearFecha(
                    $fechaInicio
                )
                . ' al '
                . self::formatearFecha(
                    $fechaFin
                )
                . '.';
        }


        unset($etapa);


        return $etapas;
    }

    public function obtenerEtapa(
        int $escuelaId,
        string $tipo,
        int $anio
    ): ?array {

        $tipo =
            strtoupper(
                trim($tipo)
            );


        $tiposPermitidos = [
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];


        if (
            !in_array(
                $tipo,
                $tiposPermitidos,
                true
            )
        ) {
            return null;
        }


        $sql = "
            SELECT

                p.id AS periodo_id,
                p.anio,
                p.tipo,

                p.fecha_inicio,
                p.fecha_fin,

                p.estado AS periodo_estado,

                i.id AS informe_id,

                i.fecha,
                i.fecha_envio,
                i.fecha_revision,

                i.estado AS informe_estado

            FROM periodos p

            LEFT JOIN informes i

                ON i.periodo_id = p.id

                AND i.escuela_id = ?

            WHERE p.tipo = ?

            AND p.anio = ?

            LIMIT 1
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute([
            $escuelaId,
            $tipo,
            $anio
        ]);


        $resultado =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        return $resultado ?: null;
    }

    public function crear(
        int $escuelaId,
        int $periodoId,
        string $tipo
    ): int {

        $tipo =
            strtoupper(
                trim($tipo)
            );


        $tiposPermitidos = [
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];


        if (
            !in_array(
                $tipo,
                $tiposPermitidos,
                true
            )
        ) {
            return 0;
        }

        $sqlPeriodo = "
            SELECT id

            FROM periodos

            WHERE id = ?

            AND tipo = ?

            LIMIT 1
        ";


        $stmtPeriodo =
            $this->db->prepare(
                $sqlPeriodo
            );


        $stmtPeriodo->execute([
            $periodoId,
            $tipo
        ]);


        if (!$stmtPeriodo->fetchColumn()) {
            return 0;
        }

        $sqlExiste = "
            SELECT id

            FROM informes

            WHERE escuela_id = ?

            AND periodo_id = ?

            AND tipo = ?

            LIMIT 1
        ";


        $stmtExiste =
            $this->db->prepare(
                $sqlExiste
            );


        $stmtExiste->execute([
            $escuelaId,
            $periodoId,
            $tipo
        ]);


        $existente =
            $stmtExiste->fetchColumn();


        if ($existente) {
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

    public function obtenerPorId(
        int $informeId,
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
                i.tipo,

                p.anio AS periodo_anio,
                p.tipo AS periodo_tipo,

                p.fecha_inicio,
                p.fecha_fin,

                p.estado AS periodo_estado

            FROM informes i

            INNER JOIN periodos p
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

    public function existe(
        int $escuelaId,
        int $periodoId,
        string $tipo
    ): bool {

        $sql = "
            SELECT id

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


        return (bool)
            $stmt->fetchColumn();
    }

    public function periodoDisponible(
        int $periodoId,
        string $tipo
    ): bool {

        $tipo =
            strtoupper(
                trim($tipo)
            );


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

    public function contarInformes(): int
    {
        $sql = "
            SELECT COUNT(*)

            FROM informes

            WHERE tipo IN (
                'ELABORACION',
                'PARCIAL',
                'FINAL'
            )
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute();


        return (int)
            $stmt->fetchColumn();
    }

    private static function formatearFecha(
        ?string $fecha
    ): string {

        if (
            empty($fecha)
        ) {
            return '';
        }


        $timestamp =
            strtotime($fecha);


        if (!$timestamp) {
            return $fecha;
        }


        return date(
            'd/m/Y',
            $timestamp
        );
    }
}