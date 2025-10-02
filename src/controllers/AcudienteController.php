<?php
/**
 * Controlador de Acudiente Completo
 * Maneja las funcionalidades específicas de acudientes
 */

class AcudienteController {
    
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    /**
     * Obtiene los estudiantes asociados a un acudiente
     */
    public function getEstudiantes($acudiente_id) {
        try {
            // Los estudiantes tienen el campo cc_acudiente que apunta al ID del acudiente
            $stmt = $this->pdo->prepare("
                SELECT p.*, g.descripcion as grado_nombre, c.descripcion as ciudad_nombre
                FROM persona p
                LEFT JOIN grado g ON p.grado = g.cod_grado
                LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                WHERE p.tipo_persona = 'EST' 
                AND p.cc_acudiente = ?
                ORDER BY p.nom_user
            ");
            $stmt->execute([$acudiente_id]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo estudiantes: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene los eventos de un estudiante específico
     */
    public function getEventosEstudiante($estudiante_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT e.*, pe.fecha_registro, rp.fecha_llegada, rp.hora_salida,
                       m.descripcion as materia_nombre, j.descripcion as jornada_nombre
                FROM evento e
                JOIN participante_evento pe ON e.cod_evento = pe.cod_evento
                LEFT JOIN registro_participante rp ON pe.id_participante = rp.id_participante
                LEFT JOIN materia m ON e.materia = m.cod_materia
                LEFT JOIN jornada j ON e.jornada = j.cod_jornada
                WHERE pe.id_user = ?
                ORDER BY e.fecha_inicio DESC
            ");
            $stmt->execute([$estudiante_id]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error obteniendo eventos del estudiante: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Actualiza el perfil del acudiente
     */
    public function actualizarPerfil($acudiente_id, $datos) {
        try {
            $sql = "UPDATE persona SET 
                    nom_user = ?, 
                    correo_user = ?, 
                    telef_user = ?, 
                    ciudad = ? 
                    WHERE id_user = ? AND tipo_persona = 'ACU'";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $datos['nombre'],
                $datos['email'],
                $datos['telefono'] ?? null,
                $datos['ciudad'] ?? null,
                $acudiente_id
            ]);
            
            return [
                'success' => true,
                'message' => 'Perfil actualizado exitosamente'
            ];
            
        } catch (Exception $e) {
            error_log("Error actualizando perfil: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al actualizar perfil: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Obtiene información detallada de un estudiante
     */
    public function getInfoEstudiante($estudiante_id, $acudiente_id) {
        try {
            // Verificar que el estudiante pertenece al acudiente
            $stmt = $this->pdo->prepare("
                SELECT p.* FROM persona p
                JOIN persona acu ON acu.cc_acudiente = p.cc_acudiente
                WHERE p.id_user = ? AND acu.id_user = ? AND p.tipo_persona = 'EST'
            ");
            $stmt->execute([$estudiante_id, $acudiente_id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Error obteniendo info estudiante: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Obtiene información del acudiente
     */
    public function getInformacionAcudiente($acudiente_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.descripcion as ciudad_nombre
                FROM persona p
                LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                WHERE p.id_user = ? AND p.tipo_persona = 'ACU'
            ");
            $stmt->execute([$acudiente_id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Error obteniendo información acudiente: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Obtiene resumen completo del acudiente con estudiantes y estadísticas
     */
    public function getResumenAcudiente($acudiente_id) {
        try {
            $estudiantes = $this->getEstudiantes($acudiente_id);
            $resumen = [
                'total_estudiantes' => count($estudiantes),
                'total_eventos' => 0,
                'eventos_proximos' => 0,
                'estudiantes' => []
            ];
            
            foreach ($estudiantes as $estudiante) {
                $estadisticas = $this->getEstadisticasEstudiante($estudiante['id_user']);
                $resumen['total_eventos'] += $estadisticas['total_eventos'];
                $resumen['eventos_proximos'] += $estadisticas['proximos_eventos'];
                
                $resumen['estudiantes'][] = [
                    'estudiante' => $estudiante,
                    'estadisticas' => $estadisticas
                ];
            }
            
            return $resumen;
        } catch (Exception $e) {
            error_log("Error obteniendo resumen acudiente: " . $e->getMessage());
            return [
                'total_estudiantes' => 0,
                'total_eventos' => 0,
                'eventos_proximos' => 0,
                'estudiantes' => []
            ];
        }
    }
    
    /**
     * Obtiene estadísticas de un estudiante específico
     */
    public function getEstadisticasEstudiante($estudiante_id) {
        try {
            $eventos = $this->getEventosEstudiante($estudiante_id);
            $total_eventos = count($eventos);
            $eventos_asistidos = 0;
            $proximos_eventos = 0;
            
            foreach ($eventos as $evento) {
                if ($evento['fecha_llegada']) {
                    $eventos_asistidos++;
                } elseif (strtotime($evento['fecha_inicio']) > time()) {
                    $proximos_eventos++;
                }
            }
            
            return [
                'total_eventos' => $total_eventos,
                'eventos_asistidos' => $eventos_asistidos,
                'proximos_eventos' => $proximos_eventos
            ];
        } catch (Exception $e) {
            error_log("Error obteniendo estadísticas estudiante: " . $e->getMessage());
            return [
                'total_eventos' => 0,
                'eventos_asistidos' => 0,
                'proximos_eventos' => 0
            ];
        }
    }
    
    /**
     * Obtiene estadísticas del acudiente (método legacy)
     */
    public function getEstadisticasAcudiente($acudiente_id) {
        try {
            $stats = [];
            
            // Total de estudiantes
            $estudiantes = $this->getEstudiantes($acudiente_id);
            $stats['total_estudiantes'] = count($estudiantes);
            
            // Total de eventos
            $total_eventos = 0;
            foreach ($estudiantes as $estudiante) {
                $eventos = $this->getEventosEstudiante($estudiante['id_user']);
                $total_eventos += count($eventos);
            }
            $stats['total_eventos'] = $total_eventos;
            
            return $stats;
            
        } catch (Exception $e) {
            error_log("Error obteniendo estadísticas acudiente: " . $e->getMessage());
            return ['total_estudiantes' => 0, 'total_eventos' => 0];
        }
    }
}
?> 