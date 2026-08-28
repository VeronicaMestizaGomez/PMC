<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Informe;
use app\models\User;

class AdminRevisionController
{
    private Informe $informe;

    private User $user;


    public function __construct()
    {
        $this->informe = new Informe();

        $this->user = new User();
    }

    public function index(): void
    {
        $buscar =
            isset($_GET['buscar'])
                ? trim(
                    (string) $_GET['buscar']
                )
                : null;


        $revisorId =
            isset($_GET['revisor_id'])
                &&
                $_GET['revisor_id'] !== ''
                ? (int) $_GET['revisor_id']
                : null;


        $estado =
            isset($_GET['estado'])
                ? trim(
                    (string) $_GET['estado']
                )
                : null;


        $tipo =
            isset($_GET['tipo'])
                ? trim(
                    (string) $_GET['tipo']
                )
                : null;


        $revisores =
            $this->user->obtenerRevisores();


        $informes =
            $this->informe->historialAdmin(
                $buscar,
                $revisorId,
                $estado,
                $tipo
            );


        require __DIR__
            . '/../views/admin/revisiones/index.php';
    }
}