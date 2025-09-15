<?php
/**
 * Controlador de Tipos de Persona
 * Maneja la gestión de tipos de persona
 */

class TipoPersonaController {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene todos los tipos de persona
     */
    public function getAllTiposPersona() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tipo_persona ORDER BY descripcion");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo tipos de persona: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene un tipo de persona por código
     */
    public function getTipoPersonaByCodigo($codigo) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tipo_persona WHERE cod_tipo = ?");
            $stmt->execute([$codigo]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Error obteniendo tipo de persona: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Crea un nuevo tipo de persona
     */
    public function crearTipoPersona($datos) {
        try {
            $sql = "INSERT INTO tipo_persona (cod_tipo, descripcion) VALUES (?, ?)";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                strtoupper($datos['cod_tipo']),
                $datos['descripcion']
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error creando tipo de persona: " . $e->getMessage());
            throw new Exception('Error al crear tipo de persona: ' . $e->getMessage());
        }
    }
    
    /**
     * Actualiza un tipo de persona existente
     */
    public function actualizarTipoPersona($codigo_original, $datos) {
        try {
            $sql = "UPDATE tipo_persona SET cod_tipo = ?, descripcion = ? WHERE cod_tipo = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                strtoupper($datos['cod_tipo']),
                $datos['descripcion'],
                $codigo_original
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error actualizando tipo de persona: " . $e->getMessage());
            throw new Exception('Error al actualizar tipo de persona: ' . $e->getMessage());
        }
    }
    
    /**
     * Elimina un tipo de persona
     */
    public function eliminarTipoPersona($codigo) {
        try {
            // Verificar si hay personas usando este tipo
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM persona WHERE tipo_persona = ?");
            $stmt->execute([$codigo]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception("No se puede eliminar el tipo porque hay $count persona(s) asociada(s)");
            }
            
            $stmt = $this->pdo->prepare("DELETE FROM tipo_persona WHERE cod_tipo = ?");
            $stmt->execute([$codigo]);
            return true;
            
        } catch (Exception $e) {
            error_log("Error eliminando tipo de persona: " . $e->getMessage());
            throw new Exception('Error al eliminar tipo de persona: ' . $e->getMessage());
        }
    }
}
?>
