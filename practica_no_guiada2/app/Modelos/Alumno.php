<?php
require_once __DIR__ . '/../Config/ConexionBD.php';

class Alumno {
    
    // Obtener un alumno por su ID
    public function obtenerPorId($id) {
        try {
            $pdo = ConexionBD::getInstancia();
            $sql = "SELECT id, nombre, email, edad, fecha_creacion FROM alumnos WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            ConexionBD::logError("No se ha podido pillar el id del alumno $id: " . $e->getMessage());
            return null;
        }
    }

    public function obtenerTodos() {
        try {
            $pdo = ConexionBD::getInstancia();
            $sql = "SELECT id, nombre, email, edad FROM alumnos ORDER BY id ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            ConexionBD::logError("Algo ha salido mal: " . $e->getMessage());
            return [];
        }
    }

    public function actualizar($id, $nombre, $email, $edad) {
        try {
            $pdo = ConexionBD::getInstancia();
            $sql = "UPDATE alumnos SET nombre = :nombre, email = :email, edad = :edad WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $resultado = $stmt->execute([
                'id' => $id,
                'nombre' => $nombre,
                'email' => $email,
                'edad' => $edad
            ]);

            return $resultado;
        } catch (PDOException $e) {
            ConexionBD::logError("No hemos podido actualizar al alumno $id: " . $e->getMessage());
            return false;
        }
    }
}