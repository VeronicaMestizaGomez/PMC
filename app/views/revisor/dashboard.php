<?php

declare(strict_types=1);

use app\core\Security;

$usuario =
    $usuario
    ?? [];

$nombreUsuario =
    $usuario['usuario']
    ?? $usuario['nombre']
    ?? 'Revisor';

$informesPendientes =
    $informesPendientes
    ?? [];

$historial =
    $historial
    ?? [];

$pendientes =
    (int) (
        $pendientes
        ?? count($informesPendientes)
    );

$revisados =
    (int) (
        $revisados
        ?? count($historial)
    );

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
        Panel del revisor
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
            href="/?url=login/logout"
            class="btn-rosa"
        >

            <i class="fa-solid fa-right-from-bracket"></i>

            Cerrar sesión

        </a>

    </div>

</header>


<main class="revisor-dashboard">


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


    <div class="revisor-title">

        <div>

            <span class="revisor-kicker">

                PANEL DE REVISIÓN

            </span>

            <h1>

                Panel del revisor

            </h1>

            <p>

                Consulta los informes enviados por las escuelas,
                revisa la información y registra observaciones.

            </p>

        </div>

    </div>


    <section class="revisor-stats">

        <div class="revisor-stat-card">

            <div class="revisor-stat-icon pendiente">

                <i class="fa-solid fa-file-circle-exclamation"></i>

            </div>

            <div>

                <span>

                    Pendientes

                </span>

                <strong>

                    <?= $pendientes ?>

                </strong>

            </div>

        </div>


        <div class="revisor-stat-card">

            <div class="revisor-stat-icon revisado">

                <i class="fa-solid fa-file-circle-check"></i>

            </div>

            <div>

                <span>

                    Revisados

                </span>

                <strong>

                    <?= $revisados ?>

                </strong>

            </div>

        </div>


        <div class="revisor-stat-card">

            <div class="revisor-stat-icon historial">

                <i class="fa-solid fa-clock-rotate-left"></i>

            </div>

            <div>

                <span>

                    Historial

                </span>

                <strong>

                    <?= $revisados ?>

                </strong>

            </div>

        </div>

    </section>


    <div class="revisor-menu">

        <a
            href="/?url=revisor/dashboard"
            class="revisor-menu-btn active"
        >

            <i class="fa-solid fa-house"></i>

            Inicio

        </a>


        <a
            href="/?url=revisor/historial"
            class="revisor-menu-btn"
        >

            <i class="fa-solid fa-clock-rotate-left"></i>

            Historial

        </a>

    </div>

    <section class="revisor-section">

        <div class="revisor-section-header">

            <div>

                <h2>

                    <i class="fa-solid fa-file-circle-exclamation"></i>

                    Informes pendientes de revisión

                </h2>

                <p>

                    Informes enviados por las escuelas
                    que todavía no han sido revisados.

                </p>

            </div>

        </div>


        <?php if (
            empty($informesPendientes)
        ): ?>

            <div class="revisor-empty">

                <i class="fa-solid fa-circle-check"></i>

                <h3>

                    No hay informes pendientes

                </h3>

                <p>

                    Todos los informes enviados
                    han sido revisados.

                </p>

            </div>

        <?php else: ?>


            <div class="revisor-table-wrapper">

                <table class="revisor-table">

                    <thead>

                        <tr>

                            <th>
                                Escuela
                            </th>

                            <th>
                                CCT
                            </th>

                            <th>
                                Entidad
                            </th>

                            <th>
                                Tipo
                            </th>

                            <th>
                                Estado
                            </th>

                            <th>
                                Acción
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach (
                            $informesPendientes
                            as $item
                        ): ?>

                            <?php

                            $id =
                                (int) (
                                    $item['id']
                                    ?? $item['informe_id']
                                    ?? 0
                                );

                            ?>

                            <tr>

                                <td
                                    data-label="Escuela"
                                >

                                    <strong>

                                        <?= Security::e(
                                            $item['escuela']
                                            ?? ''
                                        ) ?>

                                    </strong>

                                </td>


                                <td
                                    data-label="CCT"
                                >

                                    <?= Security::e(
                                        $item['cct']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Entidad"
                                >

                                    <?= Security::e(
                                        $item['entidad']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Tipo"
                                >

                                    <span class="tipo-informe-badge">

                                        <?= Security::e(
                                            $item['tipo']
                                            ?? 'Sin tipo'
                                        ) ?>

                                    </span>

                                </td>


                                <td
                                    data-label="Estado"
                                >

                                    <span class="estado-badge enviado">

                                        ENVIADO

                                    </span>

                                </td>


                                <td
                                    data-label="Acción"
                                >

                                    <a
                                        href="/?url=revisor/revisar&id=<?= $id ?>"
                                        class="btn-revisor-primary"
                                    >

                                        <i class="fa-solid fa-eye"></i>

                                        Revisar

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>


    <section class="revisor-section">

        <div class="revisor-section-header">

            <div>

                <h2>

                    <i class="fa-solid fa-clock-rotate-left"></i>

                    Informes revisados

                </h2>

                <p>

                    Informes cuya revisión ya fue finalizada.

                </p>

            </div>


            <a
                href="/?url=revisor/historial"
                class="btn-revisor-secondary"
            >

                Ver historial

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>


        <?php if (
            empty($historial)
        ): ?>

            <div class="revisor-empty small">

                <i class="fa-regular fa-folder-open"></i>

                <p>

                    Todavía no hay informes
                    en el historial.

                </p>

            </div>

        <?php else: ?>


            <div class="revisor-table-wrapper">

                <table class="revisor-table">

                    <thead>

                        <tr>

                            <th>
                                Escuela
                            </th>

                            <th>
                                CCT
                            </th>

                            <th>
                                Entidad
                            </th>

                            <th>
                                Tipo
                            </th>

                            <th>
                                Estado
                            </th>

                            <th>
                                Revisión
                            </th>

                            <th>
                                Acciones
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach (
                            $historial
                            as $item
                        ): ?>

                            <?php

                            $id =
                                (int) (
                                    $item['id']
                                    ?? $item['informe_id']
                                    ?? 0
                                );

                            $estado =
                                strtoupper(
                                    trim(
                                        (string) (
                                            $item['estado']
                                            ?? ''
                                        )
                                    )
                                );

                            ?>

                            <tr>

                                <td
                                    data-label="Escuela"
                                >

                                    <strong>

                                        <?= Security::e(
                                            $item['escuela']
                                            ?? ''
                                        ) ?>

                                    </strong>

                                </td>


                                <td
                                    data-label="CCT"
                                >

                                    <?= Security::e(
                                        $item['cct']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Entidad"
                                >

                                    <?= Security::e(
                                        $item['entidad']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Tipo"
                                >

                                    <span class="tipo-informe-badge">

                                        <?= Security::e(
                                            $item['tipo']
                                            ?? 'Sin tipo'
                                        ) ?>

                                    </span>

                                </td>


                                <td
                                    data-label="Estado"
                                >

                                    <span class="estado-badge observado">

                                        <?= Security::e($estado) ?>

                                    </span>

                                </td>


                                <td
                                    data-label="Revisión"
                                >

                                    <?= Security::e(
                                        $item['fecha_revision']
                                        ?? $item['fecha']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Acciones"
                                >

                                    <div class="historial-acciones">

                                        <a
                                            href="/?url=revisor/informe/ver&id=<?= $id ?>"
                                            class="
                                                btn-revisor-secondary
                                                btn-revisor-small
                                            "
                                        >

                                            <i class="fa-solid fa-eye"></i>

                                            Ver

                                        </a>


                                        <a
                                            href="/?url=revisor/informe/imprimir&id=<?= $id ?>"
                                            target="_blank"
                                            rel="noopener"
                                            class="
                                                btn-revisor-primary
                                                btn-revisor-small
                                            "
                                        >

                                            <i class="fa-solid fa-print"></i>

                                            Imprimir

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</main>

</body>

</html>