<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;

class Revisor
{
    private PDO $db;


    public function __construct()
    {
        $this->db =
            Database::connect();
    }

    public function obtenerPendientes(): array
    {
        $sql = "
            SELECT

                informes.id AS informe_id,

                informes.id,

                informes.tipo,

                informes.estado,

                informes.fecha,

                informes.fecha_envio,

                informes.fecha_revision,

                escuelas.cct,

                escuelas.nombre AS escuela,

                escuelas.entidad

            FROM informes

            INNER JOIN escuelas
                ON escuelas.id =
                   informes.escuela_id

            WHERE
                informes.estado = 'ENVIADO'

            ORDER BY
                informes.fecha_envio ASC,
                informes.id ASC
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

    public function obtenerInforme(
        int $id
    ): array|false {

        $sql = "
            SELECT

                informes.*,

                escuelas.nombre AS escuela,

                escuelas.cct,

                escuelas.entidad,

                escuelas.municipio

            FROM informes

            INNER JOIN escuelas
                ON escuelas.id =
                   informes.escuela_id

            WHERE
                informes.id = ?
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute([
            $id
        ]);


        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }

    public function obtenerRespuestas(
        int $id
    ): array {

        $sql = "
            SELECT

                preguntas.id AS pregunta_id,

                preguntas.pregunta,

                respuestas.respuesta

            FROM respuestas

            INNER JOIN preguntas
                ON preguntas.id =
                   respuestas.pregunta_id

            WHERE
                respuestas.informe_id = ?

            ORDER BY
                preguntas.orden ASC
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute([
            $id
        ]);


        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function buscarHistorial(
        string $busqueda,
        ?int $anio = null
    ): array {

        $sql = "
            SELECT

                informes.id AS informe_id,

                informes.id,

                informes.tipo,

                informes.estado,

                informes.fecha,

                informes.fecha_envio,

                informes.fecha_revision,

                escuelas.cct,

                escuelas.nombre AS escuela,

                escuelas.entidad

            FROM informes

            INNER JOIN escuelas
                ON escuelas.id =
                   informes.escuela_id

            WHERE

                (
                    escuelas.cct LIKE ?

                    OR

                    escuelas.nombre LIKE ?
                )

            AND

                informes.estado = 'OBSERVADO'
        ";


        $parametros = [
            '%' . $busqueda . '%',
            '%' . $busqueda . '%'
        ];


        if ($anio !== null) {

            $sql .= "
                AND YEAR(
                    informes.fecha_revision
                ) = ?
            ";

            $parametros[] =
                $anio;
        }


        $sql .= "
            ORDER BY

                informes.fecha_revision DESC,

                informes.id DESC
        ";


        $stmt =
            $this->db->prepare(
                $sql
            );


        $stmt->execute(
            $parametros
        );


        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}