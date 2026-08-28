<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION['usuario'] ?? null;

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
        Administración de preguntas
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

                <i class="fa-solid fa-user"></i>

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


<nav class="menu-escuela">

    <div class="menu-titulo">

        <i class="fa-solid fa-user-shield"></i>

        <span>
            Panel de administrador
        </span>

    </div>


    <div class="menu-links">

        <a href="/?url=admin/dashboard">

            <i class="fa-solid fa-house"></i>

            Inicio

        </a>


        <a href="/?url=admin/periodos">

            <i class="fa-solid fa-calendar-days"></i>

            Periodos

        </a>


        <a
            href="/?url=pregunta"
            class="activo"
        >

            <i class="fa-solid fa-circle-question"></i>

            Preguntas

        </a>


        <a href="/?url=escuela">

            <i class="fa-solid fa-school"></i>

            Escuelas

        </a>


        <a href="/?url=usuario">

            <i class="fa-solid fa-users"></i>

            Usuarios

        </a>

    </div>

</nav>


<main class="container-fluid py-4">


    <div class="container">



        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <div>

                <h1 class="titulo-panel">

                    <i class="fa-solid fa-circle-question"></i>

                    Preguntas

                </h1>

                <p class="text-muted mb-0">

                    Administra las preguntas utilizadas en los planes de mejora.

                </p>

            </div>


            <a
                href="/?url=pregunta/crear"
                class="btn btn-rosa btn-lg"
            >

                <i class="fa-solid fa-plus"></i>

                Nueva pregunta

            </a>

        </div>


        <div class="card shadow-sm border-0">

            <div class="card-header bg-white border-0 pt-4 px-4">

                <div class="d-flex align-items-center gap-2">

                    <div class="icono-seccion">

                        <i class="fa-solid fa-list-check"></i>

                    </div>

                    <div>

                        <h5 class="mb-0">

                            Lista de preguntas

                        </h5>

                        <small class="text-muted">

                            Preguntas registradas en el sistema

                        </small>

                    </div>

                </div>

            </div>


            <div class="card-body px-4 pb-4">


                <?php if (empty($preguntas)): ?>

                    <div class="text-center py-5">

                        <div class="mb-3">

                            <i
                                class="fa-solid fa-circle-question"
                                style="font-size: 55px; color: #e9a6bd;"
                            ></i>

                        </div>

                        <h5>

                            No hay preguntas registradas

                        </h5>

                        <p class="text-muted">

                            Comienza creando la primera pregunta.

                        </p>

                        <a
                            href="/?url=pregunta/crear"
                            class="btn btn-rosa"
                        >

                            <i class="fa-solid fa-plus"></i>

                            Crear pregunta

                        </a>

                    </div>

                <?php else: ?>


                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>

                                <tr>

                                    <th>
                                        #
                                    </th>

                                    <th>
                                        Etapa
                                    </th>

                                    <th>
                                        Pregunta
                                    </th>

                                    <th>
                                        Respuesta
                                    </th>

                                    <th class="text-center">
                                        Obligatoria
                                    </th>

                                    <th class="text-center">
                                        Orden
                                    </th>

                                    <th class="text-center">
                                        Estado
                                    </th>

                                    <th class="text-center">
                                        Acciones
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                            <?php foreach ($preguntas as $item): ?>

                                <tr>

                                    <td>

                                        <strong>

                                            <?= (int) $item['id']; ?>

                                        </strong>

                                    </td>


                                    <td>

                                        <?php

                                        $tipo = (string) $item['tipo'];

                                        $claseTipo = match ($tipo) {

                                            'DIAGNOSTICO'
                                                => 'badge bg-secondary',

                                            'ELABORACION'
                                                => 'badge bg-info text-dark',

                                            'PARCIAL'
                                                => 'badge bg-warning text-dark',

                                            'FINAL'
                                                => 'badge bg-success',

                                            default
                                                => 'badge bg-secondary',

                                        };

                                        ?>

                                        <span class="<?= $claseTipo; ?>">

                                            <?= htmlspecialchars(
                                                $tipo,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        </span>

                                    </td>


                                    <td style="min-width: 280px;">

                                        <?= htmlspecialchars(
                                            (string) $item['pregunta'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            (string) $item['tipo_respuesta'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <td class="text-center">

                                        <?php if ((int) $item['obligatoria'] === 1): ?>

                                            <span class="badge bg-danger">

                                                Sí

                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-light text-dark border">

                                                No

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td class="text-center">

                                        <?= (int) $item['orden']; ?>

                                    </td>


                                    <td class="text-center">

                                        <?php if ((int) $item['activo'] === 1): ?>

                                            <span class="badge bg-success">

                                                <i class="fa-solid fa-check"></i>

                                                Activa

                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">

                                                <i class="fa-solid fa-ban"></i>

                                                Inactiva

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            <a
                                                href="/?url=pregunta/editar&id=<?= (int) $item['id']; ?>"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Editar"
                                            >

                                                <i class="fa-solid fa-pen"></i>

                                            </a>


                                            <form
                                                action="/?url=pregunta/cambiarEstado"
                                                method="POST"
                                                class="d-inline"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $item['id']; ?>"
                                                >


                                                <?php if ((int) $item['activo'] === 1): ?>

                                                    <input
                                                        type="hidden"
                                                        name="activo"
                                                        value="0"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Desactivar"
                                                    >

                                                        <i class="fa-solid fa-ban"></i>

                                                    </button>

                                                <?php else: ?>

                                                    <input
                                                        type="hidden"
                                                        name="activo"
                                                        value="1"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-success"
                                                        title="Activar"
                                                    >

                                                        <i class="fa-solid fa-check"></i>

                                                    </button>

                                                <?php endif; ?>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>


            </div>

        </div>


    </div>

</main>


</body>

</html>