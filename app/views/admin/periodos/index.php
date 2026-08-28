<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$periodos = $periodos ?? [];

$usuario = $_SESSION['usuario'] ?? 'Administrador';

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

unset($_SESSION['success']);
unset($_SESSION['error']);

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
        Periodos | Administración PMC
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


    <div
        class="usuario-header"
        style="
            display:flex;
            align-items:center;
            gap:15px;
        "
    >

        <span>

            <i class="bi bi-person-gear"></i>

            <?= htmlspecialchars(
                (string)$usuario,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </span>


        <a
            href="/?url=login/logout"
            class="btn btn-rosa"
        >

            <i class="bi bi-box-arrow-right"></i>

            Cerrar sesión

        </a>

    </div>

</header>


<main class="container-fluid">


    <div class="admin-container">


        <div class="admin-header">

            <div>

                <span class="admin-kicker">
                    Administración
                </span>

                <h1 class="admin-title">
                    Gestión de periodos
                </h1>

                <p class="admin-subtitle">
                    Configura las etapas en las que las escuelas
                    podrán trabajar en el Plan de Mejora Continua.
                </p>

            </div>


            <a
                href="/?url=admin/dashboard"
                class="admin-btn-secondary"
            >

                <i class="bi bi-arrow-left"></i>

                Volver al panel

            </a>

        </div>


        <?php if ($success): ?>

            <div class="alerta-pmc alerta-exito">

                <i class="bi bi-check-circle"></i>

                <span>
                    <?= htmlspecialchars(
                        (string)$success,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

            </div>

        <?php endif; ?>


        <?php if ($error): ?>

            <div class="alerta-pmc alerta-error">

                <i class="bi bi-exclamation-triangle"></i>

                <span>
                    <?= htmlspecialchars(
                        (string)$error,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

            </div>

        <?php endif; ?>


        <div class="admin-section">


            <div class="admin-section-header">

                <div>

                    <span class="admin-section-kicker">
                        Nueva etapa
                    </span>

                    <h2>
                        Crear periodo
                    </h2>

                </div>

            </div>


            <form
                method="POST"
                action="/?url=admin/guardarPeriodo"
                class="periodo-form"
            >


                <div class="periodo-form-grid">


                    <div class="periodo-field">

                        <label for="anio">

                            <i class="bi bi-calendar-event"></i>

                            Año

                        </label>

                        <select
                            name="anio"
                            id="anio"
                            required
                        >

                            <option value="">
                                Selecciona un año
                            </option>

                            <?php

                            $anioActual = (int)date('Y');

                            for (
                                $anio = $anioActual - 1;
                                $anio <= $anioActual + 5;
                                $anio++
                            ):
                            ?>

                                <option
                                    value="<?= $anio ?>"
                                >
                                    <?= $anio ?>
                                </option>

                            <?php endfor; ?>

                        </select>

                    </div>

                    <div class="periodo-field">

                        <label for="tipo">

                            <i class="bi bi-diagram-3"></i>

                            Etapa

                        </label>

                        <select
                            name="tipo"
                            id="tipo"
                            required
                        >

                            <option value="">
                                Selecciona una etapa
                            </option>

                            <option value="ELABORACION">
                                Elaboración
                            </option>

                            <option value="PARCIAL">
                                Informe Parcial
                            </option>

                            <option value="FINAL">
                                Informe Final
                            </option>

                        </select>

                    </div>


                    <div class="periodo-field">

                        <label for="fecha_inicio">

                            <i class="bi bi-calendar-plus"></i>

                            Fecha de inicio

                        </label>

                        <input
                            type="date"
                            name="fecha_inicio"
                            id="fecha_inicio"
                            required
                        >

                    </div>


                    <div class="periodo-field">

                        <label for="fecha_fin">

                            <i class="bi bi-calendar-check"></i>

                            Fecha de finalización

                        </label>

                        <input
                            type="date"
                            name="fecha_fin"
                            id="fecha_fin"
                            required
                        >

                    </div>


                </div>


                <div class="periodo-form-actions">

                    <button
                        type="submit"
                        class="admin-btn-primary"
                    >

                        <i class="bi bi-plus-circle"></i>

                        Crear periodo

                    </button>

                </div>


            </form>

        </div>


        <div class="admin-section">


            <div class="admin-section-header">

                <div>

                    <span class="admin-section-kicker">
                        Historial
                    </span>

                    <h2>
                        Periodos registrados
                    </h2>

                </div>

            </div>


            <?php if (empty($periodos)): ?>


                <div class="periodo-vacio">

                    <div class="periodo-vacio-icon">

                        <i class="bi bi-calendar-x"></i>

                    </div>

                    <div>

                        <h3>
                            No existen periodos registrados
                        </h3>

                        <p>
                            Crea el primer periodo utilizando
                            el formulario superior.
                        </p>

                    </div>

                </div>


            <?php else: ?>


                <div class="periodos-table-wrapper">

                    <table class="periodos-table">

                        <thead>

                            <tr>

                                <th>
                                    Año
                                </th>

                                <th>
                                    Etapa
                                </th>

                                <th>
                                    Inicio
                                </th>

                                <th>
                                    Fin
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


                            <?php foreach ($periodos as $periodo): ?>


                                <?php

                                $tipo = strtoupper(
                                    (string)(
                                        $periodo['tipo'] ?? ''
                                    )
                                );

                                $estado = strtoupper(
                                    (string)(
                                        $periodo['estado'] ?? ''
                                    )
                                );


                                $tipoTexto = match ($tipo) {

                                    'ELABORACION' =>
                                        'Elaboración',

                                    'PARCIAL' =>
                                        'Informe Parcial',

                                    'FINAL' =>
                                        'Informe Final',

                                    default =>
                                        $tipo
                                };

                                ?>


                                <tr>


                                    <td>

                                        <strong>
                                            <?= htmlspecialchars(
                                                (string)(
                                                    $periodo['anio'] ?? ''
                                                ),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </strong>

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                tipo-periodo
                                                tipo-<?= strtolower($tipo) ?>
                                            "
                                        >

                                            <?= htmlspecialchars(
                                                $tipoTexto,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            (string)(
                                                $periodo['fecha_inicio'] ?? '-'
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            (string)(
                                                $periodo['fecha_fin'] ?? '-'
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </td>


                                    <td>

                                        <?php if ($estado === 'ABIERTO'): ?>

                                            <span class="estado-periodo abierto">

                                                <i class="bi bi-unlock"></i>

                                                Abierto

                                            </span>

                                        <?php else: ?>

                                            <span class="estado-periodo cerrado">

                                                <i class="bi bi-lock"></i>

                                                Cerrado

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td>


                                        <form
                                            method="POST"
                                            action="/?url=admin/cambiarEstadoPeriodo"
                                        >


                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)(
                                                    $periodo['id'] ?? 0
                                                ) ?>"
                                            >


                                            <?php if ($estado === 'ABIERTO'): ?>

                                                <input
                                                    type="hidden"
                                                    name="estado"
                                                    value="CERRADO"
                                                >

                                                <button
                                                    type="submit"
                                                    class="periodo-btn cerrar"
                                                >

                                                    <i class="bi bi-lock"></i>

                                                    Cerrar

                                                </button>


                                            <?php else: ?>

                                                <input
                                                    type="hidden"
                                                    name="estado"
                                                    value="ABIERTO"
                                                >

                                                <button
                                                    type="submit"
                                                    class="periodo-btn abrir"
                                                >

                                                    <i class="bi bi-unlock"></i>

                                                    Abrir

                                                </button>

                                            <?php endif; ?>


                                        </form>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php endif; ?>


        </div>


    </div>


</main>


</body>

</html>