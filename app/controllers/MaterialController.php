<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Middleware;
use app\models\Material;

class MaterialController
{
    private Material $material;


    private const MAX_FILE_SIZE =
        10 * 1024 * 1024;


    private const EXTENSIONES_PERMITIDAS = [
        'pdf',
        'jpg',
        'jpeg',
        'png'
    ];


    private const MIME_PERMITIDOS = [
        'application/pdf',
        'image/jpeg',
        'image/png'
    ];

    public function __construct()
    {
        Middleware::admin();

        $this->material =
            new Material();
    }

    public function index(): void
    {
        $materiales =
            $this->material->todos();


        $mensaje =
            $_SESSION['success'] ?? null;


        $error =
            $_SESSION['error'] ?? null;


        unset(
            $_SESSION['success'],
            $_SESSION['error']
        );


        require __DIR__
            . '/../views/admin/materiales/index.php';
    }


    public function guardar(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect(
                'admin/materiales'
            );
        }


        $tipo =
            strtoupper(
                trim(
                    (string)(
                        $_POST['tipo'] ?? ''
                    )
                )
            );


        $titulo =
            trim(
                (string)(
                    $_POST['titulo'] ?? ''
                )
            );


        $descripcion =
            trim(
                (string)(
                    $_POST['descripcion'] ?? ''
                )
            );


        $anioTexto =
            trim(
                (string)(
                    $_POST['anio'] ?? ''
                )
            );

        $tiposPermitidos = [
            'LINEAMIENTO',
            'GUIA',
            'ESQUEMA'
        ];


        if (
            !in_array(
                $tipo,
                $tiposPermitidos,
                true
            )
        ) {

            $_SESSION['error'] =
                'El tipo de material no es válido.';

            $this->redirect(
                'admin/materiales'
            );
        }


        if ($titulo === '') {

            $_SESSION['error'] =
                'Debes indicar el título del material.';

            $this->redirect(
                'admin/materiales'
            );
        }


        if (
            mb_strlen($titulo) > 255
        ) {

            $_SESSION['error'] =
                'El título no puede superar los 255 caracteres.';

            $this->redirect(
                'admin/materiales'
            );
        }


        $anio = null;


        if ($anioTexto !== '') {

            if (
                !ctype_digit($anioTexto)
            ) {

                $_SESSION['error'] =
                    'El año no es válido.';

                $this->redirect(
                    'admin/materiales'
                );
            }


            $anio =
                (int)$anioTexto;


            if (
                $anio < 2000 ||
                $anio > 2100
            ) {

                $_SESSION['error'] =
                    'El año debe estar entre 2000 y 2100.';

                $this->redirect(
                    'admin/materiales'
                );
            }
        }

        if (
            !isset($_FILES['archivo'])
        ) {

            $_SESSION['error'] =
                'Debes seleccionar un archivo.';

            $this->redirect(
                'admin/materiales'
            );
        }

        $directorio =
            dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR
            . 'private'
            . DIRECTORY_SEPARATOR
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'materiales';

        if (
            !is_dir($directorio)
        ) {

            if (
                !mkdir(
                    $directorio,
                    0750,
                    true
                )
            ) {

                $_SESSION['error'] =
                    'No fue posible crear el directorio de archivos.';

                $this->redirect(
                    'admin/materiales'
                );
            }
        }

        $archivoGuardado = null;


        try {

            $archivoGuardado =
                $this->procesarArchivo(
                    $_FILES['archivo'],
                    $directorio
                );

            $this->material->crear(
                $tipo,
                $titulo,
                $descripcion,
                $archivoGuardado,
                null,
                $anio
            );


            $_SESSION['success'] =
                'Material cargado correctamente.';


        } catch (\Throwable $e) {

            if (
                $archivoGuardado !== null
            ) {

                $rutaArchivo =
                    $directorio
                    . DIRECTORY_SEPARATOR
                    . basename(
                        $archivoGuardado
                    );


                if (
                    is_file($rutaArchivo)
                ) {

                    @unlink(
                        $rutaArchivo
                    );
                }
            }


            $_SESSION['error'] =
                $e->getMessage();
        }


        $this->redirect(
            'admin/materiales'
        );
    }

    private function procesarArchivo(
        array $archivo,
        string $directorio
    ): string {


        $error =
            (int)(
                $archivo['error']
                ?? UPLOAD_ERR_NO_FILE
            );


        if (
            $error !== UPLOAD_ERR_OK
        ) {

            throw new \RuntimeException(
                $this->mensajeErrorUpload(
                    $error
                )
            );
        }

        $tamano =
            (int)(
                $archivo['size'] ?? 0
            );


        if (
            $tamano <= 0
        ) {

            throw new \RuntimeException(
                'El archivo está vacío.'
            );
        }


        if (
            $tamano > self::MAX_FILE_SIZE
        ) {

            throw new \RuntimeException(
                'El archivo supera el límite de 10 MB.'
            );
        }

        $tmp =
            (string)(
                $archivo['tmp_name'] ?? ''
            );


        if (
            $tmp === ''
            ||
            !is_uploaded_file($tmp)
        ) {

            throw new \RuntimeException(
                'La subida del archivo no es válida.'
            );
        }

        $nombreOriginal =
            (string)(
                $archivo['name'] ?? ''
            );

        $extension =
            strtolower(
                pathinfo(
                    $nombreOriginal,
                    PATHINFO_EXTENSION
                )
            );


        if (
            !in_array(
                $extension,
                self::EXTENSIONES_PERMITIDAS,
                true
            )
        ) {

            throw new \RuntimeException(
                'Solo se permiten archivos PDF, JPG, JPEG y PNG.'
            );
        }

        $finfo =
            new \finfo(
                FILEINFO_MIME_TYPE
            );


        $mime =
            $finfo->file($tmp);


        if (
            !in_array(
                $mime,
                self::MIME_PERMITIDOS,
                true
            )
        ) {

            throw new \RuntimeException(
                'El contenido real del archivo no corresponde a un formato permitido.'
            );
        }

        if (
            str_starts_with(
                $mime,
                'image/'
            )
        ) {

            $imagen =
                @getimagesize($tmp);


            if (
                $imagen === false
            ) {

                throw new \RuntimeException(
                    'El archivo de imagen no es válido.'
                );
            }


            $mimeImagen =
                $imagen['mime'] ?? '';


            if (
                !in_array(
                    $mimeImagen,
                    [
                        'image/jpeg',
                        'image/png'
                    ],
                    true
                )
            ) {

                throw new \RuntimeException(
                    'El formato de imagen no está permitido.'
                );
            }
        }

        if (
            $mime === 'application/pdf'
        ) {

            $handle =
                @fopen(
                    $tmp,
                    'rb'
                );


            if (
                $handle === false
            ) {

                throw new \RuntimeException(
                    'No fue posible verificar el PDF.'
                );
            }


            $cabecera =
                fread(
                    $handle,
                    5
                );


            fclose($handle);


            if (
                $cabecera !== '%PDF-'
            ) {

                throw new \RuntimeException(
                    'El archivo PDF no tiene una estructura válida.'
                );
            }
        }

        $nombreSeguro =
            bin2hex(
                random_bytes(24)
            )
            . '.'
            . $extension;

        $rutaFinal =
            $directorio
            . DIRECTORY_SEPARATOR
            . $nombreSeguro;

        if (
            !move_uploaded_file(
                $tmp,
                $rutaFinal
            )
        ) {

            throw new \RuntimeException(
                'No fue posible guardar el archivo.'
            );
        }

        @chmod(
            $rutaFinal,
            0640
        );

        return $nombreSeguro;
    }

    public function cambiarEstado(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            $this->redirect(
                'admin/materiales'
            );
        }


        $id =
            (int)(
                $_POST['id'] ?? 0
            );


        if (
            $id <= 0
        ) {

            $_SESSION['error'] =
                'Material no válido.';

            $this->redirect(
                'admin/materiales'
            );
        }


        if (
            $this->material->cambiarEstado(
                $id
            )
        ) {

            $_SESSION['success'] =
                'Estado del material actualizado correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible actualizar el estado.';
        }


        $this->redirect(
            'admin/materiales'
        );
    }

    public function descargar(): void
    {
        $id =
            (int)(
                $_GET['id'] ?? 0
            );


        if (
            $id <= 0
        ) {

            $this->error404();
        }


        $material =
            $this->material->buscarPorId(
                $id
            );


        if (!$material) {

            $this->error404();
        }


        $archivo =
            trim(
                (string)(
                    $material['archivo'] ?? ''
                )
            );


        if ($archivo === '') {

            $this->error404();
        }


        $nombreArchivo =
            basename($archivo);


        $directorio =
            dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR
            . 'private'
            . DIRECTORY_SEPARATOR
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'materiales';


        $ruta =
            $directorio
            . DIRECTORY_SEPARATOR
            . $nombreArchivo;


        if (
            !is_file($ruta)
            ||
            !is_readable($ruta)
        ) {

            $this->error404();
        }

        $finfo =
            new \finfo(
                FILEINFO_MIME_TYPE
            );


        $mime =
            $finfo->file($ruta);


        $mimesPermitidos = [
            'application/pdf',
            'image/jpeg',
            'image/png'
        ];


        if (
            !in_array(
                $mime,
                $mimesPermitidos,
                true
            )
        ) {

            $this->error404();
        }

        $titulo =
            trim(
                (string)(
                    $material['titulo']
                    ?? 'material'
                )
            );


        $extension =
            strtolower(
                pathinfo(
                    $nombreArchivo,
                    PATHINFO_EXTENSION
                )
            );


        $titulo =
            preg_replace(
                '/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ _-]/u',
                '',
                $titulo
            );


        $titulo =
            trim(
                (string)$titulo
            );


        if (
            $titulo === ''
        ) {
            $titulo = 'material';
        }


        $nombreDescarga =
            $titulo
            . '.'
            . $extension;


        header(
            'Content-Type: ' . $mime
        );


        header(
            'Content-Length: ' .
            filesize($ruta)
        );


        header(
            'Content-Disposition: attachment; filename="' .
            $nombreDescarga .
            '"'
        );


        header(
            'X-Content-Type-Options: nosniff'
        );


        readfile($ruta);

        exit;
    }

    private function mensajeErrorUpload(
        int $error
    ): string {

        return match ($error) {

            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE =>
                'El archivo supera el tamaño máximo permitido.',

            UPLOAD_ERR_PARTIAL =>
                'El archivo se cargó parcialmente.',

            UPLOAD_ERR_NO_FILE =>
                'No se seleccionó ningún archivo.',

            UPLOAD_ERR_NO_TMP_DIR =>
                'No existe el directorio temporal del servidor.',

            UPLOAD_ERR_CANT_WRITE =>
                'No fue posible escribir el archivo en el servidor.',

            UPLOAD_ERR_EXTENSION =>
                'Una extensión de PHP impidió la carga del archivo.',

            default =>
                'El archivo no pudo ser cargado.'
        };
    }

    private function error404(): never
    {
        http_response_code(404);

        exit(
            'Material no encontrado.'
        );
    }

    private function redirect(
        string $url
    ): never {

        header(
            'Location: ?url=' .
            urlencode($url)
        );

        exit;
    }
}