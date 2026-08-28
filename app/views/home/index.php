<?php

declare(strict_types=1);

use app\core\Security;


/*
|--------------------------------------------------------------------------
| MENSAJE DE LOGIN
|--------------------------------------------------------------------------
*/

$loginError =
    $_SESSION['login_error']
    ?? null;


/*
|--------------------------------------------------------------------------
| ELIMINAR MENSAJE DESPUÉS DE LEERLO
|--------------------------------------------------------------------------
*/

unset(
    $_SESSION['login_error']
);

?>

<div id="mensajeSistema">

    <?php if ($loginError): ?>

        <div
            class="alert alert-danger alert-dismissible fade show login-alert"
            role="alert"
        >

            <div class="d-flex align-items-center">

                <i
                    class="bi bi-exclamation-triangle-fill me-2"
                ></i>

                <div>

                    <strong>
                        Inicio de sesión incorrecto
                    </strong>

                    <div>
                        <?= Security::e(
                            (string) $loginError
                        ) ?>
                    </div>

                </div>

            </div>


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

    <?php endif; ?>

</div>


<div class="home-container">


    <div class="text-center home-header">

        <img
            src="/public/img/Logo.png"
            class="home-logo"
            alt="Logo PMC"
        >

        <h1 class="home-title">
            Plan de Mejora Continua
        </h1>

        <p class="home-subtitle">
            Plataforma digital para la elaboración,
            seguimiento y revisión de informes institucionales.
        </p>

    </div>


    <div class="login-box">

        <div class="login-tabs">

            <button
                class="tab active"
                type="button"
                onclick="mostrarLogin(event, 'escuela')"
            >

                <i class="bi bi-building"></i>

                Escuela

            </button>


            <button
                class="tab"
                type="button"
                onclick="mostrarLogin(event, 'revisor')"
            >

                <i class="bi bi-person-badge"></i>

                Personal Revisor

            </button>

        </div>


        <!-- ===================================================== -->
        <!-- LOGIN ESCUELA -->
        <!-- ===================================================== -->

        <div
            id="escuela"
            class="login-form"
        >

            <h3>
                Ingreso Escuela
            </h3>

            <p>
                Ingrese con su CCT institucional
            </p>


            <form
                method="POST"
                action="?url=login/ingresarEscuela"
            >

                <?= Security::csrfField() ?>


                <div class="input-group-custom">

                    <i class="bi bi-building"></i>

                    <input
                        type="text"
                        name="usuario"
                        placeholder="Clave CCT"
                        maxlength="10"
                        required
                    >

                </div>


                <div class="input-group-custom">

                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Contraseña"
                        required
                    >

                    <button
                        type="button"
                        class="mostrar-password"
                    >

                        <i class="bi bi-eye"></i>

                    </button>

                </div>


                <button
                    class="btn-login"
                    type="submit"
                >

                    Ingresar

                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

        </div>


        <!-- ===================================================== -->
        <!-- LOGIN REVISOR -->
        <!-- ===================================================== -->

        <div
            id="revisor"
            class="login-form oculto"
        >

            <h3>
                Personal Revisor
            </h3>

            <p>
                Acceso interno para revisión de informes
            </p>


            <form
                method="POST"
                action="?url=login/ingresarRevisor"
            >

                <?= Security::csrfField() ?>


                <div class="input-group-custom">

                    <i class="bi bi-person"></i>

                    <input
                        type="text"
                        name="usuario"
                        placeholder="Usuario"
                        required
                    >

                </div>


                <div class="input-group-custom">

                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Contraseña"
                        required
                    >

                    <button
                        type="button"
                        class="mostrar-password"
                    >

                        <i class="bi bi-eye"></i>

                    </button>

                </div>


                <button
                    class="btn-login"
                    type="submit"
                >

                    Ingresar

                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

        </div>

    </div>


    <!-- ========================================================= -->
    <!-- MATERIALES -->
    <!-- ========================================================= -->

    <div class="home-materiales">


        <!-- ===================================================== -->
        <!-- LINEAMIENTOS -->
        <!-- ===================================================== -->

        <section class="materiales-section">

            <div class="materiales-section-header">

                <div>

                    <span class="materiales-kicker">
                        Documentación oficial
                    </span>

                    <h2>
                        <i class="bi bi-file-earmark-pdf"></i>
                        Lineamientos
                    </h2>

                    <p>
                        Consulte los lineamientos correspondientes
                        al ciclo escolar.
                    </p>

                </div>

            </div>


            <div class="materiales-grid">

                <?php if (!empty($lineamientos)): ?>

                    <?php foreach ($lineamientos as $material): ?>

                        <article class="material-card">

                            <div class="material-icon pdf">

                                <i class="bi bi-file-earmark-pdf"></i>

                            </div>


                            <div class="material-content">

                                <?php if (!empty($material['anio'])): ?>

                                    <span class="material-year">

                                        Ciclo
                                        <?= htmlspecialchars(
                                            (string) $material['anio'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                <?php endif; ?>


                                <h3>

                                    <?= htmlspecialchars(
                                        (string) $material['titulo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </h3>


                                <?php if (!empty($material['descripcion'])): ?>

                                    <p>

                                        <?= htmlspecialchars(
                                            (string) $material['descripcion'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </p>

                                <?php endif; ?>


                                <a
                                    href="/?url=material/ver&id=<?= (int) $material['id'] ?>"
                                    target="_blank"
                                    rel="noopener"
                                    class="btn-material"
                                >

                                    <i class="bi bi-eye"></i>

                                    Ver documento

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="material-empty">

                        <i class="bi bi-file-earmark"></i>

                        <p>
                            No hay lineamientos disponibles actualmente.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- GUIAS -->
        <!-- ===================================================== -->

        <section class="materiales-section">

            <div class="materiales-section-header">

                <div>

                    <span class="materiales-kicker">
                        Material de apoyo
                    </span>

                    <h2>

                        <i class="bi bi-journal-text"></i>

                        Guías

                    </h2>

                    <p>
                        Consulte las guías disponibles para la
                        elaboración de los informes.
                    </p>

                </div>

            </div>


            <div class="materiales-grid">

                <?php if (!empty($guias)): ?>

                    <?php foreach ($guias as $material): ?>

                        <article class="material-card">

                            <div class="material-icon guide">

                                <i class="bi bi-journal-text"></i>

                            </div>


                            <div class="material-content">

                                <?php if (!empty($material['anio'])): ?>

                                    <span class="material-year">

                                        Ciclo
                                        <?= htmlspecialchars(
                                            (string) $material['anio'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                <?php endif; ?>


                                <h3>

                                    <?= htmlspecialchars(
                                        (string) $material['titulo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </h3>


                                <?php if (!empty($material['descripcion'])): ?>

                                    <p>

                                        <?= htmlspecialchars(
                                            (string) $material['descripcion'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </p>

                                <?php endif; ?>


                                <a
                                    href="/?url=material/ver&id=<?= (int) $material['id'] ?>"
                                    target="_blank"
                                    rel="noopener"
                                    class="btn-material"
                                >

                                    <i class="bi bi-eye"></i>

                                    Consultar guía

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="material-empty">

                        <i class="bi bi-journal-x"></i>

                        <p>
                            No hay guías disponibles actualmente.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- ===================================================== -->
        <!-- ESQUEMAS -->
        <!-- ===================================================== -->

        <section class="materiales-section">

            <div class="materiales-section-header">

                <div>

                    <span class="materiales-kicker">
                        Material visual
                    </span>

                    <h2>

                        <i class="bi bi-diagram-3"></i>

                        Esquemas del PMC

                    </h2>

                    <p>
                        Consulte los esquemas y materiales visuales
                        del ciclo escolar.
                    </p>

                </div>

            </div>


            <div class="esquemas-grid">

                <?php if (!empty($esquemas)): ?>

                    <?php foreach ($esquemas as $material): ?>

                        <article class="esquema-card">


                            <a
                                href="/?url=material/ver&id=<?= (int) $material['id'] ?>"
                                target="_blank"
                                rel="noopener"
                                class="esquema-imagen-link"
                            >

                                <img
                                    src="/?url=material/ver&id=<?= (int) $material['id'] ?>"
                                    alt="<?= htmlspecialchars(
                                        (string) $material['titulo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    class="esquema-imagen"
                                    loading="lazy"
                                >

                            </a>


                            <div class="esquema-info">

                                <?php if (!empty($material['anio'])): ?>

                                    <span class="material-year">

                                        Ciclo
                                        <?= htmlspecialchars(
                                            (string) $material['anio'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                <?php endif; ?>


                                <h3>

                                    <?= htmlspecialchars(
                                        (string) $material['titulo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </h3>


                                <?php if (!empty($material['descripcion'])): ?>

                                    <p>

                                        <?= htmlspecialchars(
                                            (string) $material['descripcion'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </p>

                                <?php endif; ?>


                                <a
                                    href="/?url=material/ver&id=<?= (int) $material['id'] ?>"
                                    target="_blank"
                                    rel="noopener"
                                    class="btn-material"
                                >

                                    <i class="bi bi-arrows-fullscreen"></i>

                                    Ver imagen completa

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="material-empty">

                        <i class="bi bi-images"></i>

                        <p>
                            No hay esquemas disponibles actualmente.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    </div>

</div>


<!-- ========================================================= -->
<!-- MOSTRAR / OCULTAR CONTRASEÑA -->
<!-- ========================================================= -->

<script>

function mostrarLogin(event, tipo)
{
    document
        .querySelectorAll('.login-form')
        .forEach(function(form)
        {
            form.classList.add('oculto');
        });


    const formulario =
        document.getElementById(tipo);


    if (formulario) {

        formulario.classList.remove('oculto');
    }


    document
        .querySelectorAll('.tab')
        .forEach(function(tab)
        {
            tab.classList.remove('active');
        });


    if (event) {

        event.currentTarget.classList.add('active');
    }
}


document
    .querySelectorAll('.mostrar-password')
    .forEach(function(button)
    {

        button.addEventListener(
            'click',
            function()
            {

                const input =
                    this.parentElement
                        .querySelector('input');


                const icon =
                    this.querySelector('i');


                if (!input) {
                    return;
                }


                if (input.type === 'password') {

                    input.type = 'text';

                    icon.classList.remove('bi-eye');

                    icon.classList.add('bi-eye-slash');

                } else {

                    input.type = 'password';

                    icon.classList.remove('bi-eye-slash');

                    icon.classList.add('bi-eye');
                }

            }
        );

    });

</script>