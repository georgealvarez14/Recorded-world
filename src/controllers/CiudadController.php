<?php
/**
 * Controlador de Ciudades
 * Maneja la gestión de ciudades
 */

class CiudadController {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene todas las ciudades
     */
    public function getAllCiudades() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM ciudad ORDER BY descripcion");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo ciudades: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene una ciudad por código
     */
    public function getCiudadByCodigo($codigo) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM ciudad WHERE cod_ciudad = ?");
            $stmt->execute([$codigo]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Error obteniendo ciudad: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Crea una nueva ciudad
     */
    public function crearCiudad($datos) {
        try {
            $sql = "INSERT INTO ciudad (cod_ciudad, descripcion) VALUES (?, ?)";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                strtoupper($datos['cod_ciudad']),
                $datos['descripcion']
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error creando ciudad: " . $e->getMessage());
            throw new Exception('Error al crear ciudad: ' . $e->getMessage());
        }
    }
    
    /**
     * Actualiza una ciudad existente
     */
    public function actualizarCiudad($codigo_original, $datos) {
        try {
            $sql = "UPDATE ciudad SET cod_ciudad = ?, descripcion = ? WHERE cod_ciudad = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                strtoupper($datos['cod_ciudad']),
                $datos['descripcion'],
                $codigo_original
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error actualizando ciudad: " . $e->getMessage());
            throw new Exception('Error al actualizar ciudad: ' . $e->getMessage());
        }
    }
    
    /**
     * Elimina una ciudad
     */
    public function eliminarCiudad($codigo) {
        try {
            // Verificar si hay personas usando esta ciudad
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM persona WHERE ciudad = ?");
            $stmt->execute([$codigo]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception("No se puede eliminar la ciudad porque hay $count persona(s) asociada(s)");
            }
            
            $stmt = $this->pdo->prepare("DELETE FROM ciudad WHERE cod_ciudad = ?");
            $stmt->execute([$codigo]);
            return true;
            
        } catch (Exception $e) {
            error_log("Error eliminando ciudad: " . $e->getMessage());
            throw new Exception('Error al eliminar ciudad: ' . $e->getMessage());
        }
    }
}
?>
