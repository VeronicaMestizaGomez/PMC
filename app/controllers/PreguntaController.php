<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Middleware;
use app\models\Pregunta;

class PreguntaController
{
    private Pregunta $pregunta;

    public function __construct()
    {
        $this->pregunta = new Pregunta();
    }

    public function index(): void
    {
        Middleware::admin();

        $preguntas = $this->pregunta->todas();

        require __DIR__ . '/../views/admin/preguntas/index.php';
    }

    public function crear(): void
    {
        Middleware::admin();

        require __DIR__ . '/../views/admin/preguntas/crear.php';
    }

    public function guardar(): void
    {
        Middleware::admin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->notFound();
        }

        $tipo = trim(
            (string) ($_POST['tipo'] ?? '')
        );

        $pregunta = trim(
            (string) ($_POST['pregunta'] ?? '')
        );

        $tipoRespuesta = trim(
            (string) ($_POST['tipo_respuesta'] ?? '')
        );

        $obligatoria = isset($_POST['obligatoria'])
            ? 1
            : 0;

        $orden = (int) (
            $_POST['orden'] ?? 0
        );

        $tiposPermitidos = [
            'DIAGNOSTICO',
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];

        if (!in_array($tipo, $tiposPermitidos, true)) {
            exit('Tipo de pregunta no válido.');
        }


        $tiposRespuestaPermitidos = [
            'TEXTO',
            'TEXTAREA',
            'NUMERO',
            'FECHA',
            'SI_NO',
            'SELECT',
            'RADIO',
            'CHECKBOX'
        ];

        if (
            !in_array(
                $tipoRespuesta,
                $tiposRespuestaPermitidos,
                true
            )
        ) {
            exit('Tipo de respuesta no válido.');
        }

        if ($pregunta === '') {
            exit('La pregunta es obligatoria.');
        }

        $preguntaId = $this->pregunta->crear(
            $tipo,
            $pregunta,
            $tipoRespuesta,
            $obligatoria === 1,
            $orden
        );

        $tiposConOpciones = [
            'SELECT',
            'RADIO',
            'CHECKBOX'
        ];

        if (
            in_array(
                $tipoRespuesta,
                $tiposConOpciones,
                true
            )
        ) {
            $opciones = $_POST['opciones'] ?? [];

            if (is_array($opciones)) {

                $ordenOpcion = 1;

                foreach ($opciones as $opcion) {

                    $opcion = trim(
                        (string) $opcion
                    );

                    if ($opcion === '') {
                        continue;
                    }

                    $this->pregunta->agregarOpcion(
                        $preguntaId,
                        $opcion,
                        $ordenOpcion
                    );

                    $ordenOpcion++;
                }
            }
        }

        $this->redirect(
            'pregunta'
        );
    }

    public function editar(): void
    {
        Middleware::admin();

        $id = (int) (
            $_GET['id'] ?? 0
        );

        if ($id <= 0) {
            $this->notFound();
        }

        $pregunta = $this->pregunta->buscarPorId(
            $id
        );

        if ($pregunta === null) {
            $this->notFound();
        }

        $opciones = $this->pregunta->opciones(
            $id
        );

        require __DIR__ . '/../views/admin/preguntas/editar.php';
    }

    public function actualizar(): void
    {
        Middleware::admin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->notFound();
        }

        $id = (int) (
            $_POST['id'] ?? 0
        );

        if ($id <= 0) {
            $this->notFound();
        }

        $tipo = trim(
            (string) ($_POST['tipo'] ?? '')
        );

        $preguntaTexto = trim(
            (string) ($_POST['pregunta'] ?? '')
        );

        $tipoRespuesta = trim(
            (string) ($_POST['tipo_respuesta'] ?? '')
        );

        $obligatoria = isset($_POST['obligatoria'])
            ? 1
            : 0;

        $orden = (int) (
            $_POST['orden'] ?? 0
        );

        $tiposPermitidos = [
            'DIAGNOSTICO',
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];

        if (!in_array($tipo, $tiposPermitidos, true)) {
            exit('Tipo de pregunta no válido.');
        }


        $tiposRespuestaPermitidos = [
            'TEXTO',
            'TEXTAREA',
            'NUMERO',
            'FECHA',
            'SI_NO',
            'SELECT',
            'RADIO',
            'CHECKBOX'
        ];

        if (
            !in_array(
                $tipoRespuesta,
                $tiposRespuestaPermitidos,
                true
            )
        ) {
            exit('Tipo de respuesta no válido.');
        }


        if ($preguntaTexto === '') {
            exit('La pregunta es obligatoria.');
        }

        $actualizado = $this->pregunta->actualizar(
            $id,
            $tipo,
            $preguntaTexto,
            $tipoRespuesta,
            $obligatoria === 1,
            $orden
        );

        if (!$actualizado) {
            exit('No fue posible actualizar la pregunta.');
        }

        $tiposConOpciones = [
            'SELECT',
            'RADIO',
            'CHECKBOX'
        ];

        if (
            in_array(
                $tipoRespuesta,
                $tiposConOpciones,
                true
            )
        ) {

            $opciones = $_POST['nuevas_opciones'] ?? [];

            if (is_array($opciones)) {

                $opcionesExistentes =
                    $this->pregunta->opciones($id);

                $ordenOpcion =
                    count($opcionesExistentes) + 1;

                foreach ($opciones as $opcion) {

                    $opcion = trim(
                        (string) $opcion
                    );

                    if ($opcion === '') {
                        continue;
                    }

                    $this->pregunta->agregarOpcion(
                        $id,
                        $opcion,
                        $ordenOpcion
                    );

                    $ordenOpcion++;
                }
            }
        }


        $this->redirect(
            'pregunta/editar&id=' . $id
        );
    }

    public function cambiarEstado(): void
    {
        Middleware::admin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->notFound();
        }

        $id = (int) (
            $_POST['id'] ?? 0
        );

        $activo = (int) (
            $_POST['activo'] ?? 0
        );

        if ($id <= 0) {
            $this->notFound();
        }

        $this->pregunta->cambiarEstado(
            $id,
            $activo
        );

        $this->redirect(
            'pregunta'
        );
    }

    public function agregarOpcion(): void
    {
        Middleware::admin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->notFound();
        }

        $preguntaId = (int) (
            $_POST['pregunta_id'] ?? 0
        );

        $opcion = trim(
            (string) ($_POST['opcion'] ?? '')
        );

        $orden = (int) (
            $_POST['orden'] ?? 0
        );

        if ($preguntaId <= 0) {
            $this->notFound();
        }

        if ($opcion === '') {
            exit('La opción no puede estar vacía.');
        }

        if ($orden <= 0) {

            $opciones =
                $this->pregunta->opciones(
                    $preguntaId
                );

            $orden =
                count($opciones) + 1;
        }

        $this->pregunta->agregarOpcion(
            $preguntaId,
            $opcion,
            $orden
        );

        $this->redirect(
            'pregunta/editar&id=' . $preguntaId
        );
    }

    public function eliminarOpcion(): void
    {
        Middleware::admin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->notFound();
        }

        $id = (int) (
            $_POST['id'] ?? 0
        );

        $preguntaId = (int) (
            $_POST['pregunta_id'] ?? 0
        );

        if ($id <= 0 || $preguntaId <= 0) {
            $this->notFound();
        }

        $this->pregunta->eliminarOpcion(
            $id
        );

        $this->redirect(
            'pregunta/editar&id=' . $preguntaId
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

    private function notFound(): never
    {
        http_response_code(404);

        exit(
            'Página no encontrada.'
        );
    }
}