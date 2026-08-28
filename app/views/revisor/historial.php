<?php

declare(strict_types=1);

use app\core\Security;

$resultados =
    $resultados
    ?? [];

$buscar =
    (string) (
        $_GET['buscar']
        ?? ''
    );

$anio =
    (string) (
        $_GET['anio']
        ?? ''
    );

?>

<?php
require __DIR__
    . '/../layouts/header.php';
?>

<main class="revisor-dashboard">

    <div class="revisor-title">

        <div>

            <span class="revisor-kicker">

                PANEL DE REVISIÓN

            </span>

            <h1>

                Historial de informes

            </h1>

            <p>

                Consulta los informes
                que ya fueron revisados.

            </p>

        </div>

    </div>


    <div class="revisor-menu">

        <a
            href="/?url=revisor/dashboard"
            class="revisor-menu-btn"
        >

            <i class="fa-solid fa-house"></i>

            Inicio

        </a>

        <a
            href="/?url=revisor/historial"
            class="revisor-menu-btn active"
        >

            <i
                class="
                    fa-solid
                    fa-clock-rotate-left
                "
            ></i>

            Historial

        </a>

    </div>


    <section class="revisor-section">

        <div class="revisor-section-header">

            <div>

                <h2>

                    <i
                        class="
                            fa-solid
                            fa-filter
                        "
                    ></i>

                    Buscar informes

                </h2>

                <p>

                    Filtra por escuela,
                    CCT o año.

                </p>

            </div>

        </div>


        <form
            method="GET"
            class="historial-filtros"
        >

            <input
                type="hidden"
                name="url"
                value="revisor/historial"
            >


            <div class="historial-campo">

                <label>

                    Buscar

                </label>

                <input
                    type="text"
                    name="buscar"
                    value="<?= Security::e($buscar) ?>"
                    placeholder="
                        Nombre de escuela o CCT
                    "
                >

            </div>


            <div class="historial-campo">

                <label>

                    Año

                </label>

                <input
                    type="number"
                    name="anio"
                    value="<?= Security::e($anio) ?>"
                    placeholder="2026"
                    min="2000"
                    max="2100"
                >

            </div>


            <button
                type="submit"
                class="btn-revisor-primary"
            >

                <i
                    class="
                        fa-solid
                        fa-magnifying-glass
                    "
                ></i>

                Buscar

            </button>


            <a
                href="/?url=revisor/historial"
                class="btn-revisor-secondary"
            >

                <i
                    class="
                        fa-solid
                        fa-rotate-left
                    "
                ></i>

                Limpiar

            </a>

        </form>

    </section>



    <section class="revisor-section">

        <div class="revisor-section-header">

            <div>

                <h2>

                    <i
                        class="
                            fa-solid
                            fa-folder-open
                        "
                    ></i>

                    Resultados

                </h2>

                <p>

                    <?= count($resultados) ?>

                    informe(s) encontrado(s).

                </p>

            </div>

        </div>


        <?php if (
            empty($resultados)
        ): ?>

            <div class="revisor-empty">

                <i
                    class="
                        fa-regular
                        fa-folder-open
                    "
                ></i>

                <h3>

                    No hay informes

                </h3>

                <p>

                    No se encontraron informes
                    con los filtros seleccionados.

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
                            $resultados
                            as $r
                        ): ?>

                            <?php

                            $id =
                                (int) (
                                    $r['id']
                                    ?? $r['informe_id']
                                    ?? 0
                                );

                            $estado =
                                strtoupper(
                                    (string) (
                                        $r['estado']
                                        ?? ''
                                    )
                                );

                            ?>

                            <tr>

                                <td
                                    data-label="Escuela"
                                >

                                    <strong>

                                        <?= Security::e(
                                            $r['escuela']
                                            ?? ''
                                        ) ?>

                                    </strong>

                                </td>


                                <td
                                    data-label="CCT"
                                >

                                    <?= Security::e(
                                        $r['cct']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Entidad"
                                >

                                    <?= Security::e(
                                        $r['entidad']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Tipo"
                                >

                                    <?= Security::e(
                                        $r['tipo']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Estado"
                                >

                                    <span
                                        class="
                                            estado-badge
                                            <?= $estado === 'OBSERVADO'
                                                ? 'observado'
                                                : 'enviado'
                                            ?>
                                        "
                                    >

                                        <?= Security::e(
                                            $estado
                                        ) ?>

                                    </span>

                                </td>


                                <td
                                    data-label="Revisión"
                                >

                                    <?= Security::e(
                                        $r['fecha_revision']
                                        ?? $r['fecha']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td
                                    data-label="Acciones"
                                >

                                    <div
                                        class="
                                            historial-acciones
                                        "
                                    >

                                        <a
                                            href="/?url=revisor/informe/ver&id=<?= $id ?>"
                                            class="
                                                btn-revisor-secondary
                                                btn-revisor-small
                                            "
                                        >

                                            <i
                                                class="
                                                    fa-solid
                                                    fa-eye
                                                "
                                            ></i>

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

                                            <i
                                                class="
                                                    fa-solid
                                                    fa-print
                                                "
                                            ></i>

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


<?php
require __DIR__
    . '/../layouts/footer.php';
?>