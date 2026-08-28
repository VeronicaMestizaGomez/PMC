<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pregunta = $pregunta ?? [];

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
        Editar pregunta | Administración PMC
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


    <div class="usuario-header">

        <span>

            <i class="fa-solid fa-user-shield"></i>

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

            <i class="fa-solid fa-right-from-bracket"></i>

            Cerrar sesión

        </a>

    </div>

</header>


<main class="admin-contenido">


    <div class="pregunta-editar-container">


        <div class="pregunta-editar-header">


            <div>

                <span class="admin-etiqueta">

                    <i class="fa-solid fa-pen-to-square"></i>

                    Administración de preguntas

                </span>


                <h1>

                    Editar pregunta

                </h1>


                <p>

                    Modifica la información de la pregunta
                    utilizada en el Plan de Mejora Continua.

                </p>

            </div>


            <a
                href="/?url=pregunta"
                class="admin-btn-secondary"
            >

                <i class="bi bi-arrow-left"></i>

                Volver a preguntas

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


        <section class="pregunta-editar-card">


            <div class="pregunta-editar-card-header">

                <div class="pregunta-editar-icon">

                    <i class="fa-solid fa-pen-to-square"></i>

                </div>


                <div>

                    <span>
                        Modificar información
                    </span>

                    <h2>
                        Datos de la pregunta
                    </h2>

                </div>

            </div>



            <form
                method="POST"
                action="/?url=pregunta/actualizar"
                class="pregunta-editar-form"
            >


                <input
                    type="hidden"
                    name="id"
                    value="<?= (int)($pregunta['id'] ?? 0) ?>"
                >


                <div class="pregunta-form-field pregunta-form-full">

                    <label for="pregunta">

                        <i class="bi bi-question-circle"></i>

                        Pregunta

                    </label>


                    <textarea
                        name="pregunta"
                        id="pregunta"
                        rows="5"
                        required
                        placeholder="Escribe la pregunta..."
                    ><?= htmlspecialchars(
                        (string)($pregunta['pregunta'] ?? ''),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></textarea>


                    <small>

                        Redacta una pregunta clara y relacionada
                        con el proceso de mejora continua.

                    </small>

                </div>


                <div class="pregunta-form-grid">


                    <div class="pregunta-form-field">

                        <label for="tipo">

                            <i class="bi bi-diagram-3"></i>

                            Etapa de pregunta

                        </label>


                        <select
                            name="tipo"
                            id="tipo"
                            required
                        >

                            <option value="">
                                Selecciona un tipo
                            </option>

                            <option
                                value="ELABORACION"
                                <?= (
                                    ($pregunta['tipo'] ?? '') ===
                                    'ELABORACION'
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >
                                Elaboración
                            </option>

                            <option
                                value="PARCIAL"
                                <?= (
                                    ($pregunta['tipo'] ?? '') ===
                                    'PARCIAL'
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >
                                Informe Parcial
                            </option>

                            <option
                                value="FINAL"
                                <?= (
                                    ($pregunta['tipo'] ?? '') ===
                                    'FINAL'
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >
                                Informe Final
                            </option>

                        </select>

                    </div>


                    <div class="pregunta-form-field">

                        <label for="orden">

                            <i class="bi bi-sort-numeric-down"></i>

                            Orden

                        </label>


                        <input
                            type="number"
                            name="orden"
                            id="orden"
                            min="1"
                            required
                            value="<?= (int)($pregunta['orden'] ?? 1) ?>"
                        >

                    </div>


                </div>

                <div class="pregunta-form-field">

                    <label>

                        <i class="bi bi-toggle2-on"></i>

                        Estado de la pregunta

                    </label>


                    <div class="pregunta-estado-options">


                        <label class="estado-option">

                            <input
                                type="radio"
                                name="estado"
                                value="ACTIVA"
                                <?= (
                                    ($pregunta['estado'] ?? 'ACTIVA') ===
                                    'ACTIVA'
                                )
                                    ? 'checked'
                                    : ''
                                ?>
                            >

                            <span class="estado-option-content activa">

                                <i class="bi bi-check-circle"></i>

                                <strong>
                                    Activa
                                </strong>

                                <small>
                                    Disponible para los informes.
                                </small>

                            </span>

                        </label>



                        <label class="estado-option">

                            <input
                                type="radio"
                                name="estado"
                                value="INACTIVA"
                                <?= (
                                    ($pregunta['estado'] ?? '') ===
                                    'INACTIVA'
                                )
                                    ? 'checked'
                                    : ''
                                ?>
                            >

                            <span class="estado-option-content inactiva">

                                <i class="bi bi-pause-circle"></i>

                                <strong>
                                    Inactiva
                                </strong>

                                <small>
                                    No aparecerá en nuevos informes.
                                </small>

                            </span>

                        </label>


                    </div>

                </div>



                <!-- ACCIONES -->

                <div class="pregunta-editar-actions">


                    <a
                        href="/?url=pregunta"
                        class="pregunta-btn-cancelar"
                    >

                        <i class="bi bi-x-lg"></i>

                        Cancelar

                    </a>


                    <button
                        type="submit"
                        class="pregunta-btn-guardar"
                    >

                        <i class="bi bi-check2-circle"></i>

                        Guardar cambios

                    </button>


                </div>


            </form>


        </section>


    </div>


</main>


</body>

</html>