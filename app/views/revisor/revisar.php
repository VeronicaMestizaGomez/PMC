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

$modoLectura =
    isset($modoLectura)
    ? (bool) $modoLectura
    : false;



$informeId =
    (int) (
        $informe['id']
        ?? $informe['informe_id']
        ?? 0
    );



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


$tipoInforme =
    trim(
        (string) (
            $informe['tipo']
            ?? ''
        )
    );

if ($tipoInforme === '') {

    $tipoInforme =
        'No especificado';
}


$etapaRevisada =
    trim(
        (string) (
            $informe['etapa']
            ?? $informe['etapa_revision']
            ?? ''
        )
    );

if ($etapaRevisada === '') {

    $etapaRevisada =
        'No especificada';
}


$success =
    $_SESSION['success']
    ?? '';

$error =
    $_SESSION['error']
    ?? '';

unset(
    $_SESSION['success'],
    $_SESSION['error']
);


if (
    empty(
        $_SESSION['csrf_token']
    )
) {

    $_SESSION['csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
}

$csrfToken =
    $_SESSION['csrf_token'];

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
        Revisar informe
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


    <?php if ($success !== ''): ?>

        <div class="pmc-alert pmc-alert-success">

            <i class="fa-solid fa-circle-check"></i>

            <?= Security::e($success) ?>

        </div>

    <?php endif; ?>


    <?php if ($error !== ''): ?>

        <div class="pmc-alert pmc-alert-error">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?= Security::e($error) ?>

        </div>

    <?php endif; ?>


    <div class="revisor-documento-toolbar">


        <a
            href="/?url=revisor/dashboard"
            class="btn-revisor-secondary"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Regresar

        </a>


        <?php if ($informeId > 0): ?>

            <a
                href="/?url=revisor/informe/imprimir&id=<?= $informeId ?>"
                target="_blank"
                rel="noopener"
                class="btn-revisor-dark"
            >

                <i class="fa-solid fa-print"></i>

                Imprimir

            </a>

        <?php else: ?>

            <button
                type="button"
                class="btn-revisor-dark"
                disabled
            >

                <i class="fa-solid fa-print"></i>

                Imprimir

            </button>

        <?php endif; ?>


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

                    Revisión de informe enviado por la escuela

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


            <div>

                <span>
                    Tipo de informe
                </span>

                <strong>

                    <?= Security::e(
                        $tipoInforme
                    ) ?>

                </strong>

            </div>

            <div>

                <span>
                    Etapa revisada
                </span>

                <strong>

                    <?= Security::e(
                        $etapaRevisada
                    ) ?>

                </strong>

            </div>


        </div>


        <div
            class="
                revisor-estado
                <?= $estado === 'OBSERVADO'
                    ? 'observado'
                    : 'enviado'
                ?>
            "
        >

            <?php if ($estado === 'OBSERVADO'): ?>


                <i class="fa-solid fa-circle-check"></i>


                <div>

                    <strong>
                        Informe observado
                    </strong>

                    <span>

                        La revisión ya fue finalizada.
                        El informe permanece bloqueado.

                    </span>

                </div>


            <?php else: ?>


                <i class="fa-solid fa-file-circle-exclamation"></i>


                <div>

                    <strong>
                        Informe enviado
                    </strong>

                    <span>

                        Este informe está disponible
                        para revisión.

                    </span>

                </div>


            <?php endif; ?>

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

                    Las respuestas se muestran
                    únicamente para consulta.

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
                $respuestas
                as $index => $respuesta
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


    <?php if (!empty($observaciones)): ?>


        <section class="revisor-observaciones">


            <div class="revisor-section-header">

                <div>

                    <h2>

                        <i class="fa-solid fa-comments"></i>

                        Observaciones registradas

                    </h2>

                </div>

            </div>


            <?php foreach (
                $observaciones
                as $observacion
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
                                    ?? $observacion['texto']
                                    ?? ''
                                )
                            ) ?>

                        </p>

                    </div>


                </div>


            <?php endforeach; ?>


        </section>


    <?php endif; ?>


    <?php if (!$modoLectura): ?>


        <section class="revisor-form-card">


            <div class="revisor-section-header">

                <div>

                    <h2>

                        <i class="fa-solid fa-comment-medical"></i>

                        Finalizar revisión

                    </h2>


                    <p>

                        Registra una observación únicamente
                        si consideras necesario señalar algo
                        en el informe.

                    </p>

                </div>

            </div>


            <form
                method="POST"
                action="/?url=revisor/observar"
            >


                <input
                    type="hidden"
                    name="informe_id"
                    value="<?= $informeId ?>"
                >


                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= Security::e($csrfToken) ?>"
                >


                <label
                    for="observacion"
                    class="form-label-revisor"
                >

                    Observación

                </label>


                <textarea
                    name="observacion"
                    id="observacion"
                    rows="6"
                    class="revisor-textarea"
                    placeholder="Escribe una observación si es necesario..."
                ></textarea>


                <div class="revisor-form-notice">

                    <i class="fa-solid fa-lock"></i>


                    <span>

                        Al finalizar la revisión,
                        el informe quedará

                        <strong>
                            OBSERVADO y bloqueado
                        </strong>.

                        La escuela podrá consultar sus respuestas,
                        las observaciones y el documento, pero

                        <strong>
                            no podrá editar ni corregir el informe
                        </strong>.

                    </span>

                </div>


                <div class="revisor-form-actions">


                    <a
                        href="/?url=revisor/dashboard"
                        class="btn-revisor-secondary"
                    >

                        Cancelar

                    </a>


                    <button
                        type="submit"
                        class="btn-revisor-primary"
                    >

                        <i class="fa-solid fa-check"></i>

                        Finalizar revisión

                    </button>


                </div>


            </form>


        </section>


    <?php else: ?>


        <div class="revisor-bloqueado">

            <i class="fa-solid fa-lock"></i>


            <div>

                <strong>
                    Informe bloqueado
                </strong>


                <p>

                    Este informe ya fue revisado.
                    Las respuestas y observaciones
                    están disponibles únicamente
                    para consulta.

                </p>

            </div>


        </div>


    <?php endif; ?>


</main>


</body>

</html>