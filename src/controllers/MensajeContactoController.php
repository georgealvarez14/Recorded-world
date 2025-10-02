<?php
/**
 * Controlador de Mensajes de Contacto
 * Maneja la gestión de mensajes de contacto
 */

class MensajeContactoController {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene todos los mensajes de contacto
     */
    public function getAllMensajes() {
        try {
            $sql = "
                SELECT mc.*, p.nom_user as respondido_por_nombre
                FROM mensajes_contacto mc
                LEFT JOIN persona p ON mc.respondido_por COLLATE latin1_swedish_ci = p.nom_user COLLATE latin1_swedish_ci
                ORDER BY mc.fecha_envio DESC
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo mensajes: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene un mensaje por ID
     */
    public function getMensajeById($id) {
        try {
            $sql = "
                SELECT mc.*, p.nom_user as respondido_por_nombre
                FROM mensajes_contacto mc
                LEFT JOIN persona p ON mc.respondido_por COLLATE latin1_swedish_ci = p.nom_user COLLATE latin1_swedish_ci
                WHERE mc.id = ?
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Error obteniendo mensaje: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Marca un mensaje como leído
     */
    public function marcarLeido($id) {
        try {
            $sql = "UPDATE mensajes_contacto SET estado = 'leido' WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error marcando mensaje como leído: " . $e->getMessage());
            throw new Exception('Error al marcar mensaje como leído: ' . $e->getMessage());
        }
    }
    
    /**
     * Responde a un mensaje
     */
    public function responderMensaje($id, $respuesta, $respondidoPor) {
        try {
            $sql = "
                UPDATE mensajes_contacto 
                SET estado = 'respondido', respuesta = ?, fecha_respuesta = NOW(), respondido_por = ?
                WHERE id = ?
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$respuesta, $respondidoPor, $id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error respondiendo mensaje: " . $e->getMessage());
            throw new Exception('Error al responder mensaje: ' . $e->getMessage());
        }
    }
    
    /**
     * Archiva un mensaje
     */
    public function archivarMensaje($id) {
        try {
            $sql = "UPDATE mensajes_contacto SET estado = 'archivado' WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error archivando mensaje: " . $e->getMessage());
            throw new Exception('Error al archivar mensaje: ' . $e->getMessage());
        }
    }
    
    /**
     * Elimina un mensaje
     */
    public function eliminarMensaje($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM mensajes_contacto WHERE id = ?");
            $stmt->execute([$id]);
            return true;
            
        } catch (Exception $e) {
            error_log("Error eliminando mensaje: " . $e->getMessage());
            throw new Exception('Error al eliminar mensaje: ' . $e->getMessage());
        }
    }
    
    /**
     * Crea un nuevo mensaje de contacto
     */
    public function crearMensaje($datos) {
        try {
            $sql = "
                INSERT INTO mensajes_contacto (
                    nombre, email, telefono, asunto, mensaje, estado
                ) VALUES (?, ?, ?, ?, ?, 'nuevo')
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $datos['nombre'],
                $datos['email'],
                $datos['telefono'] ?? null,
                $datos['asunto'],
                $datos['mensaje']
            ]);
            
            return $this->pdo->lastInsertId();
            
        } catch (Exception $e) {
            error_log("Error creando mensaje: " . $e->getMessage());
            throw new Exception('Error al crear mensaje: ' . $e->getMessage());
        }
    }
}
?>
