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

$usuario =
    $usuario
    ?? [];


$nombreUsuario =
    $usuario['usuario']
    ?? $usuario['nombre']
    ?? 'Revisor';


$estado =
    strtoupper(
        trim(
            (string) (
                $informe['estado']
                ?? ''
            )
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
        Consulta de informe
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


<body>


<header class="header">

    <div class="logo">

        <img
            src="/public/img/Logo.png"
            alt="Logo"
        >

        <h2>
            Plan de Mejora Continua
        </h2>

    </div>


    <div class="header-user">

        <span>

            <i class="fa-solid fa-user-check"></i>

            <?= Security::e($nombreUsuario) ?>

        </span>


        <a
            href="/?url=logout"
            class="btn-rosa"
        >

            <i class="fa-solid fa-right-from-bracket"></i>

            Cerrar sesión

        </a>

    </div>

</header>


<main class="revisor-documento">

    <div class="revisor-documento-toolbar">

        <a
            href="/?url=revisor/historial"
            class="btn-revisor-secondary"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Regresar

        </a>


        <a
            href="/?url=revisor/imprimirInforme&id=<?= (int) ($informe['id'] ?? 0) ?>"
            target="_blank"
            class="btn-revisor-dark"
        >

            <i class="fa-solid fa-print"></i>

            Imprimir

        </a>

    </div>

    <section class="revisor-document-card">


        <div class="revisor-document-header">

            <img
                src="/public/img/Logo.png"
                alt="Logo institucional"
                class="revisor-document-logo"
            >


            <div>

                <span class="revisor-kicker">
                    INFORME INSTITUCIONAL
                </span>

                <h1>
                    Plan de Mejora Continua
                </h1>

                <p>
                    Consulta de informe revisado
                </p>

            </div>

        </div>


        <div class="revisor-info-grid">


            <div>

                <span>
                    Escuela
                </span>

                <strong>

                    <?= Security::e(
                        $informe['escuela']
                        ?? ''
                    ) ?>

                </strong>

            </div>


            <div>

                <span>
                    CCT
                </span>

                <strong>

                    <?= Security::e(
                        $informe['cct']
                        ?? ''
                    ) ?>

                </strong>

            </div>


            <div>

                <span>
                    Entidad
                </span>

                <strong>

                    <?= Security::e(
                        $informe['entidad']
                        ?? ''
                    ) ?>

                </strong>

            </div>


            <div>

                <span>
                    Municipio
                </span>

                <strong>

                    <?= Security::e(
                        $informe['municipio']
                        ?? ''
                    ) ?>

                </strong>

            </div>


        </div>


        <div class="revisor-estado observado">

            <i class="fa-solid fa-circle-check"></i>

            <div>

                <strong>
                    INFORME OBSERVADO
                </strong>

                <span>
                    La revisión fue finalizada y el informe
                    permanece bloqueado.
                </span>

            </div>

        </div>

    </section>


    <section class="revisor-respuestas">

        <div class="revisor-section-header">

            <div>

                <h2>

                    <i class="fa-solid fa-list-check"></i>

                    Respuestas del informe

                </h2>

                <p>
                    Respuestas registradas por la escuela.
                </p>

            </div>

        </div>


        <?php if (empty($respuestas)): ?>

            <div class="revisor-empty">

                <i class="fa-regular fa-file-lines"></i>

                <p>
                    No se encontraron respuestas.
                </p>

            </div>

        <?php else: ?>


            <?php foreach (
                $respuestas as $index => $respuesta
            ): ?>

                <article class="revisor-pregunta">

                    <div class="pregunta-numero">

                        <?= $index + 1 ?>

                    </div>


                    <div class="pregunta-contenido">

                        <h3>

                            <?= Security::e(
                                $respuesta['pregunta']
                                ?? ''
                            ) ?>

                        </h3>


                        <div class="respuesta-contenido">

                            <?= nl2br(
                                Security::e(
                                    $respuesta['respuesta']
                                    ?? ''
                                )
                            ) ?>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>


    <section class="revisor-observaciones">

        <div class="revisor-section-header">

            <div>

                <h2>

                    <i class="fa-solid fa-comments"></i>

                    Observaciones del revisor

                </h2>

            </div>

        </div>


        <?php if (empty($observaciones)): ?>

            <div class="revisor-sin-observaciones">

                <i class="fa-solid fa-circle-check"></i>

                <div>

                    <strong>
                        Sin observaciones
                    </strong>

                    <p>
                        El revisor no registró observaciones para
                        este informe.
                    </p>

                </div>

            </div>

        <?php else: ?>


            <?php foreach (
                $observaciones as $observacion
            ): ?>

                <div class="observacion-card">

                    <div class="observacion-icon">

                        <i class="fa-solid fa-comment-dots"></i>

                    </div>


                    <div>

                        <strong>
                            Observación del revisor
                        </strong>

                        <p>

                            <?= nl2br(
                                Security::e(
                                    $observacion['observacion']
                                    ??
                                    $observacion['texto']
                                    ??
                                    ''
                                )
                            ) ?>

                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>


    <div class="revisor-bloqueado">

        <i class="fa-solid fa-lock"></i>

        <div>

            <strong>
                Informe bloqueado
            </strong>

            <p>
                Este informe ya fue revisado y no puede ser
                editado ni corregido. Esta pantalla es
                únicamente de consulta.
            </p>

        </div>

    </div>


</main>


</body>

</html>