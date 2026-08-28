<?php

declare(strict_types=1);

$escuela =
    $escuela ?? [];

$informes =
    $informes ?? [];

$anios =
    $anios ?? [];

$filtroTipo =
    $filtroTipo ?? '';

$filtroEstado =
    $filtroEstado ?? '';

$filtroAnio =
    $filtroAnio ?? null;


$esc =
    static function (
        mixed $valor
    ): string {

        return htmlspecialchars(
            (string) $valor,
            ENT_QUOTES,
            'UTF-8'
        );
    };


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
        Historial | Plan de Mejora Continua
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    <link
        rel="stylesheet"
        href="/public/css/styles.css"
    >

</head>


<body>


<header class="header">

    <div class="logo">

        <img
            src="/public/img/Logo.png"
            alt="Logo PMC"
        >

        <div>

            <h2>
                Plan de Mejora Continua
            </h2>

        </div>

    </div>


    <div class="usuario-header">

        <a
            href="/?url=escuela/dashboard"
            class="btn btn-rosa"
        >

            <i class="fa-solid fa-house"></i>

            Inicio

        </a>

    </div>

</header>


<main class="historial-page">


    <?php if ($success !== ''): ?>

        <div class="alert alert-success historial-alert">

            <i class="fa-solid fa-circle-check"></i>

            <?= $esc($success); ?>

        </div>

    <?php endif; ?>


    <?php if ($error !== ''): ?>

        <div class="alert alert-danger historial-alert">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?= $esc($error); ?>

        </div>

    <?php endif; ?>


    <section class="historial-header">

        <div>

            <span class="historial-badge">

                <i class="fa-solid fa-clock-rotate-left"></i>

                Historial

            </span>


            <h1>
                Historial de informes
            </h1>


            <p>
                Consulta y filtra los informes enviados
                por tu escuela.
            </p>

        </div>


        <a
            href="/?url=escuela/dashboard"
            class="btn btn-historial-inicio"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Regresar al inicio

        </a>

    </section>


    <section class="historial-card filtros-card">

        <div class="filtros-titulo">

            <div class="filtros-icono">

                <i class="fa-solid fa-filter"></i>

            </div>

            <div>

                <h2>
                    Filtrar informes
                </h2>

                <p>
                    Selecciona una etapa, estado o año.
                </p>

            </div>

        </div>


        <form
            method="GET"
            action="/"
            class="historial-filtros"
        >

            <input
                type="hidden"
                name="url"
                value="escuela/historial"
            >


            <div class="filtro-grupo">

                <label for="tipo">

                    <i class="fa-solid fa-layer-group"></i>

                    Etapa

                </label>


                <select
                    id="tipo"
                    name="tipo"
                    class="form-select"
                >

                    <option value="">
                        Todas las etapas
                    </option>

                    <option
                        value="DIAGNOSTICO"
                        <?= $filtroTipo === 'DIAGNOSTICO'
                            ? 'selected'
                            : ''; ?>
                    >
                        Diagnóstico
                    </option>

                    <option
                        value="ELABORACION"
                        <?= $filtroTipo === 'ELABORACION'
                            ? 'selected'
                            : ''; ?>
                    >
                        Elaboración
                    </option>

                    <option
                        value="PARCIAL"
                        <?= $filtroTipo === 'PARCIAL'
                            ? 'selected'
                            : ''; ?>
                    >
                        Parcial
                    </option>

                    <option
                        value="FINAL"
                        <?= $filtroTipo === 'FINAL'
                            ? 'selected'
                            : ''; ?>
                    >
                        Final
                    </option>

                </select>

            </div>

            <div class="filtro-grupo">

                <label for="estado">

                    <i class="fa-solid fa-circle-half-stroke"></i>

                    Estado

                </label>


                <select
                    id="estado"
                    name="estado"
                    class="form-select"
                >

                    <option value="">
                        Todos los estados
                    </option>

                    <option
                        value="NO_INICIADO"
                        <?= $filtroEstado === 'NO_INICIADO'
                            ? 'selected'
                            : ''; ?>
                    >
                        No iniciado
                    </option>

                    <option
                        value="BORRADOR"
                        <?= $filtroEstado === 'BORRADOR'
                            ? 'selected'
                            : ''; ?>
                    >
                        Borrador
                    </option>

                    <option
                        value="ENVIADO"
                        <?= $filtroEstado === 'ENVIADO'
                            ? 'selected'
                            : ''; ?>
                    >
                        Enviado
                    </option>

                    <option
                        value="OBSERVADO"
                        <?= $filtroEstado === 'OBSERVADO'
                            ? 'selected'
                            : ''; ?>
                    >
                        Revisado
                    </option>

                </select>

            </div>


            <div class="filtro-grupo">

                <label for="anio">

                    <i class="fa-regular fa-calendar"></i>

                    Año

                </label>


                <select
                    id="anio"
                    name="anio"
                    class="form-select"
                >

                    <option value="">
                        Todos los años
                    </option>


                    <?php foreach ($anios as $anio): ?>

                        <option
                            value="<?= (int) $anio; ?>"
                            <?= (int) $filtroAnio === (int) $anio
                                ? 'selected'
                                : ''; ?>
                        >

                            <?= (int) $anio; ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="filtros-botones">

                <button
                    type="submit"
                    class="btn btn-filtrar"
                >

                    <i class="fa-solid fa-filter"></i>

                    Filtrar

                </button>


                <a
                    href="/?url=escuela/historial"
                    class="btn btn-limpiar"
                >

                    <i class="fa-solid fa-rotate-left"></i>

                    Limpiar

                </a>

            </div>

        </form>

    </section>


    <!-- RESULTADOS -->

    <section class="historial-card">

        <div class="resultados-header">

            <div>

                <span class="resultados-label">
                    INFORMES DE TU ESCUELA
                </span>

                <h2>
                    Informes encontrados
                </h2>

            </div>


            <div class="resultados-total">

                <strong>
                    <?= count($informes); ?>
                </strong>

                <span>
                    <?= count($informes) === 1
                        ? 'informe'
                        : 'informes'; ?>
                </span>

            </div>

        </div>


        <?php if (empty($informes)): ?>

            <div class="historial-vacio">

                <div class="vacio-icono">

                    <i class="fa-solid fa-folder-open"></i>

                </div>

                <h3>
                    No encontramos informes
                </h3>

                <p>
                    No existen informes que coincidan
                    con los filtros seleccionados.
                </p>


                <a
                    href="/?url=escuela/historial"
                    class="btn btn-limpiar"
                >

                    <i class="fa-solid fa-rotate-left"></i>

                    Ver todos los informes

                </a>

            </div>


        <?php else: ?>


            <div class="table-responsive">

                <table class="table historial-table">

                    <thead>

                        <tr>

                            <th>
                                Etapa
                            </th>

                            <th>
                                Año
                            </th>

                            <th>
                                Estado
                            </th>

                            <th>
                                Fecha de envío
                            </th>

                            <th>
                                Fecha de revisión
                            </th>

                            <th class="text-center">
                                Acción
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php foreach (
                        $informes as $informe
                    ): ?>


                        <?php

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
                            strtoupper(
                                trim(
                                    (string) (
                                        $informe['tipo']
                                        ?? ''
                                    )
                                )
                            );

                        ?>


                        <tr>


                            <td>

                                <span class="etapa-nombre">

                                    <?php

                                    $nombresTipo = [
                                        'DIAGNOSTICO' =>
                                            'Diagnóstico',

                                        'ELABORACION' =>
                                            'Elaboración',

                                        'PARCIAL' =>
                                            'Parcial',

                                        'FINAL' =>
                                            'Final'
                                    ];

                                    echo $esc(
                                        $nombresTipo[$tipo]
                                        ?? $tipo
                                    );

                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="anio-badge">

                                    <?= $esc(
                                        $informe['anio']
                                        ?? '—'
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <?php if (
                                    $estado === 'NO_INICIADO'
                                ): ?>

                                    <span class="estado-badge estado-no-iniciado">

                                        <i class="fa-solid fa-circle"></i>

                                        No iniciado

                                    </span>


                                <?php elseif (
                                    $estado === 'BORRADOR'
                                ): ?>

                                    <span class="estado-badge estado-borrador">

                                        <i class="fa-solid fa-pen"></i>

                                        Borrador

                                    </span>


                                <?php elseif (
                                    $estado === 'ENVIADO'
                                ): ?>

                                    <span class="estado-badge estado-enviado">

                                        <i class="fa-solid fa-clock"></i>

                                        Enviado

                                    </span>


                                <?php elseif (
                                    $estado === 'OBSERVADO'
                                ): ?>

                                    <span class="estado-badge estado-observado">

                                        <i class="fa-solid fa-circle-check"></i>

                                        Revisado

                                    </span>


                                <?php else: ?>

                                    <span class="estado-badge estado-default">

                                        <?= $esc($estado); ?>

                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <span class="fecha-informe">

                                    <?= $esc(
                                        $informe['fecha_envio']
                                        ?? '—'
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <span class="fecha-informe">

                                    <?= $esc(
                                        $informe['fecha_revision']
                                        ?? '—'
                                    ); ?>

                                </span>

                            </td>


                            <td class="text-center">

                                <a
                                    href="/?url=informe/ver&id=<?= (int) $informe['id']; ?>"
                                    class="btn btn-ver-informe"
                                >

                                    <i class="fa-solid fa-eye"></i>

                                    Ver

                                </a>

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