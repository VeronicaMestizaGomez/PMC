<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION['usuario'] ?? null;

$informes = $informes ?? [];

$revisores = $revisores ?? [];


$buscar = trim(
    (string) (
        $_GET['buscar'] ?? ''
    )
);

$revisorSeleccionado = (int) (
    $_GET['revisor_id'] ?? 0
);

$estadoSeleccionado = strtoupper(
    trim(
        (string) (
            $_GET['estado'] ?? ''
        )
    )
);

$tipoSeleccionado = strtoupper(
    trim(
        (string) (
            $_GET['tipo'] ?? ''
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
        Informes | Administrador
    </title>



    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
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


    <?php if ($usuario): ?>

        <div class="usuario-header">

            <span>

                <i class="fa-solid fa-user-shield"></i>

                <?= htmlspecialchars(
                    (string) $usuario,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </span>


            <a
                href="/?url=login/logout"
                class="btn btn-rosa"
            >

                <i class="fa-solid fa-right-from-bracket"></i>

                Cerrar sesión

            </a>

        </div>

    <?php endif; ?>

</header>


<nav class="menu-admin">

    <div class="menu-titulo">

        <i class="fa-solid fa-user-shield"></i>

        <span>
            Panel de administrador
        </span>

    </div>


    <div class="menu-links">

        <a href="/?url=admin/dashboard">

            <i class="fa-solid fa-house"></i>

            <span>
                Inicio
            </span>

        </a>


        <a href="/?url=admin/periodos">

            <i class="fa-solid fa-calendar-days"></i>

            <span>
                Periodos
            </span>

        </a>


        <a href="/?url=pregunta">

            <i class="fa-solid fa-list-check"></i>

            <span>
                Preguntas
            </span>

        </a>


        <a href="/?url=admin/escuela">

            <i class="fa-solid fa-school"></i>

            <span>
                Escuelas
            </span>

        </a>


        <a href="/?url=usuario">

            <i class="fa-solid fa-users"></i>

            <span>
                Usuarios
            </span>

        </a>


        <a
            href="/?url=admin/informes"
            class="menu-admin-activo"
        >

            <i class="fa-solid fa-file-lines"></i>

            <span>
                Informes
            </span>

        </a>

    </div>

</nav>


<main class="admin-contenido">



    <div class="admin-bienvenida">

        <div>

            <span class="admin-etiqueta">

                <i class="fa-solid fa-file-lines"></i>

                Gestión de informes

            </span>


            <h1>
                Informes
            </h1>


            <p>
                Consulta el historial de informes enviados
                por las escuelas y su estado de revisión.
            </p>

        </div>

    </div>



    <section class="admin-panel informe-filtros">

        <div class="admin-panel-header">

            <div>

                <h2>
                    Buscar informes
                </h2>

                <p>
                    Utiliza los filtros para localizar un informe.
                </p>

            </div>

        </div>


        <form
            method="GET"
            action="/"
            class="row g-3"
        >

            <input
                type="hidden"
                name="url"
                value="admin/informes"
            >


            <div class="col-lg-4">

                <label
                    for="buscar"
                    class="form-label"
                >
                    Buscar
                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="fa-solid fa-magnifying-glass"></i>

                    </span>

                    <input
                        type="text"
                        id="buscar"
                        name="buscar"
                        class="form-control"
                        placeholder="CCT, escuela, entidad..."
                        value="<?= htmlspecialchars(
                            $buscar,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                    >

                </div>

            </div>


            <div class="col-lg-2">

                <label
                    for="revisor_id"
                    class="form-label"
                >
                    Revisor
                </label>

                <select
                    id="revisor_id"
                    name="revisor_id"
                    class="form-select"
                >

                    <option value="">
                        Todos
                    </option>


                    <?php foreach ($revisores as $revisor): ?>

                        <option
                            value="<?= (int) $revisor['id']; ?>"
                            <?= $revisorSeleccionado === (int) $revisor['id']
                                ? 'selected'
                                : ''; ?>
                        >

                            <?= htmlspecialchars(
                                (string) $revisor['usuario'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>



            <div class="col-lg-2">

                <label
                    for="estado"
                    class="form-label"
                >
                    Estado
                </label>

                <select
                    id="estado"
                    name="estado"
                    class="form-select"
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="NO_INICIADO"
                        <?= $estadoSeleccionado === 'NO_INICIADO'
                            ? 'selected'
                            : ''; ?>
                    >
                        No iniciado
                    </option>

                    <option
                        value="ENVIADO"
                        <?= $estadoSeleccionado === 'ENVIADO'
                            ? 'selected'
                            : ''; ?>
                    >
                        Enviado
                    </option>

                    <option
                        value="OBSERVADO"
                        <?= $estadoSeleccionado === 'OBSERVADO'
                            ? 'selected'
                            : ''; ?>
                    >
                        Observado
                    </option>

                </select>

            </div>



            <div class="col-lg-2">

                <label
                    for="tipo"
                    class="form-label"
                >
                    Tipo
                </label>

                <select
                    id="tipo"
                    name="tipo"
                    class="form-select"
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="DIAGNOSTICO"
                        <?= $tipoSeleccionado === 'DIAGNOSTICO'
                            ? 'selected'
                            : ''; ?>
                    >
                        Diagnóstico
                    </option>

                    <option
                        value="ELABORACION"
                        <?= $tipoSeleccionado === 'ELABORACION'
                            ? 'selected'
                            : ''; ?>
                    >
                        Elaboración
                    </option>

                    <option
                        value="PARCIAL"
                        <?= $tipoSeleccionado === 'PARCIAL'
                            ? 'selected'
                            : ''; ?>
                    >
                        Parcial
                    </option>

                    <option
                        value="FINAL"
                        <?= $tipoSeleccionado === 'FINAL'
                            ? 'selected'
                            : ''; ?>
                    >
                        Final
                    </option>

                </select>

            </div>


            <div class="col-lg-2 d-flex align-items-end gap-2">

                <button
                    type="submit"
                    class="btn btn-rosa w-100"
                >

                    <i class="fa-solid fa-filter"></i>

                    Filtrar

                </button>


                <a
                    href="/?url=admin/informes"
                    class="btn btn-outline-secondary"
                    title="Limpiar filtros"
                >

                    <i class="fa-solid fa-rotate-left"></i>

                </a>

            </div>

        </form>

    </section>



    <section class="admin-panel informe-tabla-panel">

        <div class="admin-panel-header">

            <div>

                <h2>
                    Historial de informes
                </h2>

                <p>

                    <?= count($informes); ?>

                    informe(s) encontrado(s).

                </p>

            </div>

        </div>



        <?php if (empty($informes)): ?>

            <div class="informe-vacio">

                <div class="informe-vacio-icon">

                    <i class="fa-solid fa-folder-open"></i>

                </div>


                <h3>
                    No hay informes
                </h3>


                <p>
                    No se encontraron informes con los
                    criterios seleccionados.
                </p>

            </div>


        <?php else: ?>


            <div class="table-responsive">

                <table class="table admin-tabla align-middle">

                    <thead>

                        <tr>

                            <th>
                                Escuela
                            </th>

                            <th>
                                CCT
                            </th>

                            <th>
                                Tipo
                            </th>

                            <th>
                                Periodo
                            </th>

                            <th>
                                Revisor
                            </th>

                            <th>
                                Estado
                            </th>

                            <th>
                                Observaciones
                            </th>

                            <th>
                                Enviado
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach ($informes as $informe): ?>

                            <?php

                            $estado = strtoupper(
                                (string) (
                                    $informe['estado']
                                    ?? ''
                                )
                            );


                            $tipo = strtoupper(
                                (string) (
                                    $informe['tipo']
                                    ?? ''
                                )
                            );


                            $claseEstado = match ($estado) {

                                'ENVIADO' =>
                                    'informe-estado-enviado',

                                'OBSERVADO' =>
                                    'informe-estado-observado',

                                default =>
                                    'informe-estado-pendiente',

                            };


                            $nombreTipo = match ($tipo) {

                                'DIAGNOSTICO' =>
                                    'Diagnóstico',

                                'ELABORACION' =>
                                    'Elaboración',

                                'PARCIAL' =>
                                    'Parcial',

                                'FINAL' =>
                                    'Final',

                                default =>
                                    $tipo !== ''
                                        ? $tipo
                                        : 'Sin tipo',

                            };


                            $anio = $informe['anio']
                                ?? null;


                            $fechaEnvio =
                                $informe['fecha_envio']
                                ?? null;

                            ?>


                            <tr>



                                <td>

                                    <div class="informe-escuela">

                                        <strong>

                                            <?= htmlspecialchars(
                                                (string) (
                                                    $informe['escuela']
                                                    ?? 'Sin escuela'
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        </strong>


                                        <small>

                                            <?= htmlspecialchars(
                                                (string) (
                                                    $informe['municipio']
                                                    ?? ''
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        </small>

                                    </div>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        (string) (
                                            $informe['cct']
                                            ?? '-'
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>


                                <td>

                                    <span class="informe-tipo">

                                        <?= htmlspecialchars(
                                            $nombreTipo,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </span>

                                </td>



                                <td>

                                    <?php if ($anio): ?>

                                        <strong>
                                            <?= (int) $anio; ?>
                                        </strong>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Sin periodo
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        (string) (
                                            $informe['revisor']
                                            ?? 'Sin asignar'
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>



                                <td>

                                    <span
                                        class="informe-estado <?= $claseEstado; ?>"
                                    >

                                        <?php if ($estado === 'ENVIADO'): ?>

                                            <i class="fa-solid fa-paper-plane"></i>

                                            Enviado

                                        <?php elseif ($estado === 'OBSERVADO'): ?>

                                            <i class="fa-solid fa-comment-dots"></i>

                                            Observado

                                        <?php else: ?>

                                            <i class="fa-solid fa-clock"></i>

                                            <?= htmlspecialchars(
                                                $estado !== ''
                                                    ? $estado
                                                    : 'Pendiente',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        <?php endif; ?>

                                    </span>

                                </td>



                                <td>

                                    <span class="informe-observaciones">

                                        <?= (int) (
                                            $informe[
                                                'cantidad_observaciones'
                                            ] ?? 0
                                        ); ?>

                                    </span>

                                </td>



                                <td>

                                    <?php if ($fechaEnvio): ?>

                                        <?= htmlspecialchars(
                                            date(
                                                'd/m/Y H:i',
                                                strtotime(
                                                    (string) $fechaEnvio
                                                )
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>


                            </tr>

                        <?php endforeach; ?>


                    </tbody>

                </table>

            </div>


        <?php endif; ?>

    </section>


</main>



<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>