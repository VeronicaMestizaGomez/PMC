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
        Crear pregunta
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


        <div class="mb-4">

            <a
                href="/?url=pregunta"
                class="text-decoration-none text-muted"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Volver a preguntas

            </a>

        </div>


        <div class="mb-4">

            <h1 class="titulo-panel">

                <i class="fa-solid fa-circle-question"></i>

                Crear pregunta

            </h1>

            <p class="text-muted">

                Agrega una nueva pregunta al sistema.

            </p>

        </div>


        <div class="card shadow-sm border-0">


            <div class="card-header bg-white border-0 pt-4 px-4">

                <div class="d-flex align-items-center gap-2">

                    <div class="icono-seccion">

                        <i class="fa-solid fa-pen-to-square"></i>

                    </div>

                    <div>

                        <h5 class="mb-0">

                            Información de la pregunta

                        </h5>

                        <small class="text-muted">

                            Completa los datos solicitados.

                        </small>

                    </div>

                </div>

            </div>


            <div class="card-body p-4">


                <form
                    action="/?url=pregunta/guardar"
                    method="POST"
                >


                    <div class="row g-4">


                        <div class="col-md-6">

                            <label
                                for="tipo"
                                class="form-label fw-semibold"
                            >

                                <i class="fa-solid fa-layer-group"></i>

                                Etapa

                            </label>


                            <select
                                name="tipo"
                                id="tipo"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Selecciona una etapa
                                </option>

                                <option value="DIAGNOSTICO">
                                    Diagnóstico
                                </option>

                                <option value="ELABORACION">
                                    Elaboración
                                </option>

                                <option value="PARCIAL">
                                    Parcial
                                </option>

                                <option value="FINAL">
                                    Final
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label
                                for="tipo_respuesta"
                                class="form-label fw-semibold"
                            >

                                <i class="fa-solid fa-list"></i>

                                Tipo de respuesta

                            </label>


                            <select
                                name="tipo_respuesta"
                                id="tipo_respuesta"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Selecciona el tipo de respuesta
                                </option>

                                <option value="TEXTO">
                                    Texto corto
                                </option>

                                <option value="TEXTAREA">
                                    Texto largo
                                </option>

                                <option value="NUMERO">
                                    Número
                                </option>

                                <option value="FECHA">
                                    Fecha
                                </option>

                                <option value="SI_NO">
                                    Sí / No
                                </option>

                                <option value="SELECT">
                                    Lista desplegable
                                </option>

                                <option value="RADIO">
                                    Opción única
                                </option>

                                <option value="CHECKBOX">
                                    Selección múltiple
                                </option>

                            </select>

                        </div>


                        <div class="col-12">

                            <label
                                for="pregunta"
                                class="form-label fw-semibold"
                            >

                                <i class="fa-solid fa-circle-question"></i>

                                Pregunta

                            </label>


                            <textarea
                                name="pregunta"
                                id="pregunta"
                                class="form-control"
                                rows="4"
                                placeholder="Escribe aquí la pregunta..."
                                required
                            ></textarea>

                        </div>

                        <div class="col-md-4">

                            <label
                                for="orden"
                                class="form-label fw-semibold"
                            >

                                <i class="fa-solid fa-arrow-down-1-9"></i>

                                Orden

                            </label>


                            <input
                                type="number"
                                name="orden"
                                id="orden"
                                class="form-control"
                                value="1"
                                min="1"
                                required
                            >

                        </div>


                        <div class="col-md-8">

                            <label class="form-label fw-semibold">

                                Configuración

                            </label>


                            <div class="form-check form-switch mt-2">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="obligatoria"
                                    id="obligatoria"
                                    checked
                                >


                                <label
                                    class="form-check-label"
                                    for="obligatoria"
                                >

                                    Pregunta obligatoria

                                </label>

                            </div>

                        </div>


                        <div
                            class="col-12"
                            id="contenedorOpciones"
                            style="display: none;"
                        >

                            <div class="opciones-box">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div>

                                        <h6 class="mb-1">

                                            <i class="fa-solid fa-list-ul"></i>

                                            Opciones de respuesta

                                        </h6>

                                        <small class="text-muted">

                                            Agrega las opciones que podrá seleccionar el usuario.

                                        </small>

                                    </div>


                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-sm"
                                        id="agregarOpcion"
                                    >

                                        <i class="fa-solid fa-plus"></i>

                                        Agregar opción

                                    </button>

                                </div>


                                <div id="listaOpciones">

                                    <div class="input-group mb-2">

                                        <span class="input-group-text">
                                            1
                                        </span>

                                        <input
                                            type="text"
                                            name="opciones[]"
                                            class="form-control"
                                            placeholder="Escribe una opción"
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>


                    </div>


                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">

                        <a
                            href="/?url=pregunta"
                            class="btn btn-outline-secondary"
                        >

                            <i class="fa-solid fa-xmark"></i>

                            Cancelar

                        </a>


                        <button
                            type="submit"
                            class="btn btn-rosa"
                        >

                            <i class="fa-solid fa-floppy-disk"></i>

                            Guardar pregunta

                        </button>

                    </div>


                </form>


            </div>

        </div>


    </div>

</main>


<script>

const tipoRespuesta =
    document.getElementById('tipo_respuesta');

const contenedorOpciones =
    document.getElementById('contenedorOpciones');

const listaOpciones =
    document.getElementById('listaOpciones');

const agregarOpcion =
    document.getElementById('agregarOpcion');


function actualizarOpciones()
{
    const tipos = [
        'SELECT',
        'RADIO',
        'CHECKBOX'
    ];

    if (
        tipos.includes(
            tipoRespuesta.value
        )
    ) {

        contenedorOpciones.style.display =
            'block';

    } else {

        contenedorOpciones.style.display =
            'none';
    }
}


tipoRespuesta.addEventListener(
    'change',
    actualizarOpciones
);


agregarOpcion.addEventListener(
    'click',
    function ()
    {
        const cantidad =
            listaOpciones
                .querySelectorAll(
                    'input'
                )
                .length + 1;


        const grupo =
            document.createElement(
                'div'
            );


        grupo.className =
            'input-group mb-2';


        grupo.innerHTML = `

            <span class="input-group-text">
                ${cantidad}
            </span>

            <input
                type="text"
                name="opciones[]"
                class="form-control"
                placeholder="Escribe una opción"
            >

            <button
                type="button"
                class="btn btn-outline-danger eliminar-opcion"
            >
                <i class="fa-solid fa-trash"></i>
            </button>

        `;


        listaOpciones.appendChild(
            grupo
        );


        grupo
            .querySelector(
                '.eliminar-opcion'
            )
            .addEventListener(
                'click',
                function ()
                {
                    grupo.remove();
                    actualizarNumeros();
                }
            );
    }
);


function actualizarNumeros()
{
    const grupos =
        listaOpciones
            .querySelectorAll(
                '.input-group'
            );


    grupos.forEach(
        function (grupo, indice)
        {
            grupo
                .querySelector(
                    '.input-group-text'
                )
                .textContent =
                    indice + 1;
        }
    );
}

</script>


</body>

</html>