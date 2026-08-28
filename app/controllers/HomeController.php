<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Controller;
use app\core\Security;
use app\models\Material;

class HomeController extends Controller
{
    public function index(): void
    {

        if (!empty($_SESSION['usuario_id'])) {

            $rol = strtoupper(
                (string)($_SESSION['rol'] ?? '')
            );


            switch ($rol) {

                case 'ESCUELA':

                    $this->redirect(
                        'escuela/dashboard'
                    );

                    break;


                case 'REVISOR':

                    $this->redirect(
                        'revisor/dashboard'
                    );

                    break;


                case 'ADMIN':

                    $this->redirect(
                        'admin/dashboard'
                    );

                    break;
            }
        }


        $csrf =
            Security::csrfToken();

        $materialModel =
            new Material();


        $materiales =
            $materialModel->todos();

        $lineamientos = [];

        $guias = [];

        $esquemas = [];


        foreach ($materiales as $material) {

            if (
                (int)($material['activo'] ?? 0) !== 1
            ) {
                continue;
            }

            if (
                ($material['tipo'] ?? '') ===
                'LINEAMIENTO'
            ) {

                $lineamientos[] =
                    $material;

                continue;
            }

            if (
                ($material['tipo'] ?? '') ===
                'GUIA'
            ) {

                $guias[] =
                    $material;

                continue;
            }
            if (
                ($material['tipo'] ?? '') ===
                'ESQUEMA'
            ) {

                $esquemas[] =
                    $material;

                continue;
            }
        }

        $this->view(
            'home/index',
            [
                'csrf' => $csrf,

                'lineamientos' =>
                    $lineamientos,

                'guias' =>
                    $guias,

                'esquemas' =>
                    $esquemas,
            ]
        );
    }
}