<?php

declare(strict_types=1);

namespace app\models;

use app\core\Database;
use PDO;
use Throwable;

class Escuela
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = "
            SELECT
                e.id,
                e.usuario_id,
                e.cct,
                e.nombre,
                e.entidad,
                e.municipio,
                e.nivel,
                e.telefono,
                e.correo,
                e.direccion,
                e.estado,
                e.diagnostico_completado,
                u.usuario
            FROM escuelas e
            LEFT JOIN usuarios u
                ON u.id = e.usuario_id
            WHERE e.id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $id
        ]);

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function obtenerTodas(): array
    {
        $sql = "
            SELECT
                e.id,
                e.usuario_id,
                e.cct,
                e.nombre,
                e.entidad,
                e.municipio,
                e.nivel,
                e.telefono,
                e.correo,
                e.direccion,
                e.estado,
                e.diagnostico_completado,
                d.director,
                d.subdirector,
                u.usuario
            FROM escuelas e
            LEFT JOIN directivos d
                ON d.escuela_id = e.id
            LEFT JOIN usuarios u
                ON u.id = e.usuario_id
            ORDER BY e.nombre ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorCct(string $cct): ?array
    {
        $sql = "
            SELECT
                id,
                usuario_id,
                cct,
                nombre,
                entidad,
                municipio,
                nivel,
                telefono,
                correo,
                direccion,
                estado,
                diagnostico_completado
            FROM escuelas
            WHERE cct = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $cct
        ]);

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function existeCctExcepto(
        string $cct,
        int $escuelaId
    ): bool {
        $sql = "
            SELECT COUNT(*)
            FROM escuelas
            WHERE cct = ?
            AND id <> ?
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $cct,
            $escuelaId
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function crear(
        string $nombre,
        string $cct,
        string $nivel,
        string $telefono,
        string $correo,
        string $direccion,
        string $estado = 'ACTIVA'
    ): array {
        try {

            $this->db->beginTransaction();

            $usuario = strtoupper(
                trim($cct)
            );

            if ($this->existeUsuario($usuario)) {

                throw new \RuntimeException(
                    'Ya existe un usuario registrado con esa CCT.'
                );
            }

            $ultimosCaracteres = substr(
                $cct,
                -4
            );

            $password =
                $cct .
                $ultimosCaracteres;

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            if ($passwordHash === false) {

                throw new \RuntimeException(
                    'No fue posible generar la contraseña.'
                );
            }

            $sqlUsuario = "
                INSERT INTO usuarios
                (
                    usuario,
                    password,
                    rol,
                    activo
                )
                VALUES
                (
                    ?,
                    ?,
                    'ESCUELA',
                    1
                )
            ";

            $stmtUsuario = $this->db->prepare(
                $sqlUsuario
            );

            $stmtUsuario->execute([
                $usuario,
                $passwordHash
            ]);

            $usuarioId =
                (int) $this->db->lastInsertId();

            if ($usuarioId <= 0) {

                throw new \RuntimeException(
                    'No se pudo crear el usuario de la escuela.'
                );
            }

            $sqlEscuela = "
                INSERT INTO escuelas
                (
                    usuario_id,
                    nombre,
                    cct,
                    nivel,
                    telefono,
                    correo,
                    direccion,
                    estado,
                    diagnostico_completado
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    0
                )
            ";

            $stmtEscuela = $this->db->prepare(
                $sqlEscuela
            );

            $stmtEscuela->execute([
                $usuarioId,
                $nombre,
                $cct,
                $nivel,
                $telefono,
                $correo,
                $direccion,
                $estado
            ]);

            $escuelaId =
                (int) $this->db->lastInsertId();

            if ($escuelaId <= 0) {

                throw new \RuntimeException(
                    'No se pudo crear la escuela.'
                );
            }

            $this->db->commit();

            return [
                'id' => $escuelaId,
                'escuela_id' => $escuelaId,
                'usuario_id' => $usuarioId,
                'usuario' => $usuario,
                'password' => $password
            ];

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    private function existeUsuario(
        string $usuario
    ): bool {
        $sql = "
            SELECT COUNT(*)
            FROM usuarios
            WHERE usuario = ?
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $usuario
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function actualizar(
        int $escuelaId,
        string $nombre,
        string $entidad,
        string $municipio,
        string $telefono,
        string $correo,
        string $direccion
    ): bool {
        $sql = "
            UPDATE escuelas
            SET
                nombre = ?,
                entidad = ?,
                municipio = ?,
                telefono = ?,
                correo = ?,
                direccion = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $nombre,
            $entidad,
            $municipio,
            $telefono,
            $correo,
            $direccion,
            $escuelaId
        ]);
    }

    public function actualizarAdmin(
        int $escuelaId,
        string $nombre,
        string $cct,
        string $nivel,
        string $telefono,
        string $correo,
        string $direccion,
        string $estado,
        string $nuevaPassword = ''
    ): bool {
        try {

            $this->db->beginTransaction();

            $sql = "
                UPDATE escuelas
                SET
                    nombre = ?,
                    cct = ?,
                    nivel = ?,
                    telefono = ?,
                    correo = ?,
                    direccion = ?,
                    estado = ?
                WHERE id = ?
            ";

            $stmt = $this->db->prepare($sql);

            $resultado = $stmt->execute([
                $nombre,
                $cct,
                $nivel,
                $telefono,
                $correo,
                $direccion,
                $estado,
                $escuelaId
            ]);

            if (!$resultado) {

                $this->db->rollBack();

                return false;
            }

            $sqlUsuarioId = "
                SELECT usuario_id
                FROM escuelas
                WHERE id = ?
                LIMIT 1
            ";

            $stmtUsuarioId =
                $this->db->prepare(
                    $sqlUsuarioId
                );

            $stmtUsuarioId->execute([
                $escuelaId
            ]);

            $usuarioId =
                (int) $stmtUsuarioId->fetchColumn();

            if ($usuarioId <= 0) {

                $this->db->rollBack();

                return false;
            }

            $sqlUsuario = "
                UPDATE usuarios
                SET usuario = ?
                WHERE id = ?
            ";

            $stmtUsuario =
                $this->db->prepare(
                    $sqlUsuario
                );

            $usuarioActualizado =
                $stmtUsuario->execute([
                    strtoupper(
                        trim($cct)
                    ),
                    $usuarioId
                ]);

            if (!$usuarioActualizado) {

                $this->db->rollBack();

                return false;
            }


            if ($nuevaPassword !== '') {

                $passwordHash =
                    password_hash(
                        $nuevaPassword,
                        PASSWORD_DEFAULT
                    );

                if ($passwordHash === false) {

                    $this->db->rollBack();

                    return false;
                }

                $sqlPassword = "
                    UPDATE usuarios
                    SET password = ?
                    WHERE id = ?
                ";

                $stmtPassword =
                    $this->db->prepare(
                        $sqlPassword
                    );

                $passwordActualizada =
                    $stmtPassword->execute([
                        $passwordHash,
                        $usuarioId
                    ]);

                if (!$passwordActualizada) {

                    $this->db->rollBack();

                    return false;
                }
            }


            $this->db->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return false;
        }
    }

    public function obtenerDirectivos(
        int $escuelaId
    ): ?array {
        $sql = "
            SELECT
                id,
                escuela_id,
                director,
                subdirector
            FROM directivos
            WHERE escuela_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $escuelaId
        ]);

        $resultado = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $resultado ?: null;
    }

    public function crearDirectivos(
        int $escuelaId,
        string $director = '',
        string $subdirector = ''
    ): bool {
        $sql = "
            INSERT INTO directivos
            (
                escuela_id,
                director,
                subdirector
            )
            VALUES
            (
                ?,
                ?,
                ?
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $escuelaId,
            $director,
            $subdirector
        ]);
    }

    public function actualizarDirectivos(
        int $escuelaId,
        string $director,
        string $subdirector
    ): bool {
        $sql = "
            SELECT id
            FROM directivos
            WHERE escuela_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $escuelaId
        ]);

        $id = $stmt->fetchColumn();

        if ($id) {

            $sql = "
                UPDATE directivos
                SET
                    director = ?,
                    subdirector = ?
                WHERE escuela_id = ?
            ";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                $director,
                $subdirector,
                $escuelaId
            ]);
        }

        return $this->crearDirectivos(
            $escuelaId,
            $director,
            $subdirector
        );
    }

    public function cambiarEstado(
        int $escuelaId,
        string $estado
    ): bool {
        $sql = "
            UPDATE escuelas
            SET estado = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $estado,
            $escuelaId
        ]);
    }

    public function diagnosticoCompletado(
        int $escuelaId
    ): bool {
        $sql = "
            SELECT diagnostico_completado
            FROM escuelas
            WHERE id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $escuelaId
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function marcarDiagnosticoCompletado(
        int $escuelaId
    ): bool {
        $sql = "
            UPDATE escuelas
            SET diagnostico_completado = 1
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $escuelaId
        ]);
    }

    public function reiniciarDiagnostico(
        int $escuelaId
    ): bool {
        $sql = "
            UPDATE escuelas
            SET diagnostico_completado = 0
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $escuelaId
        ]);
    }
}