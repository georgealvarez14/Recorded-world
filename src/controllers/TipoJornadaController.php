<?php
/**
 * Controlador de Tipos de Jornada
 * Maneja la gestión de tipos de jornada
 */

class TipoJornadaController {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene todos los tipos de jornada
     */
    public function getAllTiposJornada() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tipo_jornada ORDER BY descripcion");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo tipos de jornada: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene un tipo de jornada por código
     */
    public function getTipoJornadaByCodigo($codigo) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tipo_jornada WHERE cod_jornada = ?");
            $stmt->execute([$codigo]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Error obteniendo tipo de jornada: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Crea un nuevo tipo de jornada
     */
    public function crearTipoJornada($datos) {
        try {
            $sql = "INSERT INTO tipo_jornada (cod_jornada, descripcion) VALUES (?, ?)";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                strtoupper($datos['cod_jornada']),
                $datos['descripcion']
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error creando tipo de jornada: " . $e->getMessage());
            throw new Exception('Error al crear tipo de jornada: ' . $e->getMessage());
        }
    }
    
    /**
     * Actualiza un tipo de jornada existente
     */
    public function actualizarTipoJornada($codigo_original, $datos) {
        try {
            $sql = "UPDATE tipo_jornada SET cod_jornada = ?, descripcion = ? WHERE cod_jornada = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                strtoupper($datos['cod_jornada']),
                $datos['descripcion'],
                $codigo_original
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error actualizando tipo de jornada: " . $e->getMessage());
            throw new Exception('Error al actualizar tipo de jornada: ' . $e->getMessage());
        }
    }
    
    /**
     * Elimina un tipo de jornada
     */
    public function eliminarTipoJornada($codigo) {
        try {
            // Verificar si hay eventos usando este tipo de jornada
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM evento WHERE tipo_jornada = ?");
            $stmt->execute([$codigo]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception("No se puede eliminar el tipo de jornada porque hay $count evento(s) asociado(s)");
            }
            
            $stmt = $this->pdo->prepare("DELETE FROM tipo_jornada WHERE cod_jornada = ?");
            $stmt->execute([$codigo]);
            return true;
            
        } catch (Exception $e) {
            error_log("Error eliminando tipo de jornada: " . $e->getMessage());
            throw new Exception('Error al eliminar tipo de jornada: ' . $e->getMessage());
        }
    }
}
?>
