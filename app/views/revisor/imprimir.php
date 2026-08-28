<?php

declare(strict_types=1);

use app\core\Security;


$informe =
    $informe
    ?? [];

$respuestas =
    $respuestas
    ?? [];

$observaciones =
    $observaciones
    ?? [];


$estado =
    strtoupper(
        trim(
            (string) (
                $informe['estado']
                ?? ''
            )
        )
    );


$tipo =
    trim(
        (string) (
            $informe['tipo']
            ?? ''
        )
    );


$etapa =
    trim(
        (string) (
            $informe['etapa']
            ?? ''
        )
    );


$fechaRevision =
    trim(
        (string) (
            $informe['fecha_revision']
            ?? ''
        )
    );

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>

        Informe institucional

    </title>


    <link
        rel="stylesheet"
        href="/public/css/styles.css"
    >


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

</head>


<body class="pagina-impresion">


<div class="impresion-contenedor">


    <div class="impresion-acciones no-print">

        <button
            type="button"
            onclick="window.print()"
            class="btn-revisor-primary"
        >

            <i class="fa-solid fa-print"></i>

            Imprimir

        </button>


        <button
            type="button"
            onclick="window.close()"
            class="btn-revisor-secondary"
        >

            <i class="fa-solid fa-xmark"></i>

            Cerrar

        </button>

    </div>


    <header class="impresion-header">

        <img class="impresion-logo"
            src="/public/img/Logo.png"
            alt="Logo institucional"
        >


        <div>

            <span class="impresion-kicker">

                PLAN DE MEJORA CONTINUA

            </span>


            <h1>

                Informe de revisión

            </h1>


            <p>

                Documento institucional de seguimiento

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
                    $informe['escuela']
                    ?? ''
                ) ?>

            </span>

        </div>


        <div>

            <strong>

                CCT

            </strong>

            <span>

                <?= Security::e(
                    $informe['cct']
                    ?? ''
                ) ?>

            </span>

        </div>


        <div>

            <strong>

                Entidad

            </strong>

            <span>

                <?= Security::e(
                    $informe['entidad']
                    ?? ''
                ) ?>

            </span>

        </div>


        <div>

            <strong>

                Municipio

            </strong>

            <span>

                <?= Security::e(
                    $informe['municipio']
                    ?? ''
                ) ?>

            </span>

        </div>


        <div>

            <strong>

                Tipo de informe

            </strong>

            <span>

                <?= Security::e(
                    $tipo !== ''
                    ? $tipo
                    : 'No especificado'
                ) ?>

            </span>

        </div>


        <div>

            <strong>

                Etapa revisada

            </strong>

            <span>

                <?= Security::e(
                    $etapa !== ''
                    ? $etapa
                    : 'No especificada'
                ) ?>

            </span>

        </div>


        <div>

            <strong>

                Estado

            </strong>

            <span>

                <?= Security::e(
                    $estado
                ) ?>

            </span>

        </div>


        <div>

            <strong>

                Fecha de revisión

            </strong>

            <span>

                <?= Security::e(
                    $fechaRevision
                    !== ''
                    ? $fechaRevision
                    : 'Sin fecha'
                ) ?>

            </span>

        </div>

    </section>


    <section class="impresion-resumen-revision">

        <div>

            <span>

                Tipo de informe

            </span>

            <strong>

                <?= Security::e(
                    $tipo !== ''
                    ? $tipo
                    : 'No especificado'
                ) ?>

            </strong>

        </div>


        <div>

            <span>

                Etapa revisada

            </span>

            <strong>

                <?= Security::e(
                    $etapa !== ''
                    ? $etapa
                    : 'No especificada'
                ) ?>

            </strong>

        </div>

    </section>


    <h2 class="impresion-titulo">

        Respuestas del informe

    </h2>


    <?php if (empty($respuestas)): ?>

        <div class="impresion-sin-observaciones">

            No se encontraron respuestas registradas.

        </div>

    <?php else: ?>


        <?php foreach (
            $respuestas
            as $index => $respuesta
        ): ?>

            <section class="impresion-pregunta">

                <h3>

                    <?= $index + 1 ?>.

                    <?= Security::e(
                        $respuesta['pregunta']
                        ?? ''
                    ) ?>

                </h3>


                <div class="impresion-respuesta">

                    <?= nl2br(
                        Security::e(
                            $respuesta['respuesta']
                            ?? ''
                        )
                    ) ?>

                </div>

            </section>

        <?php endforeach; ?>


    <?php endif; ?>


    <h2 class="impresion-titulo">

        Observaciones del revisor

    </h2>


    <?php if (empty($observaciones)): ?>

        <div class="impresion-sin-observaciones">

            No se registraron observaciones.

        </div>

    <?php else: ?>


        <?php foreach (
            $observaciones
            as $observacion
        ): ?>

            <section class="impresion-observacion">

                <strong>

                    Observación

                </strong>


                <p>

                    <?= nl2br(
                        Security::e(
                            $observacion['observacion']
                            ?? $observacion['texto']
                            ?? ''
                        )
                    ) ?>

                </p>

            </section>

        <?php endforeach; ?>


    <?php endif; ?>


    <div class="impresion-bloqueado">

        <strong>

            Estado del informe:
            <?= Security::e($estado) ?>

        </strong>

        <p>

            Este documento contiene la información
            correspondiente al informe revisado.

        </p>

    </div>


    <footer class="impresion-footer">

        <div>

            <strong>

                Plan de Mejora Continua

            </strong>

            <span>

                Sistema institucional de seguimiento

            </span>

        </div>


        <div>

            <span>

                Documento generado para revisión institucional

            </span>

        </div>

    </footer>


</div>


</body>

</html>