<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Controller;
use app\core\Middleware;
use app\core\Security;
use app\models\Escuela;

class PerfilController extends Controller
{
    private Escuela $escuela;

    public function __construct()
    {
        Middleware::escuela();

        $this->escuela = new Escuela();
    }

    public function editar(): void
    {
        $escuelaId = (int) $_SESSION['escuela_id'];

        $escuela = $this->escuela->buscarPorId($escuelaId);

        if (!$escuela) {
            http_response_code(404);
            exit('Escuela no encontrada.');
        }

        require dirname(__DIR__) . '/views/escuela/editar.php';
    }

    public function guardar(): void
    {
        Security::verifyCsrfToken();

        $escuelaId = (int) $_SESSION['escuela_id'];

        $escuela = $this->escuela->buscarPorId($escuelaId);

        if (!$escuela) {
            http_response_code(404);
            exit('Escuela no encontrada.');
        }

        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $entidad = trim((string) ($_POST['entidad'] ?? ''));
        $municipio = trim((string) ($_POST['municipio'] ?? ''));
        $telefono = trim((string) ($_POST['telefono'] ?? ''));
        $correo = trim((string) ($_POST['correo'] ?? ''));
        $direccion = trim((string) ($_POST['direccion'] ?? ''));

        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre de la escuela es obligatorio.';

            $this->redirect('?url=perfil/editar');
        }

        if (
            $correo !== '' &&
            !filter_var($correo, FILTER_VALIDATE_EMAIL)
        ) {
            $_SESSION['error'] = 'El correo electrónico no es válido.';

            $this->redirect('?url=perfil/editar');
        }

        $resultado = $this->escuela->actualizar(
            $escuelaId,
            $nombre,
            $entidad,
            $municipio,
            $telefono,
            $correo,
            $direccion
        );

        if (!$resultado) {
            $_SESSION['error'] = 'No fue posible actualizar el perfil.';

            $this->redirect('?url=perfil/editar');
        }

        $_SESSION['success'] = 'Perfil actualizado correctamente.';

        $this->redirect('?url=escuela/dashboard');
    }
}