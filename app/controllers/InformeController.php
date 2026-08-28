<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Informe;

class InformeController
{
    private Informe $informeModel;


    public function __construct()
    {
        $this->informeModel =
            new Informe();
    }

    private function iniciarSesion(): void
    {
        if (
            session_status()
            === PHP_SESSION_NONE
        ) {
            session_start();
        }
    }

    private function obtenerEscuelaId(): int
    {
        $this->iniciarSesion();

        return (int) (
            $_SESSION['escuela_id']
            ?? 0
        );
    }


    private function exigirEscuela(): int
    {
        $escuelaId =
            $this->obtenerEscuelaId();


        if (
            $escuelaId <= 0
        ) {

            header(
                'Location: /?url=login'
            );

            exit;
        }


        return $escuelaId;
    }

    private function redirigirInforme(
        string $tipo,
        int $periodoId
    ): never {

        $url =
            '/?url=informe/captura'
            . '&tipo='
            . urlencode($tipo);


        if (
            $periodoId > 0
        ) {

            $url .=
                '&periodo='
                . $periodoId;
        }


        header(
            'Location: ' . $url
        );

        exit;
    }


    private function prepararDatosInforme(
        int $informeId,
        int $escuelaId,
        bool $soloLectura = false
    ): ?array {

        $informe =
            $this->informeModel
                ->obtenerInformeEscuela(
                    $informeId,
                    $escuelaId
                );


        if (!$informe) {
            return null;
        }


        $estado =
            strtoupper(
                trim(
                    (string) (
                        $informe['estado']
                        ?? ''
                    )
                )
            );

        if (
            in_array(
                $estado,
                [
                    'ENVIADO',
                    'OBSERVADO',
                    'REVISADO',
                    'APROBADO'
                ],
                true
            )
        ) {

            $soloLectura = true;
        }

        $tipo =
            strtoupper(
                trim(
                    (string) (
                        $informe['tipo']
                        ?? ''
                    )
                )
            );

        $respuestas =
            $this->informeModel
                ->obtenerRespuestas(
                    $informeId
                );


        $respuestasPorPregunta = [];


        foreach (
            $respuestas as $respuesta
        ) {

            $respuestasPorPregunta[
                (int) (
                    $respuesta['pregunta_id']
                    ?? 0
                )
            ] =
                $respuesta['respuesta']
                ?? '';
        }

        $preguntas =
            $this->informeModel
                ->preguntasPorTipo(
                    $tipo
                );

        $opcionesPorPregunta = [];


        foreach (
            $preguntas as $pregunta
        ) {

            $preguntaId =
                (int) (
                    $pregunta['id']
                    ?? 0
                );


            $opcionesPorPregunta[
                $preguntaId
            ] =
                $this->informeModel
                    ->opcionesPregunta(
                        $preguntaId
                    );
        }


        return [

            'informe' =>
                $informe,

            'preguntas' =>
                $preguntas,

            'respuestasPorPregunta' =>
                $respuestasPorPregunta,

            'opcionesPorPregunta' =>
                $opcionesPorPregunta,

            'soloLectura' =>
                $soloLectura
        ];
    }

    public function captura(): void
    {
        $escuelaId =
            $this->exigirEscuela();


        $tipo =
            strtoupper(
                trim(
                    (string) (
                        $_GET['tipo']
                        ?? ''
                    )
                )
            );


        $periodoId =
            (int) (
                $_GET['periodo']
                ?? 0
            );

        $tiposPermitidos = [
            'DIAGNOSTICO',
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

            $_SESSION['error'] =
                'Tipo de informe no válido.';

            header(
                'Location: /?url=plan'
            );

            exit;
        }

        if (
            $tipo === 'DIAGNOSTICO'
        ) {

            $informeId =
                $this->informeModel
                    ->crearDiagnostico(
                        $escuelaId
                    );

        } else {

            if (
                $periodoId <= 0
            ) {

                $_SESSION['error'] =
                    'No se especificó el periodo de la etapa.';

                header(
                    'Location: /?url=plan'
                );

                exit;
            }

            $periodo =
                $this->informeModel
                    ->buscarPeriodoPorId(
                        $periodoId
                    );


            if (!$periodo) {

                $_SESSION['error'] =
                    'No se encontró el periodo seleccionado.';

                header(
                    'Location: /?url=plan'
                );

                exit;
            }

            if (
                strtoupper(
                    trim(
                        (string) (
                            $periodo['tipo']
                            ?? ''
                        )
                    )
                )
                !== $tipo
            ) {

                $_SESSION['error'] =
                    'La etapa seleccionada no coincide con el informe.';

                header(
                    'Location: /?url=plan'
                );

                exit;
            }

            $informeId =
                $this->informeModel
                    ->crearInforme(
                        $escuelaId,
                        $periodoId,
                        $tipo
                    );


            if (
                $informeId <= 0
            ) {

                $_SESSION['error'] =
                    'No fue posible abrir el informe.';

                header(
                    'Location: /?url=plan'
                );

                exit;
            }
        }

        $datos =
            $this->prepararDatosInforme(
                $informeId,
                $escuelaId
            );


        if (!$datos) {

            $_SESSION['error'] =
                'No se encontró el informe.';

            header(
                'Location: /?url=plan'
            );

            exit;
        }


        $informe =
            $datos['informe'];


        $preguntas =
            $datos['preguntas'];


        $respuestasPorPregunta =
            $datos['respuestasPorPregunta'];


        $opcionesPorPregunta =
            $datos['opcionesPorPregunta'];


        $soloLectura =
            $datos['soloLectura'];


        require __DIR__
            . '/../views/escuela/informe.php';
    }

    public function guardar(): void
    {
        $escuelaId =
            $this->exigirEscuela();


        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            header(
                'Location: /?url=plan'
            );

            exit;
        }


        $informeId =
            (int) (
                $_POST['informe_id']
                ?? 0
            );


        $tipoPost =
            strtoupper(
                trim(
                    (string) (
                        $_POST['tipo']
                        ?? ''
                    )
                )
            );


        $accion =
            strtolower(
                trim(
                    (string) (
                        $_POST['accion']
                        ?? 'guardar'
                    )
                )
            );


        $respuestas =
            $_POST['respuesta']
            ?? [];

        if (
            $informeId <= 0
        ) {

            $_SESSION['error'] =
                'Informe no válido.';

            header(
                'Location: /?url=plan'
            );

            exit;
        }

        $informe =
            $this->informeModel
                ->obtenerInformeEscuela(
                    $informeId,
                    $escuelaId
                );


        if (!$informe) {

            $_SESSION['error'] =
                'El informe no existe o no pertenece a esta escuela.';

            header(
                'Location: /?url=plan'
            );

            exit;
        }

        $tipo =
            strtoupper(
                trim(
                    (string) (
                        $informe['tipo']
                        ?? ''
                    )
                )
            );

        if (
            $tipoPost !== $tipo
        ) {

            $_SESSION['error'] =
                'El tipo de informe no coincide.';

            $this->redirigirInforme(
                $tipo,
                (int) (
                    $informe['periodo_id']
                    ?? 0
                )
            );
        }

        $estado =
            strtoupper(
                trim(
                    (string) (
                        $informe['estado']
                        ?? ''
                    )
                )
            );


        if (
            in_array(
                $estado,
                [
                    'ENVIADO',
                    'OBSERVADO',
                    'REVISADO',
                    'APROBADO'
                ],
                true
            )
        ) {

            $_SESSION['error'] =
                'Este informe está bloqueado y solamente puede consultarse.';

            header(
                'Location: /?url=informe/ver&id='
                . $informeId
            );

            exit;
        }

        if (
            !$this->informeModel
                ->puedeModificar(
                    $informeId
                )
        ) {

            $_SESSION['error'] =
                'El periodo de este informe ya no está disponible para edición.';

            $this->redirigirInforme(
                $tipo,
                (int) (
                    $informe['periodo_id']
                    ?? 0
                )
            );
        }

        $huboRespuesta = false;


        if (
            is_array($respuestas)
        ) {

            foreach (
                $respuestas as $preguntaId => $respuesta
            ) {

                $preguntaId =
                    (int) $preguntaId;


                if (
                    $preguntaId <= 0
                ) {
                    continue;
                }


                if (
                    is_array($respuesta)
                ) {

                    $respuesta =
                        implode(
                            ', ',
                            array_map(
                                'strval',
                                $respuesta
                            )
                        );
                }


                $valor =
                    trim(
                        (string) $respuesta
                    );


                $guardada =
                    $this->informeModel
                        ->guardarRespuesta(
                            $informeId,
                            $preguntaId,
                            $valor
                        );


                if (!$guardada) {

                    $_SESSION['error'] =
                        'No fue posible guardar una de las respuestas.';

                    $this->redirigirInforme(
                        $tipo,
                        (int) (
                            $informe['periodo_id']
                            ?? 0
                        )
                    );
                }


                if (
                    $valor !== ''
                ) {

                    $huboRespuesta = true;
                }
            }
        }

        if (
            $accion !== 'enviar'
        ) {

            if (
                $huboRespuesta
            ) {

                $this->informeModel
                    ->marcarBorrador(
                        $informeId,
                        $escuelaId
                    );
            }


            $_SESSION['success'] =
                'El borrador fue guardado correctamente. Puedes volver a editarlo.';


            $this->redirigirInforme(
                $tipo,
                (int) (
                    $informe['periodo_id']
                    ?? 0
                )
            );
        }

        if (
            !$this->informeModel
                ->informeCompleto(
                    $informeId
                )
        ) {

            $_SESSION['error'] =
                'No puedes enviar el informe. Debes contestar todas las preguntas obligatorias.';

            $this->redirigirInforme(
                $tipo,
                (int) (
                    $informe['periodo_id']
                    ?? 0
                )
            );
        }

        $enviado =
            $this->informeModel
                ->enviarInforme(
                    $informeId,
                    $escuelaId
                );


        if (!$enviado) {

            $_SESSION['error'] =
                'No fue posible enviar el informe.';

            $this->redirigirInforme(
                $tipo,
                (int) (
                    $informe['periodo_id']
                    ?? 0
                )
            );
        }


        $_SESSION['success'] =
            'Informe enviado correctamente. El informe ha quedado bloqueado.';


        header(
            'Location: /?url=plan'
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORIAL
    |--------------------------------------------------------------------------
    */

    public function historial(): void
    {
        $escuelaId =
            $this->exigirEscuela();


        $resultados =
            $this->informeModel
                ->informesEscuela(
                    $escuelaId
                );


        require __DIR__
            . '/../views/escuela/historial.php';
    }

    public function ver(): void
    {
        $escuelaId =
            $this->exigirEscuela();


        $informeId =
            (int) (
                $_GET['id']
                ?? 0
            );


        if (
            $informeId <= 0
        ) {

            $_SESSION['error'] =
                'Informe no válido.';

            header(
                'Location: /?url=informe/historial'
            );

            exit;
        }


        $datos =
            $this->prepararDatosInforme(
                $informeId,
                $escuelaId,
                true
            );


        if (!$datos) {

            $_SESSION['error'] =
                'No se encontró el informe.';

            header(
                'Location: /?url=informe/historial'
            );

            exit;
        }


        $informe =
            $datos['informe'];


        $preguntas =
            $datos['preguntas'];


        $respuestasPorPregunta =
            $datos['respuestasPorPregunta'];


        $opcionesPorPregunta =
            $datos['opcionesPorPregunta'];


        /*
        |--------------------------------------------------------------------------
        | SIEMPRE SOLO LECTURA
        |--------------------------------------------------------------------------
        */

        $soloLectura = true;


        require __DIR__
            . '/../views/escuela/informe.php';
    }

    public function imprimir(): void
    {
        $escuelaId =
            $this->exigirEscuela();


        $informeId =
            (int) (
                $_GET['id']
                ?? 0
            );


        if (
            $informeId <= 0
        ) {

            $_SESSION['error'] =
                'Informe no válido.';

            header(
                'Location: /?url=informe/historial'
            );

            exit;
        }


        $datos =
            $this->prepararDatosInforme(
                $informeId,
                $escuelaId,
                true
            );


        if (!$datos) {

            $_SESSION['error'] =
                'No se encontró el informe.';

            header(
                'Location: /?url=informe/historial'
            );

            exit;
        }


        $informe =
            $datos['informe'];


        $preguntas =
            $datos['preguntas'];


        $respuestasPorPregunta =
            $datos['respuestasPorPregunta'];


        $opcionesPorPregunta =
            $datos['opcionesPorPregunta'];


        $soloLectura = true;


        require __DIR__
            . '/../views/escuela/informe_imprimir.php';
    }
}