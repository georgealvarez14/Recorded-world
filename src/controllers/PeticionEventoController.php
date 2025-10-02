<?php
/**
 * Controlador de Peticiones de Eventos
 * Maneja la gestión de peticiones de eventos y su aprobación
 */

class PeticionEventoController {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene todas las peticiones de eventos
     */
    public function getAllPeticiones() {
        try {
            $sql = "
                SELECT pe.*, p.nom_user as docente_nombre, m.descripcion as materia_nombre
                FROM peticiones_evento pe
                LEFT JOIN persona p ON pe.docente_id COLLATE latin1_swedish_ci = p.id_user COLLATE latin1_swedish_ci
                LEFT JOIN materias m ON pe.materia = m.cod_categoria
                ORDER BY pe.fecha_peticion DESC
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo peticiones: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene una petición por ID
     */
    public function getPeticionById($id) {
        try {
            $sql = "
                SELECT pe.*, p.nom_user as docente_nombre, m.descripcion as materia_nombre
                FROM peticiones_evento pe
                LEFT JOIN persona p ON pe.docente_id COLLATE latin1_swedish_ci = p.id_user COLLATE latin1_swedish_ci
                LEFT JOIN materias m ON pe.materia = m.cod_categoria
                WHERE pe.id = ?
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Error obteniendo petición: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Aprueba una petición y crea el evento automáticamente
     */
    public function aprobarPeticion($peticionId, $datosEvento) {
        try {
            $this->pdo->beginTransaction();
            
            // Obtener la petición
            $peticion = $this->getPeticionById($peticionId);
            if (!$peticion) {
                throw new Exception("Petición no encontrada");
            }
            
            if ($peticion['estado'] !== 'PENDIENTE') {
                throw new Exception("La petición ya ha sido procesada");
            }
            
            // Crear el evento
            $sqlEvento = "
                INSERT INTO evento (
                    cod_evento, nom_evento, descripcion, duracion, 
                    fecha_inicio, fecha_final, hora, aforo_max, 
                    ubicacion, tipo_jornada, materia
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ";
            
            $stmtEvento = $this->pdo->prepare($sqlEvento);
            $stmtEvento->execute([
                $datosEvento['cod_evento'],
                $peticion['nombre_evento'],
                $peticion['descripcion'],
                $datosEvento['duracion'],
                $peticion['fecha_propuesta'],
                $peticion['fecha_propuesta'],
                $peticion['hora_propuesta'],
                $datosEvento['aforo_max'],
                $peticion['ubicacion'],
                'MAÑANA', // Por defecto, se puede modificar
                $peticion['materia']
            ]);
            
            // Actualizar el estado de la petición
            $sqlPeticion = "UPDATE peticiones_evento SET estado = 'APROBADA' WHERE id = ?";
            $stmtPeticion = $this->pdo->prepare($sqlPeticion);
            $stmtPeticion->execute([$peticionId]);
            
            $this->pdo->commit();
            return true;
            
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error aprobando petición: " . $e->getMessage());
            throw new Exception('Error al aprobar petición: ' . $e->getMessage());
        }
    }
    
    /**
     * Rechaza una petición
     */
    public function rechazarPeticion($peticionId, $motivo = '') {
        try {
            $sql = "UPDATE peticiones_evento SET estado = 'RECHAZADA' WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$peticionId]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error rechazando petición: " . $e->getMessage());
            throw new Exception('Error al rechazar petición: ' . $e->getMessage());
        }
    }
    
    /**
     * Elimina una petición
     */
    public function eliminarPeticion($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM peticiones_evento WHERE id = ?");
            $stmt->execute([$id]);
            return true;
            
        } catch (Exception $e) {
            error_log("Error eliminando petición: " . $e->getMessage());
            throw new Exception('Error al eliminar petición: ' . $e->getMessage());
        }
    }
}
?>