<?php
/**
 * Controlador de Participantes
 * Maneja la gestión de participantes en eventos
 */

class ParticipanteController {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene todos los participantes
     */
    public function getAllParticipantes() {
        try {
            $sql = "
                SELECT par.*, p.nom_user, p.correo_user, p.tipo_persona, p.telef_user,
                       e.nom_evento, e.fecha_inicio, e.hora, e.ubicacion,
                       g.descripcion as nombre_grado
                FROM participante par
                LEFT JOIN persona p ON par.id_user COLLATE latin1_swedish_ci = p.id_user COLLATE latin1_swedish_ci
                LEFT JOIN evento e ON par.cod_evento = e.cod_evento
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                ORDER BY e.fecha_inicio DESC, p.nom_user
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo participantes: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene participantes por evento
     */
    public function getParticipantesByEvento($codEvento) {
        try {
            $sql = "
                SELECT par.*, p.nom_user, p.correo_user, p.tipo_persona, p.telef_user,
                       g.descripcion as nombre_grado
                FROM participante par
                LEFT JOIN persona p ON par.id_user COLLATE latin1_swedish_ci = p.id_user COLLATE latin1_swedish_ci
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE par.cod_evento = ?
                ORDER BY p.nom_user
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$codEvento]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo participantes por evento: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene eventos por participante
     */
    public function getEventosByParticipante($idUser) {
        try {
            $sql = "
                SELECT par.*, e.nom_evento, e.fecha_inicio, e.hora, e.ubicacion
                FROM participante par
                LEFT JOIN evento e ON par.cod_evento = e.cod_evento
                WHERE par.id_user = ?
                ORDER BY e.fecha_inicio DESC
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$idUser]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo eventos por participante: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Agrega un participante a un evento
     */
    public function agregarParticipante($idUser, $codEvento) {
        try {
            // Verificar si ya existe la participación
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM participante WHERE id_user = ? AND cod_evento = ?");
            $stmt->execute([$idUser, $codEvento]);
            $existe = $stmt->fetchColumn();
            
            if ($existe > 0) {
                throw new Exception("El participante ya está inscrito en este evento");
            }
            
            // Verificar que el evento existe
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM evento WHERE cod_evento = ?");
            $stmt->execute([$codEvento]);
            $eventoExiste = $stmt->fetchColumn();
            
            if ($eventoExiste == 0) {
                throw new Exception("El evento no existe");
            }
            
            // Verificar que la persona existe
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM persona WHERE id_user = ?");
            $stmt->execute([$idUser]);
            $personaExiste = $stmt->fetchColumn();
            
            if ($personaExiste == 0) {
                throw new Exception("La persona no existe");
            }
            
            // Agregar participante
            $sql = "INSERT INTO participante (id_user, cod_evento) VALUES (?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$idUser, $codEvento]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error agregando participante: " . $e->getMessage());
            throw new Exception('Error al agregar participante: ' . $e->getMessage());
        }
    }
    
    /**
     * Elimina un participante de un evento
     */
    public function eliminarParticipante($idUser, $codEvento) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM participante WHERE id_user = ? AND cod_evento = ?");
            $stmt->execute([$idUser, $codEvento]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error eliminando participante: " . $e->getMessage());
            throw new Exception('Error al eliminar participante: ' . $e->getMessage());
        }
    }
    
    /**
     * Verifica si una persona está inscrita en un evento
     */
    public function estaInscrito($idUser, $codEvento) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM participante WHERE id_user = ? AND cod_evento = ?");
            $stmt->execute([$idUser, $codEvento]);
            return $stmt->fetchColumn() > 0;
            
        } catch (Exception $e) {
            error_log("Error verificando inscripción: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene estadísticas de participantes
     */
    public function getEstadisticas() {
        try {
            $stats = [];
            
            // Total de participantes
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM participante");
            $stats['total_participantes'] = $stmt->fetchColumn();
            
            // Participantes por tipo de persona
            $sql = "
                SELECT p.tipo_persona, COUNT(*) as total
                FROM participante par
                LEFT JOIN persona p ON par.id_user COLLATE latin1_swedish_ci = p.id_user COLLATE latin1_swedish_ci
                GROUP BY p.tipo_persona
            ";
            $stmt = $this->pdo->query($sql);
            $stats['por_tipo'] = $stmt->fetchAll();
            
            // Eventos con más participantes
            $sql = "
                SELECT e.nom_evento, COUNT(*) as total
                FROM participante par
                LEFT JOIN evento e ON par.cod_evento = e.cod_evento
                GROUP BY par.cod_evento, e.nom_evento
                ORDER BY total DESC
                LIMIT 5
            ";
            $stmt = $this->pdo->query($sql);
            $stats['eventos_populares'] = $stmt->fetchAll();
            
            return $stats;
            
        } catch (Exception $e) {
            error_log("Error obteniendo estadísticas: " . $e->getMessage());
            return [];
        }
    }
}
?>
