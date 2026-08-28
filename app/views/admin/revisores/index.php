<?php

declare(strict_types=1);


$revisores = $revisores ?? [];

$totalRevisores = $totalRevisores ?? count($revisores);

$activos = $activos ?? 0;

$inactivos = $inactivos ?? 0;

$success = $_SESSION['success'] ?? null;

$error = $_SESSION['error'] ?? null;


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
        Administración de revisores
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <link
        rel="stylesheet"
        href="/public/css/styles.css"
    >

</head>


<body>


<div class="admin-container">

    <div class="admin-page-header">

        <div>

            <h1>

                <i class="fa-solid fa-user-check"></i>

                Revisores

            </h1>

            <p>
                Administra los usuarios encargados de revisar los informes.
            </p>

        </div>


        <a
            href="?url=admin/dashboard"
            class="btn-rosa"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Regresar

        </a>

    </div>


    <?php if ($success !== null): ?>

        <div class="alert-custom alert-success-custom">

            <i class="fa-solid fa-circle-check"></i>

            <span>

                <?= htmlspecialchars(
                    (string)$success,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </span>

        </div>

    <?php endif; ?>


    <?php if ($error !== null): ?>

        <div class="alert-custom alert-error-custom">

            <i class="fa-solid fa-circle-exclamation"></i>

            <span>

                <?= htmlspecialchars(
                    (string)$error,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </span>

        </div>

    <?php endif; ?>


    <div class="admin-stats">


        <div class="admin-stat-card">

            <div class="admin-stat-icon purple">

                <i class="fa-solid fa-users"></i>

            </div>

            <div>

                <span class="admin-stat-label">
                    Total de revisores
                </span>

                <strong>
                    <?= $totalRevisores ?>
                </strong>

            </div>

        </div>


        <div class="admin-stat-card">

            <div class="admin-stat-icon green">

                <i class="fa-solid fa-user-check"></i>

            </div>

            <div>

                <span class="admin-stat-label">
                    Revisores activos
                </span>

                <strong>
                    <?= $activos ?>
                </strong>

            </div>

        </div>


        <div class="admin-stat-card">

            <div class="admin-stat-icon pink">

                <i class="fa-solid fa-user-xmark"></i>

            </div>

            <div>

                <span class="admin-stat-label">
                    Revisores inactivos
                </span>

                <strong>
                    <?= $inactivos ?>
                </strong>

            </div>

        </div>


    </div>


    <div class="admin-card">


        <div class="admin-card-header">

            <h2>

                <i class="fa-solid fa-user-plus"></i>

                Dar de alta un revisor

            </h2>

            <p>
                Registra un nuevo usuario con permisos de revisor.
            </p>

        </div>


        <form
            action="?url=admin/revisores/guardar"
            method="POST"
            autocomplete="off"
        >


            <div class="admin-form-grid">


                <div class="form-field">


                    <label
                        for="usuario"
                        class="admin-form-label"
                    >

                        <span class="admin-label-icon">

                            <i class="fa-solid fa-user"></i>

                        </span>

                        <span class="admin-label-text">

                            <strong>
                                Nombre de usuario
                            </strong>

                            <small>
                                Este será su usuario para iniciar sesión.
                            </small>

                        </span>

                    </label>


                    <div class="admin-input-wrapper">

                        <i class="fa-solid fa-user input-icon"></i>

                        <input
                            type="text"
                            id="usuario"
                            name="usuario"
                            class="admin-input"
                            placeholder="Ejemplo: revisor01"
                            minlength="4"
                            maxlength="100"
                            autocomplete="off"
                            required
                        >

                    </div>


                </div>


                <div class="form-field">


                    <label
                        for="password"
                        class="admin-form-label"
                    >

                        <span class="admin-label-icon">

                            <i class="fa-solid fa-lock"></i>

                        </span>

                        <span class="admin-label-text">

                            <strong>
                                Contraseña
                            </strong>

                            <small>
                                Debe contener al menos 6 caracteres.
                            </small>

                        </span>

                    </label>


                    <div class="admin-input-wrapper">

                        <i class="fa-solid fa-lock input-icon"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="admin-input"
                            placeholder="Ingresa una contraseña"
                            minlength="6"
                            autocomplete="new-password"
                            required
                        >


                        <button
                            type="button"
                            class="btn-show-password"
                            onclick="mostrarPassword(
                                'password',
                                this
                            )"
                            aria-label="Mostrar contraseña"
                        >

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </div>


                </div>


                <div class="form-field">


                    <label
                        for="password_confirmar"
                        class="admin-form-label"
                    >

                        <span class="admin-label-icon">

                            <i class="fa-solid fa-shield-halved"></i>

                        </span>

                        <span class="admin-label-text">

                            <strong>
                                Confirmar contraseña
                            </strong>

                            <small>
                                Escribe nuevamente la contraseña.
                            </small>

                        </span>

                    </label>


                    <div class="admin-input-wrapper">

                        <i class="fa-solid fa-shield-halved input-icon"></i>

                        <input
                            type="password"
                            id="password_confirmar"
                            name="password_confirmar"
                            class="admin-input"
                            placeholder="Confirma la contraseña"
                            minlength="6"
                            autocomplete="new-password"
                            required
                        >


                        <button
                            type="button"
                            class="btn-show-password"
                            onclick="mostrarPassword(
                                'password_confirmar',
                                this
                            )"
                            aria-label="Mostrar contraseña"
                        >

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </div>


                </div>


            </div>


            <div class="admin-form-actions">

                <button
                    type="submit"
                    class="btn-rosa"
                >

                    <i class="fa-solid fa-user-plus"></i>

                    Dar de alta revisor

                </button>

            </div>


        </form>


    </div>


    <div class="admin-card">


        <div class="admin-card-header">

            <h2>

                <i class="fa-solid fa-users"></i>

                Revisores registrados

            </h2>

            <p>
                Consulta y administra los revisores registrados.
            </p>

        </div>


        <?php if (empty($revisores)): ?>


            <div class="empty-state">

                <div class="empty-state-icon">

                    <i class="fa-solid fa-user-slash"></i>

                </div>

                <h3>
                    No hay revisores registrados
                </h3>

                <p>
                    Registra el primer revisor utilizando el formulario anterior.
                </p>

            </div>


        <?php else: ?>


            <div class="table-responsive">

                <table class="admin-table">


                    <thead>

                        <tr>

                            <th>
                                Usuario
                            </th>

                            <th>
                                Rol
                            </th>

                            <th>
                                Estado
                            </th>

                            <th>
                                Último acceso
                            </th>

                            <th>
                                Fecha de alta
                            </th>

                            <th>
                                Acciones
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php foreach ($revisores as $revisor): ?>


                        <?php

                        $id = (int)(
                            $revisor['id'] ?? 0
                        );

                        $usuario = (string)(
                            $revisor['usuario'] ?? ''
                        );

                        $activo = (int)(
                            $revisor['activo'] ?? 0
                        );

                        $ultimoLogin =
                            $revisor['ultimo_login']
                            ?? null;

                        $createdAt =
                            $revisor['created_at']
                            ?? null;

                        ?>


                        <tr>


                            <td>

                                <div class="user-cell">

                                    <div class="user-avatar">

                                        <i class="fa-solid fa-user"></i>

                                    </div>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $usuario,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </strong>

                                </div>

                            </td>


                            <td>

                                <span class="role-badge">

                                    <i class="fa-solid fa-user-check"></i>

                                    REVISOR

                                </span>

                            </td>


                            <td>

                                <?php if ($activo === 1): ?>

                                    <span
                                        class="status-badge status-active"
                                    >

                                        <i class="fa-solid fa-circle"></i>

                                        Activo

                                    </span>

                                <?php else: ?>

                                    <span
                                        class="status-badge status-inactive"
                                    >

                                        <i class="fa-solid fa-circle"></i>

                                        Inactivo

                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if (!empty($ultimoLogin)): ?>

                                    <?= htmlspecialchars(
                                        (string)$ultimoLogin,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Nunca
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if (!empty($createdAt)): ?>

                                    <?= htmlspecialchars(
                                        (string)$createdAt,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                <?php else: ?>

                                    <span class="text-muted">
                                        —
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <div class="table-actions">


                                    <form
                                        action="?url=admin/revisores/cambiarEstado"
                                        method="POST"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $id ?>"
                                        >


                                        <?php if ($activo === 1): ?>

                                            <button
                                                type="submit"
                                                class="btn-table btn-warning"
                                            >

                                                <i class="fa-solid fa-user-slash"></i>

                                                Desactivar

                                            </button>

                                        <?php else: ?>

                                            <button
                                                type="submit"
                                                class="btn-table btn-success"
                                            >

                                                <i class="fa-solid fa-user-check"></i>

                                                Activar

                                            </button>

                                        <?php endif; ?>


                                    </form>


                                    <button
                                        type="button"
                                        class="btn-table btn-password"
                                        onclick="mostrarCambioPassword(
                                            <?= $id ?>
                                        )"
                                    >

                                        <i class="fa-solid fa-key"></i>

                                        Contraseña

                                    </button>


                                </div>


                                <div
                                    id="password-box-<?= $id ?>"
                                    class="password-change-box"
                                >

                                    <form
                                        action="?url=admin/revisores/cambiarPassword"
                                        method="POST"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $id ?>"
                                        >


                                        <input
                                            type="password"
                                            name="password"
                                            placeholder="Nueva contraseña"
                                            minlength="6"
                                            required
                                        >


                                        <input
                                            type="password"
                                            name="password_confirmar"
                                            placeholder="Confirmar contraseña"
                                            minlength="6"
                                            required
                                        >


                                        <button
                                            type="submit"
                                            class="btn-table btn-password"
                                        >

                                            <i class="fa-solid fa-check"></i>

                                            Guardar

                                        </button>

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


<script>

function mostrarPassword(id, boton)
{
    const input = document.getElementById(id);

    if (!input) {
        return;
    }


    const icono =
        boton.querySelector('i');


    if (input.type === 'password') {

        input.type = 'text';

        icono.classList.remove(
            'fa-eye'
        );

        icono.classList.add(
            'fa-eye-slash'
        );

    } else {

        input.type = 'password';

        icono.classList.remove(
            'fa-eye-slash'
        );

        icono.classList.add(
            'fa-eye'
        );

    }
}


function mostrarCambioPassword(id)
{
    const box =
        document.getElementById(
            'password-box-' + id
        );


    if (!box) {
        return;
    }


    if (
        box.style.display === 'none' ||
        box.style.display === ''
    ) {

        box.style.display = 'block';

    } else {

        box.style.display = 'none';

    }
}

</script>


</body>

</html>