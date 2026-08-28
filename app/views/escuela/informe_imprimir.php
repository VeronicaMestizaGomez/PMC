<?php

declare(strict_types=1);

use app\core\Security;


$informe =
    $informe
    ?? [];

$preguntas =
    $preguntas
    ?? [];

$respuestasPorPregunta =
    $respuestasPorPregunta
    ?? [];

$opcionesPorPregunta =
    $opcionesPorPregunta
    ?? [];


$informeId =
    (int) (
        $informe['id']
        ?? 0
    );


$tipo =
    strtoupper(
        trim(
            (string) (
                $informe['tipo']
                ?? ''
            )
        )
    );


$estado =
    strtoupper(
        trim(
            (string) (
                $informe['estado']
                ?? ''
            )
        )
    );


$anio =
    (string) (
        $informe['anio']
        ?? ''
    );


$periodoId =
    (int) (
        $informe['periodo_id']
        ?? 0
    );


$nombreEscuela =
    (string) (
        $informe['escuela']
        ?? ''
    );


$cct =
    (string) (
        $informe['cct']
        ?? ''
    );


$entidad =
    (string) (
        $informe['entidad']
        ?? ''
    );


$municipio =
    (string) (
        $informe['municipio']
        ?? ''
    );


$nivel =
    (string) (
        $informe['nivel']
        ?? ''
    );


switch ($tipo) {

    case 'ELABORACION':

        $titulo =
            'Elaboración del Plan';

        break;


    case 'PARCIAL':

        $titulo =
            'Informe Parcial';

        break;


    case 'FINAL':

        $titulo =
            'Informe Final';

        break;


    case 'DIAGNOSTICO':

        $titulo =
            'Diagnóstico';

        break;


    default:

        $titulo =
            'Informe';

        break;
}


switch ($estado) {

    case 'ENVIADO':

        $textoEstado =
            'Enviado';

        break;


    case 'OBSERVADO':

        $textoEstado =
            'Observado';

        break;


    case 'BORRADOR':

        $textoEstado =
            'Borrador';

        break;


    case 'NO_INICIADO':

        $textoEstado =
            'No iniciado';

        break;


    default:

        $textoEstado =
            $estado !== ''
                ? $estado
                : 'Sin estado';

        break;
}

?>


<!DOCTYPE html>

<html
    lang="es"
>


<head>


    <meta
        charset="UTF-8"
    >


    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >


    <title>
        <?= Security::e($titulo) ?>
    </title>

    <link
        rel="stylesheet"
        href="/public/css/styles.css"
    >


</head>


<body
    class="pagina-impresion"
>


    <div class="impresion-contenedor">


        <div class="impresion-acciones no-print">


            <button
                type="button"
                class="informe-btn informe-btn-imprimir"
                onclick="window.print()"
            >

                <i class="fa-solid fa-print"></i>

                Imprimir

            </button>


            <button
                type="button"
                class="informe-btn informe-btn-regresar"
                onclick="window.close()"
            >

                <i class="fa-solid fa-xmark"></i>

                Cerrar

            </button>


        </div>



        <!-- =========================================================
             ENCABEZADO
             ========================================================= -->

        <header class="impresion-header">




            <div class="impresion-logo">


                <?php
                ?>


                <img
                    src="/public/img/logo.png"
                    alt="Logo"
                >


            </div>


            <div class="impresion-header-texto">


                <h1>

                    <?= Security::e(
                        $titulo
                    ) ?>

                </h1>


                <p>

                    Plan de Mejora

                </p>


            </div>


        </header>


        <section class="impresion-datos">


            <div>

                <strong>
                    Escuela
                </strong>

                <span>
                    <?= Security::e(
                        $nombreEscuela
                    ) ?>
                </span>

            </div>


            <?php if ($cct !== ''): ?>

                <div>

                    <strong>
                        CCT
                    </strong>

                    <span>
                        <?= Security::e(
                            $cct
                        ) ?>
                    </span>

                </div>

            <?php endif; ?>


            <?php if ($nivel !== ''): ?>

                <div>

                    <strong>
                        Nivel
                    </strong>

                    <span>
                        <?= Security::e(
                            $nivel
                        ) ?>
                    </span>

                </div>

            <?php endif; ?>


            <?php if ($entidad !== ''): ?>

                <div>

                    <strong>
                        Entidad
                    </strong>

                    <span>
                        <?= Security::e(
                            $entidad
                        ) ?>
                    </span>

                </div>

            <?php endif; ?>


            <?php if ($municipio !== ''): ?>

                <div>

                    <strong>
                        Municipio
                    </strong>

                    <span>
                        <?= Security::e(
                            $municipio
                        ) ?>
                    </span>

                </div>

            <?php endif; ?>


            <?php if ($anio !== ''): ?>

                <div>

                    <strong>
                        Ciclo / año
                    </strong>

                    <span>
                        <?= Security::e(
                            $anio
                        ) ?>
                    </span>

                </div>

            <?php endif; ?>


            <?php if ($periodoId > 0): ?>

                <div>

                    <strong>
                        Periodo
                    </strong>

                    <span>
                        <?= $periodoId ?>
                    </span>

                </div>

            <?php endif; ?>


        </section>


        <div class="impresion-estado">


            <strong>
                Estado del informe:
            </strong>


            <?= Security::e(
                $textoEstado
            ) ?>


        </div>


        <h2 class="impresion-titulo">

            <?= Security::e(
                $titulo
            ) ?>

        </h2>



        <?php if (!$preguntas): ?>


            <div class="impresion-sin-observaciones">

                <i class="fa-solid fa-circle-info"></i>

                No hay preguntas configuradas para este informe.

            </div>


        <?php else: ?>


            <?php foreach (
                $preguntas as $indice => $pregunta
            ): ?>


                <?php


                $preguntaId =
                    (int) (
                        $pregunta['id']
                        ?? 0
                    );


                $textoPregunta =
                    (string) (
                        $pregunta['pregunta']
                        ?? ''
                    );


                $tipoRespuesta =
                    strtoupper(
                        trim(
                            (string) (
                                $pregunta['tipo_respuesta']
                                ?? 'TEXTAREA'
                            )
                        )
                    );


                $obligatoria =
                    !empty(
                        $pregunta['obligatoria']
                    );



                $valor =
                    $respuestasPorPregunta[
                        $preguntaId
                    ]
                    ?? '';


                if (is_array($valor)) {

                    $valorRespuesta =
                        implode(
                            ', ',
                            array_map(
                                static function ($item): string {

                                    return trim(
                                        (string) $item
                                    );
                                },
                                $valor
                            )
                        );

                } else {

                    $valorRespuesta =
                        (string) $valor;
                }


                $opciones =
                    $opcionesPorPregunta[
                        $preguntaId
                    ]
                    ?? [];


                if (
                    $valorRespuesta === ''
                ) {

                    $valorMostrar =
                        'Sin respuesta';

                } else {

                    $valorMostrar =
                        $valorRespuesta;
                }

                ?>


                <article
                    class="impresion-pregunta"
                >


                    <h3>

                        <span class="impresion-numero">

                            <?= $indice + 1 ?>.

                        </span>


                        <?= Security::e(
                            $textoPregunta
                        ) ?>


                        <?php if ($obligatoria): ?>

                            <span class="impresion-obligatoria">
                                *
                            </span>

                        <?php endif; ?>


                    </h3>


                    <div class="impresion-respuesta">


                        <?php if (
                            $tipoRespuesta === 'SI_NO'
                        ): ?>


                            <?php if ($valorRespuesta === 'SI'): ?>

                                <span class="impresion-respuesta-opcion">

                                    <i class="fa-solid fa-circle-check"></i>

                                    Sí

                                </span>


                            <?php elseif (
                                $valorRespuesta === 'NO'
                            ): ?>

                                <span class="impresion-respuesta-opcion">

                                    <i class="fa-solid fa-circle-xmark"></i>

                                    No

                                </span>


                            <?php else: ?>

                                <?= Security::e(
                                    $valorMostrar
                                ) ?>

                            <?php endif; ?>


                        <?php elseif (
                            $tipoRespuesta === 'CHECKBOX'
                        ): ?>


                            <?php

                            $valoresCheckbox = [];


                            if (is_array($valor)) {

                                $valoresCheckbox =
                                    array_filter(
                                        array_map(
                                            static function ($item): string {

                                                return trim(
                                                    (string) $item
                                                );
                                            },
                                            $valor
                                        )
                                    );

                            } elseif (
                                $valorRespuesta !== ''
                            ) {

                                $valoresCheckbox =
                                    array_filter(
                                        array_map(
                                            'trim',
                                            explode(
                                                ',',
                                                $valorRespuesta
                                            )
                                        )
                                    );
                            }

                            ?>


                            <?php if (
                                $valoresCheckbox
                            ): ?>


                                <ul
                                    class="impresion-lista-respuestas"
                                >


                                    <?php foreach (
                                        $valoresCheckbox
                                        as $valorCheckbox
                                    ): ?>


                                        <li>

                                            <i class="fa-solid fa-check"></i>

                                            <?= Security::e(
                                                $valorCheckbox
                                            ) ?>

                                        </li>


                                    <?php endforeach; ?>


                                </ul>


                            <?php else: ?>


                                Sin respuesta


                            <?php endif; ?>


                        <?php elseif (
                            $tipoRespuesta === 'SELECT'
                            ||
                            $tipoRespuesta === 'RADIO'
                        ): ?>


                            <?= Security::e(
                                $valorMostrar
                            ) ?>


                        <?php else: ?>


                            <?= nl2br(
                                Security::e(
                                    $valorMostrar
                                )
                            ) ?>


                        <?php endif; ?>


                    </div>


                </article>


            <?php endforeach; ?>


        <?php endif; ?>


        <div class="impresion-bloqueado">


            <strong>

                Documento generado desde el sistema
                del Plan de Mejora.

            </strong>


            <p>

                <?= Security::e(
                    $titulo
                ) ?>

                <?php if ($anio !== ''): ?>

                    · Ciclo <?= Security::e($anio) ?>

                <?php endif; ?>

            </p>


        </div>


    </div>


</body>

</html>