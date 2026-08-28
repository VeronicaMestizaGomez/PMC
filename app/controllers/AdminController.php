<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Database;
use app\core\Middleware;
use app\models\Informe;
use app\models\Periodo;
use PDO;

class AdminController
{
    private Periodo $periodo;

    private Informe $informe;

    private PDO $db;


    public function __construct()
    {
        Middleware::admin();

        $this->periodo = new Periodo();

        $this->informe = new Informe();

        $this->db = Database::connect();
    }

    public function dashboard(): void
    {
        $periodos = $this->periodo->todos();


        $estadisticas = [
            'escuelas' => $this->contar(
                'escuelas'
            ),

            'informes' => $this->contar(
                'informes'
            ),

            'preguntas' => $this->contar(
                'preguntas'
            ),

            'observaciones' => $this->contar(
                'observaciones'
            ),
        ];


        require __DIR__
            . '/../views/admin/dashboard.php';
    }

    public function informes(): void
    {
        $buscar = isset($_GET['buscar'])
            ? trim(
                (string) $_GET['buscar']
            )
            : null;


        $revisorId = isset($_GET['revisor_id'])
            ? (int) $_GET['revisor_id']
            : null;


        $estado = isset($_GET['estado'])
            ? strtoupper(
                trim(
                    (string) $_GET['estado']
                )
            )
            : null;


        $tipo = isset($_GET['tipo'])
            ? strtoupper(
                trim(
                    (string) $_GET['tipo']
                )
            )
            : null;

        $informes = $this->informe->historialAdmin(
            $buscar,
            $revisorId,
            $estado,
            $tipo
        );

        $sql = "
            SELECT
                id,
                usuario
            FROM usuarios
            WHERE rol = 'REVISOR'
            ORDER BY usuario ASC
        ";


        $stmt = $this->db->query($sql);


        $revisores = $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );


        require __DIR__
            . '/../views/admin/informes/index.php';
    }

    public function periodos(): void
    {
        $periodos =
            $this->periodo->todos();


        require __DIR__
            . '/../views/admin/periodos/index.php';
    }


    public function guardarPeriodo(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect(
                'admin/periodos'
            );
        }


        $anio = (int)(
            $_POST['anio'] ?? 0
        );


        $tipo = strtoupper(
            trim(
                (string)(
                    $_POST['tipo'] ?? ''
                )
            )
        );


        $fechaInicio = trim(
            (string)(
                $_POST['fecha_inicio'] ?? ''
            )
        );


        $fechaFin = trim(
            (string)(
                $_POST['fecha_fin'] ?? ''
            )
        );


        if (
            $anio < 2020 ||
            $anio > 2100
        ) {
            $_SESSION['error'] =
                'El año del periodo no es válido.';

            $this->redirect(
                'admin/periodos'
            );
        }


        $tiposPermitidos = [
            'ELABORACION',
            'PARCIAL',
            'FINAL'
        ];


        if (
            !in_array(
                $tipo,
                $tiposPermitidos,
                true
            )
        ) {
            $_SESSION['error'] =
                'La etapa seleccionada no es válida.';

            $this->redirect(
                'admin/periodos'
            );
        }


        if (
            $fechaInicio === '' ||
            $fechaFin === ''
        ) {
            $_SESSION['error'] =
                'Debes indicar las fechas del periodo.';

            $this->redirect(
                'admin/periodos'
            );
        }


        if ($fechaInicio > $fechaFin) {
            $_SESSION['error'] =
                'La fecha inicial no puede ser posterior a la fecha final.';

            $this->redirect(
                'admin/periodos'
            );
        }


        try {

            $this->periodo->crear(
                $anio,
                $tipo,
                $fechaInicio,
                $fechaFin
            );

            $_SESSION['success'] =
                'Periodo creado correctamente.';

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                'No fue posible crear el periodo.';
        }


        $this->redirect(
            'admin/periodos'
        );
    }


    public function cambiarEstadoPeriodo(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect(
                'admin/periodos'
            );
        }


        $id = (int)(
            $_POST['id'] ?? 0
        );


        $estado = strtoupper(
            trim(
                (string)(
                    $_POST['estado'] ?? ''
                )
            )
        );


        if ($id <= 0) {

            $_SESSION['error'] =
                'Periodo no válido.';

            $this->redirect(
                'admin/periodos'
            );
        }


        if (
            !in_array(
                $estado,
                [
                    'ABIERTO',
                    'CERRADO'
                ],
                true
            )
        ) {

            $_SESSION['error'] =
                'Estado no válido.';

            $this->redirect(
                'admin/periodos'
            );
        }


        $periodo =
            $this->periodo->buscarPorId(
                $id
            );


        if (!$periodo) {

            $_SESSION['error'] =
                'El periodo no existe.';

            $this->redirect(
                'admin/periodos'
            );
        }


        if ($estado === 'ABIERTO') {

            $this->periodo->cerrarOtros(
                $id,
                (int)$periodo['anio'],
                $periodo['tipo']
            );
        }


        $this->periodo->cambiarEstado(
            $id,
            $estado
        );


        $_SESSION['success'] =
            $estado === 'ABIERTO'
                ? 'Periodo abierto correctamente.'
                : 'Periodo cerrado correctamente.';


        $this->redirect(
            'admin/periodos'
        );
    }


    private function contar(
        string $tabla
    ): int {

        $tablasPermitidas = [
            'escuelas',
            'informes',
            'preguntas',
            'observaciones'
        ];


        if (
            !in_array(
                $tabla,
                $tablasPermitidas,
                true
            )
        ) {
            return 0;
        }


        $sql = "
            SELECT COUNT(*)
            FROM {$tabla}
        ";


        return (int)$this->db
            ->query($sql)
            ->fetchColumn();
    }

    private function redirect(
        string $url
    ): never {

        header(
            'Location: ?url=' .
            urlencode($url)
        );

        exit;
    }
}