<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Database;
use app\models\Material;
use PDO;

class MaterialPublicController
{
    private Material $material;

    private PDO $db;


    public function __construct()
    {
        $this->material = new Material();

        $this->db = Database::connect();
    }

    public function ver(): void
    {

        $id = isset($_GET['id'])
            ? (int)$_GET['id']
            : 0;


        if ($id <= 0) {

            $this->notFound();
        }

        $material = $this->material->buscarPorId($id);


        if (!$material) {

            $this->notFound();
        }

        if ((int)$material['activo'] !== 1) {

            $this->notFound();
        }

        $nombreArchivo = null;


        if (!empty($material['archivo'])) {

            $nombreArchivo =
                basename(
                    (string)$material['archivo']
                );

        } elseif (!empty($material['imagen'])) {

            $nombreArchivo =
                basename(
                    (string)$material['imagen']
                );
        }


        if (
            $nombreArchivo === null
            ||
            $nombreArchivo === ''
        ) {

            $this->notFound();
        }

        $directorio =
            dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR
            . 'private'
            . DIRECTORY_SEPARATOR
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'materiales';

        $rutaArchivo =
            $directorio
            . DIRECTORY_SEPARATOR
            . $nombreArchivo;

        if (
            !is_file($rutaArchivo)
            ||
            !is_readable($rutaArchivo)
        ) {

            $this->notFound();
        }

        $finfo =
            new \finfo(
                FILEINFO_MIME_TYPE
            );


        $mime =
            $finfo->file(
                $rutaArchivo
            );

        $mimesPermitidos = [

            'application/pdf',

            'image/jpeg',

            'image/png',

        ];


        if (
            !in_array(
                $mime,
                $mimesPermitidos,
                true
            )
        ) {

            $this->notFound();
        }

        while (
            ob_get_level() > 0
        ) {

            ob_end_clean();
        }

        header(
            'Content-Type: ' . $mime
        );


        header(
            'Content-Length: ' .
            (string)filesize($rutaArchivo)
        );

        header(
            'Content-Disposition: inline; filename="' .
            basename($nombreArchivo) .
            '"'
        );


        header(
            'X-Content-Type-Options: nosniff'
        );


        header(
            'Cache-Control: public, max-age=3600'
        );

        readfile(
            $rutaArchivo
        );

        exit;
    }

    private function notFound(): never
    {
        http_response_code(404);

        exit(
            'Archivo no encontrado.'
        );
    }
}